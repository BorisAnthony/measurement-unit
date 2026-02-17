<?php
declare(strict_types=1);

namespace PrinsFrank\MeasurementUnit\Tests\Unit\Volume;

use PHPUnit\Framework\TestCase;
use PrinsFrank\MeasurementUnit\Volume\CubicInch;
use PrinsFrank\MeasurementUnit\Volume\CubicMeter;
use PrinsFrank\MeasurementUnit\Volume\CubicYard;
use PrinsFrank\MeasurementUnit\Volume\FluidDram;
use PrinsFrank\MeasurementUnit\Volume\FluidOunce;
use PrinsFrank\MeasurementUnit\Volume\Liter;
use PrinsFrank\MeasurementUnit\Volume\Pint;
use PrinsFrank\MeasurementUnit\Volume\Quart;
use PrinsFrank\MeasurementUnit\Volume\TableSpoon;
use PrinsFrank\MeasurementUnit\Volume\Volume;
use PrinsFrank\MeasurementUnit\Volume\VolumeInterface;

/**
 * @coversDefaultClass \PrinsFrank\MeasurementUnit\Volume\Volume
 */
class VolumeTest extends TestCase
{
    /**
     * @covers ::__construct
     */
    public function testConstruct(): void
    {
        $volume = new class (42.0) extends Volume {
            public static function getSymbol(): string
            {
                return 'unit';
            }

            public static function fromCubicMeterValue(float $value): VolumeInterface
            {
                return new self($value);
            }

            public function toCubicMeterValue(): float
            {
                return 21.0;
            }
        };

        static::assertSame(42.0, $volume->value);
    }

    /**
     * @covers ::toUnit
     * @covers ::toCubicInch
     * @covers ::toCubicMeter
     * @covers ::toCubicYard
     * @covers ::toFluidDram
     * @covers ::toFluidOunce
     * @covers ::toLiter
     * @covers ::toPint
     * @covers ::toQuart
     * @covers ::toTableSpoon
     */
    public function testToUnit(): void
    {
        $volume = new class (42.0) extends Volume {
            public static function getSymbol(): string
            {
                return '';
            }

            public static function fromCubicMeterValue(float $value): VolumeInterface
            {
                return new self($value);
            }

            public function toCubicMeterValue(): float
            {
                return 21.0;
            }
        };

        static::assertInstanceOf(CubicInch::class, $volume->toCubicInch());
        static::assertInstanceOf(CubicMeter::class, $volume->toCubicMeter());
        static::assertEqualsWithDelta(21.0, $volume->toCubicMeter()->getValue(), 0.000001);
        static::assertInstanceOf(CubicYard::class, $volume->toCubicYard());
        static::assertInstanceOf(FluidDram::class, $volume->toFluidDram());
        static::assertInstanceOf(FluidOunce::class, $volume->toFluidOunce());
        static::assertInstanceOf(Liter::class, $volume->toLiter());
        static::assertInstanceOf(Pint::class, $volume->toPint());
        static::assertInstanceOf(Quart::class, $volume->toQuart());
        static::assertInstanceOf(TableSpoon::class, $volume->toTableSpoon());
    }

    /**
     * @covers ::__toString
     */
    public function testToString(): void
    {
        $volume = new class (42.0) extends Volume {
            public static function getSymbol(): string
            {
                return 'unit';
            }

            public static function fromCubicMeterValue(float $value): VolumeInterface
            {
                return new self($value);
            }

            public function toCubicMeterValue(): float
            {
                return 21.0;
            }
        };

        static::assertSame('42 unit', $volume->__toString());
    }
}
