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
check('workday: ID aus bulletFields', $wd[0]['externalId'] === 'R-123');
check('workday: API-URL', Parsers::workdayApiUrl('https://swisscom.wd103.myworkdayjobs.com/de-DE/SwisscomExternalCareers') === 'https://swisscom.wd103.myworkdayjobs.com/wday/cxs/swisscom/SwisscomExternalCareers/jobs');

foreach (require __DIR__ . '/fixtures/links.php' as $name => [$url, $pattern, $page, $ids]) {
    $found = array_column(Parsers::linkList($page, $url, $pattern), 'externalId');
    check("Linkmuster $name: richtige Stellen-IDs", $found === $ids);
}

$card = '<a href="/companies/wistar/16980684-software-tester"><div><h3>Studentenjob als Software-Tester (m/w/d) 40-60 %</h3><div>Bern, Schweiz (hybrid)</div><div>Angestellte/r</div></div></a>';
$cardJobs = Parsers::linkList($card, 'https://join.com/companies/wistar', '~/companies/[^/]+/(\d+)-~');
check('Verlinkte Karte: nur die Überschrift wird Titel', $cardJobs[0]['title'] === 'Studentenjob als Software-Tester (m/w/d) 40-60 %' && $cardJobs[0]['workload'] === '40–60%');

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
check('Relevanz: Kommunikation ja, Elektriker nein', Matcher::isRelevant('Mitarbeiter/in Kommunikation') && !Matcher::isRelevant('Elektroinstallateur (w/m/d) 80-100%'));
check('Relevanz: IT-Stellen werden wie im Original mitgespeichert', Matcher::isRelevant('DevOps Engineer (all genders)'));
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
    check('Scanner: erster Lauf speichert 2 Stellen (CAD-Zeichner ausserhalb des Bereichs)', $n === 2);
    check('Scanner: erster Lauf markiert nichts als neu', $newCount === 0);

    $pdo->exec("UPDATE jobs SET applied = 1 WHERE id = 'test-co--3257557999'");
    // Zweiter Lauf: Senior-Stelle verschwindet, eine neue kommt dazu
    $page = str_replace(['https://www.jobagent.ch/job/senior-test-manager-in/325755aa01', 'Senior Test Manager:in 100%'], ['/job/web-tester-in/32577aa777', 'Web-Tester:in 50%'], $html);
    $scanner->run('test', 'test-co');
    $row = fn ($id) => $pdo->query("SELECT * FROM jobs WHERE id = " . $pdo->quote($id))->fetch();
    check('Scanner: verschwundene Stelle ist geschlossen', $row('test-co--325755aa01')['status'] === 'closed');
    check('Scanner: neue Stelle ist als neu markiert', (int) $row('test-co--32577aa777')['is_new'] === 1);
    check('Scanner: «beworben» bleibt unangetastet', (int) $row('test-co--3257557999')['applied'] === 1);

    check('Scanner: CAD-Zeichner wurde nie gespeichert', $row('test-co--3257557345') === false);

    // Workday blättert: 45 Stellen in drei Abfragen
    $pdo->exec("INSERT INTO companies (id, name, jobs_url, source_type) VALUES ('test-wd', 'Test Workday', 'https://x.wd1.myworkdayjobs.com/de-DE/Site', 'workday')");
    $calls = 0;
    $wdScanner = new Scanner($pdo, function ($url, $json) use (&$calls) {
        $calls++;
        $off = json_decode($json, true)['offset'];
        $posts = [];
        for ($i = $off; $i < min($off + 20, 45); $i++) {
            $posts[] = ['title' => "Web Tester $i", 'externalPath' => "/job/Bern/T_R-$i", 'locationsText' => 'Bern', 'bulletFields' => ["R-$i"]];
        }
        return json_encode(['total' => 45, 'jobPostings' => $posts]);
    });
    $wdScanner->run('test', 'test-wd');
    $wd = (int) $pdo->query("SELECT COUNT(*) FROM jobs WHERE company_id='test-wd'")->fetchColumn();
    check('Workday: alle 45 Stellen über 3 Abfragen', $wd === 45 && $calls === 3);
    $pdo->exec("DELETE FROM jobs WHERE company_id = 'test-wd'; DELETE FROM companies WHERE id = 'test-wd'");

    // Jobbörse: fehlende Stelle bleibt offen, solange sie in den letzten 30 Tagen gesehen wurde
    $pdo->exec("UPDATE companies SET is_portal = 1 WHERE id = 'test-co'");
    $page = str_replace('/job/content-manager-in-web-60-80/3257557999', '/job/anderes/3257000000', $page);
    $scanner->run('test', 'test-co');
    check('Jobbörse: kürzlich gesehene Stelle bleibt offen', $row('test-co--3257557999')['status'] === 'open');
    $page = str_replace('/job/web-tester-in/32577aa777', '/job/weg/3257000001', $page);
    $pdo->exec("UPDATE jobs SET last_seen = '" . date('Y-m-d', strtotime('-40 days')) . "' WHERE id = 'test-co--32577aa777'");
    $scanner->run('test', 'test-co');
    check('Jobbörse: 40 Tage nicht gesehen, also geschlossen', $row('test-co--32577aa777')['status'] === 'closed');
    $pdo->exec("UPDATE companies SET is_portal = 0 WHERE id = 'test-co'");
    $pdo->exec("UPDATE jobs SET status = 'open' WHERE id = 'test-co--3257557999'");

    $page = '<html><body>Wartungsarbeiten</body></html>';
    $r = $scanner->run('test', 'test-co');
    check('Scanner: leere Seite schliesst nicht alle Stellen', $r['failed'] === ['test-co'] && $row('test-co--3257557999')['status'] === 'open');
    $pdo->exec("UPDATE jobs SET last_seen = '" . date('Y-m-d', strtotime('-15 days')) . "' WHERE id = 'test-co--3257557999'");
    $blocked = new Scanner($pdo, function () { throw new RuntimeException('HTTP 403'); });
    $blocked->run('test', 'test-co');
    check('Scanner: gesperrte Quelle schliesst auch nach 15 Tagen nichts', $row('test-co--3257557999')['status'] === 'open');
    $scanner->run('test', 'test-co');
    check('Scanner: leere Seite, 15 Tage nicht gefunden, also geschlossen', $row('test-co--3257557999')['status'] === 'closed');
    $pdo->exec("DELETE FROM jobs WHERE company_id = 'test-co'; DELETE FROM companies WHERE id = 'test-co'; DELETE FROM scan_runs WHERE trigger_by='test'");
}

echo PHP_EOL . "$passed bestanden, $failed fehlgeschlagen" . PHP_EOL;
exit($failed ? 1 : 0);
