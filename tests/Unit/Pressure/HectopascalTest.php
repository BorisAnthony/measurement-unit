<?php
declare(strict_types=1);

namespace PrinsFrank\MeasurementUnit\Tests\Unit\Pressure;

use PHPUnit\Framework\TestCase;
use PrinsFrank\MeasurementUnit\Pressure\Hectopascal;

/**
 * @coversDefaultClass \PrinsFrank\MeasurementUnit\Pressure\Hectopascal
 */
class HectopascalTest extends TestCase
{
    /**
     * @covers ::getSymbol
     */
    public function testGetSymbol(): void
    {
        static::assertSame('hPa', Hectopascal::getSymbol());
    }

    /**
     * @covers ::fromPascalValue
     */
    public function testFromPascalValue(): void
    {
        $hectopascal = Hectopascal::fromPascalValue(42.0);
        static::assertEqualsWithDelta(0.42, $hectopascal->getValue(), 0.000001);
    }

    /**
     * @covers ::toPascalValue
     */
    public function testToPascalValue(): void
    {
        static::assertEqualsWithDelta(4200.0, (new Hectopascal(42.0))->toPascalValue(), 0.000001);
    }
}
