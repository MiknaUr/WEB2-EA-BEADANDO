<?php

namespace App\Services;

use InvalidArgumentException;

class RaceCalculator
{
    public function averageSpeed(float $distanceKm, float $hours): float
    {
        $this->ensureNotNegative($distanceKm, $hours);

        if ($hours == 0) {
            throw new InvalidArgumentException('Az idő nem lehet nulla!');
        }

        return $distanceKm / $hours;
    }

    public function raceDistance(float $lapLengthKm, float $laps): float
    {
        $this->ensureNotNegative($lapLengthKm, $laps);

        return $lapLengthKm * $laps;
    }

    public function fuelNeeded(float $laps, float $fuelPerLapKg): float
    {
        $this->ensureNotNegative($laps, $fuelPerLapKg);

        return $laps * $fuelPerLapKg;
    }

    public function averageLapTime(float $totalSeconds, float $laps): float
    {
        $this->ensureNotNegative($totalSeconds, $laps);

        if ($laps == 0) {
            throw new InvalidArgumentException('A körszám nem lehet nulla!');
        }

        return $totalSeconds / $laps;
    }

    private function ensureNotNegative(float $a, float $b): void
    {
        if ($a < 0 || $b < 0) {
            throw new InvalidArgumentException('Az értékek nem lehetnek negatívak!');
        }
    }
}
