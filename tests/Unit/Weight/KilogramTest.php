<?php
declare(strict_types=1);

namespace PrinsFrank\MeasurementUnit\Tests\Unit\Weight;

use PHPUnit\Framework\TestCase;
use PrinsFrank\MeasurementUnit\Weight\Kilogram;

/**
 * @coversDefaultClass \PrinsFrank\MeasurementUnit\Weight\Kilogram
 */
class KilogramTest extends TestCase
{
    /**
     * @covers ::getSymbol
     */
    public function testGetSymbol(): void
    {
        static::assertSame('kg', Kilogram::getSymbol());
    }

    /**
     * @covers ::fromKilogramValue
     */
    public function testFromMeterPerSecondValue(): void
    {
        $kilogram = Kilogram::fromKilogramValue(42.0);
        static::assertEqualsWithDelta(42.0, $kilogram->getValue(), 0.000001);
    }

    /**
     * @covers ::toKilogramValue
     */
    public function testToMeterPerSecondValue(): void
    {
        static::assertSame(42.0, (new Kilogram(42.0))->toKilogramValue());
    }
}
