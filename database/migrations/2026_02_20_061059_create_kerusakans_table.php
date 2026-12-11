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
        Schema::create('kerusakans', function (Blueprint $table) {
            $table->id();

            // Relasi alat
            $table->foreignId('alat_id')->constrained()->cascadeOnDelete();

            // Data kejadian
            $table->date('tanggal_kerusakan');

            // Pelapor
            $table->string('pelapor')->nullable();

            // Gejala kerusakan
            $table->text('gejala');

            // Tingkat kerusakan (buat prioritas AI)
            $table->enum('tingkat', [
                'ringan',
                'sedang',
                'berat',
                'kritis'
            ])->default('sedang');

            // Status penanganan
            $table->enum('status', [
                'belum_ditangani',
                'diproses',
                'selesai'
            ])->default('belum_ditangani');

            // Downtime alat (optional tapi penting)
            $table->integer('downtime_jam')->nullable();

            // Estimasi kerugian
            $table->bigInteger('estimasi_biaya')->nullable();

            // Foto bukti kerusakan
            $table->string('foto')->nullable();

            // Catatan tambahan
            $table->text('catatan')->nullable();

            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kerusakans');
    }
};
