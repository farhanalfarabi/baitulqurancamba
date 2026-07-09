<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('santri', function (Blueprint $table) {
            $table->string('nama_ayah')->nullable()->change();
            $table->string('hp_ayah', 20)->nullable()->change();
            $table->string('nama_ibu')->nullable()->change();
            $table->string('hp_ibu', 20)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('santri', function (Blueprint $table) {
            $table->string('nama_ayah')->nullable(false)->change();
            $table->string('hp_ayah', 20)->nullable(false)->change();
            $table->string('nama_ibu')->nullable(false)->change();
            $table->string('hp_ibu', 20)->nullable(false)->change();
        });
    }
};
