<?php
/*
 * Übernimmt die Stellen aus der Claude-Version in MySQL.
 * Erwartet die Exportdateien in db/import/*.jsonl (eine Stelle pro Zeile).
 * Diese Dateien enthalten persönliche Daten (beworben, Bewerbungstexte) und stehen deshalb in .gitignore.
 *
 * Start: php db/import.php [Ordner]
 * Mehrfach ausführbar: Bestehende Stellen werden überschrieben, nichts wird gelöscht.
 */

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Nur über die Kommandozeile.');
}

require __DIR__ . '/../api/lib/bootstrap.php';

// Ordner als Argument möglich, damit die Dateien auf dem Server ausserhalb des Webordners liegen können
$dir = rtrim($argv[1] ?? __DIR__ . '/import', '/');
$files = glob($dir . '/*.jsonl') ?: [];
if (!$files) {
    exit("Keine Dateien in db/import/ gefunden.\n");
}

$date = fn ($v) => $v ? substr((string) $v, 0, 10) : null;
$stmt = db()->prepare(
    'INSERT INTO jobs (id, company_id, company_label, title, url, location, workload, status, is_new, apply, `match`, note, apply_note,
                       frist, first_seen, last_seen, applied, applied_at, dismissed, dismissed_at,
                       bewerbung, bewerbung_url, bewerbung_angefragt_am, bewerbung_text)
     VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)
     ON DUPLICATE KEY UPDATE company_label=VALUES(company_label), title=VALUES(title), url=VALUES(url), location=VALUES(location), workload=VALUES(workload),
       status=VALUES(status), is_new=VALUES(is_new), apply=VALUES(apply), `match`=VALUES(`match`), note=VALUES(note),
       apply_note=VALUES(apply_note), frist=VALUES(frist), first_seen=VALUES(first_seen), last_seen=VALUES(last_seen),
       applied=VALUES(applied), applied_at=VALUES(applied_at), dismissed=VALUES(dismissed), dismissed_at=VALUES(dismissed_at),
       bewerbung=VALUES(bewerbung), bewerbung_url=VALUES(bewerbung_url),
       bewerbung_angefragt_am=VALUES(bewerbung_angefragt_am), bewerbung_text=VALUES(bewerbung_text)'
);

$count = 0;
$errors = [];
db()->beginTransaction();
foreach ($files as $file) {
    foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $n => $line) {
        $j = json_decode($line, true);
        if (!is_array($j) || empty($j['id'])) {
            $errors[] = basename($file) . ' Zeile ' . ($n + 1) . ': kein gültiges JSON';
            continue;
        }
        $stmt->execute([
            $j['id'], $j['companyId'], $j['company'] ?? null, $j['title'], $j['url'] ?? null, $j['location'] ?? null, $j['workload'] ?? null,
            ($j['status'] ?? 'open') === 'closed' ? 'closed' : 'open',
            (int) !empty($j['isNew']), (int) !empty($j['apply']),
            isset($j['match']) ? (int) $j['match'] : null,
            $j['note'] ?? null, ($j['applyNote'] ?? '') !== '' ? $j['applyNote'] : null,
            $date($j['frist'] ?? null), $date($j['firstSeen'] ?? null), $date($j['lastSeen'] ?? null),
            (int) !empty($j['applied']), $date($j['appliedAt'] ?? null),
            (int) !empty($j['dismissed']), $date($j['dismissedAt'] ?? null),
            $j['bewerbung'] ?? null, $j['bewerbungFigma'] ?? null,
            mysql_datetime($j['bewerbungAngefragtAm'] ?? null), $j['bewerbungText'] ?? null,
        ]);
        $count++;
    }
}
// Quellen mit übernommenen Stellen haben ihren Ausgangsstand schon: Beim nächsten Lauf gilt Neues als «neu»
db()->exec('UPDATE companies SET baseline_done = 1 WHERE id IN (SELECT DISTINCT company_id FROM jobs)');
db()->commit();

echo "$count Stellen übernommen.\n";
foreach ($errors as $e) {
    echo "Fehler: $e\n";
}
