<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('maintenancedays', function (Blueprint $table) {
            $table->id();
            $table->foreignId('timetable_id')->constrained('maintenancetimetables')->cascadeOnDelete();
            $table->date('date');
            $table->text('observation')->nullable();
            $table->string('image', 1000)->nullable();
            $table->string('status', 15)->default('pendiente'); // pendiente, realizado, no_realizado
            $table->timestamps();

            $table->unique(['timetable_id', 'date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maintenancedays');
    }
};
