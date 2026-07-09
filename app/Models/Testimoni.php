<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimoni extends Model
{
    protected $table = 'testimoni';

    protected $fillable = [
        'nama',
        'peran',
        'isi',
        'jenis_kelamin',
        'aktif',
    ];

    protected $casts = [
        'aktif' => 'boolean',
    ];

    public function scopeAktif($query)
    {
        return $query->where('aktif', true);
    }

    public function getAvatarAttribute(): string
    {
        return $this->jenis_kelamin === 'Perempuan' ? 'images/akhwat.png' : 'images/ikhwan.png';
    }
}
