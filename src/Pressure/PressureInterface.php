<?php
declare(strict_types=1);

namespace PrinsFrank\MeasurementUnit\Pressure;

use PrinsFrank\MeasurementUnit\MeasurementUnit;
use PrinsFrank\MeasurementUnit\MeasurementUnitInterface;

interface PressureInterface extends MeasurementUnitInterface
{
    public static function fromPascalValue(float $value): self;

    public function toPascalValue(): float;
}
