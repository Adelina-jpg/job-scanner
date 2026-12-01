<?php
/*
 * GET api/session.php
 * Sagt dem Frontend, ob die Besitzerin angemeldet ist (für den Demo-Hinweis).
 */

declare(strict_types=1);
require __DIR__ . '/lib/bootstrap.php';

$admin = is_admin();
session_write_close();
json_out(['admin' => $admin]);
