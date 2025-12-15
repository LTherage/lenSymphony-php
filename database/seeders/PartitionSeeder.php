<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Partition;

class PartitionSeeder extends Seeder
{
    public function run(): void
    {
        Partition::factory()->count(6)->create();
    }
}
