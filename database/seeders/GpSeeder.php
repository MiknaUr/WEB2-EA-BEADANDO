<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GpSeeder extends Seeder
{
    public function run(): void
    {
        $sorok = file(database_path('data/gp.txt'), FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        array_shift($sorok);

        $adatok = [];
        foreach ($sorok as $sor) {
            [$datum, $nev, $helyszin] = explode("\t", $sor);
            $adatok[] = [
                'datum' => vsprintf('%04d-%02d-%02d', explode('.', $datum)),
                'nev' => $nev,
                'helyszin' => $helyszin,
            ];
        }

        foreach (array_chunk($adatok, 500) as $csomag) {
            DB::table('gp')->insert($csomag);
        }
    }
}
