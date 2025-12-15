<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\ArrangementInstrument;
use App\Models\Arrangement;
use App\Models\Instrument;

class ArrangementInstrumentFactory extends Factory
{
    protected $model = ArrangementInstrument::class;

    public function definition(): array
    {
        return [
            'arrangement_id' => Arrangement::factory(),
            'instrument_id' => Instrument::factory(),
        ];
    }
}

