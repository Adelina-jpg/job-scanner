<?php
/*
 * Führt eine SQL-Migration mit den Zugangsdaten aus api/config.php aus.
 *   php bin/migrate.php db/migrate_2026-12-02_portale.sql
 */

declare(strict_types=1);

if (PHP_SAPI !== 'cli' || !isset($argv[1]) || !is_file($argv[1])) {
    exit("Aufruf: php bin/migrate.php <datei.sql>\n");
}

require __DIR__ . '/../api/lib/bootstrap.php';

$sql = implode("\n", array_filter(
    explode("\n", (string) file_get_contents($argv[1])),
    fn ($l) => !preg_match('/^\s*--/', $l)
));
$n = 0;
foreach (preg_split('/;\s*$/m', $sql) ?: [] as $statement) {
    if (trim($statement) === '') continue;
    db()->exec($statement);
    $n++;
}
echo "$n Anweisungen ausgeführt.\n";
