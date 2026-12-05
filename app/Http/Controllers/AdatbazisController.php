<?php

namespace App\Http\Controllers;

use App\Models\Eredmeny;
use App\Models\Gp;
use App\Models\Pilota;
use Illuminate\Http\Request;

class AdatbazisController extends Controller
{
    public function index(Request $request)
    {
        $tabla = $request->query('tabla', 'eredmenyek');

        if ($tabla === 'pilotak') {
            $lekerdezes = Pilota::withCount('eredmenyek')->orderBy('nev');
            if ($request->filled('nev')) {
                $lekerdezes->where('nev', 'like', '%'.$request->query('nev').'%');
            }
            if ($request->filled('nemzet')) {
                $lekerdezes->where('nemzet', $request->query('nemzet'));
            }

            return view('adatbazis', [
                'tabla' => $tabla,
                'pilotak' => $lekerdezes->paginate(25)->withQueryString(),
                'nemzetek' => Pilota::distinct()->orderBy('nemzet')->pluck('nemzet'),
            ]);
        }

        if ($tabla === 'nagydijak') {
            $lekerdezes = Gp::withCount('eredmenyek')->orderBy('datum');
            if ($request->filled('helyszin')) {
                $lekerdezes->where('helyszin', $request->query('helyszin'));
            }

            return view('adatbazis', [
                'tabla' => $tabla,
                'nagydijak' => $lekerdezes->paginate(25)->withQueryString(),
                'helyszinek' => Gp::distinct()->orderBy('helyszin')->pluck('helyszin'),
            ]);
        }

        $lekerdezes = Eredmeny::with(['gp', 'pilota'])
            ->orderBy('datum')
            ->orderByRaw('helyezes IS NULL, helyezes');
        if ($request->filled('ev')) {
            $lekerdezes->whereYear('datum', $request->query('ev'));
        }
        if ($request->filled('pilota')) {
            $lekerdezes->whereHas('pilota', function ($q) use ($request) {
                $q->where('nev', 'like', '%'.$request->query('pilota').'%');
            });
        }

        return view('adatbazis', [
            'tabla' => 'eredmenyek',
            'eredmenyek' => $lekerdezes->paginate(25)->withQueryString(),
            'evek' => Eredmeny::selectRaw('YEAR(datum) as ev')->distinct()->orderBy('ev')->pluck('ev'),
        ]);
    }
}
