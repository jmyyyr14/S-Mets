<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('performa_alat', function (Blueprint $table) {
            $table->id();

            $table->foreignId('alat_id')
                ->constrained('alats')
                ->onDelete('cascade');

            $table->date('tanggal')->nullable();

            $table->integer('operasi_terputus')->nullable();
            $table->float('serviceability')->nullable();

            $table->integer('jam_operasional')->nullable();
            $table->integer('jumlah_unit')->nullable();
            $table->integer('hari_dalam_bulan')->nullable();
            $table->integer('jam_operasional_bulanan')->nullable();

            $table->text('keterangan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('performa_alat');
    }
};
