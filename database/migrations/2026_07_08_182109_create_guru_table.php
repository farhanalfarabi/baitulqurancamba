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
        Schema::create('guru', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lengkap');
            $table->string('bidang_mengajar');
            $table->enum('jenis_guru', ['Agama', 'Umum']);
            $table->string('no_hp', 20);
            $table->enum('status', ['Aktif', 'Tidak Aktif'])->default('Aktif');
            $table->string('foto_guru')->nullable();
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan']);
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->text('alamat');
            $table->string('bank')->nullable();
            $table->string('no_rekening')->nullable();
            $table->string('pendidikan_terakhir');
            $table->date('tanggal_bergabung');
            $table->string('email')->nullable();
            $table->timestamps();

            $table->index('status');
            $table->index('jenis_guru');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('guru');
    }
};
