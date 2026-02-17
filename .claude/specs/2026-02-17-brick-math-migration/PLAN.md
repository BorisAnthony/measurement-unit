# Plan: Replace ArithmeticOperations with brick/math BigRational

## Context

The library depends on three `prinsfrank/arithmetic-operations*` packages that provide an injectable arithmetic strategy. The default implementation is a thin wrapper over native PHP operators with known bugs (`power()` uses bitwise XOR, `modulus()` truncates to int). The abstraction adds complexity without practical benefit.

**Goal**: Strip all three packages, replace with `brick/math` `BigRational` for exact conversion arithmetic, simplifying the API.

**This is a breaking change**: removes the `$arithmeticOperations` constructor parameter and the `ArithmeticOperations` type from all factory method signatures.

## Approach

- Keep `float` as the public value type (`$value`, `getValue()`, constructor input)
- Use `BigRational` for all conversion math — exact intermediate operations, no rounding choices
- Single `->toFloat()` at the output boundary — the only point where precision is bounded
- Remove all ArithmeticOperations plumbing (parameter, property, injection, default)

## Step 1: Update `composer.json`

Remove:
```json
"prinsfrank/arithmetic-operations-implementation": "^0.1",
"prinsfrank/arithmetic-operations-floating-point": "^0.1.2",
"prinsfrank/arithmetic-operations": "^0.1.0"
```

Add:
```json
"brick/math": "^0.12"
```

Run `composer update`.

## Step 2: Update core class

**`src/MeasurementUnit.php`**:
- Remove `use PrinsFrank\ArithmeticOperations\ArithmeticOperations`
- Remove `use PrinsFrank\ArithmeticOperationsFloatingPoint\ArithmeticOperationsFloatingPoint`
- Remove `$arithmeticOperations` from constructor (parameter and property)
- Remove `$this->arithmeticOperations ??= new ArithmeticOperationsFloatingPoint()`
- Remove the `@property-read ArithmeticOperations` docblock

