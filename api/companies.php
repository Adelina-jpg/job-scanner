<?php
/*
 * GET api/companies.php
 * Liefert alle beobachteten Quellen als JSON-Liste.
 */

declare(strict_types=1);
require __DIR__ . '/lib/bootstrap.php';
require __DIR__ . '/lib/mapping.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    json_error(405, 'Nur GET erlaubt.');
}

$rows = db()->query('SELECT * FROM companies ORDER BY name')->fetchAll();
json_out(array_map('company_to_doc', $rows));
