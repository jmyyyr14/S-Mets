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
        //
        Schema::table('logbook_details', function (Blueprint $table) {

            $table->dropColumn(['suhu', 'getaran', 'jam_operasi', 'tanggal']);

            $table->string('fasilitas')->nullable();
            $table->string('lokasi')->nullable();
            $table->time('waktu_start')->nullable();
            $table->time('waktu_stop')->nullable();
            $table->text('kendala')->nullable();
            $table->text('keterangan')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
