# TODOs: brick/math Migration

## Phase 1: Dependencies

- [ ] Update `composer.json` — remove 3 `prinsfrank/arithmetic-operations*` deps, add `brick/math ^0.12`
- [ ] Run `composer update`
- [ ] Verify `vendor/brick/math` is installed and old packages are gone

## Phase 2: Core

- [ ] `src/MeasurementUnit.php` — remove `$arithmeticOperations` parameter, property, default, imports, docblock
- [ ] `src/MeasurementUnitInterface.php` — verify no changes needed (confirm no ArithmeticOperations refs)

## Phase 3: Type Interfaces

- [ ] `src/Length/LengthInterface.php` — remove `ArithmeticOperations` from `fromMeterValue`
- [ ] `src/Temperature/TemperatureInterface.php` — remove from `fromKelvinValue`
- [ ] `src/Pressure/PressureInterface.php` — remove from `fromPascalValue`
- [ ] `src/Speed/SpeedInterface.php` — remove from `fromMeterPerSecondValue`
- [ ] `src/Time/TimeInterface.php` — remove from `fromSecondValue`
- [ ] `src/Volume/VolumeInterface.php` — remove from `fromCubicMeterValue`
- [ ] `src/Weight/WeightInterface.php` — remove from `fromKilogramValue`
- [ ] `src/Torque/TorqueInterface.php` — remove from `fromNewtonMeterValue`
- [ ] `src/Angle/AngleInterface.php` — remove from `fromRadianValue`

## Phase 4: Abstract Base Classes

- [ ] `src/Length/Length.php` — remove `$this->arithmeticOperations` from `toUnit()`
- [ ] `src/Temperature/Temperature.php` — same
- [ ] `src/Pressure/Pressure.php` — same
- [ ] `src/Speed/Speed.php` — same
- [ ] `src/Time/Time.php` — same
- [ ] `src/Volume/Volume.php` — same
- [ ] `src/Weight/Weight.php` — same
- [ ] `src/Torque/Torque.php` — same
- [ ] `src/Angle/Angle.php` — same

## Phase 5: Concrete Units — Length (14 files)

- [ ] `src/Length/Meter.php` — passthrough, remove param
- [ ] `src/Length/Centimeter.php` — linear, BigRational
- [ ] `src/Length/Millimeter.php` — linear, BigRational
- [ ] `src/Length/Kilometer.php` — linear, BigRational
- [ ] `src/Length/Inch.php` — linear, BigRational
- [ ] `src/Length/Foot.php` — linear, BigRational
- [ ] `src/Length/Yard.php` — linear, BigRational
- [ ] `src/Length/StatuteMile.php` — linear, BigRational
- [ ] `src/Length/SurveyMile.php` — linear, BigRational
- [ ] `src/Length/NauticalMile.php` — linear, BigRational
- [ ] `src/Length/Fathom.php` — linear, BigRational
- [ ] `src/Length/Furlong.php` — linear, BigRational
- [ ] `src/Length/HorseLength.php` — linear, BigRational
- [ ] `src/Length/Thou.php` — linear, BigRational

## Phase 5: Concrete Units — Temperature (4 files)

- [ ] `src/Temperature/Kelvin.php` — passthrough, remove param
- [ ] `src/Temperature/Celsius.php` — offset, BigRational
- [ ] `src/Temperature/Fahrenheit.php` — multi-step offset, BigRational (most complex)
- [ ] `src/Temperature/Rankine.php` — offset, BigRational

## Phase 5: Concrete Units — Pressure (9 files)

- [ ] `src/Pressure/Pascal.php` — passthrough
- [ ] `src/Pressure/Bar.php` — linear
- [ ] `src/Pressure/Hectopascal.php` — linear
- [ ] `src/Pressure/Kilopascal.php` — linear
- [ ] `src/Pressure/Millibar.php` — linear
- [ ] `src/Pressure/MillimetreOfMercury.php` — linear
- [ ] `src/Pressure/PoundPerSquareInch.php` — linear
- [ ] `src/Pressure/StandardAtmosphere.php` — linear
- [ ] `src/Pressure/Torr.php` — linear

## Phase 5: Concrete Units — Speed (4 files)

- [ ] `src/Speed/MeterPerSecond.php` — passthrough
- [ ] `src/Speed/KilometerPerHour.php` — linear
- [ ] `src/Speed/MilesPerHour.php` — linear
- [ ] `src/Speed/Knot.php` — linear

## Phase 5: Concrete Units — Time (4 files)

- [ ] `src/Time/Second.php` — passthrough
- [ ] `src/Time/Minute.php` — linear
- [ ] `src/Time/Hour.php` — linear
- [ ] `src/Time/Day.php` — linear

## Phase 5: Concrete Units — Volume (9 files)

- [ ] `src/Volume/CubicMeter.php` — passthrough
- [ ] `src/Volume/CubicInch.php` — linear
- [ ] `src/Volume/CubicYard.php` — linear
- [ ] `src/Volume/FluidDram.php` — linear
- [ ] `src/Volume/FluidOunce.php` — linear
- [ ] `src/Volume/Liter.php` — linear
- [ ] `src/Volume/Pint.php` — linear
- [ ] `src/Volume/Quart.php` — linear
- [ ] `src/Volume/TableSpoon.php` — linear

## Phase 5: Concrete Units — Weight (3 files)

- [ ] `src/Weight/Kilogram.php` — passthrough
- [ ] `src/Weight/MetricTon.php` — linear
- [ ] `src/Weight/Pound.php` — linear

## Phase 5: Concrete Units — Torque (1 file)

- [ ] `src/Torque/NewtonMeter.php` — passthrough

## Phase 5: Concrete Units — Angle (2 files)

