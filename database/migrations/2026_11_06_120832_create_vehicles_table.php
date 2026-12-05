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
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('code', 50)->unique();
            $table->string('plate', 10)->unique();
            $table->unsignedSmallInteger('year');
            $table->unsignedSmallInteger('occupant_capacity');
            $table->decimal('load_capacity', 10, 2);
            $table->decimal('fuel_capacity', 10, 2);
            $table->decimal('compaction_capacity', 10, 2);
            $table->text('description')->nullable();
            $table->boolean('status')->default(true);
            $table->foreignId('brand_id')->constrained('brands');
            $table->foreignId('model_id')->constrained('brandmodels');
            $table->foreignId('type_id')->constrained('vehicletypes');
            $table->foreignId('color_id')->constrained('vehiclecolors');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
