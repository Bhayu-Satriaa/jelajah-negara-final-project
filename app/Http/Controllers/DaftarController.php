<?php

namespace App\Http\Controllers;

use App\Models\Daftar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class DaftarController extends Controller
{
    public function index()
    {
        $query = Daftar::with('user')->withCount('negara');

        if (! auth()->user()->isAdmin()) {
            $query->where('user_id', auth()->id());
        }

        $daftars = $query->get();

        return view('daftar.index', compact('daftars'));
    }

    public function create()
    {
        return view('daftar.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_daftar' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
        ], [
            'nama_daftar.required' => 'Nama daftar wajib diisi.',
            'nama_daftar.max' => 'Nama daftar maksimal 100 karakter.',
        ]);

        $data['user_id'] = auth()->id();

        Daftar::create($data);

        return redirect()->route('daftar.index')->with('success', 'Daftar perjalanan berhasil dibuat.');
    }

    public function show(Daftar $daftar)
    {
        Gate::authorize('kelola-daftar', $daftar);

        $daftar->load('negara.kunjungan');

        return view('daftar.show', compact('daftar'));
    }

    public function edit(Daftar $daftar)
    {
        Gate::authorize('kelola-daftar', $daftar);

        return view('daftar.edit', compact('daftar'));
    }

    public function update(Request $request, Daftar $daftar)
    {
        Gate::authorize('kelola-daftar', $daftar);

        $data = $request->validate([
            'nama_daftar' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
        ], [
            'nama_daftar.required' => 'Nama daftar wajib diisi.',
            'nama_daftar.max' => 'Nama daftar maksimal 100 karakter.',
        ]);

        $daftar->update($data);

        return redirect()->route('daftar.show', $daftar)->with('success', 'Daftar perjalanan berhasil diperbarui.');
    }

    public function destroy(Daftar $daftar)
    {
        Gate::authorize('kelola-daftar', $daftar);

        $daftar->delete();

        return redirect()->route('daftar.index')->with('success', 'Daftar perjalanan berhasil dihapus.');
    }
}
