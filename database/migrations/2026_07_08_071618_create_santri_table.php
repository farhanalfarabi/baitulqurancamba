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
        Schema::create('santri', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaftaran_id')->nullable()->constrained('pendaftaran')->onDelete('set null');

            // Basic Info
            $table->string('nama_lengkap');
            $table->enum('jenjang', ['SMP', 'SMA']);
            $table->enum('program', ['Tahfizh Intensif', 'Regular', 'Tahsin', 'Takhassus']);
            $table->string('tahun_masuk', 4);
            $table->enum('status', ['aktif', 'alumni'])->default('aktif');
            $table->string('foto_santri')->nullable();

            // Data from Pendaftaran (denormalized)
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan']);
            $table->date('tanggal_lahir');
            $table->string('tempat_lahir');
            $table->text('alamat');
            $table->string('hp_santri', 20)->nullable();
            $table->string('nama_ayah');
            $table->string('hp_ayah', 20);
            $table->string('nama_ibu');
            $table->string('hp_ibu', 20);

            $table->timestamps();

            // Indexes
            $table->index('status');
            $table->index('jenjang');
            $table->index('tahun_masuk');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('santri');
    }
};
