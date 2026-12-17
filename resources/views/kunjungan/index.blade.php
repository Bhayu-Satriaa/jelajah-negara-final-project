@extends('layouts.app')

@section('title', 'Kunjungan')

@section('content')
<div class="page-head">
    <div>
        <p class="eyebrow">Jurnal</p>
        <h1>Catatan Kunjungan</h1>
        <p class="lede">Riwayat kunjungan ke negara tersimpan, lengkap dengan tanggal, rating, dan cerita singkatnya.</p>
    </div>
    <div class="actions">
        <a href="{{ route('kunjungan.create') }}" class="btn btn-accent">Tambah Kunjungan</a>
    </div>
</div>

<section class="section">
    <div class="list">
        @forelse ($kunjungans as $item)
        <div class="row row-kunjungan">
            <span class="idx">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
            <div>
                <h2 class="item-title">{{ $item->negara->nama }}</h2>
                <p class="item-sub">{{ $item->negara->daftar->nama_daftar }}</p>
            </div>
            <div>
                <span class="meta-label">Tanggal</span>
                <span class="meta-value mono">{{ $item->tanggal }}</span>
            </div>
            <div>
                <span class="meta-label">Rating</span>
                <span class="meta-value num">{{ $item->rating }} / 5</span>
            </div>
            <p class="item-sub" style="margin:0">{{ $item->catatan ?? '-' }}</p>
            <div class="row-actions">
                <a href="{{ route('kunjungan.edit', $item) }}" class="btn btn-sm btn-ghost">Edit</a>
                <form action="{{ route('kunjungan.destroy', $item) }}" method="POST"
                      onsubmit="return confirm('Yakin hapus catatan kunjungan ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </div>
        </div>
        @empty
        <p class="empty">Belum ada catatan kunjungan. <a href="{{ route('kunjungan.create') }}">Tambah kunjungan pertama</a>.</p>
        @endforelse
    </div>
</section>
@endsection
