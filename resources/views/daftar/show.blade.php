@extends('layouts.app')

@section('title', $daftar->nama_daftar)

@section('content')
<div class="page-head">
    <div>
        <p class="eyebrow">Daftar Perjalanan · {{ $daftar->negara->count() }} negara</p>
        <h1>{{ $daftar->nama_daftar }}</h1>
        <p class="lede">{{ $daftar->deskripsi ?? 'Tidak ada deskripsi untuk daftar ini.' }}</p>
    </div>
    <div class="actions">
        <a href="{{ route('negara.cari') }}" class="btn btn-accent">Cari &amp; Simpan Negara</a>
        <a href="{{ route('daftar.edit', $daftar) }}" class="btn btn-ghost">Edit Daftar</a>
    </div>
</div>

<section class="section">
    <div class="list">
        @forelse ($daftar->negara as $item)
        <article class="country">
            <div class="country-head">
                <div>
                    @if ($item->bendera)
                        <img src="{{ $item->bendera }}" alt="Bendera {{ $item->nama }}" class="flag">
                    @endif
                </div>
                <div>
                    <h2 class="item-title">{{ $item->nama }}</h2>
                    <p class="item-sub"><span class="mono">{{ $item->kode }}</span> · {{ $item->kunjungan->count() }} catatan kunjungan</p>
                </div>
                <div class="row-actions">
                    <span class="status status-{{ $item->status }}">{{ $item->status === 'dikunjungi' ? 'Sudah dikunjungi' : 'Rencana' }}</span>
                    <a href="{{ route('negara.edit', $item) }}" class="btn btn-sm btn-ghost">Edit</a>
                    <form action="{{ route('negara.destroy', $item) }}" method="POST"
                          onsubmit="return confirm('Yakin hapus negara ini dari daftar?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </div>
            </div>

            <div class="country-meta">
                <div>
                    <span class="meta-label">Ibu Kota</span>
                    <span class="meta-value">{{ $item->ibu_kota ?? '-' }}</span>
                </div>
                <div>
                    <span class="meta-label">Region</span>
                    <span class="meta-value">{{ $item->region ?? '-' }}</span>
                </div>
                <div>
                    <span class="meta-label">Populasi</span>
                    <span class="meta-value num">{{ $item->populasi ? number_format($item->populasi, 0, ',', '.') : '-' }}</span>
                </div>
                <div>
                    <span class="meta-label">Mata Uang</span>
                    <span class="meta-value">{{ $item->mata_uang ?? '-' }}</span>
                </div>
            </div>

            @if ($item->catatan)
                <p class="country-note">“{{ $item->catatan }}”</p>
            @endif

            @if ($item->foto)
                <img src="{{ asset('storage/' . $item->foto) }}" alt="Foto {{ $item->nama }}" class="country-photo">
            @endif

            <div class="country-foot">
                <a href="{{ route('kunjungan.create') }}" class="btn btn-sm btn-ghost">Tambah Kunjungan</a>
                <a href="{{ route('kunjungan.index') }}" class="back-link">Lihat semua kunjungan</a>
            </div>
        </article>
        @empty
        <p class="empty">Belum ada negara di daftar ini. Cari lewat menu <a href="{{ route('negara.cari') }}">Cari Negara</a>.</p>
        @endforelse
    </div>

    <p style="margin-top:28px"><a href="{{ route('daftar.index') }}" class="back-link">Kembali ke Daftar Perjalanan</a></p>
</section>
@endsection
