<?php

declare(strict_types=1);

require_once __DIR__ . '/BangunDatar.php';

class Segitiga extends BangunDatar
{
    public function __construct(
        public float $alas,
        public float $tinggi,
        public float $sisiA = 3.0,
        public float $sisiB = 4.0,
        public float $sisiC = 5.0
    ) {
    }

    public function luas(): float
    {
        return 0.5 * $this->alas * $this->tinggi;
    }

    public function keliling(): float
    {
        return $this->sisiA + $this->sisiB + $this->sisiC;
    }
}
