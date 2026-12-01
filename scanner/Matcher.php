<?php
/*
 * Matcher.php
 * Schätzt, wie gut eine Stelle passt (0 bis 100), und entscheidet «Lohnt sich».
 * Die Regeln stammen aus der Claude-Version des Job Scanners:
 *  - Pensum 50 bis 80 %
 *  - Arbeitsweg ab Bern-Bümpliz höchstens ca. 60 Minuten
 *  - passende Stellentypen: Web/Content, Web-QS, Testing, Kommunikation junior,
 *    Marketingkoordination, Content-Produktion, Studentenjobs
 *  - keine Senior-Stellen, kein technischer ICT-Support
 *  - «Lohnt sich» ab 60 % Passung
 * Die Begründung landet im Feld note, damit jede Bewertung nachvollziehbar bleibt.
 */

declare(strict_types=1);

final class Matcher
{
    public const APPLY_THRESHOLD = 60;
    public const MIN_WORKLOAD = 50;
    public const MAX_WORKLOAD = 80;
    public const MAX_COMMUTE = 60;

    // Wörter, die zu den gesuchten Stellentypen passen (Regex, ohne Gross/Klein)
    private const GOOD = [
        'Testing/QA' => '/\b(test|tester|testing|qa|quality assurance|qualitätssicherung)/iu',
        'Barrierefreiheit' => '/(accessibility|barrierefrei)/iu',
        'Web/Content' => '/(content|web|online|redaktor|redaktion|cms)/iu',
        'Kommunikation' => '/(kommunikation|communication)/iu',
        'Marketingkoordination' => '/(marketing.?koordinat|marketing.?assist|marketing.?coordinat)/iu',
        'Produkt/Analyse' => '/(product owner|business analyst|requirements|anforderungs)/iu',
        'UX' => '/\b(ux|user experience|usability)\b/iu',
    ];
    private const JUNIOR = '/\b(junior|praktik|praktikum|trainee|student|werkstudent|studentische|einstieg)/iu';
    private const SENIOR = '/\b(senior|sr\.|lead|principal|head of|leiter|leiterin|leitung|teamleiter|architekt|architect|expert|experte)(?::?in|:?innen)?\b/iu';
    private const BAD = [
        'technischer ICT-Support' => '/(ict.?support|it.?support|supporter|helpdesk|service ?desk|techniker)/iu',
        'Handwerk/Technik' => '/(elektriker|monteur|mechaniker|zeichner|netzelektriker|installateur)/iu',
        'Entwicklung/Engineering' => '/\b(developer|entwickler|devops|engineer|ingenieur|data scientist)/iu',
        'Französisch' => '/(électric|chargé|responsable|collaborat(eur|rice)|spécialiste|gestionnaire)/iu',
    ];

    // ÖV-Minuten ab Bern Bümpliz Nord (gleiche Tabelle wie im Frontend)
    private const PENDEL = [
        'bern' => 15, 'köniz' => 15, 'liebefeld' => 15, 'wabern' => 20, 'zollikofen' => 20, 'ittigen' => 20,
        'worblaufen' => 20, 'ostermundigen' => 20, 'münchenbuchsee' => 25, 'münsingen' => 25, 'burgdorf' => 30,
        'herzogenbuchsee' => 35, 'thun' => 35, 'fribourg' => 40, 'freiburg' => 40, 'olten' => 40, 'biel' => 45,
        'bienne' => 45, 'solothurn' => 50, 'neuchâtel' => 50, 'neuenburg' => 50, 'oberbipp' => 55, 'aarau' => 55,
        'basel' => 70, 'zürich' => 70, 'luzern' => 75, 'lausanne' => 85, 'renens' => 90, 'wallisellen' => 90,
        'winterthur' => 90, 'morges' => 100, 'st. gallen' => 135, 'bellinzona' => 160,
    ];

