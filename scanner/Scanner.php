<?php
/*
 * Scanner.php
 * Ein Lauf: alle Quellen abrufen, Stellen speichern, neue markieren, verschwundene schliessen.
 *
 * Ablauf pro Quelle:
 *   1. Seite abrufen (Http)
 *   2. Stellen herauslesen (Parsers)
 *   3. Passung berechnen (Matcher)
 *   4. In MySQL speichern: neue einfügen, bekannte aktualisieren, fehlende auf "closed"
 *
 * Felder, die nur die Besitzerin setzt (beworben, archiviert, Bewerbung), fasst der Scanner nie an.
 */

declare(strict_types=1);

require_once __DIR__ . '/Http.php';
require_once __DIR__ . '/Parsers.php';
require_once __DIR__ . '/Matcher.php';

final class Scanner
{
    /** @var callable(string $url, ?string $jsonBody): string */
    private $fetch;

    public function __construct(private PDO $db, ?callable $fetch = null)
    {
        // Für Tests lässt sich der Abruf ersetzen (siehe tests/ScannerTest.php)
        if ($fetch === null) {
            $http = new Http();
            $fetch = fn (string $url, ?string $json = null) =>
                $http->request($url, $json === null ? 'GET' : 'POST', $json)['body'];
        }
        $this->fetch = $fetch;
    }

    /** Alle automatisch prüfbaren Quellen durchgehen. Gibt eine Zusammenfassung zurück. */
    public function run(string $trigger = 'cron', ?string $onlyCompany = null): array
    {
        $start = new DateTimeImmutable();
        $this->db->prepare('INSERT INTO scan_runs (started_at, trigger_by) VALUES (?, ?)')
            ->execute([$start->format('Y-m-d H:i:s'), $trigger]);
        $runId = (int) $this->db->lastInsertId();

        $sql = "SELECT * FROM companies WHERE source_type <> 'manual'";
        $params = [];
        if ($onlyCompany !== null) {
            $sql .= ' AND id = ?';
            $params[] = $onlyCompany;
        }
        $stmt = $this->db->prepare($sql . ' ORDER BY id');
        $stmt->execute($params);

        $results = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $company) {
            $results[$company['id']] = $this->scanCompany($company);
        }

