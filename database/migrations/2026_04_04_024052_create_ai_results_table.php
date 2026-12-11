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
        Schema::create('ai_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alat_id')->constrained()->cascadeOnDelete();

            $table->string('status')->nullable();
            $table->string('komponen')->nullable();
            $table->text('penyebab')->nullable();
            $table->text('rekomendasi')->nullable();

            $table->date('tanggal_prediksi')->nullable();
            $table->string('prioritas')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ai_results');
    }
};
