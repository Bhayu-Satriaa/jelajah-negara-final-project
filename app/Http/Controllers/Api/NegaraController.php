<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\NegaraResource;
use App\Models\Negara;

class NegaraController extends Controller
{
    public function index()
    {
        $negaras = Negara::with('daftar')->withCount('kunjungan')->get();

        return NegaraResource::collection($negaras);
    }

    public function show(Negara $negara)
    {
        $negara->load('daftar')->loadCount('kunjungan');

        return new NegaraResource($negara);
    }
}
