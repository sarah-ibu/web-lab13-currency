<?php
declare(strict_types=1);

namespace App;

/** Pure functions: no network calls or database access. */
class Currency
{
    public const SUPPORTED = ['EUR', 'BAM', 'USD', 'GBP', 'CHF', 'JPY', 'CAD'];

    public static function isSupported(string $code): bool
    {
        return in_array($code, self::SUPPORTED, true);
    }

    /** Turn a Frankfurter v2 response into the information shown by our page. */
    public static function summarize(array $raw, string $base, string $quote, float $amount): array
    {
        if ($amount < 0 || $amount > 1000000 || !is_finite($amount)) {
            throw new \InvalidArgumentException('Enter an amount between 0 and 1,000,000.');
        }

        $rate = $raw['rate'] ?? null;
        $date = $raw['date'] ?? null;

        if (($raw['base'] ?? null) !== $base || ($raw['quote'] ?? null) !== $quote
            || (!is_float($rate) && !is_int($rate)) || !is_finite((float) $rate) || $rate <= 0
            || !is_string($date) || !preg_match('/^\d{4}-\d{2}-\d{2}$/D', $date)) {
            throw new \UnexpectedValueException('The API response does not contain a valid exchange rate.');
        }

        return [
            'base' => $base,
            'quote' => $quote,
            'amount' => $amount,
            'rate' => (float) $rate,
            'converted' => round($amount * $rate, 2),
            'date' => $date,
        ];
    }
}
