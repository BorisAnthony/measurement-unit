<?php
declare(strict_types=1);

namespace PrinsFrank\MeasurementUnit\Pressure;

use Brick\Math\BigRational;

class Torr extends Pressure
{
    protected static string $defaultSymbol = 'Torr';

    public static function fromPascalValue(float $value): self
    {
        return new self(
            BigRational::of($value)->dividedBy('133.322368421')->toFloat()
        );
    }

    public function toPascalValue(): float
    {
        return BigRational::of($this->value)->multipliedBy('133.322368421')->toFloat();
    }
}
