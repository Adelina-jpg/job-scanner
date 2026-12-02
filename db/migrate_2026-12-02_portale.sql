-- Migration vom 02.12.2026: Jobbörsen schliessen fehlende Stellen erst nach 30 Tagen.
-- Grund: Beim ersten Lauf auf dem Server galten 46 ältere Stellen von jobs.ch und kampajobs als geschlossen,
-- nur weil sie nicht mehr auf den ersten Suchseiten standen.
ALTER TABLE companies ADD COLUMN IF NOT EXISTS is_portal TINYINT(1) NOT NULL DEFAULT 0 AFTER baseline_done;
UPDATE companies SET is_portal = 1 WHERE id IN ('bernerstellen', 'indeed', 'jobsch', 'kampajobs', 'oeffentlich', 'studijobs', 'univativ');
