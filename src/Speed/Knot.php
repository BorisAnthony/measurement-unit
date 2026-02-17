<?php
declare(strict_types=1);

namespace PrinsFrank\MeasurementUnit\Speed;

use Brick\Math\BigRational;

class Knot extends Speed
{
    protected static string $defaultSymbol = 'kn';

    public static function fromMeterPerSecondValue(float $value): self
    {
        return new self(
            BigRational::of($value)->dividedBy('0.514444')->toFloat()
        );
    }

    public function toMeterPerSecondValue(): float
    {
        return BigRational::of($this->value)->multipliedBy('0.514444')->toFloat();
    }
}
