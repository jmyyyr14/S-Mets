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
        Schema::table('alats', function (Blueprint $table) {

            $table->date('ai_tanggal_prediksi')->nullable()->after('interval_maintenance');
            $table->integer('ai_interval')->nullable()->after('ai_tanggal_prediksi');
            $table->integer('ai_skor')->nullable()->after('ai_interval');
            $table->string('ai_status')->nullable()->after('ai_skor');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('alats', function (Blueprint $table) {
            //
        });
    }
};
