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
    // Leere Jobseite: Stellen erst schliessen, wenn sie so viele Tage nicht mehr gefunden wurden
    private const EMPTY_PAGE_DAYS = 14;
    // Jobbörsen zeigen nur die neusten Treffer, deshalb länger warten
    private const PORTAL_DAYS = 30;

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
            $results[$company['id']] = $this->scanCompany($company) + ['name' => $company['name']];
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
            // Nur das Ergebnis vermerken: Ein gescheiterter Abruf gilt nicht als «zuletzt geprüft»
            $this->db->prepare('UPDATE companies SET last_result = ? WHERE id = ?')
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

        $stored = 0;
        foreach ($jobs as $j) {
            $id = $c['id'] . '--' . $j['externalId'];
            $seenIds[] = $id;   // alle gefundenen IDs, damit gespeicherte Stellen nicht fälschlich schliessen
            $find->execute([$id]);
            if ($find->fetch()) {
                // Bekannte Stelle: nur Inseratsdaten auffrischen, Passung bleibt wie bewertet
                $update->execute([$j['title'], $j['url'], $j['location'], $j['workload'], $today, $id]);
                $stored++;
                continue;
            }
            if (!Matcher::isRelevant($j['title'])) {
                continue;   // ausserhalb von IT, Digital und Kommunikation
            }
            $stored++;
            $rating = Matcher::rate($j['title'], $j['location'] ?: (string) $c['location'], $j['workload']);
            $insert->execute([
                $id, $c['id'], $j['title'], $j['url'], $j['location'] ?: null, $j['workload'] ?: null,
                (int) $baseline, (int) $rating['apply'], $rating['match'], $rating['note'], $today, $today,
            ]);
            $new++;
        }

        // Stellen, die nicht mehr auf der Seite stehen, sind geschlossen.
        // Ausnahme Jobbörsen: Sie zeigen nur die neusten Treffer. Dort schliesst eine Stelle erst,
        // wenn sie 30 Tage lang nicht mehr aufgetaucht ist.
        $closed = 0;
        $open = $this->db->prepare('SELECT id, last_seen FROM jobs WHERE company_id = ? AND status = "open"');
        $open->execute([$c['id']]);
        $close = $this->db->prepare('UPDATE jobs SET status = "closed", is_new = 0 WHERE id = ?');
        $portalLimit = date('Y-m-d', strtotime('-' . self::PORTAL_DAYS . ' days'));
        foreach ($open->fetchAll(PDO::FETCH_KEY_PAIR) as $openId => $lastSeen) {
            if (!empty($c['is_portal']) && $lastSeen !== null && $lastSeen >= $portalLimit) {
                continue;
            }
            if (!in_array($openId, $seenIds, true)) {
                $close->execute([$openId]);
                $closed++;
            }
        }

        // «Neu» gilt eine Woche lang
        $this->db->prepare('UPDATE jobs SET is_new = 0 WHERE company_id = ? AND first_seen < ?')
            ->execute([$c['id'], date('Y-m-d', strtotime('-7 days'))]);

        $newShown = $baseline ? $new : 0;
        $result = sprintf('%d passende Stellen, %d neu, %d geschlossen (%d Inserate geprüft)', $stored, $newShown, $closed, count($jobs));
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
        // jobs_url darf mehrere Adressen enthalten, eine pro Zeile (z. B. Seite 1, 2 und 3 einer Liste)
        $urls = array_values(array_filter(array_map('trim', explode("\n", (string) $c['jobs_url']))));
        if (!$urls) {
            throw new RuntimeException('keine Jobseite hinterlegt');
        }
        $jobs = [];
        foreach ($urls as $url) {
            foreach ($this->fetchPage($c, $url) as $j) {
                $jobs[$j['externalId']] = $j;   // doppelte Stellen über mehrere Seiten nur einmal
            }
        }
        $jobs = array_values($jobs);
        return $this->checkNotEmpty($c, $jobs);
    }

    private function fetchPage(array $c, string $url): array
    {
        return match ($c['source_type']) {
            'jobagent' => Parsers::linkList(($this->fetch)($url, null), $url, Parsers::JOBAGENT_PATTERN),
            'links' => Parsers::linkList(($this->fetch)($url, null), $url, (string) $c['link_pattern']),
            'workday' => $this->fetchWorkday($url),
            default => throw new RuntimeException('unbekannter Quellentyp ' . $c['source_type']),
        };
    }

    /** Workday liefert höchstens 20 Stellen pro Abfrage: so lange weiterblättern, bis alle da sind. */
    private function fetchWorkday(string $url): array
    {
        $api = Parsers::workdayApiUrl($url);
        $site = (string) preg_replace('#^(https?://[^/]+).*$#', '$1', $url) . '/' . trim((string) parse_url($url, PHP_URL_PATH), '/');
        $all = [];
        for ($offset = 0; $offset < 400; $offset += 20) {
            $raw = ($this->fetch)($api, json_encode(['appliedFacets' => new stdClass(), 'limit' => 20, 'offset' => $offset, 'searchText' => '']));
            $page = Parsers::workday($raw, $site);
            $all = array_merge($all, $page);
            $total = (int) (json_decode($raw, true)['total'] ?? 0);
            if (!$page || count($all) >= $total) {
                break;
            }
        }
        return $all;
    }

    private function checkNotEmpty(array $c, array $jobs): array
    {
        // Leere Liste bei einer Seite, die sonst Stellen hat, ist eher ein Lesefehler als «alles geschlossen».
        // Bleibt sie leer, schliessen die Stellen nach einer Frist, sonst stünden abgelaufene Inserate zuoberst.
        // Gesperrte Quellen kommen nie hierher: Dort scheitert schon der Abruf, ihre Stellen bleiben offen.
        if (!$jobs) {
            $days = empty($c['is_portal']) ? self::EMPTY_PAGE_DAYS : self::PORTAL_DAYS;
            $this->db->prepare('UPDATE jobs SET status = "closed", is_new = 0 WHERE company_id = ? AND status = "open" AND last_seen < ?')
                ->execute([$c['id'], date('Y-m-d', strtotime("-$days days"))]);
        }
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
            $names = array_column($failed, 'name');
            $shown = array_slice($names, 0, 3);
            $more = count($names) - count($shown);
            $text .= ' Nicht erreichbar: ' . implode(', ', $shown) . ($more > 0 ? " und $more weitere" : '') . '.';
        }
        return ['text' => $text, 'checked' => count($ok), 'new' => $new, 'failed' => array_keys($failed)];
    }
}
