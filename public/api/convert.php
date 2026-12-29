<?php
declare(strict_types=1);

require __DIR__ . '/../../vendor/autoload.php';

use App\Currency;
use App\FrankfurterClient;

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

$base = $_GET['base'] ?? 'EUR';
$quote = $_GET['quote'] ?? 'BAM';
$amount = $_GET['amount'] ?? '100';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    header('Allow: GET');
    echo json_encode(['error' => 'Use GET to request a conversion.']);
    exit;
}

if (!is_string($base) || !is_string($quote)
    || !Currency::isSupported($base) || !Currency::isSupported($quote)
    || $base === $quote) {
    http_response_code(400);
    echo json_encode(['error' => 'Select two different supported currencies.']);
    exit;
}

if (!is_string($amount) || !is_numeric($amount)
    || !is_finite((float) $amount) || (float) $amount < 0 || (float) $amount > 1000000) {
    http_response_code(400);
    echo json_encode(['error' => 'Enter an amount between 0 and 1,000,000.']);
    exit;
}

try {
    $raw = (new FrankfurterClient())->latest($base, $quote);
    echo json_encode(Currency::summarize($raw, $base, $quote, (float) $amount), JSON_THROW_ON_ERROR);
} catch (Throwable $e) {
    // Do not expose internal stack traces or configuration to the browser.
    error_log('Currency API: ' . $e->getMessage());
    http_response_code(502);
    echo json_encode(['error' => 'The exchange rate is unavailable right now. Please try again.']);
}
