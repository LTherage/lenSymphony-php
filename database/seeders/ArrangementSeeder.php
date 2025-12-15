<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Arrangement;

class ArrangementSeeder extends Seeder
{
    public function run(): void
    {
        Arrangement::factory()->count(6)->create();
    }
}
