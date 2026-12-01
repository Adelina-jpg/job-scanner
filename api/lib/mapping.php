<?php
/*
 * mapping.php
 * Übersetzt zwischen Datenbankzeilen (snake_case) und den Feldnamen,
 * die das Frontend seit der Claude-Version kennt (camelCase).
 * So bleibt der Frontend-Code fast unverändert.
 */

declare(strict_types=1);

function company_to_doc(array $r): array
{
    return [
        'id' => $r['id'],
        'name' => $r['name'],
        // Mehrere Adressen möglich (eine pro Zeile); verlinkt wird die erste
        'jobsUrl' => $r['jobs_url'] === null ? null : trim(explode("\n", $r['jobs_url'])[0]),
        'location' => $r['location'],
        'scope' => $r['scope'],
        'baselineDone' => (bool) $r['baseline_done'],
        'lastChecked' => iso_or_null($r['last_checked']),
        'lastResult' => $r['last_result'],
        'requestedAt' => iso_or_null($r['requested_at']),
        'addedAt' => iso_or_null($r['added_at']),
    ];
}

function job_to_doc(array $r): array
{
    return [
        'id' => $r['id'],
        'companyId' => $r['company_id'],
        // Bei Jobportalen steht der Arbeitgeber in company_label, sonst reicht der Name der Quelle
        'company' => ($r['company_label'] ?? null) ?: ($r['company_name'] ?? null),
        'title' => $r['title'],
        'url' => $r['url'],
        'location' => $r['location'],
        'workload' => $r['workload'],
        'status' => $r['status'],
        'isNew' => (bool) $r['is_new'],
        'apply' => (bool) $r['apply'],
        'match' => $r['match'] === null ? null : (int) $r['match'],
        'note' => $r['note'],
        'applyNote' => $r['apply_note'] ?? null,
        'frist' => iso_or_null($r['frist']),
        'firstSeen' => iso_or_null($r['first_seen']),
        'lastSeen' => iso_or_null($r['last_seen']),
        'applied' => (bool) $r['applied'],
        'appliedAt' => iso_or_null($r['applied_at']),
        'dismissed' => (bool) $r['dismissed'],
        'dismissedAt' => iso_or_null($r['dismissed_at']),
        'bewerbung' => $r['bewerbung'],
        'bewerbungUrl' => $r['bewerbung_url'],
        'bewerbungAngefragtAm' => iso_or_null($r['bewerbung_angefragt_am']),
        'bewerbungFehler' => $r['bewerbung_fehler'],
        'bewerbungText' => $r['bewerbung_text'] ?? null,
    ];
}

/*
 * Felder, die das Frontend ändern darf, und ihre Spalten.
 * Alles andere (Titel, Passung usw.) setzt nur der Scanner.
 */
const JOB_WRITABLE = [
    'applied' => 'applied',
    'appliedAt' => 'applied_at',
    'dismissed' => 'dismissed',
    'dismissedAt' => 'dismissed_at',
    'bewerbung' => 'bewerbung',
    'bewerbungAngefragtAm' => 'bewerbung_angefragt_am',
    'bewerbungFehler' => 'bewerbung_fehler',
];
