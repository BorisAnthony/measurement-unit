<?php
declare(strict_types=1);

namespace PrinsFrank\MeasurementUnit\Volume;

use Brick\Math\BigRational;

class FluidOunce extends Volume
{
    protected static string $defaultSymbol = 'fl oz';

    public static function fromCubicMeterValue(float $value): self
    {
        return new self(
            BigRational::of($value)->dividedBy('0.00002957532596')->toFloat()
        );
    }

    public function toCubicMeterValue(): float
    {
        return BigRational::of($this->value)->multipliedBy('0.00002957532596')->toFloat();
    }
}
