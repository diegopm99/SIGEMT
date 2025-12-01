<?php

namespace Database\Seeders;

use App\Models\BienComponente;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BienComponenteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        BienComponente::factory()->count(50)->create();
    }
}
