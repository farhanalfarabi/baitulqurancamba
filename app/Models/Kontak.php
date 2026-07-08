<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kontak extends Model
{
    protected $fillable = [
        'nama_wali',
        'no_telepon',
        'program_diminati',
        'pesan',
        'status',
    ];

    public function scopeBaru($query)
    {
        return $query->where('status', 'baru');
    }

    public function scopeDibaca($query)
    {
        return $query->where('status', 'dibaca');
    }

    public function scopeDitindaklanjuti($query)
    {
        return $query->where('status', 'ditindaklanjuti');
    }

    public function getStatusBadgeClass(): string
    {
        return match ($this->status) {
            'baru' => 'bg-yellow-100 text-yellow-800',
            'dibaca' => 'bg-blue-100 text-blue-800',
            'ditindaklanjuti' => 'bg-green-100 text-green-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }
}
