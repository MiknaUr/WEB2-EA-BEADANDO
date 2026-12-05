<?php

namespace App\Http\Controllers;

use App\Models\Pilota;
use Illuminate\Http\Request;

class PilotaApiController extends Controller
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

        return response()->json($lekerdezes->paginate(15));
    }

    public function show(Pilota $pilota)
    {
        return response()->json($pilota);
    }

    public function store(Request $request)
    {
        $pilota = Pilota::create($request->validate($this->szabalyok, $this->uzenetek));

        return response()->json($pilota, 201);
    }

    public function update(Request $request, Pilota $pilota)
    {
        $pilota->update($request->validate($this->szabalyok, $this->uzenetek));

        return response()->json($pilota);
    }

    public function destroy(Pilota $pilota)
    {
        $pilota->delete();

        return response()->json(['uzenet' => 'A pilóta törlése sikerült.']);
    }
}
