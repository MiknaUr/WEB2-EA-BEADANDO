<?php

namespace App\Http\Controllers;

use App\Models\Eredmeny;
use App\Models\Gp;

class DiagramController extends Controller
{
    public function index()
    {
        $gyozelmek = Eredmeny::with('pilota')
            ->selectRaw('pilotaaz, COUNT(*) as db')
            ->where('helyezes', 1)
            ->groupBy('pilotaaz')
            ->orderByDesc('db')
            ->limit(10)
            ->get();

        $evente = Gp::selectRaw('YEAR(datum) as ev, COUNT(*) as db')
            ->groupBy('ev')
            ->pluck('db', 'ev');
        $evek = range($evente->keys()->min(), $evente->keys()->max());

        $kiesesek = Eredmeny::selectRaw('hiba, COUNT(*) as db')
            ->whereNotNull('hiba')
            ->groupBy('hiba')
            ->orderByDesc('db')
            ->limit(10)
            ->get();

        return view('diagram', [
            'gyozelemNevek' => $gyozelmek->map(fn ($e) => $e->pilota->nev),
            'gyozelemDb' => $gyozelmek->pluck('db'),
            'evek' => $evek,
            'nagydijDb' => array_map(fn ($ev) => $evente[$ev] ?? null, $evek),
            'kiesesOkok' => $kiesesek->pluck('hiba'),
            'kiesesDb' => $kiesesek->pluck('db'),
        ]);
    }
}
