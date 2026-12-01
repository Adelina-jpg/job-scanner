<?php
/*
 * Scanner von der Kommandozeile oder als Cronjob starten.
 * Infomaniak-Cronjob: Montag und Donnerstag 07:51
 *   php /pfad/zu/job-scanner/scanner/run.php
 * Nur eine Quelle: php scanner/run.php bkw
 */

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Nur über die Kommandozeile.');
}

require __DIR__ . '/../api/lib/bootstrap.php';
require __DIR__ . '/Scanner.php';

$summary = (new Scanner(db()))->run('cron', $argv[1] ?? null);
echo $summary['text'], PHP_EOL;
