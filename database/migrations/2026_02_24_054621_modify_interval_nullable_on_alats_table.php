<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('alats', function (Blueprint $table) {
            $table->integer('interval_maintenance')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('alats', function (Blueprint $table) {
            $table->integer('interval_maintenance')->nullable(false)->change();
        });
    }
};
