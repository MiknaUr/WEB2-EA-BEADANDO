<?php

namespace App\Http\Controllers;

use App\Models\Eredmeny;
use App\Models\Gp;
use App\Models\Pilota;

class FooldalController extends Controller
{
    public function index()
    {
        return view('fooldal', [
            'nagydijak' => Gp::count(),
            'pilotak' => Pilota::count(),
            'nemzetek' => Pilota::distinct()->count('nemzet'),
            'eredmenyek' => Eredmeny::count(),
        ]);
    }
}
