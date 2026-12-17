<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Negara extends Model
{
    protected $table = 'negara';

    protected $fillable = [
        'daftar_id', 'kode', 'nama', 'ibu_kota', 'bendera',
        'region', 'populasi', 'mata_uang', 'status', 'catatan', 'foto',
    ];

    public function daftar()
    {
        return $this->belongsTo(Daftar::class);
    }

    public function kunjungan()
    {
        return $this->hasMany(Kunjungan::class);
    }

    /**
     * URL foto siap pakai: mendukung file lokal (storage/app/public) dan URL Vercel Blob.
     */
    public function getFotoUrlAttribute(): ?string
    {
        if (! $this->foto) {
            return null;
        }

        return str_starts_with($this->foto, 'http')
            ? $this->foto
            : asset('storage/' . $this->foto);
    }
}
