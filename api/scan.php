<?php
/*
 * POST api/scan.php
 * Button «Jetzt Jobportale prüfen». Startet einen Scanner-Lauf.
 * Besucher dürfen das auch, aber höchstens alle 10 Minuten (scan_cooldown),
 * damit die Jobseiten nicht mit Anfragen überhäuft werden.
 */

declare(strict_types=1);
require __DIR__ . '/lib/bootstrap.php';
require __DIR__ . '/../scanner/Scanner.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_error(405, 'Nur POST erlaubt.');
}

$admin = is_admin();
// Session sofort freigeben: Ein Lauf dauert bis zu einigen Minuten, und solange die Session
// gesperrt ist, würden alle anderen Anfragen desselben Besuchers warten.
session_write_close();

$cooldown = (int) (config()['scan_cooldown'] ?? 600);
$last = db()->query("SELECT MAX(started_at) FROM scan_runs WHERE trigger_by = 'button'")->fetchColumn();
if (!$admin && $last && time() - strtotime($last) < $cooldown) {
    $wait = (int) ceil(($cooldown - (time() - strtotime($last))) / 60);
    json_error(429, "Der Scanner lief gerade erst. Versuch es in $wait Minuten nochmals.");
}

// Damit das Frontend «wird geprüft…» anzeigen kann, auch wenn jemand anders die Seite offen hat
db()->exec("UPDATE companies SET requested_at = NOW() WHERE source_type <> 'manual'");

set_time_limit(300);
ignore_user_abort(true);   // Lauf fertig machen, auch wenn jemand die Seite schliesst
try {
    $summary = (new Scanner(db()))->run('button');
} finally {
    // Lauf beendet (auch bei Fehler): Markierung «wird geprüft» zurücksetzen
    db()->exec('UPDATE companies SET requested_at = NULL');
}
json_out($summary);
