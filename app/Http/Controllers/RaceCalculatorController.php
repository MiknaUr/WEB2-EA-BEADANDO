<?php

namespace App\Http\Controllers;

use App\Services\RaceCalculator;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;

class RaceCalculatorController extends Controller
{
    private const OPERATIONS = [
        'speed' => ['label' => 'Átlagsebesség', 'expression' => '%s km ÷ %s óra', 'unit' => 'km/h'],
        'distance' => ['label' => 'Versenytáv', 'expression' => '%s km × %s kör', 'unit' => 'km'],
        'fuel' => ['label' => 'Üzemanyag-szükséglet', 'expression' => '%s kör × %s kg', 'unit' => 'kg'],
        'laptime' => ['label' => 'Átlagos köridő', 'expression' => '%s mp ÷ %s kör', 'unit' => 'mp'],
    ];

    public function __construct(private readonly RaceCalculator $calculator)
    {
    }

    public function showForm(): View
    {
        return view('teszt', ['a' => null, 'b' => null, 'op' => 'speed', 'result' => null, 'error' => null]);
    }

    public function calculate(Request $request): View
    {
        $a = (float) $request->input('a');
        $b = (float) $request->input('b');
        $op = (string) $request->input('op');
        $data = ['a' => $request->input('a'), 'b' => $request->input('b'), 'op' => $op, 'result' => null, 'error' => null];

        try {
            $value = match ($op) {
                'speed' => $this->calculator->averageSpeed($a, $b),
                'distance' => $this->calculator->raceDistance($a, $b),
                'fuel' => $this->calculator->fuelNeeded($a, $b),
                'laptime' => $this->calculator->averageLapTime($a, $b),
                default => throw new InvalidArgumentException('Ismeretlen számítás!'),
            };
            $operation = self::OPERATIONS[$op];
            $data['result'] = [
                'label' => $operation['label'],
                'expression' => sprintf($operation['expression'], $this->format($a), $this->format($b)),
                'value' => number_format($value, 2, ',', ' ').' '.$operation['unit'],
            ];
        } catch (InvalidArgumentException $exception) {
            $data['error'] = $exception->getMessage();
        }

        return view('teszt', $data);
    }

    private function format(float $number): string
    {
        return str_replace('.', ',', (string) $number);
    }
}
