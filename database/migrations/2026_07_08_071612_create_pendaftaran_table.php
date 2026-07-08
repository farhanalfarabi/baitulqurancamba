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
        Schema::create('pendaftaran', function (Blueprint $table) {
            $table->id();
            $table->string('no_pendaftaran', 20)->unique();
            $table->enum('status', ['menunggu', 'diterima', 'ditolak'])->default('menunggu');

            // Data Santri
            $table->string('nama_lengkap');
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan']);
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->text('alamat');
            $table->string('asal_sekolah');
            $table->string('nik_santri', 16)->nullable();
            $table->string('hp_santri', 20)->nullable();

            // Data Ayah
            $table->string('nama_ayah');
            $table->string('hp_ayah', 20);
            $table->string('pekerjaan_ayah');
            $table->string('penghasilan_ayah', 50);

            // Data Ibu
            $table->string('nama_ibu');
            $table->string('hp_ibu', 20);
            $table->string('pekerjaan_ibu');
            $table->string('penghasilan_ibu', 50);

            // Data Tambahan
            $table->string('tinggal_bersama');
            $table->text('riwayat_mengaji');
            $table->string('hafalan_quran');
            $table->text('hobi')->nullable();
            $table->text('prestasi');

            // File Uploads
            $table->string('foto_kk')->nullable();
            $table->string('foto_transkrip')->nullable();
            $table->string('rekaman_maryam')->nullable();
            $table->string('foto_keluarga')->nullable();
            $table->string('bukti_transfer')->nullable();

            // Meta Data
            $table->string('nama_pengisi');
            $table->boolean('persetujuan')->default(false);
            $table->boolean('konfirmasi_bayar')->default(false);

            // Admin Fields
            $table->text('catatan_admin')->nullable();
            $table->timestamp('tanggal_verifikasi')->nullable();

            $table->timestamps();

            // Indexes
            $table->index('status');
            $table->index('created_at');
            $table->index('no_pendaftaran');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pendaftaran');
    }
};
