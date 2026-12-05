<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PilotaSeeder extends Seeder
{
    public function run(): void
    {
        $sorok = file(database_path('data/pilota.txt'), FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        array_shift($sorok);

        $adatok = [];
        foreach ($sorok as $sor) {
            [$az, $nev, $nem, $szuldat, $nemzet] = explode("\t", $sor);
            $adatok[] = [
                'az' => (int) $az,
                'nev' => $nev,
                'nem' => $nem,
                'szuldat' => $szuldat === '' ? null : vsprintf('%04d-%02d-%02d', explode('.', $szuldat)),
                'nemzet' => $nemzet,
            ];
        }

        foreach (array_chunk($adatok, 500) as $csomag) {
            DB::table('pilota')->insert($csomag);
        }
    }
}
