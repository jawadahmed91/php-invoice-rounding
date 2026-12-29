<?php
declare(strict_types=1);

namespace Examples\Invoice;

function taxCents(int $cents, int $basisPoints): int
{
    if ($cents < 0 || $basisPoints < 0 || $basisPoints > 10000) {
        throw new \InvalidArgumentException('Expected nonnegative cents and a rate up to 100%');
    }
    $whole = intdiv($cents, 10000) * $basisPoints;
    $fraction = ($cents % 10000) * $basisPoints;
    return $whole + intdiv($fraction + 5000, 10000);
}
