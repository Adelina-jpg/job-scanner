<?php
/*
 * login.php
 * Besitzer-Modus: Nach dem Login gehen Änderungen (beworben, archiviert) in die Datenbank.
 * Ohne Login bleiben sie in der Session des Besuchers.
 */

declare(strict_types=1);
require __DIR__ . '/api/lib/bootstrap.php';
start_session();

if (isset($_GET['logout'])) {
    $_SESSION = [];
    session_destroy();
    header('Location: ./');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hash = (string) (config()['admin_hash'] ?? '');
    // Kleine Bremse gegen Durchprobieren von Passwörtern
    sleep(1);
    if ($hash !== '' && password_verify((string) ($_POST['password'] ?? ''), $hash)) {
        session_regenerate_id(true);
        $_SESSION['admin'] = true;
        $_SESSION['overrides'] = [];
        header('Location: ./');
        exit;
    }
    $error = 'Das Passwort stimmt nicht.';
}
?>
<!doctype html>
<html lang="de-CH">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Anmelden · Job Scanner</title>
  <style>
    *, *::before, *::after { box-sizing: border-box; }
    body { margin: 0; padding: 16px; min-height: 100vh; display: grid; place-items: center; background: #2D3B32; font: 16px/1.5 system-ui, sans-serif; color: #24302A; }
    form { background: #D3DFD6; padding: 1.5rem; border-radius: 12px; display: grid; gap: .75rem; width: min(22rem, 90vw); }
    input, button { font: inherit; min-height: 44px; border-radius: 8px; padding: 0 .75rem; border: 1px solid #C9D6CC; }
    button { background: #CFE3D3; font-weight: 600; cursor: pointer; }
    .error { color: #8A2A0A; margin: 0; }
  </style>
</head>
<body>
  <form method="post">
    <strong>Besitzer-Modus</strong>
    <?php if (is_admin()): ?>
      <p>Du bist angemeldet. <a href="login.php?logout=1">Abmelden</a></p>
    <?php else: ?>
      <label for="pw">Passwort</label>
      <input id="pw" type="password" name="password" autocomplete="current-password" required autofocus>
      <?php if ($error): ?><p class="error" role="alert"><?= htmlspecialchars($error) ?></p><?php endif; ?>
      <button type="submit">Anmelden</button>
    <?php endif; ?>
    <a href="./">Zurück zum Job Scanner</a>
  </form>
</body>
</html>
