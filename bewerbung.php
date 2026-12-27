<?php
/*
 * bewerbung.php?id=<jobId>
 * Zeigt den Bewerbungsentwurf zu einer Stelle (Demo-Vorlage).
 */

declare(strict_types=1);
require __DIR__ . '/api/lib/bootstrap.php';

$stmt = db()->prepare('SELECT j.title, j.location, j.url, c.name AS company FROM jobs j JOIN companies c ON c.id = j.company_id WHERE j.id = ?');
$stmt->execute([(string) ($_GET['id'] ?? '')]);
$job = $stmt->fetch();
if (!$job) {
    http_response_code(404);
    exit('Stelle nicht gefunden.');
}

$h = fn (?string $s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
// Titel ohne Pensum, wie auf der Karte
$title = trim(preg_replace('/\s*[(\-–,]?\s*\d{1,3}\s*%?\s*(?:[–-]|bis)?\s*\d{0,3}\s*%\s*\)?/u', ' ', $job['title']));
$title = trim(preg_replace(['/\s+,/u', '/\s{2,}/u'], [',', ' '], $title));   // kein loses Komma nach dem Entfernen
$today = date('d.m.Y');
?>
<!doctype html>
<html lang="de-CH">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Bewerbung: <?= $h($title) ?></title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;500;600&display=swap">
  <style>
    body { margin: 0; background: #2D3B32; font: 16px/1.6 "Lexend", system-ui, sans-serif; color: #24302A; }
    .wrap { max-width: 42rem; margin: 2rem auto; padding: 0 16px; display: grid; gap: 1rem; }
    .demo { background: #F6D5C3; color: #4A2A18; border-radius: 10px; padding: .7rem 1rem; font-size: .875rem; }
    .letter { background: #fff; border-radius: 12px; padding: 2rem; box-shadow: 0 6px 18px rgba(8,14,10,.35); }
    .letter p { margin: 0 0 1rem; }
    .meta { color: #4E5F54; font-size: .875rem; }
    a { color: #E8EEE9; }
    .actions { display: flex; gap: 1rem; flex-wrap: wrap; }
    button { font: 600 1rem "Lexend", sans-serif; min-height: 44px; padding: 0 1rem; border-radius: 10px; border: 1.5px solid #A998DD; background: #D9D0F2; color: #3B2F66; cursor: pointer; }
    @media print { body { background: #fff; } .demo, .actions { display: none; } .letter { box-shadow: none; } }
  </style>
</head>
<body>
  <div class="wrap">
    <p class="demo">Demo: Dieser Brief entsteht aus einer Vorlage. Du kannst ihn als PDF speichern. Es wird nichts verschickt.</p>
    <article class="letter">
      <p class="meta">Bern, <?= $h($today) ?></p>
      <p><strong>Bewerbung: <?= $h($title) ?></strong></p>
      <p>Sehr geehrte Damen und Herren</p>
      <p>Ihre Ausschreibung «<?= $h($title) ?>» bei <?= $h($job['company']) ?> hat mich sofort angesprochen. Ich studiere berufsbegleitend Multimedia Production an der FH Graubünden und bringe Erfahrung aus Webpublishing, Qualitätssicherung und Kommunikation mit.</p>
      <p>Bei der Post habe ich Webinhalte gepflegt und Fehler gefunden, bevor sie live gingen. Später habe ich die Kommunikation eines Vereins geleitet und dabei Inhalte für Web und Social Media geplant und umgesetzt. Mir liegen genaues Arbeiten und klare Abläufe.</p>
      <p>Gerne zeige ich Ihnen in einem Gespräch, was ich in Ihr Team einbringen kann.</p>
      <p>Freundliche Grüsse<br>Adelina</p>
    </article>
    <div class="actions">
      <button type="button" onclick="window.print()">Als PDF speichern</button>
      <?php if ($job['url']): ?><a href="<?= $h($job['url']) ?>" target="_blank" rel="noopener">Stelleninserat öffnen ↗</a><?php endif; ?>
      <a href="./">Zurück zum Job Scanner</a>
    </div>
  </div>
</body>
</html>
