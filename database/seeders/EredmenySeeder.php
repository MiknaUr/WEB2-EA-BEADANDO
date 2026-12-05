<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EredmenySeeder extends Seeder
{
    public function run(): void
    {
        $sorok = file(database_path('data/eredmeny.txt'), FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        array_shift($sorok);

        $adatok = [];
        foreach ($sorok as $sor) {
            [$datum, $pilotaaz, $helyezes, $hiba, $csapat, $tipus, $motor] = explode("\t", $sor);
            $adatok[] = [
                'datum' => vsprintf('%04d-%02d-%02d', explode('.', $datum)),
                'pilotaaz' => (int) $pilotaaz,
                'helyezes' => $helyezes === '' ? null : (int) $helyezes,
                'hiba' => $hiba === '' ? null : $hiba,
                'csapat' => $csapat === '' ? null : $csapat,
                'tipus' => $tipus,
                'motor' => $motor,
            ];
        }

        foreach (array_chunk($adatok, 500) as $csomag) {
            DB::table('eredmeny')->insert($csomag);
        }
    }
}
