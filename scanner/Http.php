<?php
/*
 * Http.php
 * Ruft Seiten mit cURL ab. Höflich: eigener User-Agent, Timeout, Pause zwischen Anfragen.
 */

declare(strict_types=1);

final class Http
{
    private float $lastRequest = 0.0;

    public function __construct(private float $pauseSeconds = 2.0, private int $timeout = 20)
    {
    }

    /** @return array{status:int, body:string} */
    public function request(string $url, string $method = 'GET', ?string $jsonBody = null): array
    {
        // Pause, damit wir keine Seite mit vielen Anfragen hintereinander belasten
        $wait = $this->pauseSeconds - (microtime(true) - $this->lastRequest);
        if ($wait > 0) {
            usleep((int) ($wait * 1_000_000));
        }

        $ch = curl_init($url);
        $headers = ['Accept-Language: de-CH,de;q=0.9'];
        if ($jsonBody !== null) {
            $headers[] = 'Content-Type: application/json';
            $headers[] = 'Accept: application/json';
            curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonBody);
        }
        curl_setopt_array($ch, [
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_MAXREDIRS => 5,
            CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_USERAGENT => 'JobScanner/1.0 (Studienprojekt FHGR; +https://github.com/Adelina-jpg/job-scanner)',
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_ENCODING => '',
        ]);
        $body = curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        $error = curl_error($ch);
        unset($ch); // curl_close() ist seit PHP 8.5 veraltet und seit 8.0 wirkungslos
        $this->lastRequest = microtime(true);

        if ($body === false) {
            throw new RuntimeException("Abruf fehlgeschlagen: $error");
        }
        if ($status >= 400) {
            throw new RuntimeException("Seite antwortet mit HTTP $status");
        }
        return ['status' => $status, 'body' => (string) $body];
    }
}
