<?php
/*
 * GET   api/jobs.php            alle Stellen als JSON-Liste
 * PATCH api/jobs.php?id=<id>    einzelne Felder ändern (beworben, archiviert, Bewerbung)
 *
 * Besitzerin (eingeloggt): Änderungen gehen in die Datenbank.
 * Besucher: Änderungen bleiben in der eigenen Session (siehe visitor_overrides()).
 */

declare(strict_types=1);
require __DIR__ . '/lib/bootstrap.php';
require __DIR__ . '/lib/mapping.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $rows = db()->query(
        'SELECT j.*, c.name AS company_name FROM jobs j JOIN companies c ON c.id = j.company_id'
    )->fetchAll();
    $docs = array_map('job_to_doc', $rows);

    // Besucher sehen ihre eigenen Änderungen über den echten Daten,
    // aber keine persönlichen Inhalte (Bewerbungstexte, Begründungen, Figma-Links)
    if (!is_admin()) {
        $docs = array_map('hide_private', $docs);
        $over = visitor_overrides();
        foreach ($docs as &$d) {
            if (isset($over[$d['id']])) {
                $d = array_merge($d, $over[$d['id']]);
            }
        }
        unset($d);
    }
    json_out($docs);
}

/*
 * Entfernt persönliche Inhalte für Besucher.
 * Die Senior-Markierung in note bleibt, weil das Frontend Senior-Stellen daran erkennt.
 */
function hide_private(array $d): array
{
    $isSeniorNote = is_string($d['note']) && str_starts_with($d['note'], 'Senior-Stelle, keine Benachrichtigung');
    $d['note'] = $isSeniorNote ? 'Senior-Stelle, keine Benachrichtigung.' : null;
    $d['applyNote'] = null;
    $d['bewerbungText'] = null;
    if (is_string($d['bewerbungUrl']) && !str_starts_with($d['bewerbungUrl'], 'bewerbung.php')) {
        // Externe Entwürfe (Figma) sind privat: Besucher sehen stattdessen den Demo-Button
        $d['bewerbung'] = null;
        $d['bewerbungUrl'] = null;
        $d['bewerbungAngefragtAm'] = null;
    }
    return $d;
}

if ($method === 'PATCH') {
    $id = (string) ($_GET['id'] ?? '');
    if ($id === '') {
        json_error(400, 'Parameter id fehlt.');
    }

    $body = read_json_body();
    $fields = array_intersect_key($body, JOB_WRITABLE);
    if (!$fields) {
        json_error(400, 'Keine erlaubten Felder im Request.');
    }

    $exists = db()->prepare('SELECT 1 FROM jobs WHERE id = ?');
    $exists->execute([$id]);
    if (!$exists->fetchColumn()) {
        json_error(404, 'Stelle nicht gefunden.');
    }

    if (!is_admin()) {
        set_visitor_override($id, $fields);
        json_out(['ok' => true, 'savedIn' => 'session']);
    }

    // Spaltennamen kommen nur aus der Whitelist JOB_WRITABLE, Werte nur als Parameter
    $sets = [];
    $params = [];
    foreach ($fields as $key => $value) {
        $sets[] = JOB_WRITABLE[$key] . ' = ?';
        if (is_bool($value)) {
            $value = (int) $value;
        } elseif ($key === 'bewerbungAngefragtAm') {
            $value = mysql_datetime($value);
        }
        $params[] = $value;
    }
    $params[] = $id;
    db()->prepare('UPDATE jobs SET ' . implode(', ', $sets) . ' WHERE id = ?')->execute($params);
    json_out(['ok' => true, 'savedIn' => 'database']);
}

json_error(405, 'Nur GET und PATCH erlaubt.');
