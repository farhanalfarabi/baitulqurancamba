<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Santri extends Model
{
    protected $table = 'santri';

    protected $fillable = [
        'pendaftaran_id',
        'nama_lengkap',
        'jenjang',
        'program',
        'tahun_masuk',
        'status',
        'foto_santri',
        'jenis_kelamin',
        'tanggal_lahir',
        'tempat_lahir',
        'alamat',
        'hp_santri',
        'nama_ayah',
        'hp_ayah',
        'nama_ibu',
        'hp_ibu',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(Pendaftaran::class);
    }

    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }

    public function scopeAlumni($query)
    {
        return $query->where('status', 'alumni');
    }

    public function scopeByJenjang($query, string $jenjang)
    {
        return $query->where('jenjang', $jenjang);
    }

    public static function createFromPendaftaran(Pendaftaran $pendaftaran, string $jenjang = 'SMP', string $program = 'Regular', ?string $tahunMasuk = null): self
    {
        return self::create([
            'pendaftaran_id' => $pendaftaran->id,
            'nama_lengkap' => $pendaftaran->nama_lengkap,
            'jenjang' => $jenjang,
            'program' => $program,
            'tahun_masuk' => $tahunMasuk ?? date('Y'),
            'status' => 'aktif',
            'jenis_kelamin' => $pendaftaran->jenis_kelamin,
            'tanggal_lahir' => $pendaftaran->tanggal_lahir,
            'tempat_lahir' => $pendaftaran->tempat_lahir,
            'alamat' => $pendaftaran->alamat,
            'hp_santri' => $pendaftaran->hp_santri,
            'nama_ayah' => $pendaftaran->nama_ayah,
            'hp_ayah' => $pendaftaran->hp_ayah,
            'nama_ibu' => $pendaftaran->nama_ibu,
            'hp_ibu' => $pendaftaran->hp_ibu,
        ]);
    }
}
