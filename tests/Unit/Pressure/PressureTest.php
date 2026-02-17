<?php
declare(strict_types=1);

namespace PrinsFrank\MeasurementUnit\Tests\Unit\Pressure;

use PHPUnit\Framework\TestCase;
use PrinsFrank\MeasurementUnit\Pressure\Bar;
use PrinsFrank\MeasurementUnit\Pressure\Hectopascal;
use PrinsFrank\MeasurementUnit\Pressure\Kilopascal;
use PrinsFrank\MeasurementUnit\Pressure\Millibar;
use PrinsFrank\MeasurementUnit\Pressure\MillimetreOfMercury;
use PrinsFrank\MeasurementUnit\Pressure\Pascal;
use PrinsFrank\MeasurementUnit\Pressure\PoundPerSquareInch;
use PrinsFrank\MeasurementUnit\Pressure\Pressure;
use PrinsFrank\MeasurementUnit\Pressure\PressureInterface;
use PrinsFrank\MeasurementUnit\Pressure\StandardAtmosphere;
use PrinsFrank\MeasurementUnit\Pressure\Torr;

/**
 * @coversDefaultClass \PrinsFrank\MeasurementUnit\Pressure\Pressure
 */
class PressureTest extends TestCase
{
    /**
     * @covers ::__construct
     */
    public function testConstruct(): void
    {
        $pressure = new class (42.0) extends Pressure {
            public static function getSymbol(): string
            {
                return 'unit';
            }

            public static function fromPascalValue(float $value): PressureInterface
            {
                return new self($value);
            }

            public function toPascalValue(): float
            {
                return 21.0;
            }
        };

        static::assertSame(42.0, $pressure->value);
    }

    /**
     * @covers ::toUnit
     * @covers ::toBar
     * @covers ::toHectopascal
     * @covers ::toKilopascal
     * @covers ::toMillibar
     * @covers ::toMillimetreOfMercury
     * @covers ::toPascal
     * @covers ::toPoundPerSquareInch
     * @covers ::toStandardAtmosphere
     * @covers ::toTorr
     */
    public function testToUnit(): void
    {
        $pressure = new class (42.0) extends Pressure {
            public static function getSymbol(): string
            {
                return '';
            }

            public static function fromPascalValue(float $value): PressureInterface
            {
                return new self($value);
            }

            public function toPascalValue(): float
            {
                return 21.0;
            }
        };

        static::assertInstanceOf(Bar::class, $pressure->toBar());
        static::assertInstanceOf(Hectopascal::class, $pressure->toHectopascal());
        static::assertInstanceOf(Kilopascal::class, $pressure->toKilopascal());
        static::assertInstanceOf(Millibar::class, $pressure->toMillibar());
        static::assertInstanceOf(MillimetreOfMercury::class, $pressure->toMillimetreOfMercury());
        static::assertInstanceOf(Pascal::class, $pressure->toPascal());
        static::assertEqualsWithDelta(21.0, $pressure->toPascal()->getValue(), 0.000001);
        static::assertInstanceOf(PoundPerSquareInch::class, $pressure->toPoundPerSquareInch());
        static::assertInstanceOf(StandardAtmosphere::class, $pressure->toStandardAtmosphere());
        static::assertInstanceOf(Torr::class, $pressure->toTorr());
    }

    /**
     * @covers ::__toString
     */
    public function testToString(): void
    {
        $pressure = new class (42.0) extends Pressure {
            public static function getSymbol(): string
            {
                return 'unit';
            }

            public static function fromPascalValue(float $value): PressureInterface
            {
                return new self($value);
            }

            public function toPascalValue(): float
            {
                return 21.0;
            }
        };

        static::assertSame('42 unit', $pressure->__toString());
    }
}
