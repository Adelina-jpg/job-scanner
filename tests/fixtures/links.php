<?php
// Nachgebaute Ausschnitte der echten Seiten (Linkformat geprüft am 01.12.2026)
return [
  'bedag' => ['https://www.bedag.ch/de/jobs-und-karriere/offene-stellen/', '~/offene-stellen/(job_\d+\.php)$~',
    '<ul><li><a href="/de/aktuelles/offene-stellen/job_1064.php">Berufsbildner Plattformentwickler (a)</a><span>Bern</span></li>
         <li><a href="/de/aktuelles/offene-stellen/job_1062.php">Senior Sourcing Manager (a)</a></li></ul>', ['job_1064.php', 'job_1062.php']],
  'kampajobs' => ['https://www.kampajobs.ch/jobs', '~^/job/([a-z0-9-]+)$~',
    '<div class="job"><a href="/job/praktikum-beim-radio-stadtfilter">Praktikum beim Radio Stadtfilter</a><p>Winterthur · 50 %</p></div>
     <div class="job"><a href="/job/global-engagement-director">Global Engagement Director</a></div>
     <a href="/jobs?page=1">2</a>', ['praktikum-beim-radio-stadtfilter', 'global-engagement-director']],
  'wistar' => ['https://join.com/companies/wistar', '~/companies/[^/]+/(\d+)-~',
    '<a href="https://join.com/companies/wistar/16838672-studentenjob-als-software-tester-m-w-d-40-60">Studentenjob als Software-Tester (m/w/d)</a>', ['16838672']],
  'jobsch' => ['https://www.jobs.ch/de/stellenangebote/', '~/stellenangebote/detail/([0-9a-f-]{36})/?$~',
    '<a href="/de/stellenangebote/detail/b3609797-6bd2-42cf-a931-498b3fc9f56e/">ICT Operations Engineer 3rd Level 80-100% (a)</a>
     <a href="/de/stellenangebote/?page=2&term=">Weiter</a>', ['b3609797-6bd2-42cf-a931-498b3fc9f56e']],
  'bernerstellen' => ['https://berner-stellen.ch/marketing-kommunikation-medien-jobs', '~/job/[^/?#]+/([0-9a-z]+)/?$~i',
    '<article><a href="https://berner-stellen.ch/job/verantwortliche-r-public-affairs-festanstellung-arbeitspensum-50-60/3257566533">Verantwortliche/r Public Affairs (Festanstellung Arbeitspensum 50-60%)</a><span>CH-3052 Zollikofen</span></article>',
    ['3257566533']],
];
