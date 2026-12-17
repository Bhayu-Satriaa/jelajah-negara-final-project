<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kunjungan extends Model
{
    protected $table = 'kunjungan';

    protected $fillable = ['negara_id', 'tanggal', 'rating', 'catatan'];

    public function negara()
    {
        return $this->belongsTo(Negara::class);
    }
}
