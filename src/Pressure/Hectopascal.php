<?php
declare(strict_types=1);

namespace PrinsFrank\MeasurementUnit\Pressure;

use Brick\Math\BigRational;

class Hectopascal extends Pressure
{
    protected static string $defaultSymbol = 'hPa';

    public static function fromPascalValue(float $value): self
    {
        return new self(
            BigRational::of($value)->dividedBy('100')->toFloat()
        );
    }

    public function toPascalValue(): float
    {
        return BigRational::of($this->value)->multipliedBy('100')->toFloat();
    }
}
