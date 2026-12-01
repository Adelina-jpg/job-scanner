<?php
/*
 * Automatische Tests. Start: php tests/run.php
 * Ohne Framework: jede Prüfung ist ein check(Beschreibung, Bedingung).
 * Der Datenbank-Test läuft nur, wenn api/config.php auf eine Testdatenbank zeigt (TEST_DB=1).
 */
declare(strict_types=1);
require __DIR__ . '/../scanner/Parsers.php';
require __DIR__ . '/../scanner/Matcher.php';

$failed = 0; $passed = 0;
function check(string $name, bool $ok): void {
    global $failed, $passed;
    $ok ? $passed++ : $failed++;
    echo ($ok ? "ok   " : "FAIL ") . $name . PHP_EOL;
}

/* ---------- Parser ---------- */
$html = file_get_contents(__DIR__ . '/fixtures/jobagent.html');
$jobs = Parsers::linkList($html, 'https://www.jobagent.ch/company/bkw-energie-ag/3268716652', Parsers::JOBAGENT_PATTERN);
check('jobagent: 3 Stellen erkannt (Firmenlink und Bildlink ignoriert)', count($jobs) === 3);
check('jobagent: relative Links werden absolut', $jobs[0]['url'] === 'https://www.jobagent.ch/job/content-manager-in-web-60-80/3257557999');
check('jobagent: ID aus der URL', $jobs[0]['externalId'] === '3257557999');
check('jobagent: Ort mit PLZ', $jobs[0]['location'] === '3013 Bern');
check('jobagent: Pensum aus dem Titel', $jobs[0]['workload'] === '60–80%');

$wd = Parsers::workday(file_get_contents(__DIR__ . '/fixtures/workday.json'), 'https://swisscom.wd103.myworkdayjobs.com/de-DE/SwisscomExternalCareers');
check('workday: 2 Stellen', count($wd) === 2);
check('workday: ID aus bulletFields', $wd[0]['externalId'] === 'r-123');
check('workday: API-URL', Parsers::workdayApiUrl('https://swisscom.wd103.myworkdayjobs.com/de-DE/SwisscomExternalCareers') === 'https://swisscom.wd103.myworkdayjobs.com/wday/cxs/swisscom/SwisscomExternalCareers/jobs');

/* ---------- Matcher ---------- */
$a = Matcher::rate('Content Manager:in Web 60–80%', '3013 Bern', '60–80%');
check('Matcher: Content-Stelle in Bern lohnt sich', $a['apply'] && $a['match'] >= 60);
$b = Matcher::rate('Senior Test Manager:in 100%', '8001 Zürich', '100%');
check('Matcher: Senior-Stelle lohnt sich nie', !$b['apply'] && str_starts_with($b['note'], 'Senior-Stelle'));
$c = Matcher::rate('CAD Zeichner:in', '3006 Bern', '');
check('Matcher: Handwerk/Technik passt nicht', !$c['apply'] && $c['match'] < 40);
$d = Matcher::rate('Teamleiterin Kommunikation', 'Bern', '');
check('Matcher: Teamleiterin gilt als Senior', !$d['apply']);
$e = Matcher::rate('Junior Tester:in 40%', 'Bern', '40%');
check('Matcher: Pensum unter 50 % lohnt sich nicht', !$e['apply']);
check('Matcher: Pensum-Spanne', Matcher::workloadRange('80 bis 100 %') === [80, 100]);
check('Matcher: Arbeitsweg Olten 40 Min.', Matcher::commute('4600 Olten') === 40);
check('Matcher: Punkte bleiben zwischen 0 und 100', Matcher::rate('Senior Lead Elektriker 100%', 'St. Gallen', '100%')['match'] === 0);

/* ---------- Scanner mit Datenbank ---------- */
if (getenv('TEST_DB')) {
    require __DIR__ . '/../api/lib/bootstrap.php';
    require __DIR__ . '/../scanner/Scanner.php';
    $pdo = db();
    $pdo->exec("DELETE FROM jobs WHERE company_id = 'test-co'; DELETE FROM companies WHERE id = 'test-co'");
    $pdo->exec("INSERT INTO companies (id, name, jobs_url, source_type) VALUES ('test-co', 'Testfirma', 'https://www.jobagent.ch/company/test/1', 'jobagent')");
    $page = $html;
    $scanner = new Scanner($pdo, function () use (&$page) { return $page; });

    $scanner->run('test', 'test-co');
    $n = (int) $pdo->query("SELECT COUNT(*) FROM jobs WHERE company_id='test-co'")->fetchColumn();
    $newCount = (int) $pdo->query("SELECT COUNT(*) FROM jobs WHERE company_id='test-co' AND is_new=1")->fetchColumn();
    check('Scanner: erster Lauf speichert 3 Stellen', $n === 3);
    check('Scanner: erster Lauf markiert nichts als neu', $newCount === 0);

    $pdo->exec("UPDATE jobs SET applied = 1 WHERE id = 'test-co--3257557999'");
    // Zweiter Lauf: eine Stelle weg, eine neu
    $page = str_replace(['/job/cad-zeichner-in/3257557345', 'CAD Zeichner:in'], ['/job/web-tester-in/32577aa777', 'Web-Tester:in 50%'], $html);
    $scanner->run('test', 'test-co');
    $row = fn ($id) => $pdo->query("SELECT * FROM jobs WHERE id = " . $pdo->quote($id))->fetch();
    check('Scanner: verschwundene Stelle ist geschlossen', $row('test-co--3257557345')['status'] === 'closed');
    check('Scanner: neue Stelle ist als neu markiert', (int) $row('test-co--32577aa777')['is_new'] === 1);
    check('Scanner: «beworben» bleibt unangetastet', (int) $row('test-co--3257557999')['applied'] === 1);

    $page = '<html><body>Wartungsarbeiten</body></html>';
    $r = $scanner->run('test', 'test-co');
    check('Scanner: leere Seite schliesst nicht alle Stellen', $r['failed'] === ['test-co'] && $row('test-co--3257557999')['status'] === 'open');
    $pdo->exec("DELETE FROM jobs WHERE company_id = 'test-co'; DELETE FROM companies WHERE id = 'test-co'; DELETE FROM scan_runs WHERE trigger_by='test'");
}

echo PHP_EOL . "$passed bestanden, $failed fehlgeschlagen" . PHP_EOL;
exit($failed ? 1 : 0);
