<?php
declare(strict_types=1);

namespace Tests;

use App\Currency;
use PHPUnit\Framework\TestCase;

class CurrencyTest extends TestCase
{
    public function test_summarize_converts_a_normal_api_answer(): void
    {
        $raw = ['date' => '2026-12-18', 'base' => 'EUR', 'quote' => 'USD', 'rate' => 1.125];

        $this->assertSame([
            'base' => 'EUR',
            'quote' => 'USD',
            'amount' => 80.0,
            'rate' => 1.125,
            'converted' => 91.0,
            'date' => '2026-12-18',
        ], Currency::summarize($raw, 'EUR', 'USD', 80.0));
    }

    public function test_summarize_rounds_to_two_decimal_places(): void
    {
        $raw = ['date' => '2026-12-18', 'base' => 'EUR', 'quote' => 'CHF', 'rate' => 0.9374];

        $result = Currency::summarize($raw, 'EUR', 'CHF', 10.0);

        $this->assertSame(9.37, $result['converted']);
    }

    public function test_summarize_handles_zero_amount(): void
    {
        $raw = ['date' => '2026-12-18', 'base' => 'EUR', 'quote' => 'BAM', 'rate' => 1.95583];

        $this->assertSame(0.0, Currency::summarize($raw, 'EUR', 'BAM', 0.0)['converted']);
    }

    public function test_summarize_rejects_a_missing_rate(): void
    {
        $this->expectException(\UnexpectedValueException::class);
        Currency::summarize(['base' => 'EUR', 'quote' => 'USD', 'date' => '2026-12-18'], 'EUR', 'USD', 10.0);
    }

    public function test_summarize_rejects_mismatched_currency(): void
    {
        $this->expectException(\UnexpectedValueException::class);
        Currency::summarize(['base' => 'EUR', 'quote' => 'GBP', 'date' => '2026-12-18', 'rate' => 0.85], 'EUR', 'USD', 10.0);
    }

    public function test_summarize_rejects_negative_amount(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        Currency::summarize(['base' => 'EUR', 'quote' => 'USD', 'date' => '2026-12-18', 'rate' => 1.1], 'EUR', 'USD', -10.0);
    }

    public function test_is_supported_accepts_known_and_rejects_unknown_codes(): void
    {
        $this->assertTrue(Currency::isSupported('BAM'));
        $this->assertFalse(Currency::isSupported('XYZ'));
    }
}
