<?php

namespace Database\Seeders;
use App\Models\Usertype;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UsertypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Usertype::insert([
            ['name' => 'Conductor', 'description' => 'Personal autorizado para conducir vehículos', 'protected' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Ayudante',  'description' => 'Personal de apoyo en la recolección',        'protected' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
