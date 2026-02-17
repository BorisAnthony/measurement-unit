<?php
declare(strict_types=1);

namespace PrinsFrank\MeasurementUnit\Tests\Unit\Percentage;

use PHPUnit\Framework\TestCase;
use PrinsFrank\MeasurementUnit\Percentage\Percentage;
use PrinsFrank\MeasurementUnit\Percentage\PercentageInterface;

/**
 * @coversDefaultClass \PrinsFrank\MeasurementUnit\Percentage\Percentage
 */
class PercentageTest extends TestCase
{
    /**
     * @covers ::__construct
     */
    public function testConstruct(): void
    {
        $percentage = new class (42.0) extends Percentage {
            public static function getSymbol(): string
            {
                return 'unit';
            }
        };

        static::assertSame(42.0, $percentage->value);
    }

    /**
     * @covers ::getSymbol
     */
    public function testGetSymbol(): void
    {
        $percentage = new class (42.0) extends Percentage {
            public static function getSymbol(): string
            {
                return 'unit';
            }
        };

        static::assertSame('unit', $percentage->getSymbol());
    }

    /**
     * @covers ::__toString
     */
    public function testToString(): void
    {
        $percentage = new class (42.0) extends Percentage {
            public static function getSymbol(): string
            {
                return 'unit';
            }
        };

        static::assertSame('42 unit', $percentage->__toString());
    }
}
