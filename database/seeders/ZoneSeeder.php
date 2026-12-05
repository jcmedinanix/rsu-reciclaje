<?php

namespace Database\Seeders;

use App\Models\Zone;
use Illuminate\Database\Seeder;

class ZoneSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Zona Norte', 'Zona Sur', 'Zona Centro'] as $name) {
            Zone::firstOrCreate(['name' => $name], ['status' => 1]);
        }
    }
}