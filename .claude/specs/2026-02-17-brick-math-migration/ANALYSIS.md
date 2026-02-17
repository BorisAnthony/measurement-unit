# Analysis: ArithmeticOperations to brick/math Migration

## Current State

### Dependencies Being Removed

Three `prinsfrank/arithmetic-operations*` packages provide an injectable arithmetic strategy:

1. **`prinsfrank/arithmetic-operations`** (`^0.1.0`) — Interface with 6 methods:
   - `add(float, float): float`
   - `subtract(float, float): float`
   - `multiply(float, float): float`
   - `divide(float, float): float`
   - `modulus(float, float): float` (unused)
   - `power(float, float): float` (unused)

2. **`prinsfrank/arithmetic-operations-floating-point`** (`^0.1.2`) — Default implementation, thin wrapper over native PHP operators. Contains bugs:
   - `power()` uses `^` (bitwise XOR) instead of `**` (exponentiation)
   - `modulus()` uses `%` (integer modulus) instead of `fmod()` (float modulus)

3. **`prinsfrank/arithmetic-operations-implementation`** (`^0.1`) — Meta package

### How ArithmeticOperations Is Used

The `ArithmeticOperations` interface is threaded through the entire library:

- **`MeasurementUnit.php`** (base class): accepts `?ArithmeticOperations` in constructor, defaults to `ArithmeticOperationsFloatingPoint`, stores as public property
- **10 type interfaces** (e.g. `LengthInterface`): factory methods require `ArithmeticOperations` parameter — `fromMeterValue(float $value, ArithmeticOperations $arithmeticOperations): self`
- **10 abstract base classes** (e.g. `Length`): `toUnit()` passes `$this->arithmeticOperations` to factory methods
- **~52 concrete unit classes**: use `$this->arithmeticOperations->multiply/divide/add/subtract` for conversion math

Only 4 of the 6 interface methods are actually used: `multiply`, `divide`, `add`, `subtract`.

### Usage Patterns in Concrete Units

**Pattern A — Linear conversion (~40 units)**
Simple multiply/divide by a constant factor. Example (`Inch`):
```php
public static function fromMeterValue(float $value, ArithmeticOperations $arithmeticOperations): self
{
    return new self($arithmeticOperations->divide($value, 0.0254), $arithmeticOperations);
}
public function toMeterValue(): float
{
    return $this->arithmeticOperations->multiply($this->value, 0.0254);
}
```

**Pattern B — Offset conversion (3 Temperature units)**
Add/subtract + multiply/divide. Celsius is simple (add/subtract 273.15). Fahrenheit is the most complex:
```php
// fromKelvinValue: divide by 5, multiply by 9, subtract 459.67
// toKelvinValue: add 459.67, multiply by 5, divide by 9
```

**Pattern C — Native PHP functions (2 Angle units)**
`Degree` uses `rad2deg()`/`deg2rad()` — doesn't actually use ArithmeticOperations for math, only passes it through.

**Pattern D — Canonical passthrough (9 units)**
Identity conversion — `fromXValue` just wraps value in `new self()`.

**Pattern E — Special (1 Percentage unit)**
`Percent::toDecimalValue()` divides by 100. No inter-unit conversions.

### Conversion Architecture (Hub-and-Spoke)

Each measurement type has a canonical unit. All conversions route through it:
```
Source Unit  ->  toCanonicalValue()  ->  Canonical  ->  fromCanonicalValue()  ->  Target Unit
```

| Type        | Canonical Unit  | Factory Method         |
|-------------|-----------------|------------------------|
| Length      | Meter           | `fromMeterValue`       |
| Temperature | Kelvin          | `fromKelvinValue`      |
| Pressure    | Pascal          | `fromPascalValue`      |
| Speed       | MeterPerSecond  | `fromMeterPerSecondValue` |
| Time        | Second          | `fromSecondValue`      |
| Volume      | CubicMeter      | `fromCubicMeterValue`  |
| Weight      | Kilogram        | `fromKilogramValue`    |
| Torque      | NewtonMeter     | `fromNewtonMeterValue` |
| Angle       | Radian          | `fromRadianValue`      |

### Test Suite

- **72 test classes**, **223 test methods**
- **Unit tests** (~63 files): mock `ArithmeticOperations` to verify exact method call sequences (which method, which arguments, which order)
- **Integration tests** (9 files): test real conversions with `assertEqualsWithDelta(..., 0.000001)`, test reversibility (round-trip through canonical unit)
- Strict PHPUnit config: `forceCoversAnnotation`, fails on warnings/incomplete/risky

### What brick/math Brings

**`BigRational`** — exact arbitrary-precision rational arithmetic:
- Stores numbers as numerator/denominator `BigInteger` pairs
- All operations (add, subtract, multiply, divide) are exact — no rounding during intermediate steps
- Division never needs scale/rounding parameters (unlike `BigDecimal`)
- Single `->toFloat()` at the boundary is the only point where precision is limited
- Eliminates precision compounding in multi-step conversions (Fahrenheit: 3 chained operations)
- Well-maintained, widely-used package (`brick/math ^0.12`)

### Scope Assessment

| Area | Files | Nature |
|------|-------|--------|
| `composer.json` | 1 | Swap 3 deps for 1 |
| Core (`MeasurementUnit.php`) | 1 | Remove constructor param/property |
| Type interfaces | 9 | Remove `ArithmeticOperations` from factory signatures |
| Abstract base classes | 9 | Remove pass-through in `toUnit()` |
| Concrete units | ~52 | Rewrite conversion methods to use `BigRational` |
| Unit tests | ~63 | Remove mocks, test real values |
| Integration tests | 9 | Remove `->arithmeticOperations` references |
| **Total** | **~144** | Mechanical, repetitive, well-defined |

### Breaking Changes

- Removes `$arithmeticOperations` constructor parameter from `MeasurementUnit` and all subclasses
- Removes `ArithmeticOperations` parameter from all `fromXValue()` factory methods
- Removes public `$arithmeticOperations` property
- Any consumer injecting a custom `ArithmeticOperations` implementation will break

### Risk Assessment

**Low risk**: The changes are mechanical and the conversion factors are unchanged. The integration tests validate actual conversion accuracy, and those values don't change — only the arithmetic engine does. The main risk is a typo in one of the ~52 unit files during the repetitive transformation.
