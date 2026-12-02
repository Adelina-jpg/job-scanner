<?php
/*
 * bootstrap.php
 * Wird von jedem API-Endpunkt zuerst geladen:
 * Konfiguration, Datenbankverbindung (PDO), Session und JSON-Hilfsfunktionen.
 */

declare(strict_types=1);

date_default_timezone_set('Europe/Zurich');

// Im Web keine PHP-Hinweise ausgeben: Sie würden die JSON-Antworten unlesbar machen. Fehler landen im Server-Log.
if (PHP_SAPI !== 'cli') {
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
}

function config(): array
{
    static $config = null;
    if ($config === null) {
        $file = __DIR__ . '/../config.php';
        if (!is_file($file)) {
            json_error(500, 'api/config.php fehlt. Vorlage: api/config.sample.php');
        }
        $config = require $file;
    }
    return $config;
}

function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $c = config()['db'];
        $pdo = new PDO(
            "mysql:host={$c['host']};dbname={$c['name']};charset=utf8mb4",
            $c['user'],
            $c['pass'],
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,       // Fehler als Exception statt still
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,               // echte Prepared Statements gegen SQL-Injection
            ]
        );
        $pdo->exec("SET time_zone = '+01:00'");
    }
    return $pdo;
}

/* ---------- Session: Besitzer-Modus oder Besucher ---------- */

function start_session(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS'])]);
        session_start();
    }
}

function is_admin(): bool
{
    start_session();
    return !empty($_SESSION['admin']);
}

/*
 * Besucher dürfen alles ausprobieren, aber ihre Änderungen landen nur in ihrer Session,
 * nicht in der Datenbank. So kann niemand die echten Daten verändern.
 */
function visitor_overrides(): array
{
    start_session();
    return $_SESSION['overrides'] ?? [];
}

function set_visitor_override(string $jobId, array $fields): void
{
    start_session();
    $_SESSION['overrides'][$jobId] = array_merge($_SESSION['overrides'][$jobId] ?? [], $fields);
}

/* ---------- JSON ---------- */

function json_out($data, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function json_error(int $status, string $message): never
{
    json_out(['error' => $message], $status);
}

function read_json_body(): array
{
    $data = json_decode(file_get_contents('php://input') ?: '', true);
    return is_array($data) ? $data : [];
}

/* ---------- Datumsformate ---------- */

function iso_or_null(?string $mysqlDate): ?string
{
    if ($mysqlDate === null || $mysqlDate === '') {
        return null;
    }
    $d = new DateTimeImmutable($mysqlDate);
    // Nur Datum (YYYY-MM-DD) bleibt Datum, sonst ISO 8601 mit Zeitzone
    return strlen($mysqlDate) === 10 ? $d->format('Y-m-d') : $d->format(DATE_ATOM);
}

function mysql_datetime(?string $iso): ?string
{
    if ($iso === null || $iso === '') {
        return null;
    }
    return (new DateTimeImmutable($iso))->setTimezone(new DateTimeZone('Europe/Zurich'))->format('Y-m-d H:i:s');
}
