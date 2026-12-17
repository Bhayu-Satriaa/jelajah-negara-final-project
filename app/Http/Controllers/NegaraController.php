<?php

namespace App\Http\Controllers;

use App\Models\Daftar;
use App\Models\Negara;
use App\Services\CountryService;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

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

    public function show(Negara $negara)
    {
        Gate::authorize('kelola-negara', $negara);

        return redirect()->route('daftar.show', $negara->daftar_id);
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
            try {
                $fotoBaru = $this->simpanFoto($request->file('foto'));
            } catch (Throwable $e) {
                return back()->with('error', 'Foto gagal diunggah ke penyimpanan. Coba lagi.');
            }

            $this->hapusFoto($negara->foto);   // buang foto lama
            $data['foto'] = $fotoBaru;
        }

        $negara->update($data);

        return redirect()->route('daftar.show', $negara->daftar_id)->with('success', 'Data negara berhasil diperbarui.');
    }

    public function destroy(Negara $negara)
    {
        Gate::authorize('kelola-negara', $negara);

        $this->hapusFoto($negara->foto);

        $daftar_id = $negara->daftar_id;
        $negara->delete();

        return redirect()->route('daftar.show', $daftar_id)->with('success', 'Negara berhasil dihapus dari daftar.');
    }

    /**
     * Simpan foto: Vercel Blob bila BLOB_READ_WRITE_TOKEN ada, selain itu disk public lokal.
     */
    private function simpanFoto(UploadedFile $file): string
    {
        $token = config('services.vercel_blob.token');

        if (! $token) {
            return $file->store('foto-negara', 'public');
        }

        $pathname = 'foto-negara/' . Str::random(20) . '.' . strtolower($file->getClientOriginalExtension());

        $res = Http::withToken($token)
            ->withHeaders([
                'x-api-version' => '13',
                'x-vercel-blob-access' => 'public',
                'x-add-random-suffix' => '1',
                'x-content-type' => $file->getMimeType(),
            ])
            ->withBody(file_get_contents($file->getRealPath()), $file->getMimeType())
            ->put('https://vercel.com/api/blob/?pathname=' . urlencode($pathname));

        if ($res->failed() || ! $res->json('url')) {
            throw new RuntimeException('Upload Vercel Blob gagal: HTTP ' . $res->status());
        }

        return $res->json('url');
    }

    /**
     * Hapus foto lama: URL Vercel Blob atau file lokal di disk public.
     */
    private function hapusFoto(?string $foto): void
    {
        if (! $foto) {
            return;
        }

        if (str_starts_with($foto, 'http')) {
            $token = config('services.vercel_blob.token');
            if (! $token) {
                return;
            }

            try {
                Http::withToken($token)
                    ->withHeaders(['x-api-version' => '13'])
                    ->post('https://vercel.com/api/blob/delete', ['urls' => [$foto]]);
            } catch (Throwable $e) {
                // foto baru tetap tersimpan walau penghapusan foto lama gagal
            }

            return;
        }

        Storage::disk('public')->delete($foto);
    }
}
