-- Job Scanner: Datenbankschema (MySQL / MariaDB)
-- Einmal ausführen, z. B. in phpMyAdmin unter «SQL».

SET NAMES utf8mb4;

-- Eine Zeile pro beobachteter Quelle (Firma oder Jobbörse)
CREATE TABLE IF NOT EXISTS companies (
  id            VARCHAR(64)  NOT NULL PRIMARY KEY,   -- z. B. "bkw"
  name          VARCHAR(255) NOT NULL,
  jobs_url      TEXT         NULL,                   -- Seite, die der Scanner abruft
  source_type   VARCHAR(32)  NOT NULL DEFAULT 'manual', -- jobagent | links | workday | manual
  link_pattern  VARCHAR(255) NULL,                   -- nur bei source_type = links: Regex für Stellen-Links
  location      VARCHAR(255) NULL,
  scope         TEXT         NULL,
  baseline_done TINYINT(1)   NOT NULL DEFAULT 0,
  is_portal     TINYINT(1)   NOT NULL DEFAULT 0,     -- Jobbörse: zeigt nur die neusten Treffer, fehlende Stellen schliessen erst nach 30 Tagen     -- erster Lauf erledigt? Erst danach gibt es «neue» Stellen
  last_checked  DATETIME     NULL,
  last_result   TEXT         NULL,
  requested_at  DATETIME     NULL,                   -- Button «Jetzt Jobportale prüfen» gedrückt
  added_at      DATE         NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Eine Zeile pro gefundener Stelle
CREATE TABLE IF NOT EXISTS jobs (
  id            VARCHAR(128) NOT NULL PRIMARY KEY,   -- "<companyId>--<jobId>"
  company_id    VARCHAR(64)  NOT NULL,
  company_label VARCHAR(255) NULL,                   -- Arbeitgeber laut Inserat, z. B. «jobs.ch · Sensopro»
  title         VARCHAR(500) NOT NULL,
  url           TEXT         NULL,
  location      VARCHAR(255) NULL,
  workload      VARCHAR(64)  NULL,
  status        ENUM('open','closed') NOT NULL DEFAULT 'open',
  is_new        TINYINT(1)   NOT NULL DEFAULT 0,
  apply         TINYINT(1)   NOT NULL DEFAULT 0,     -- «Lohnt sich»
  `match`       TINYINT UNSIGNED NULL,               -- Passung 0 bis 100
  note          TEXT         NULL,                   -- Begründung der Bewertung
  apply_note    TEXT         NULL,                   -- warum «Lohnt sich» (aus der Claude-Version)
  frist         DATE         NULL,
  first_seen    DATE         NULL,
  last_seen     DATE         NULL,
  -- Felder, die nur die Besitzerin setzt (beworben, archiviert)
  applied       TINYINT(1)   NOT NULL DEFAULT 0,
  applied_at    DATE         NULL,
  dismissed     TINYINT(1)   NOT NULL DEFAULT 0,
  dismissed_at  DATE         NULL,
  -- «Bewerbung schreiben»
  bewerbung              VARCHAR(16) NULL,           -- angefragt | bereit | fehler
  bewerbung_url          TEXT        NULL,
  bewerbung_angefragt_am DATETIME    NULL,
  bewerbung_fehler       TEXT        NULL,
  bewerbung_text         TEXT        NULL,           -- Text des Bewerbungsentwurfs (Claude-Version)
  CONSTRAINT fk_jobs_company FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE,
  INDEX idx_jobs_company (company_id),
  INDEX idx_jobs_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Protokoll der Scanner-Läufe (für «Zuletzt geprüft» und die Dokumentation)
CREATE TABLE IF NOT EXISTS scan_runs (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  started_at  DATETIME     NOT NULL,
  finished_at DATETIME     NULL,
  trigger_by  VARCHAR(16)  NOT NULL,                 -- cron | button
  summary     TEXT         NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
