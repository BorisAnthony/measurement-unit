<?php
declare(strict_types=1);

namespace PrinsFrank\MeasurementUnit\Tests\Unit\Time;

use PHPUnit\Framework\TestCase;
use PrinsFrank\MeasurementUnit\Time\Hour;

/**
 * @coversDefaultClass \PrinsFrank\MeasurementUnit\Time\Hour
 */
class HourTest extends TestCase
{
    /**
     * @covers ::getSymbol
     */
    public function testGetSymbol(): void
    {
        static::assertSame('h', Hour::getSymbol());
    }

    /**
     * @covers ::fromSecondValue
     */
    public function testFromSecondValue(): void
    {
        $hour = Hour::fromSecondValue(42.0);
        static::assertEqualsWithDelta(0.01166666666, $hour->getValue(), 0.000001);
    }

    /**
     * @covers ::toSecondValue
     */
    public function testToSecondValue(): void
    {
        static::assertEqualsWithDelta(151200.0, (new Hour(42.0))->toSecondValue(), 0.000001);
    }
}
