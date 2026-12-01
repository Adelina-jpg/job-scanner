<?php
/*
 * POST api/bewerbung.php?id=<jobId>
 * Button «Bewerbung schreiben» im Demo-Modus.
 * In der Claude-Version hat eine KI das Schreiben in Figma verfasst.
 * Hier entsteht ein Entwurf aus einer Vorlage, ohne KI und ohne Kosten.
 * Der Entwurf ist unter bewerbung.php?id=<jobId> abrufbar.
 */

declare(strict_types=1);
require __DIR__ . '/lib/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_error(405, 'Nur POST erlaubt.');
}

$id = (string) ($_GET['id'] ?? '');
$stmt = db()->prepare('SELECT id FROM jobs WHERE id = ?');
$stmt->execute([$id]);
if (!$stmt->fetchColumn()) {
    json_error(404, 'Stelle nicht gefunden.');
}

$fields = [
    'bewerbung' => 'bereit',
    'bewerbungUrl' => 'bewerbung.php?id=' . rawurlencode($id),
    'bewerbungFehler' => null,
];

if (is_admin()) {
    db()->prepare('UPDATE jobs SET bewerbung = ?, bewerbung_url = ?, bewerbung_fehler = NULL WHERE id = ?')
        ->execute([$fields['bewerbung'], $fields['bewerbungUrl'], $id]);
} else {
    set_visitor_override($id, $fields);
}
json_out(['ok' => true] + $fields);
