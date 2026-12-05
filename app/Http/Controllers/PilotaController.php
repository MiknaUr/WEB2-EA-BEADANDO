<?php

namespace App\Http\Controllers;

use App\Models\Pilota;
use Illuminate\Http\Request;

class PilotaController extends Controller
{
    private $szabalyok = [
        'nev' => 'required|string|max:50',
        'nem' => 'required|in:F,N',
        'szuldat' => 'nullable|date_format:Y-m-d|before:today',
        'nemzet' => 'required|string|max:30',
    ];

    private $uzenetek = [
        'nev.required' => 'A név megadása kötelező.',
        'nev.max' => 'A név legfeljebb 50 karakter lehet.',
        'nem.required' => 'Válassza ki a nemet.',
        'nem.in' => 'Érvénytelen érték.',
        'szuldat.date_format' => 'A dátumot éééé-hh-nn formában adja meg.',
        'szuldat.before' => 'A születési dátum nem lehet mai vagy későbbi.',
        'nemzet.required' => 'A nemzetiség megadása kötelező.',
        'nemzet.max' => 'A nemzetiség legfeljebb 30 karakter lehet.',
    ];

    public function index(Request $request)
    {
        $lekerdezes = Pilota::orderByDesc('az');
        if ($request->filled('nev')) {
            $lekerdezes->where('nev', 'like', '%'.$request->query('nev').'%');
        }
        $pilotak = $lekerdezes->paginate(20)->withQueryString();

        return view('crud.index', compact('pilotak'));
    }

    public function create()
    {
        return view('crud.create');
    }

    public function store(Request $request)
    {
        $adatok = $request->validate($this->szabalyok, $this->uzenetek);
        try {
            Pilota::create($adatok);

            return redirect()->route('crud.index')->with('siker', 'Az új pilóta mentése sikerült.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('hiba', 'A pilóta mentése nem sikerült.');
        }
    }

    public function edit(Pilota $pilota)
    {
        return view('crud.edit', compact('pilota'));
    }

    public function update(Request $request, Pilota $pilota)
    {
        $adatok = $request->validate($this->szabalyok, $this->uzenetek);
        try {
            $pilota->update($adatok);

            return redirect()->route('crud.index')->with('siker', 'A pilóta adatainak módosítása sikerült.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('hiba', 'A módosítás nem sikerült.');
        }
    }

    public function destroy(Pilota $pilota)
    {
        try {
            $pilota->delete();

            return redirect()->route('crud.index')->with('siker', 'A pilóta törlése sikerült.');
        } catch (\Exception $e) {
            return redirect()->back()->with('hiba', 'A pilóta törlése nem sikerült.');
        }
    }
}
