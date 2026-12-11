<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenances', function (Blueprint $table) {
            $table->id();

            // relasi ke alat
            $table->foreignId('alat_id')
                ->constrained('alats')
                ->cascadeOnDelete();

            $table->date('tanggal_maintenance');

            $table->enum('jenis_maintenance', [
                'rutin',
                'preventif',
                'inspeksi',
                'perbaikan'
            ]);

            $table->string('teknisi')->nullable();
            $table->text('catatan')->nullable();

            $table->enum('kondisi_setelah', [
                'baik',
                'perlu_cek',
                'rusak'
            ])->default('baik');

            // opsional tapi bagus buat analitik nanti
            $table->integer('durasi')->nullable(); // menit
            $table->decimal('biaya', 12, 2)->nullable();
            $table->string('foto')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenances');
    }
};
