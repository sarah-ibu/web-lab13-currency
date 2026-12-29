<?php
declare(strict_types=1);

namespace App;

/** The only class that talks to the public API. No API key is needed. */
class FrankfurterClient
{
    private const URL = 'https://api.frankfurter.dev/v2/rate/';

    public function latest(string $base, string $quote): array
    {
        $url = self::URL . rawurlencode($base) . '/' . rawurlencode($quote);

        $curl = curl_init($url);
        curl_setopt_array($curl, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT => 12,
            CURLOPT_HTTPHEADER => ['Accept: application/json'],
        ]);

        $body = curl_exec($curl);
        $status = curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
        curl_close($curl);

        if ($body === false || $status !== 200) {
            throw new \RuntimeException('The exchange rate API could not be reached. Try again later.');
        }

        $data = json_decode($body, true);
        if (!is_array($data)) {
            throw new \RuntimeException('The exchange rate API returned invalid JSON.');
        }
        return $data;
    }
}
