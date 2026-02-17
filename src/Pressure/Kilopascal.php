<?php
declare(strict_types=1);

namespace PrinsFrank\MeasurementUnit\Pressure;

use Brick\Math\BigRational;

class Kilopascal extends Pressure
{
    protected static string $defaultSymbol = 'kPa';

    public static function fromPascalValue(float $value): self
    {
        return new self(
            BigRational::of($value)->dividedBy('1000')->toFloat()
        );
    }

    public function toPascalValue(): float
    {
        return BigRational::of($this->value)->multipliedBy('1000')->toFloat();
    }
}
