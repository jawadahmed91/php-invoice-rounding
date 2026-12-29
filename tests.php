<?php
declare(strict_types=1);

use function Examples\Invoice\taxCents;

require __DIR__ . '/vendor/autoload.php';

function reject(callable $operation): void
{
    try {
        $operation();
    } catch (InvalidArgumentException $error) {
        return;
    }
    throw new RuntimeException('Expected invalid input rejection');
}

function check(bool $passed): void
{
    if (!$passed) {
        throw new RuntimeException('Check failed');
    }
}

check(taxCents(1999, 825) === 165);
check(taxCents(5, 1000) === 1);
check(taxCents(PHP_INT_MAX, 10000) === PHP_INT_MAX);
reject(fn() => taxCents(-1, 500));
echo "4 checks passed\n";
