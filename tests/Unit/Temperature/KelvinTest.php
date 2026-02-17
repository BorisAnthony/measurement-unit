<?php
declare(strict_types=1);

namespace PrinsFrank\MeasurementUnit\Tests\Unit\Temperature;

use PHPUnit\Framework\TestCase;
use PrinsFrank\MeasurementUnit\Temperature\Kelvin;

/**
 * @coversDefaultClass \PrinsFrank\MeasurementUnit\Temperature\Kelvin
 */
class KelvinTest extends TestCase
{
    /**
     * @covers ::getSymbol
     */
    public function testGetSymbol(): void
    {
        static::assertSame('K', Kelvin::getSymbol());
    }

    /**
     * @covers ::fromKelvinValue
     */
    public function testFromKelvinValue(): void
    {
        $kelvin = Kelvin::fromKelvinValue(42.0);
        static::assertEqualsWithDelta(42.0, $kelvin->getValue(), 0.000001);
    }

    /**
     * @covers ::toKelvinValue
     */
    public function testToKelvinValue(): void
    {
        static::assertSame(42.0, (new Kelvin(42.0))->toKelvinValue());
    }
}
