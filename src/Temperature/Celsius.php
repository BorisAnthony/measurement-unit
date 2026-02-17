<?php
declare(strict_types=1);

namespace PrinsFrank\MeasurementUnit\Temperature;

use Brick\Math\BigRational;

class Celsius extends Temperature
{
    protected static string $defaultSymbol = '°C';

    public static function fromKelvinValue(float $value): self
    {
        return new self(
            BigRational::of($value)->minus('273.15')->toFloat()
        );
    }

    public function toKelvinValue(): float
    {
        return BigRational::of($this->value)->plus('273.15')->toFloat();
    }
}
