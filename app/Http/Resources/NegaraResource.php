<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NegaraResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'kode' => $this->kode,
            'nama' => $this->nama,
            'ibu_kota' => $this->ibu_kota,
            'bendera' => $this->bendera,
            'region' => $this->region,
            'populasi' => $this->populasi,
            'mata_uang' => $this->mata_uang,
            'status' => $this->status,
            'catatan' => $this->catatan,
            'foto_url' => $this->foto ? asset('storage/' . $this->foto) : null,
            'daftar' => $this->daftar->nama_daftar,
            'jumlah_kunjungan' => $this->kunjungan_count,
        ];
    }
}
