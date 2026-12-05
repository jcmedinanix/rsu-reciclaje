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
        Schema::table('users', function (Blueprint $table) {
            $table->string('lastname', 100)->nullable();
            $table->string('dni', 8)->nullable()->unique();
            $table->date('birthdate')->nullable();
            $table->string('phone', 15)->nullable();
            $table->string('license', 20)->nullable();
            $table->string('address')->nullable();
            $table->boolean('status')->default(true);
            $table->unsignedBigInteger('usertype_id')->nullable()->index();
        });
    }

public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['lastname', 'dni', 'birthdate', 'phone', 'license', 'address', 'status', 'usertype_id']);
        });
    }
};
