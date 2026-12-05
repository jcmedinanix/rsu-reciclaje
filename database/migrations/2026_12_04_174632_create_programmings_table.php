<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('programmings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('staff_group_id')->nullable()->constrained('staff_groups')->nullOnDelete();
            $table->foreignId('zone_id')->constrained('zones');
            $table->foreignId('vehicle_id')->constrained('vehicles');
            $table->foreignId('schedule_id')->constrained('schedules');
            $table->foreignId('driver_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('date');
            $table->string('status', 20)->default('programado'); // programado, iniciado, finalizado
            $table->text('notes')->nullable();
            $table->string('batch', 40)->nullable();             // agrupa los días creados juntos
            $table->timestamps();

            $table->index(['date', 'schedule_id']);
        });

        Schema::create('programming_helper', function (Blueprint $table) {
            $table->id();
            $table->foreignId('programming_id')->constrained('programmings')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::create('programming_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('programming_id')->constrained('programmings')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 30);   // creada, modificada, finalizada, etc.
            $table->text('detail')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('programming_logs');
        Schema::dropIfExists('programming_helper');
        Schema::dropIfExists('programmings');
    }
};