    // Welche Stellen überhaupt gespeichert werden (wie in der Claude-Version: nur IT, Digital und Kommunikation)
    private const RELEVANT = '/(\bit\b|ict|informatik|software|digital|web|online|data|daten|cloud|devops|engineer|entwickl|developer|system|security|sap|\bux\b|test|qa\b|qualitätssicherung|product owner|produkt|business analyst|requirements|scrum|agile|content|redakt|kommunikation|communication|marketing|social media|medien|media|praktik|werkstudent|studentische)/iu';
    private const TRADES = '/(elektriker|monteur|mechaniker|installateur|zeichner|maurer|schreiner|koch|köchin|pflege|fahrer|chauffeur|aktuar|verkaufsleiter|immobilien)/iu';

    /** Gehört die Stelle zum beobachteten Bereich? Sonst speichert der Scanner sie nicht. */
    public static function isRelevant(string $title): bool
    {
        return (bool) preg_match(self::RELEVANT, $title) && !preg_match(self::TRADES, $title);
    }

    /** @return array{match:int, apply:bool, note:string} */
    public static function rate(string $title, string $location, string $workload): array
    {
        $score = 30;
        $reasons = [];

        // 1. Stellentyp
        $hits = [];
        foreach (self::GOOD as $label => $re) {
            if (preg_match($re, $title)) {
                $hits[] = $label;
            }
        }
        if ($hits) {
            $score += 35 + 5 * (count($hits) - 1);
            $reasons[] = 'passt: ' . implode(', ', $hits);
        }
        if (preg_match(self::JUNIOR, $title)) {
            $score += 10;
            $reasons[] = 'Einstieg/Junior';
        }
        $senior = (bool) preg_match(self::SENIOR, $title);
        if ($senior) {
            $score -= 40;
            $reasons[] = 'Senior-Stelle';
        }
        foreach (self::BAD as $label => $re) {
            if (preg_match($re, $title)) {
                $score -= 30;
                $reasons[] = 'eher nicht: ' . $label;
                break;
            }
        }

        // 2. Pensum
        $range = self::workloadRange($workload . ' ' . $title);
        $workloadOk = true;
        if ($range !== null) {
            $workloadOk = $range[1] >= self::MIN_WORKLOAD && $range[0] <= self::MAX_WORKLOAD;
            $score += $workloadOk ? 10 : -20;
            $reasons[] = $workloadOk ? 'Pensum passt' : 'Pensum ausserhalb 50–80 %';
        }

        // 3. Arbeitsweg
        $minutes = self::commute($location);
        if ($minutes !== null) {
            if ($minutes <= self::MAX_COMMUTE) {
                $score += 5;
                $reasons[] = "ca. $minutes Min. Arbeitsweg";
            } else {
                $score -= 20;
                $reasons[] = "Arbeitsweg zu lang (ca. $minutes Min.)";
            }
        }

        $score = max(0, min(100, $score));
        $apply = $score >= self::APPLY_THRESHOLD && $workloadOk && !$senior;
        $note = ($senior ? 'Senior-Stelle, keine Benachrichtigung. ' : '') . ucfirst(implode(' · ', $reasons) ?: 'keine Hinweise im Titel');

        return ['match' => $score, 'apply' => $apply, 'note' => $note];
    }

    /** @return array{0:int,1:int}|null kleinster und grösster Prozentwert */
    public static function workloadRange(string $text): ?array
    {
        preg_match_all('/(\d{1,3})\s*(?:[-–]|bis)?\s*(\d{1,3})?\s*%/u', $text, $m, PREG_SET_ORDER);
        $values = [];
        foreach ($m as $hit) {
            foreach ([$hit[1], $hit[2] ?? ''] as $v) {
                if ($v !== '' && (int) $v > 0 && (int) $v <= 100) {
                    $values[] = (int) $v;
                }
            }
        }
        return $values ? [min($values), max($values)] : null;
    }

    public static function commute(string $location): ?int
    {
        $loc = mb_strtolower($location);
        $best = null;
        foreach (self::PENDEL as $place => $min) {
            if (str_contains($loc, $place) && ($best === null || $min < $best)) {
                $best = $min;
            }
        }
        return $best;
    }
}
