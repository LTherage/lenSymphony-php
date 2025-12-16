<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UtilisateurSeeder::class,
            PartitionSeeder::class,
            ArrangementSeeder::class,
            InstrumentSeeder::class,
            ArrangementInstrumentSeeder::class,
            CommentaireSeeder::class,
            LikeSeeder::class,
        ]);
    }
}
