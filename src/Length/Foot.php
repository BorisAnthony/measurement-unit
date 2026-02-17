<?php
declare(strict_types=1);

namespace PrinsFrank\MeasurementUnit\Length;

use Brick\Math\BigRational;

class Foot extends Length
{
    protected static string $defaultSymbol = 'ft';

    public static function fromMeterValue(float $value): self
    {
        return new self(
            BigRational::of($value)->dividedBy('0.3048')->toFloat()
        );
    }

    public function toMeterValue(): float
    {
        return BigRational::of($this->value)->multipliedBy('0.3048')->toFloat();
    }
}
