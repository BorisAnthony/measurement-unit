<?php
declare(strict_types=1);

namespace PrinsFrank\MeasurementUnit\Tests\Unit\Length;

use PHPUnit\Framework\TestCase;
use PrinsFrank\MeasurementUnit\Length\Centimeter;
use PrinsFrank\MeasurementUnit\Length\Fathom;
use PrinsFrank\MeasurementUnit\Length\Foot;
use PrinsFrank\MeasurementUnit\Length\Furlong;
use PrinsFrank\MeasurementUnit\Length\HorseLength;
use PrinsFrank\MeasurementUnit\Length\Inch;
use PrinsFrank\MeasurementUnit\Length\Kilometer;
use PrinsFrank\MeasurementUnit\Length\Length;
use PrinsFrank\MeasurementUnit\Length\LengthInterface;
use PrinsFrank\MeasurementUnit\Length\Meter;
use PrinsFrank\MeasurementUnit\Length\Millimeter;
use PrinsFrank\MeasurementUnit\Length\StatuteMile;
use PrinsFrank\MeasurementUnit\Length\NauticalMile;
use PrinsFrank\MeasurementUnit\Length\SurveyMile;
use PrinsFrank\MeasurementUnit\Length\Thou;
use PrinsFrank\MeasurementUnit\Length\Yard;

/**
 * @coversDefaultClass \PrinsFrank\MeasurementUnit\Length\Length
 */
class LengthTest extends TestCase
{
    /**
     * @covers ::__construct
     */
    public function testConstruct(): void
    {
        $length = new class (42.0) extends Length {
            public static function getSymbol(): string
            {
                return 'unit';
            }

            public static function fromMeterValue(float $value): LengthInterface
            {
                return new self($value);
            }

            public function toMeterValue(): float
            {
                return 21.0;
            }
        };

        static::assertSame(42.0, $length->value);
    }

    /**
     * @covers ::toUnit
     * @covers ::toFathom
     * @covers ::toFoot
     * @covers ::toFurlong
     * @covers ::toHorseLength
     * @covers ::toInch
     * @covers ::toMeter
     * @covers ::toStatuteMile
     * @covers ::toNauticalMile
     * @covers ::toSurveyMile
     * @covers ::toThou
     * @covers ::toYard
     * @covers ::toKilometer
     */
    public function testToUnit(): void
    {
        $length = new class (42.0) extends Length {
            public static function getSymbol(): string
            {
                return '';
            }

            public static function fromMeterValue(float $value): LengthInterface
            {
                return new self($value);
            }

            public function toMeterValue(): float
            {
                return 21.0;
            }
        };

        static::assertInstanceOf(Fathom::class, $length->toFathom());
        static::assertInstanceOf(Foot::class, $length->toFoot());
        static::assertInstanceOf(Furlong::class, $length->toFurlong());
        static::assertInstanceOf(HorseLength::class, $length->toHorseLength());
        static::assertInstanceOf(Inch::class, $length->toInch());
        static::assertInstanceOf(Meter::class, $length->toMeter());
        static::assertEqualsWithDelta(21.0, $length->toMeter()->getValue(), 0.000001);
        static::assertInstanceOf(StatuteMile::class, $length->toStatuteMile());
        static::assertInstanceOf(NauticalMile::class, $length->toNauticalMile());
        static::assertInstanceOf(SurveyMile::class, $length->toSurveyMile());
        static::assertInstanceOf(Thou::class, $length->toThou());
        static::assertInstanceOf(Yard::class, $length->toYard());
        static::assertInstanceOf(Kilometer::class, $length->toKilometer());
    }

    /**
     * @covers ::__toString
     */
    public function testToString(): void
    {
        $length = new class (42.0) extends Length {
            public static function getSymbol(): string
            {
                return 'unit';
            }

            public static function fromMeterValue(float $value): LengthInterface
            {
                return new self($value);
            }

            public function toMeterValue(): float
            {
                return 21.0;
            }
        };

        static::assertSame('42 unit', $length->__toString());
    }
}
