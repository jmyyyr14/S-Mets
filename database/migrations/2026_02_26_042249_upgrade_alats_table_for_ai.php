<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('alats', function (Blueprint $table) {

            $table->string('merek')->nullable();
            $table->string('tipe')->nullable();
            $table->string('serial_number')->nullable();
            $table->integer('tahun_pembuatan')->nullable();
            $table->integer('jumlah_unit')->nullable();
            $table->integer('kondisi_persen')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('alats', function (Blueprint $table) {

            $table->dropColumn([
                'merek',
                'tipe',
                'serial_number',
                'tahun_pembuatan',
                'jumlah_unit',
                'kondisi_persen'
            ]);
        });
    }
};
