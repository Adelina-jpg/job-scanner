<?php
/*
 * Einrichtung auf dem Server, einmal ausführen:
 *   php bin/setup.php [Ordner mit Importdateien]
 *
 * Fragt die Zugangsdaten ab (Eingabe unsichtbar), schreibt api/config.php,
 * legt die Tabellen an, füllt die Quellen ein und übernimmt auf Wunsch
 * die Daten aus der Claude-Version. Passwörter erscheinen nie im Terminal
 * und landen nur als Hash bzw. in der config.php mit Rechten 600.
 */

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Nur über die Kommandozeile.');
}

$root = dirname(__DIR__);
$configFile = $root . '/api/config.php';

function ask(string $label, string $default = ''): string
{
    $hint = $default !== '' ? " [$default]" : '';
    $value = trim((string) readline("$label$hint: "));
    return $value !== '' ? $value : $default;
}

function askHidden(string $label): string
{
    echo "$label: ";
    shell_exec('stty -echo');
    $value = rtrim((string) fgets(STDIN), "\r\n");
    shell_exec('stty echo');
    echo "\n";
    return $value;
}

/** Führt eine SQL-Datei Anweisung für Anweisung aus. Kommentarzeilen werden übersprungen. */
function runSqlFile(PDO $pdo, string $file): int
{
    $lines = array_filter(
        explode("\n", (string) file_get_contents($file)),
        fn ($l) => !preg_match('/^\s*--/', $l)
    );
    $statements = preg_split('/;\s*$/m', implode("\n", $lines)) ?: [];
    $n = 0;
    foreach ($statements as $sql) {
        if (trim($sql) === '') continue;
        $pdo->exec($sql);
        $n++;
    }
    return $n;
}

echo "Job Scanner: Einrichtung\n\n";

// 1. Datenbank
if (is_file($configFile) && strtolower(ask('api/config.php existiert schon. Behalten? (j/n)', 'j')) === 'j') {
    $config = require $configFile;
} else {
    $db = [
        'host' => ask('Datenbank-Host', 'localhost'),
        'name' => ask('Datenbank-Name', 'jobscanner'),
        'user' => ask('Datenbank-Benutzer', 'jobscanner'),
        'pass' => askHidden('Datenbank-Passwort (unsichtbar)'),
    ];
    do {
        $p1 = askHidden('Neues Passwort für den Besitzer-Login (unsichtbar)');
        $p2 = askHidden('Nochmals');
        if ($p1 === '' || $p1 !== $p2) echo "Leer oder nicht gleich, bitte nochmals.\n";
    } while ($p1 === '' || $p1 !== $p2);

    $config = ['db' => $db, 'admin_hash' => password_hash($p1, PASSWORD_DEFAULT), 'scan_cooldown' => 600];
    file_put_contents($configFile, "<?php\n// Erzeugt von bin/setup.php. Nicht ins Repo.\nreturn " . var_export($config, true) . ";\n");
    chmod($configFile, 0600);
    echo "api/config.php geschrieben.\n";
}

$c = $config['db'];
try {
    $pdo = new PDO("mysql:host={$c['host']};dbname={$c['name']};charset=utf8mb4", $c['user'], $c['pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
} catch (PDOException $e) {
    exit("Keine Verbindung zur Datenbank: " . $e->getMessage() . "\n");
}
echo "Verbindung zur Datenbank steht.\n";

// 2. Tabellen und Quellen
runSqlFile($pdo, $root . '/db/schema.sql');
echo "Tabellen angelegt.\n";
$companies = (int) $pdo->query('SELECT COUNT(*) FROM companies')->fetchColumn();
if ($companies === 0) {
    runSqlFile($pdo, $root . '/db/seed_companies.sql');
    $companies = (int) $pdo->query('SELECT COUNT(*) FROM companies')->fetchColumn();
}
echo "$companies Quellen in der Datenbank.\n";

// 3. Daten aus der Claude-Version (optional)
$importDir = $argv[1] ?? '';
if ($importDir !== '' && is_dir($importDir)) {
    foreach (glob(rtrim($importDir, '/') . '/*.sql') ?: [] as $sqlFile) {
        echo 'Stand der Quellen: ' . runSqlFile($pdo, $sqlFile) . " Anweisungen aus " . basename($sqlFile) . "\n";
    }
    passthru(escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg($root . '/db/import.php') . ' ' . escapeshellarg($importDir));
}

echo "\nFertig.\n";