`src/MeasurementUnitInterface.php` — no change needed (doesn't reference ArithmeticOperations).

## Step 3: Update type interfaces (9 files)

Remove `ArithmeticOperations` parameter from factory method signatures.

Before:
```php
public static function fromMeterValue(float $value, ArithmeticOperations $arithmeticOperations): self;
```

After:
```php
public static function fromMeterValue(float $value): self;
```

Files:
- `src/Length/LengthInterface.php`
- `src/Temperature/TemperatureInterface.php`
- `src/Pressure/PressureInterface.php`
- `src/Speed/SpeedInterface.php`
- `src/Time/TimeInterface.php`
- `src/Volume/VolumeInterface.php`
- `src/Weight/WeightInterface.php`
- `src/Torque/TorqueInterface.php`
- `src/Angle/AngleInterface.php`

(`src/Percentage/PercentageInterface.php` is empty — no change.)

## Step 4: Update abstract base classes (9 files)

Remove `$this->arithmeticOperations` pass-through in `toUnit()`.

Before:
```php
$fqn::fromMeterValue($this->toMeterValue(), $this->arithmeticOperations);
```

After:
```php
$fqn::fromMeterValue($this->toMeterValue());
```

Files: abstract class in each of `src/{Length,Temperature,Pressure,Speed,Time,Volume,Weight,Torque,Angle}/`.

(`src/Percentage/Percentage.php` is empty — no change.)

## Step 5: Update concrete unit classes (~52 files)

### Pattern A — Linear conversion (~40 units)

Before:
```php
use PrinsFrank\ArithmeticOperations\ArithmeticOperations;

public static function fromMeterValue(float $value, ArithmeticOperations $arithmeticOperations): self
{
    return new self($arithmeticOperations->divide($value, 0.0254), $arithmeticOperations);
}

public function toMeterValue(): float
{
    return $this->arithmeticOperations->multiply($this->value, 0.0254);
}
```

After:
```php
use Brick\Math\BigRational;

public static function fromMeterValue(float $value): self
{
    return new self(
        BigRational::of($value)->dividedBy('0.0254')->toFloat()
    );
}

public function toMeterValue(): float
{
    return BigRational::of($this->value)->multipliedBy('0.0254')->toFloat();
}
```

Applies to all linear-conversion units in: Length/*, Pressure/*, Speed/*, Time/*, Volume/*, Weight/*

### Pattern B — Offset conversion (Temperature)

Before (Celsius):
```php
public static function fromKelvinValue(float $value, ArithmeticOperations $arithmeticOperations): self
{
    return new self($arithmeticOperations->subtract($value, 273.15), $arithmeticOperations);
}

public function toKelvinValue(): float
{
    return $this->arithmeticOperations->add($this->value, 273.15);
}
```

After:
```php
use Brick\Math\BigRational;

public static function fromKelvinValue(float $value): self
{
    return new self(
        BigRational::of($value)->minus('273.15')->toFloat()
    );
}

public function toKelvinValue(): float
{
    return BigRational::of($this->value)->plus('273.15')->toFloat();
}
```

Fahrenheit (most complex — 3 chained operations):
```php
// fromKelvinValue: BigRational::of($value)->dividedBy(5)->multipliedBy(9)->minus('459.67')->toFloat()
// toKelvinValue: BigRational::of($this->value)->plus('459.67')->multipliedBy(5)->dividedBy(9)->toFloat()
```

Applies to: Celsius, Fahrenheit, Rankine.

### Pattern C — Native PHP function (Angle)

Just remove the `ArithmeticOperations` parameter; `rad2deg()`/`deg2rad()` stay as-is.

After:
```php
public static function fromRadianValue(float $value): self
{
    return new self(rad2deg($value));
}
```

Applies to: Degree, Radian.

### Pattern D — Canonical passthrough (9 units)

Just remove parameter:

```php
public static function fromMeterValue(float $value): self
{
    return new self($value);
}
```

Applies to: Meter, Kelvin, Pascal, MeterPerSecond, Second, CubicMeter, Kilogram, NewtonMeter, Radian.

### Pattern E — Percentage

```php
use Brick\Math\BigRational;

private function toDecimalValue(): float
{
    return BigRational::of($this->value)->dividedBy(100)->toFloat();
}
```

Applies to: Percent.

## Step 6: Update unit tests (~63 files)

Current tests mock `ArithmeticOperations` to verify method call sequences. With BigRational used directly, mocks are removed and replaced with real value assertions.

Before:
```php
$arithmeticOperations = $this->createMock(ArithmeticOperations::class);
$arithmeticOperations->expects(self::once())
    ->method('multiply')
    ->with(42.0, 0.3048)
    ->willReturn(12.8016);
$foot = new Foot(42.0, $arithmeticOperations);
static::assertSame(12.8016, $foot->toMeterValue());
```

After:
```php
$foot = new Foot(42.0);
static::assertEqualsWithDelta(12.8016, $foot->toMeterValue(), 0.000001);
```

Changes per test file:
- Remove `ArithmeticOperations` mock setup and import
- Remove `$arithmeticOperations` from all constructor calls
- Replace `assertSame` with `assertEqualsWithDelta` for conversion results
- Remove `assertInstanceOf(ArithmeticOperationsFloatingPoint::class, ...)` tests

**`tests/Unit/MeasurementUnitTest.php`**: Remove ArithmeticOperations from anonymous class constructors and all related assertions.

**`tests/Unit/CustomiseTest.php`**: Minor — constructor calls lose the parameter.

## Step 7: Update integration tests (9 files)

Minimal changes:
- Remove `$unit->arithmeticOperations` from `testReversibility()` factory calls
- `$pressure::fromPascalValue($pressure->toPascalValue())` (drop second arg)

## Step 8: Verify

```bash
composer update          # Install brick/math, remove old packages
composer test            # Unit + integration + CS
composer stan            # Static analysis
```

All integration test expected values are unchanged — conversion factors are identical, only the arithmetic engine changed.
