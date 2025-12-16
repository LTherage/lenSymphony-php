<?php

namespace Database\Seeders;

use App\Models\Instrument;
use Illuminate\Database\Seeder;

class InstrumentSeeder extends Seeder
{
    public function run(): void
    {
        $instruments = [
            ['name' => 'PIANO',        'label' => 'Piano'],
            ['name' => 'FLUTE',        'label' => 'Flûte'],
            ['name' => 'SAXOPHONE',    'label' => 'Saxophone'],
            ['name' => 'VIOLIN',       'label' => 'Violon'],
            ['name' => 'GUITAR',       'label' => 'Guitare'],
            ['name' => 'TRUMPET',      'label' => 'Trompette'],
            ['name' => 'CLARINETTE',   'label' => 'Clarinette'],
            ['name' => 'CELLO',        'label' => 'Violoncelle'],
            ['name' => 'DRUM_BASS',    'label' => 'Basse (batterie)'],
            ['name' => 'CYMBAL',       'label' => 'Cymbales'],
            ['name' => 'SNARE',        'label' => 'Caisse claire'],
            ['name' => 'KETTLE_DRUM',  'label' => 'Timbales'],
            ['name' => 'TRIANGLE',     'label' => 'Triangle'],
            ['name' => 'XYLOPHONE',    'label' => 'Xylophone'],
        ];

        foreach ($instruments as $instrument) {
            Instrument::firstOrCreate(['name' => $instrument['name']], $instrument);
        }
    }
}
