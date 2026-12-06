<?php

declare(strict_types=1);

require_once __DIR__ . '/BangunDatar.php';

class Lingkaran extends BangunDatar
{
    public function __construct(
        public float $r
    ) {
    }

    public function luas(): float
    {
        return pi() * $this->r * $this->r;
    }

    public function keliling(): float
    {
        return 2 * pi() * $this->r;
    }
}
