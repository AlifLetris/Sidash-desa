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
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->string('rw'); // e.g. 'RW 01'
            $table->string('area_name')->nullable(); // e.g. 'Dusun Krajan Timur'
            $table->string('days'); // e.g. 'Senin & Kamis'
            $table->string('time_slot'); // e.g. '07:30 - 10:00 WIB'
            $table->string('waste_type')->default('Sampah Rumah Tangga (Organik & Anorganik)');
            $table->string('officer_name')->default('Tim Armada Kebersihan Desa');
            $table->string('status')->default('Aktif');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