- [ ] `src/Angle/Radian.php` — passthrough, remove param
- [ ] `src/Angle/Degree.php` — native PHP function, remove param

## Phase 5: Concrete Units — Percentage (1 file)

- [ ] `src/Percentage/Percent.php` — BigRational for `toDecimalValue()`

## Phase 6: Unit Tests (~63 files)

- [ ] `tests/Unit/MeasurementUnitTest.php` — remove ArithmeticOperations from anonymous classes
- [ ] `tests/Unit/CustomiseTest.php` — remove ArithmeticOperations from constructors
- [ ] `tests/Unit/Length/LengthTest.php` — rewrite with real values
- [ ] `tests/Unit/Length/MeterTest.php`
- [ ] `tests/Unit/Length/CentimeterTest.php`
- [ ] `tests/Unit/Length/MillimeterTest.php`
- [ ] `tests/Unit/Length/KilometerTest.php`
- [ ] `tests/Unit/Length/InchTest.php`
- [ ] `tests/Unit/Length/FootTest.php`
- [ ] `tests/Unit/Length/YardTest.php`
- [ ] `tests/Unit/Length/StatuteMileTest.php`
- [ ] `tests/Unit/Length/MileTest.php`
- [ ] `tests/Unit/Length/NauticalMileTest.php`
- [ ] `tests/Unit/Length/FathomTest.php`
- [ ] `tests/Unit/Length/FurlongTest.php`
- [ ] `tests/Unit/Length/HorseLengthTest.php`
- [ ] `tests/Unit/Length/ThouTest.php`
- [ ] `tests/Unit/Temperature/TemperatureTest.php`
- [ ] `tests/Unit/Temperature/KelvinTest.php`
- [ ] `tests/Unit/Temperature/CelsiusTest.php`
- [ ] `tests/Unit/Temperature/FahrenheitTest.php`
- [ ] `tests/Unit/Temperature/RankineTest.php`
- [ ] `tests/Unit/Pressure/PressureTest.php`
- [ ] `tests/Unit/Pressure/PascalTest.php`
- [ ] `tests/Unit/Pressure/BarTest.php`
- [ ] `tests/Unit/Pressure/HectopascalTest.php`
- [ ] `tests/Unit/Pressure/KilopascalTest.php`
- [ ] `tests/Unit/Pressure/MillibarTest.php`
- [ ] `tests/Unit/Pressure/MillimetreOfMercuryTest.php`
- [ ] `tests/Unit/Pressure/PoundPerSquareInchTest.php`
- [ ] `tests/Unit/Pressure/StandardAtmosphereTest.php`
- [ ] `tests/Unit/Pressure/TorrTest.php`
- [ ] `tests/Unit/Speed/SpeedTest.php`
- [ ] `tests/Unit/Speed/MeterPerSecondTest.php`
- [ ] `tests/Unit/Speed/KilometerPerHourTest.php`
- [ ] `tests/Unit/Speed/KnotTest.php`
- [ ] `tests/Unit/Speed/MilesPerHourTest.php`
- [ ] `tests/Unit/Time/TimeTest.php`
- [ ] `tests/Unit/Time/SecondTest.php`
- [ ] `tests/Unit/Time/MinuteTest.php`
- [ ] `tests/Unit/Time/HourTest.php`
- [ ] `tests/Unit/Time/DayTest.php`
- [ ] `tests/Unit/Volume/VolumeTest.php`
- [ ] `tests/Unit/Volume/CubicMeterTest.php`
- [ ] `tests/Unit/Volume/CubicInchTest.php`
- [ ] `tests/Unit/Volume/CubicYardTest.php`
- [ ] `tests/Unit/Volume/FluidDramTest.php`
- [ ] `tests/Unit/Volume/FluidOunceTest.php`
- [ ] `tests/Unit/Volume/LiterTest.php`
- [ ] `tests/Unit/Volume/PintTest.php`
- [ ] `tests/Unit/Volume/QuartTest.php`
- [ ] `tests/Unit/Volume/TableSpoonTest.php`
- [ ] `tests/Unit/Torque/TorqueTest.php`
- [ ] `tests/Unit/Torque/NewtonMeterTest.php`
- [ ] `tests/Unit/Angle/AngleTest.php`
- [ ] `tests/Unit/Angle/DegreeTest.php`
- [ ] `tests/Unit/Angle/RadianTest.php`
- [ ] `tests/Unit/Percentage/PercentageTest.php`
- [ ] `tests/Unit/Percentage/PercentTest.php`
- [ ] `tests/Unit/Weight/WeightTest.php`
- [ ] `tests/Unit/Weight/KilogramTest.php`
- [ ] `tests/Unit/Weight/MetricTonTest.php`
- [ ] `tests/Unit/Weight/PoundTest.php`

## Phase 7: Integration Tests (9 files)

- [ ] `tests/Integration/LengthTest.php` — remove `->arithmeticOperations` refs
- [ ] `tests/Integration/TemperatureTest.php`
- [ ] `tests/Integration/PressureTest.php`
- [ ] `tests/Integration/SpeedTest.php`
- [ ] `tests/Integration/TimeTest.php`
- [ ] `tests/Integration/VolumeTest.php`
- [ ] `tests/Integration/WeightTest.php`
- [ ] `tests/Integration/TorqueTest.php`
- [ ] `tests/Integration/AngleTest.php`

## Phase 8: Verification

- [ ] `composer update` succeeds
- [ ] `composer unit` — all unit tests pass
- [ ] `composer integration` — all integration tests pass
- [ ] `composer stan` — phpstan passes
- [ ] `composer cs` — code style passes
- [ ] Spot-check: Fahrenheit multi-step conversion produces correct results
- [ ] Spot-check: no remaining references to `ArithmeticOperations` in `src/` or `tests/`
