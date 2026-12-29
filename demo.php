<?php
declare(strict_types=1);

use function Examples\Invoice\taxCents;

require __DIR__ . '/vendor/autoload.php';

echo taxCents(1999, 825), PHP_EOL;
