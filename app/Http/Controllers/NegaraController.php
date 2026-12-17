<?php

namespace App\Http\Controllers;

use App\Models\Daftar;
use App\Models\Negara;
use App\Services\CountryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class NegaraController extends Controller
{
    public function index()
    {
        $query = Negara::with('daftar')->withCount('kunjungan');

        if (! auth()->user()->isAdmin()) {
            $query->whereHas('daftar', function ($q) {
                $q->where('user_id', auth()->id());
            });
        }

        $negaras = $query->get();

        return view('negara.index', compact('negaras'));
    }

    public function cari(Request $request, CountryService $country)
    {
        $hasil = null;
        $daftars = Daftar::where('user_id', auth()->id())->get();

        if ($request->filled('q')) {
            $hasil = $country->cari($request->q);

            if ($hasil === null) {
                return back()->with('error', 'REST Countries sedang tidak bisa dihubungi. Coba lagi nanti.');
            }
        }

        return view('negara.cari', compact('hasil', 'daftars'));
    }

    public function simpan(Request $request, CountryService $country)
    {
        $data = $request->validate([
            'daftar_id' => 'required|exists:daftar,id',
            'kode' => 'required|string|size:3',
        ], [
            'daftar_id.required' => 'Pilih daftar perjalanan dulu.',
            'daftar_id.exists' => 'Daftar perjalanan tidak ditemukan.',
            'kode.required' => 'Kode negara wajib ada.',
            'kode.size' => 'Kode negara harus 3 huruf.',
        ]);

        $daftar = Daftar::findOrFail($data['daftar_id']);
        Gate::authorize('kelola-daftar', $daftar);

        $api = $country->detail($data['kode']);
        if (! $api) {
            return back()->with('error', 'Negara tidak ditemukan di REST Countries.');
        }

        if ($daftar->negara()->where('kode', $api['kode'])->exists()) {
            return back()->with('error', 'Negara ' . $api['nama'] . ' sudah ada di daftar ini.');
        }

        $daftar->negara()->create([
            'kode' => $api['kode'],
            'nama' => $api['nama'],
            'ibu_kota' => $api['ibu_kota'],
            'bendera' => $api['bendera'],
            'region' => $api['region'],
            'populasi' => $api['populasi'],
            'mata_uang' => $api['mata_uang'],
        ]);

        return redirect()->route('daftar.show', $daftar)
            ->with('success', 'Negara ' . $api['nama'] . ' disimpan ke daftar.');
    }

    public function edit(Negara $negara)
    {
        Gate::authorize('kelola-negara', $negara);

        return view('negara.edit', compact('negara'));
    }

    public function update(Request $request, Negara $negara)
    {
        Gate::authorize('kelola-negara', $negara);

        $data = $request->validate([
            'status' => 'required|in:rencana,dikunjungi',
            'catatan' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status tidak valid.',
            'foto.image' => 'Foto harus berupa gambar.',
            'foto.mimes' => 'Foto harus berformat JPG atau PNG.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        if ($request->hasFile('foto')) {
            if ($negara->foto) {
                Storage::disk('public')->delete($negara->foto);   // buang file lama dulu
            }

            $data['foto'] = $request->file('foto')->store('foto-negara', 'public');
        }

        $negara->update($data);

        return redirect()->route('daftar.show', $negara->daftar_id)->with('success', 'Data negara berhasil diperbarui.');
    }

    public function destroy(Negara $negara)
    {
        Gate::authorize('kelola-negara', $negara);

        if ($negara->foto) {
            Storage::disk('public')->delete($negara->foto);
        }

        $daftar_id = $negara->daftar_id;
        $negara->delete();

        return redirect()->route('daftar.show', $daftar_id)->with('success', 'Negara berhasil dihapus dari daftar.');
    }
}
