<?php

namespace Tests\Unit;

use App\Services\RaceCalculator;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class RaceCalculatorTest extends TestCase
{
    private RaceCalculator $calculator;

    protected function setUp(): void
    {
        parent::setUp();
        $this->calculator = new RaceCalculator();
    }

    public function test_average_speed(): void
    {
        $this->assertEqualsWithDelta(203.333, $this->calculator->averageSpeed(305, 1.5), 0.001);
    }

    public function test_average_speed_with_zero_time_throws_exception(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Az idő nem lehet nulla!');
        $this->calculator->averageSpeed(305, 0);
    }

    public function test_race_distance(): void
    {
        $this->assertEqualsWithDelta(308.484, $this->calculator->raceDistance(5.412, 57), 0.0001);
    }

    public function test_fuel_needed(): void
    {
        $this->assertEqualsWithDelta(99.75, $this->calculator->fuelNeeded(57, 1.75), 0.0001);
    }

    public function test_average_lap_time(): void
    {
        $this->assertSame(90.0, $this->calculator->averageLapTime(5400, 60));
    }

    public function test_average_lap_time_with_zero_laps_throws_exception(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('A körszám nem lehet nulla!');
        $this->calculator->averageLapTime(5400, 0);
    }

    public function test_negative_value_throws_exception(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Az értékek nem lehetnek negatívak!');
        $this->calculator->fuelNeeded(-57, 1.75);
    }

    public function test_zero_values_give_zero(): void
    {
        $this->assertSame(0.0, $this->calculator->raceDistance(0, 57));
        $this->assertSame(0.0, $this->calculator->fuelNeeded(57, 0));
    }
}
