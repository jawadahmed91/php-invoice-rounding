# php-invoice-rounding

Calculate line-item tax in cents with half-up rounding.

## Setup and verification

1. Install PHP 8.2+ (8.x) and Composer 2.
2. Run `git clone https://github.com/jawadahmed91/php-invoice-rounding.git` and then `cd php-invoice-rounding`.
3. Run `composer install`. The example uses PHP's standard library.
4. Run `composer test` and expect four passing checks.
5. Run `composer demo`. Expected result — 165.

## Add to an existing PHP project

1. Copy `src/functions.php` into your project as `src/Invoice.php`.
2. Add the following to a new `verify.php` in the project root.

```php
<?php
declare(strict_types=1);

use function Examples\Invoice\taxCents;

require_once __DIR__ . '/src/Invoice.php';

echo taxCents(1999, 825), PHP_EOL;
```

3. Run `php verify.php` and compare with the demo output.
4. Pass each line subtotal in integer cents and the rate in basis points (825 means 8.25%). Sum the returned amounts for line-level rounding. Confirm that your billing policy uses half-up rounding per line.
5. Copy the relevant test cases from `tests.php` into your application test suite.
