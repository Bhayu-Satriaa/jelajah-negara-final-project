<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Daftar extends Model
{
    protected $table = 'daftar';

    protected $fillable = ['user_id', 'nama_daftar', 'deskripsi'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function negara()
    {
        return $this->hasMany(Negara::class);
    }
}
