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
        Schema::create('maintenance_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alat_id')->constrained('alats')->onDelete('cascade');
            $table->string('jenis_kegiatan');        // kalibrasi, pembersihan, penggantian komponen
            $table->integer('interval_hari');         // 30, 90, 180, 365
            $table->date('terakhir_dilakukan');
            $table->date('jadwal_berikutnya')->virtualAs('DATE_ADD(terakhir_dilakukan, INTERVAL interval_hari DAY)');
            $table->string('dilakukan_oleh')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maintenance_schedules');
    }
};
