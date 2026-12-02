-- Job Scanner: die 39 Quellen aus der Claude-Version (Stand 1.12.2026)
-- source_type: jobagent / workday = prüft der PHP-Scanner automatisch
--              manual = in der Claude-Version im Browser geprüft, hier noch ohne Parser
INSERT INTO companies (id, name, jobs_url, source_type, location, scope, added_at) VALUES
  ('adesso', 'adesso Schweiz', 'https://www.jobagent.ch/company/adesso-schweiz-ag/3268715859', 'jobagent', 'Zürich, Bern, Basel und weitere Standorte', 'Nur IT-, Digital- und Kommunikationsstellen in Pendeldistanz', '2026-10-30'),
  ('arca-it', 'Arca IT', 'https://arca-it.ch/karriere/', 'manual', 'Bern', NULL, '2026-10-30'),
  ('axa', 'AXA Schweiz', 'https://www.jobagent.ch/search?company=AXA%20Versicherungen%20AG', 'jobagent', 'Winterthur und Agenturen', 'Nur IT-, Digital- und Kommunikationsstellen in Pendeldistanz', '2026-10-30'),
  ('bedag', 'Bedag', 'https://www.bedag.ch/de/jobs-und-karriere/offene-stellen/', 'manual', 'Bern', NULL, '2026-10-30'),
  ('bernerstellen', 'berner-stellen.ch', 'https://berner-stellen.ch/marketing-kommunikation-medien-jobs', 'manual', 'Kanton Bern', 'Rubrik Marketing / Kommunikation / Medien', '2026-10-30'),
  ('bernmobil', 'BERNMOBIL', NULL, 'manual', 'Bern', NULL, '2026-10-30'),
  ('bfh', 'Berner Fachhochschule (als Arbeitgeberin)', 'https://www.jobagent.ch/company/berner-fachhochschule/3268707266', 'jobagent', 'Bern', NULL, '2026-10-30'),
  ('bkw', 'BKW', 'https://www.jobagent.ch/company/bkw-energie-ag/3268716652', 'jobagent', 'Bern', NULL, '2026-10-30'),
  ('bls', 'BLS', 'https://www.jobagent.ch/company/bls-ag/3268714c79', 'jobagent', 'Bern', NULL, '2026-10-30'),
  ('digitec-galaxus', 'Digitec Galaxus', 'https://www.jobagent.ch/company/digitec-galaxus-ag/3268755131', 'jobagent', 'Zürich, Wohlen und Filialen', 'Nur IT-, Digital- und Kommunikationsstellen in Pendeldistanz', '2026-10-30'),
  ('ewb', 'Energie Wasser Bern (ewb)', 'https://www.jobagent.ch/company/energie-wasser-bern/3268707555', 'jobagent', 'Bern', NULL, '2026-10-30'),
  ('helvetia-baloise', 'Helvetia Baloise', 'https://www.jobagent.ch/company/helvetia-schweizerische-lebensversicherungsgesellschaft-ag/3268716875', 'jobagent', 'Basel, St. Gallen, Bern und Agenturen', 'Helvetia und Baloise haben fusioniert; nur IT-, Digital- und Kommunikationsstellen in Pendeldistanz', '2026-10-30'),
  ('indeed', 'Indeed', 'https://ch.indeed.com/jobs?l=Bern&radius=25&fromage=14', 'manual', 'Region Bern', 'Jobportal, in der Claude-Version auf Anfrage im Browser geprüft', '2026-10-30'),
  ('isolutions', 'isolutions', 'https://www.jobagent.ch/company/isolutions-ag/3268745675', 'jobagent', 'Bern, Zürich, Basel', 'Nur IT-, Digital- und Kommunikationsstellen in Pendeldistanz', '2026-10-30'),
  ('jobsch', 'jobs.ch', 'https://www.jobs.ch/de/stellenangebote/?employment-grade-max=80&employment-grade-min=50&location=Bern', 'manual', 'Bern und erreichbare Städte', 'Jobbörse, in der Claude-Version auf Anfrage im Browser geprüft', '2026-10-30'),
  ('kampajobs', 'kampajobs', 'https://www.kampajobs.ch/jobs', 'manual', 'NGO- und Non-Profit-Stellen in der ganzen Schweiz', 'Jobbörse; nur IT-, Digital- und Kommunikationsstellen in Pendeldistanz', '2026-10-30'),
  ('liip', 'Liip', 'https://jobs.liip.ch/jobs', 'manual', 'Bern, Zürich, Basel, St. Gallen, Fribourg, Lausanne', NULL, '2026-10-30'),
  ('migros-aare', 'Migros Aare', 'https://www.jobagent.ch/company/genossenschaft-migros-aare/32694a6e30', 'jobagent', 'Bern, Aargau und Solothurn', 'Nur IT-, Digital- und Kommunikationsstellen in Pendeldistanz', '2026-10-30'),
  ('migros-bank', 'Migros Bank', 'https://www.jobagent.ch/company/migros-bank-ag/3268716a37', 'jobagent', 'Zürich und Filialen', 'Nur IT-, Digital- und Kommunikationsstellen in Pendeldistanz', '2026-10-30'),
  ('migros-mgb', 'Migros (Migros-Genossenschafts-Bund)', 'https://www.jobagent.ch/company/migros-genossenschafts-bund/3268713843', 'jobagent', 'Hauptsitz Zürich und weitere Standorte', 'Nur IT-, Digital- und Kommunikationsstellen in Pendeldistanz', '2026-10-30'),
  ('mobiliar', 'Die Mobiliar', 'https://jobs.mobiliar.ch', 'manual', 'Bern und Agenturen in der ganzen Schweiz', 'Nur IT- und Digitalstellen in Pendeldistanz', '2026-10-30'),
  ('ms-software', 'M&S Software Engineering', 'https://join.com/companies/m-s', 'manual', 'Bern, Schlieren', 'Nur IT-, Digital- und Kommunikationsstellen in Pendeldistanz', '2026-10-30'),
  ('oeffentlich', 'Öffentliche Verwaltung (Bund, Kanton Bern, Stadt Bern, Gemeinden)', 'https://jobs.admin.ch', 'manual', 'Bern', 'Stellenportale von Bund, Kanton Bern und Stadt Bern sowie publicjobs.ch', '2026-10-30'),
  ('phbern', 'PHBern (Pädagogische Hochschule Bern)', 'https://www.phbern.ch/ueber-die-phbern/arbeiten-an-der-phbern/offene-stellen', 'manual', 'Bern', NULL, '2026-10-30'),
  ('post', 'Die Post', 'https://job.post.ch/search?locale=de_DE', 'manual', 'Bern und weitere Städte', 'Nur IT- und Digitalstellen in Pendeldistanz', '2026-10-30'),
  ('puzzle-itc', 'Puzzle ITC', 'https://www.puzzle.ch/jobs', 'manual', 'Bern, Zürich, Basel, Solothurn', NULL, '2026-10-30'),
  ('raiffeisen', 'Raiffeisen Schweiz', 'https://www.jobagent.ch/company/raiffeisen-schweiz-genossenschaft/3268714130', 'jobagent', 'St. Gallen, Zürich, Bern und weitere Standorte', 'Nur IT-, Digital- und Kommunikationsstellen in Pendeldistanz', '2026-10-30'),
  ('sbb', 'SBB', 'https://company.sbb.ch/en/jobs-careers/jobs/vacancies.html', 'manual', 'Bern und ganze Schweiz', 'Nur IT- und Digitalstellen in Pendeldistanz', '2026-10-30'),
  ('siemens', 'Siemens Schweiz', 'https://www.jobagent.ch/company/siemens-schweiz-ag/3268713973', 'jobagent', 'Zürich, Zug, Bern und weitere Standorte', 'Nur IT-, Digital- und Kommunikationsstellen in Pendeldistanz', '2026-10-30'),
  ('studijobs', 'Portale für Studierende (BFH, Uni Bern)', 'https://studentjobs.bfh.ch/de/jobs/alle-jobs-anzeigen/', 'manual', 'Bern', 'BFH Studentjobs und offene Stellen der Uni Bern', '2026-10-30'),
  ('swica', 'SWICA', 'https://www.jobagent.ch/company/swica/3268714677', 'jobagent', 'Winterthur und Regionalstellen', 'Nur IT-, Digital- und Kommunikationsstellen in Pendeldistanz', '2026-10-30'),
  ('swisscom', 'Swisscom', 'https://swisscom.wd103.myworkdayjobs.com/de-DE/SwisscomExternalCareers', 'workday', 'Bern, Zürich und weitere Städte', 'Nur IT- und Digitalstellen in Pendeldistanz', '2026-10-30'),
  ('ti-m', 'ti&m', 'https://www.jobagent.ch/company/ti-m-ag/3268754a35', 'jobagent', 'Zürich, Bern, Basel', 'Nur IT-, Digital- und Kommunikationsstellen in Pendeldistanz', '2026-10-30'),
  ('univativ', 'univativ', 'https://www.univativ.ch/jobboerse?where=Bern&radius=50&sort=Datum&page=1', 'manual', 'Stellen im Umkreis von 50 km um Bern', 'Jobs für Studierende und Absolvent:innen; nur IT- und Digitalstellen', '2026-10-30'),
  ('visana', 'Visana', 'https://www.jobagent.ch/company/visana-services-ag/3268714948', 'jobagent', 'Bern', NULL, '2026-10-30'),
  ('webrepublic', 'Webrepublic', 'https://webrepublic.com/en/jobs', 'manual', 'Zürich (und Kapstadt)', 'Nur Stellen in Pendeldistanz', '2026-10-30'),
  ('wilde-it', 'Wilde IT', 'https://www.wilde-it.com/ueber-uns/', 'manual', 'Ludwigsburg bei Stuttgart (Deutschland)', 'Deutsche Firma; keine Jobseite', '2026-10-30'),
  ('wistar', 'Wistar Informatik', 'https://join.com/companies/wistar', 'manual', 'Bern', NULL, '2026-10-30'),
  ('zkb', 'Zürcher Kantonalbank', 'https://www.jobagent.ch/company/zu%CC%88rcher-kantonalbank/3268716f4e', 'jobagent', 'Zürich', 'Nur IT-, Digital- und Kommunikationsstellen in Pendeldistanz', '2026-10-30')
