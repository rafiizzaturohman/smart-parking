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
        // Ubah precision kolom temperature
        Schema::table('dht_readings', function (Blueprint $table) {
            $table->decimal('temperature', 5, 2)->nullable()->change();
            $table->decimal('humidity', 5, 2)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Kembalikan ke decimal tanpa precision (opsional)
        // Atau kembalikan ke precision default
        Schema::table('dht_readings', function (Blueprint $table) {
            $table->decimal('temperature')->nullable()->change();
            $table->decimal('humidity')->nullable()->change();
        });
    }
};