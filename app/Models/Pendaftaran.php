<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pendaftaran extends Model
{
    protected $table = 'pendaftaran';

    protected $fillable = [
        'no_pendaftaran',
        'status',
        'nama_lengkap',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'asal_sekolah',
        'nik_santri',
        'hp_santri',
        'nama_ayah',
        'hp_ayah',
        'pekerjaan_ayah',
        'penghasilan_ayah',
        'nama_ibu',
        'hp_ibu',
        'pekerjaan_ibu',
        'penghasilan_ibu',
        'tinggal_bersama',
        'riwayat_mengaji',
        'hafalan_quran',
        'hobi',
        'prestasi',
        'foto_kk',
        'foto_transkrip',
        'rekaman_maryam',
        'foto_keluarga',
        'bukti_transfer',
        'nama_pengisi',
        'persetujuan',
        'konfirmasi_bayar',
        'catatan_admin',
        'tanggal_verifikasi',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'persetujuan' => 'boolean',
        'konfirmasi_bayar' => 'boolean',
        'tanggal_verifikasi' => 'datetime',
    ];

    public function santri(): HasOne
    {
        return $this->hasOne(Santri::class);
    }

    public function scopeMenunggu($query)
    {
        return $query->where('status', 'menunggu');
    }

    public function scopeDiterima($query)
    {
        return $query->where('status', 'diterima');
    }

    public function scopeDitolak($query)
    {
        return $query->where('status', 'ditolak');
    }

    public function getStatusBadgeClass(): string
    {
        return match($this->status) {
            'menunggu' => 'bg-yellow-100 text-yellow-800',
            'diterima' => 'bg-green-100 text-green-800',
            'ditolak' => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    public static function generateNoPendaftaran(): string
    {
        $year = date('Y');
        $prefix = "BQC-{$year}-";

        $lastPendaftaran = self::where('no_pendaftaran', 'like', "{$prefix}%")
            ->orderBy('no_pendaftaran', 'desc')
            ->first();

        if ($lastPendaftaran) {
            $lastNumber = (int) substr($lastPendaftaran->no_pendaftaran, -4);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return $prefix . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }
}
