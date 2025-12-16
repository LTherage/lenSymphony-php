<?php

namespace Database\Seeders;

use App\Models\Arrangement;
use App\Models\Instrument;
use Illuminate\Database\Seeder;

class ArrangementInstrumentSeeder extends Seeder
{
    public function run(): void
    {
        $arrangements = Arrangement::all();
        $instruments  = Instrument::all();

        if ($arrangements->isEmpty() || $instruments->isEmpty()) {
            return;
        }

        foreach ($arrangements as $arrangement) {
            // On évite de dupliquer si déjà rempli
            if ($arrangement->instruments()->exists()) {
                continue;
            }

            // Nombre de pistes / instruments pour cet arrangement (2 à 4)
            $trackCount = rand(2, 4);
            $chosen = $instruments->random(min($trackCount, $instruments->count()))->values();

            $pivotData = [];
            foreach ($chosen as $index => $instrument) {
                $pivotData[$instrument->id] = [
                    'track_index' => $index,
                    'track'       => 'P' . ($index + 1), // ou un nom de piste plus explicite
                ];
            }

            $arrangement->instruments()->sync($pivotData);
        }
    }
}
