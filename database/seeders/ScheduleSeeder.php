<?php

namespace Database\Seeders;

use App\Models\Schedule;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ScheduleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
        Schedule::insert([
            ['name' => 'Mañana', 'time_start' => '06:00', 'time_end' => '14:00', 'description' => 'Turno mañana', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Tarde',  'time_start' => '14:00', 'time_end' => '22:00', 'description' => 'Turno tarde',  'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Noche',  'time_start' => '22:00', 'time_end' => '06:00', 'description' => 'Turno noche',  'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
