<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Negara;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class KunjunganController extends Controller
{
    public function index()
    {
        $query = Kunjungan::with('negara.daftar')->latest('tanggal');

        if (! auth()->user()->isAdmin()) {
            $query->whereHas('negara.daftar', function ($q) {
                $q->where('user_id', auth()->id());
            });
        }

        $kunjungans = $query->get();

        return view('kunjungan.index', compact('kunjungans'));
    }

    public function create()
    {
        $negaras = Negara::with('daftar')->whereHas('daftar', function ($q) {
            $q->where('user_id', auth()->id());
        })->get();

        return view('kunjungan.create', compact('negaras'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'negara_id' => 'required|exists:negara,id',
            'tanggal' => 'required|date',
            'rating' => 'required|integer|min:1|max:5',
            'catatan' => 'nullable|string',
        ], [
            'negara_id.required' => 'Pilih negara dulu.',
            'negara_id.exists' => 'Negara tidak ditemukan.',
            'tanggal.required' => 'Tanggal kunjungan wajib diisi.',
            'tanggal.date' => 'Tanggal tidak valid.',
            'rating.required' => 'Rating wajib diisi.',
            'rating.min' => 'Rating minimal 1.',
            'rating.max' => 'Rating maksimal 5.',
        ]);

        $negara = Negara::findOrFail($data['negara_id']);
        Gate::authorize('kelola-negara', $negara);

        $negara->kunjungan()->create($data);

        return redirect()->route('kunjungan.index')->with('success', 'Catatan kunjungan berhasil ditambahkan.');
    }

    public function edit(Kunjungan $kunjungan)
    {
        Gate::authorize('kelola-negara', $kunjungan->negara);

        $negaras = Negara::with('daftar')->whereHas('daftar', function ($q) {
            $q->where('user_id', auth()->id());
        })->get();

        return view('kunjungan.edit', compact('kunjungan', 'negaras'));
    }

    public function update(Request $request, Kunjungan $kunjungan)
    {
        Gate::authorize('kelola-negara', $kunjungan->negara);

        $data = $request->validate([
            'negara_id' => 'required|exists:negara,id',
            'tanggal' => 'required|date',
            'rating' => 'required|integer|min:1|max:5',
            'catatan' => 'nullable|string',
        ], [
            'negara_id.required' => 'Pilih negara dulu.',
            'negara_id.exists' => 'Negara tidak ditemukan.',
            'tanggal.required' => 'Tanggal kunjungan wajib diisi.',
            'tanggal.date' => 'Tanggal tidak valid.',
            'rating.required' => 'Rating wajib diisi.',
            'rating.min' => 'Rating minimal 1.',
            'rating.max' => 'Rating maksimal 5.',
        ]);

        $negara = Negara::findOrFail($data['negara_id']);
        Gate::authorize('kelola-negara', $negara);

        $kunjungan->update($data);

        return redirect()->route('kunjungan.index')->with('success', 'Catatan kunjungan berhasil diperbarui.');
    }

    public function destroy(Kunjungan $kunjungan)
    {
        Gate::authorize('kelola-negara', $kunjungan->negara);

        $kunjungan->delete();

        return redirect()->route('kunjungan.index')->with('success', 'Catatan kunjungan berhasil dihapus.');
    }
}
