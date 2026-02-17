<?php
declare(strict_types=1);

namespace PrinsFrank\MeasurementUnit\Weight;

use PrinsFrank\MeasurementUnit\MeasurementUnit;
use PrinsFrank\MeasurementUnit\MeasurementUnitInterface;

interface WeightInterface extends MeasurementUnitInterface
{
    public static function fromKilogramValue(float $value): self;

    public function toKilogramValue(): float;
}
