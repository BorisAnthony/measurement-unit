<?php
declare(strict_types=1);

namespace PrinsFrank\MeasurementUnit\Length;

use Brick\Math\BigRational;

class HorseLength extends Length
{
    protected static string $defaultSymbol = 'hl';

    public static function fromMeterValue(float $value): self
    {
        return new self(
            BigRational::of($value)->dividedBy('2.4')->toFloat()
        );
    }

    public function toMeterValue(): float
    {
        return BigRational::of($this->value)->multipliedBy('2.4')->toFloat();
    }
}
