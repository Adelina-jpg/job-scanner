<?php
/*
 * Parsers.php
 * Macht aus einer abgerufenen Seite eine Liste von Stellen.
 * Jede Stelle: ['externalId', 'title', 'url', 'location', 'workload']
 */

declare(strict_types=1);

final class Parsers
{
    // jobagent.ch: alle Stellen einer Firma auf einer Seite, Links wie /job/<titel>/<id>
    public const JOBAGENT_PATTERN = '~/job/[^/?#]+/([0-9a-z]+)/?$~i';

    /**
     * Allgemeiner Parser: Sucht alle Links, deren URL zum Muster passt.
     * Die erste Klammer im Muster ist die ID der Stelle.
     * Ort und Pensum suche ich im Text rund um den Link.
     */
    public static function linkList(string $html, string $baseUrl, string $pattern): array
    {
        $doc = new DOMDocument();
        libxml_use_internal_errors(true);              // kaputtes HTML ist normal, keine Warnungen
        $doc->loadHTML('<?xml encoding="utf-8"?>' . $html);
        libxml_clear_errors();

        $jobs = [];
        foreach ($doc->getElementsByTagName('a') as $a) {
            $href = self::absoluteUrl(trim($a->getAttribute('href')), $baseUrl);
            if (!preg_match($pattern, parse_url($href, PHP_URL_PATH) ?? '', $m)) {
                continue;
            }
            $id = $m[1] ?? md5($href);   // Schreibweise behalten, damit IDs zur Claude-Version passen
            $title = self::linkTitle($a);
            if (isset($jobs[$id]) && $jobs[$id]['title'] !== '') {
                continue;                                 // gleiche Stelle mehrfach verlinkt
            }

            $box = self::contextNode($a, $title);
            $context = $box ? trim(str_replace($title, ' ', self::clean($box->textContent))) : '';
            $jobs[$id] = [
                'externalId' => $id,
                'title' => $title,
                'url' => $href,
                'location' => $box ? self::findLocationIn($box) : '',
                'workload' => self::findWorkload($title . ' ' . $context),
            ];
        }
        // Links ohne Text (z. B. Bild-Links) ergeben keine brauchbare Stelle
        return array_values(array_filter($jobs, fn ($j) => mb_strlen($j['title']) >= 3));
    }

    /**
     * Workday-Karriereseiten (z. B. Swisscom) haben eine JSON-Schnittstelle.
     * $json ist die Antwort von .../wday/cxs/<tenant>/<site>/jobs
     */
    public static function workday(string $json, string $siteUrl): array
    {
        $data = json_decode($json, true);
        if (!is_array($data) || !isset($data['jobPostings'])) {
            throw new RuntimeException('Unerwartete Antwort der Workday-Schnittstelle');
        }
        $jobs = [];
        foreach ($data['jobPostings'] as $p) {
            $path = (string) ($p['externalPath'] ?? '');
            // Gross-/Kleinschreibung behalten: Die IDs aus der Claude-Version lauten z. B. «R-0006550»
            $id = (string) ($p['bulletFields'][0] ?? basename($path));
            $title = self::clean((string) ($p['title'] ?? ''));
            if ($title === '' || $id === '') {
                continue;
            }
            $jobs[] = [
                'externalId' => preg_replace('/[^0-9A-Za-z_-]/', '', $id),
                'title' => $title,
                'url' => rtrim($siteUrl, '/') . $path,
                'location' => self::clean((string) ($p['locationsText'] ?? '')),
                'workload' => self::findWorkload($title),
            ];
        }
        return $jobs;
    }

    /** Workday: aus der Karriereseiten-URL die Adresse der JSON-Schnittstelle bauen */
    public static function workdayApiUrl(string $siteUrl): string
    {
        // https://swisscom.wd103.myworkdayjobs.com/de-DE/SwisscomExternalCareers
        // → https://swisscom.wd103.myworkdayjobs.com/wday/cxs/swisscom/SwisscomExternalCareers/jobs
        $p = parse_url($siteUrl);
        $tenant = explode('.', $p['host'])[0];
        $parts = array_values(array_filter(explode('/', $p['path'] ?? '')));
        $site = end($parts);
        return "{$p['scheme']}://{$p['host']}/wday/cxs/$tenant/$site/jobs";
    }

    /* ---------- Hilfsfunktionen ---------- */

    public static function clean(string $s): string
    {
        return trim(preg_replace('/\s+/u', ' ', html_entity_decode($s, ENT_QUOTES | ENT_HTML5, 'UTF-8')));
    }

    public static function absoluteUrl(string $href, string $base): string
    {
        if (preg_match('#^https?://#i', $href)) {
            return $href;
        }
        $b = parse_url($base);
        $origin = $b['scheme'] . '://' . $b['host'];
        if (str_starts_with($href, '//')) {
            return $b['scheme'] . ':' . $href;
        }
        if (str_starts_with($href, '/')) {
            return $origin . $href;
        }
        $dir = rtrim(dirname($b['path'] ?? '/'), '/');
        return $origin . $dir . '/' . $href;
    }

    /**
     * Titel der Stelle. Manchmal ist die ganze Karte ein Link (z. B. join.com): Dann stehen Ort und
     * Anstellungsart mit im Linktext. Enthält der Link eine Überschrift, zählt nur sie.
     */
    private static function linkTitle(DOMElement $a): string
    {
        $headings = (new DOMXPath($a->ownerDocument))->query('.//h1|.//h2|.//h3|.//h4|.//h5|.//h6', $a);
        foreach ($headings as $h) {
            $title = self::clean($h->textContent);
            if (mb_strlen($title) >= 3) {
                return $title;
            }
        }
        return self::clean($a->textContent);
    }

    /** Nächstes Elternelement, das mehr als nur den Titel enthält (die «Karte» der Stelle) */
    private static function contextNode(DOMNode $a, string $title): ?DOMElement
    {
        $node = $a->parentNode;
        for ($i = 0; $i < 4 && $node instanceof DOMElement; $i++) {
            if (mb_strlen(self::clean($node->textContent)) > mb_strlen($title) + 3) {
                return $node;
            }
            $node = $node->parentNode;
        }
        return null;
    }

    /** Ort einzeln pro Textstück suchen, damit Nachbartexte (z. B. Firmenname) nicht anhängen */
    private static function findLocationIn(DOMElement $box): string
    {
        $xpath = new DOMXPath($box->ownerDocument);
        foreach ($xpath->query('.//text()[not(ancestor::a)]', $box) as $text) {
            $loc = self::findLocation(self::clean($text->textContent));
            if ($loc !== '') {
                return $loc;
            }
        }
        return '';
    }

    public static function findWorkload(string $text): string
    {
        if (preg_match('/\d{1,3}\s*%?\s*(?:[-–]|bis)\s*\d{1,3}\s*%|\d{1,3}\s*%/u', $text, $m)) {
            return preg_replace('/\s+/', '', str_replace(['-', 'bis'], '–', $m[0]));
        }
        return '';
    }

    public static function findLocation(string $text): string
    {
        // Schweizer PLZ + Ort, z. B. "3013 Bern"
        if (preg_match('/\b(\d{4})\s+([A-ZÄÖÜÉÈ][\p{L}\.\- ]{1,40}?)(?=\s{2,}|\s*[,|•·]|\s+\d|$)/u', $text, $m)) {
            return trim($m[1] . ' ' . $m[2]);
        }
        return '';
    }
}
