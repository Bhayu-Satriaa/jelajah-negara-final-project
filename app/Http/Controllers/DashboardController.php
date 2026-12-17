<?php

namespace App\Http\Controllers;

use App\Models\Daftar;
use App\Models\Kunjungan;
use App\Models\Negara;

class DashboardController extends Controller
{
    public function index()
    {
        $daftarIds = Daftar::where('user_id', auth()->id())->pluck('id');

        $jumlahDaftar = $daftarIds->count();
        $jumlahNegara = Negara::whereIn('daftar_id', $daftarIds)->count();
        $jumlahDikunjungi = Negara::whereIn('daftar_id', $daftarIds)->where('status', 'dikunjungi')->count();
        $jumlahKunjungan = Kunjungan::whereHas('negara', function ($q) use ($daftarIds) {
            $q->whereIn('daftar_id', $daftarIds);
        })->count();

        return view('dashboard', compact('jumlahDaftar', 'jumlahNegara', 'jumlahDikunjungi', 'jumlahKunjungan'));
    }
}