        $summary = self::summarize($results);
        $this->db->prepare('UPDATE scan_runs SET finished_at = ?, summary = ? WHERE id = ?')
            ->execute([date('Y-m-d H:i:s'), $summary['text'], $runId]);
        return $summary;
    }

    /** @return array{ok:bool, found?:int, new?:int, closed?:int, error?:string} */
    public function scanCompany(array $c): array
    {
        try {
            $jobs = $this->fetchJobs($c);
        } catch (Throwable $e) {
            $this->db->prepare('UPDATE companies SET last_checked = NOW(), last_result = ? WHERE id = ?')
                ->execute(['Nicht durchsucht: ' . $e->getMessage(), $c['id']]);
            return ['ok' => false, 'error' => $e->getMessage()];
        }

        $today = date('Y-m-d');
        $baseline = (bool) $c['baseline_done'];   // beim allerersten Lauf ist nichts «neu»
        $new = 0;
        $seenIds = [];

        $this->db->beginTransaction();
        $find = $this->db->prepare('SELECT id, status FROM jobs WHERE id = ?');
        $insert = $this->db->prepare(
            'INSERT INTO jobs (id, company_id, title, url, location, workload, status, is_new, apply, `match`, note, first_seen, last_seen)
             VALUES (?, ?, ?, ?, ?, ?, "open", ?, ?, ?, ?, ?, ?)'
        );
        $update = $this->db->prepare(
            'UPDATE jobs SET title = ?, url = ?, location = ?, workload = ?, status = "open", last_seen = ? WHERE id = ?'
        );

        foreach ($jobs as $j) {
            $id = $c['id'] . '--' . $j['externalId'];
            $seenIds[] = $id;
            $find->execute([$id]);
            if ($find->fetch()) {
                // Bekannte Stelle: nur Inseratsdaten auffrischen, Passung bleibt wie bewertet
                $update->execute([$j['title'], $j['url'], $j['location'], $j['workload'], $today, $id]);
                continue;
            }
            $rating = Matcher::rate($j['title'], $j['location'] ?: (string) $c['location'], $j['workload']);
            $insert->execute([
                $id, $c['id'], $j['title'], $j['url'], $j['location'] ?: null, $j['workload'] ?: null,
                (int) $baseline, (int) $rating['apply'], $rating['match'], $rating['note'], $today, $today,
            ]);
            $new++;
        }

        // Stellen, die nicht mehr auf der Seite stehen, sind geschlossen
        $closed = 0;
        $open = $this->db->prepare('SELECT id FROM jobs WHERE company_id = ? AND status = "open"');
        $open->execute([$c['id']]);
        $close = $this->db->prepare('UPDATE jobs SET status = "closed", is_new = 0 WHERE id = ?');
        foreach ($open->fetchAll(PDO::FETCH_COLUMN) as $openId) {
            if (!in_array($openId, $seenIds, true)) {
                $close->execute([$openId]);
                $closed++;
            }
        }

        // «Neu» gilt eine Woche lang
        $this->db->prepare('UPDATE jobs SET is_new = 0 WHERE company_id = ? AND first_seen < ?')
            ->execute([$c['id'], date('Y-m-d', strtotime('-7 days'))]);

        $newShown = $baseline ? $new : 0;
        $result = sprintf('%d Stellen gefunden, %d neu, %d geschlossen', count($jobs), $newShown, $closed);
        if (!$baseline) {
            $result .= ' (erster Lauf: Ausgangsstand gespeichert)';
        }
        $this->db->prepare('UPDATE companies SET last_checked = NOW(), last_result = ?, baseline_done = 1 WHERE id = ?')
            ->execute([$result, $c['id']]);
        $this->db->commit();

        return ['ok' => true, 'found' => count($jobs), 'new' => $newShown, 'closed' => $closed];
    }

    private function fetchJobs(array $c): array
    {
        $url = (string) $c['jobs_url'];
        if ($url === '') {
            throw new RuntimeException('keine Jobseite hinterlegt');
        }
        $jobs = match ($c['source_type']) {
            'jobagent' => Parsers::linkList(($this->fetch)($url, null), $url, Parsers::JOBAGENT_PATTERN),
            'links' => Parsers::linkList(($this->fetch)($url, null), $url, (string) $c['link_pattern']),
            'workday' => Parsers::workday(
                ($this->fetch)(Parsers::workdayApiUrl($url), json_encode(['appliedFacets' => new stdClass(), 'limit' => 20, 'offset' => 0, 'searchText' => ''])),
                (string) preg_replace('#^(https?://[^/]+).*$#', '$1', $url) . '/' . trim((string) parse_url($url, PHP_URL_PATH), '/')
            ),
            default => throw new RuntimeException('unbekannter Quellentyp ' . $c['source_type']),
        };
        // Leere Liste bei einer Seite, die sonst Stellen hat, ist eher ein Lesefehler als «alles geschlossen»
        if (!$jobs && (int) $this->countOpen($c['id']) > 0) {
            throw new RuntimeException('keine Stellen erkannt, Seite eventuell umgebaut');
        }
        return $jobs;
    }

    private function countOpen(string $companyId): int
    {
        $s = $this->db->prepare('SELECT COUNT(*) FROM jobs WHERE company_id = ? AND status = "open"');
        $s->execute([$companyId]);
        return (int) $s->fetchColumn();
    }

    private static function summarize(array $results): array
    {
        $ok = array_filter($results, fn ($r) => $r['ok']);
        $failed = array_diff_key($results, $ok);
        $new = array_sum(array_column($ok, 'new'));
        $text = sprintf('%d Quellen geprüft, %d neue Stellen.', count($ok), $new);
        if ($failed) {
            $text .= ' Nicht durchsucht: ' . implode(', ', array_keys($failed)) . '.';
        }
        return ['text' => $text, 'checked' => count($ok), 'new' => $new, 'failed' => array_keys($failed)];
    }
}
