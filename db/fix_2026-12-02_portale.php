<?php
/*
 * Einmalige Korrektur vom 02.12.2026.
 * Der erste Lauf auf dem Server hat Stellen von Jobbörsen geschlossen, nur weil sie nicht mehr
 * auf den ersten Suchseiten standen. Dieses Skript öffnet sie wieder, wenn sie in der
 * Claude-Version offen waren. Seither gilt die 30-Tage-Regel im Scanner.
 *
 *   php db/fix_2026-12-02_portale.php <Ordner mit den Importdateien>
 */

declare(strict_types=1);

if (PHP_SAPI !== 'cli' || !isset($argv[1]) || !is_dir($argv[1])) {
    exit("Aufruf: php db/fix_2026-12-02_portale.php <Ordner>\n");
}

require __DIR__ . '/../api/lib/bootstrap.php';

$portals = db()->query('SELECT id FROM companies WHERE is_portal = 1')->fetchAll(PDO::FETCH_COLUMN);
$reopen = db()->prepare('UPDATE jobs SET status = "open" WHERE id = ? AND status = "closed"');
$count = 0;
foreach (glob(rtrim($argv[1], '/') . '/*.jsonl') ?: [] as $file) {
    foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $j = json_decode($line, true);
        if (!is_array($j) || ($j['status'] ?? 'open') !== 'open' || !in_array($j['companyId'] ?? '', $portals, true)) {
            continue;
        }
        $reopen->execute([$j['id']]);
        $count += $reopen->rowCount();
    }
}
echo "$count Stellen von Jobbörsen wieder geöffnet.\n";
