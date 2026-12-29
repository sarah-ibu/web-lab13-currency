# Currency Compass

[![CI](https://github.com/sarah-ibu/web-lab13-currency/actions/workflows/ci.yml/badge.svg)](https://github.com/sarah-ibu/web-lab13-currency/actions/workflows/ci.yml)

**Live:** https://web-lab13-currency.onrender.com

Currency Compass is a small currency converter built for IT 2001 – Web Programming Lab 13. It retrieves reference exchange rates from the public [Frankfurter v2 API](https://frankfurter.dev/) and converts an entered amount between seven supported currencies. No API key, account or database is needed.

## Run locally

Requirements: PHP 8.3 or later, Composer, and the cURL extension (plus the extensions required by PHPUnit).

```bash
composer install
vendor/bin/phpunit
php -S localhost:8000 -t public
```

Open http://localhost:8000. On Windows PowerShell, run the tests using `vendor\bin\phpunit.bat` (or `php vendor/bin/phpunit`).

## Backend and tests

- `GET /api/convert.php?base=EUR&quote=BAM&amount=100` returns JSON containing the selected currencies, amount, rate, converted amount and reference-rate date.
- `GET /api/health.php` returns the short Git commit SHA running on the host (or `local` on a development machine).
- The frontend sends a relative request to our endpoint. `FrankfurterClient` makes the external HTTPS request; `Currency::summarize()` validates the API response and calculates the conversion.
- Seven unit tests in `tests/CurrencyTest.php` cover normal conversion, rounding, zero, missing data, a mismatched quote, a negative amount and unsupported currencies. They use hand-written fake responses rather than network calls.

## How it is deployed

GitHub Actions (`.github/workflows/ci.yml`) runs PHP syntax checks and PHPUnit on every push to `main` and every pull request. Render builds the Dockerfile, serves `public/` and listens on the platform's `PORT`. Set Auto-Deploy to **After CI Checks Pass** so a failing CI run does not deploy.

## Red run (not deployed)

- Failed CI run: https://github.com/sarah-ibu/web-lab13-currency/actions/runs/52614940892
- Live commit during the failed run: 2556700