ON DUPLICATE KEY UPDATE name = VALUES(name), jobs_url = VALUES(jobs_url), source_type = VALUES(source_type),
  location = VALUES(location), scope = VALUES(scope);

-- Quellen mit eigenem Linkmuster (geprüft am 01.12.2026: Links stehen direkt im HTML)
UPDATE companies SET source_type = 'links', link_pattern = '~/offene-stellen/(job_\\d+\\.php)$~', jobs_url = 'https://www.bedag.ch/de/jobs-und-karriere/offene-stellen/' WHERE id = 'bedag';
UPDATE companies SET source_type = 'links', link_pattern = '~/job/[^/?#]+/([0-9a-z]+)/?$~i', jobs_url = 'https://berner-stellen.ch/marketing-kommunikation-medien-jobs
https://berner-stellen.ch/marketing-kommunikation-medien-jobs?page=2
https://berner-stellen.ch/marketing-kommunikation-medien-jobs?page=3' WHERE id = 'bernerstellen';
UPDATE companies SET source_type = 'links', link_pattern = '~/stellenangebote/detail/([0-9a-f-]{36})/?$~', jobs_url = 'https://www.jobs.ch/de/stellenangebote/?employment-grade-max=80&employment-grade-min=50&location=Bern
https://www.jobs.ch/de/stellenangebote/?employment-grade-max=80&employment-grade-min=50&location=Bern&page=2
https://www.jobs.ch/de/stellenangebote/?employment-grade-max=80&employment-grade-min=50&location=Bern&page=3' WHERE id = 'jobsch';
UPDATE companies SET source_type = 'links', link_pattern = '~^/job/([a-z0-9-]+)$~', jobs_url = 'https://www.kampajobs.ch/jobs
https://www.kampajobs.ch/jobs?page=1
https://www.kampajobs.ch/jobs?page=2' WHERE id = 'kampajobs';
UPDATE companies SET source_type = 'links', link_pattern = '~^/jobs/(\\d+-[a-z0-9-]+)$~', jobs_url = 'https://jobs.liip.ch/jobs' WHERE id = 'liip';
UPDATE companies SET source_type = 'links', link_pattern = '~/companies/[^/]+/(\\d+)-~', jobs_url = 'https://join.com/companies/wistar' WHERE id = 'wistar';
UPDATE companies SET source_type = 'links', link_pattern = '~/companies/[^/]+/(\\d+)-~', jobs_url = 'https://join.com/companies/m-s' WHERE id = 'ms-software';

-- Jobbörsen zeigen nur die neusten Treffer. Fehlt eine Stelle dort, ist sie nicht unbedingt besetzt.
UPDATE companies SET is_portal = 1 WHERE id IN ('bernerstellen', 'indeed', 'jobsch', 'kampajobs', 'oeffentlich', 'studijobs', 'univativ');
