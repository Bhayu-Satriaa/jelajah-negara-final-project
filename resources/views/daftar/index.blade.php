@extends('layouts.app')

@section('title', 'Daftar Perjalanan')

@section('content')
<div class="page-head">
    <div>
        <p class="eyebrow">Koleksi</p>
        <h1>Daftar Perjalanan</h1>
        <p class="lede">Kelompokkan negara yang mau dikunjungi ke dalam daftar sesuai tema perjalanan.</p>
    </div>
    <div class="actions">
        <a href="{{ route('daftar.create') }}" class="btn btn-accent">Tambah Daftar</a>
    </div>
</div>

<section class="section">
    <div class="list">
        @forelse ($daftars as $item)
        <div class="row row-daftar">
            <span class="idx">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
            <div>
                <h2 class="item-title">{{ $item->nama_daftar }}</h2>
                <p class="item-sub">{{ $item->deskripsi ?? 'Tidak ada deskripsi.' }}</p>
            </div>
            <div>
                <span class="meta-label">Pemilik</span>
                <span class="meta-value">{{ $item->user->name }}</span>
            </div>
            <div>
                <span class="meta-label">Negara</span>
                <span class="meta-value num">{{ $item->negara_count }}</span>
            </div>
            <div class="row-actions">
                <a href="{{ route('daftar.show', $item) }}" class="btn btn-sm btn-ghost">Lihat</a>
                <a href="{{ route('daftar.edit', $item) }}" class="btn btn-sm btn-ghost">Edit</a>
                <form action="{{ route('daftar.destroy', $item) }}" method="POST"
                      onsubmit="return confirm('Yakin hapus daftar ini? Semua negara di dalamnya ikut terhapus.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </div>
        </div>
        @empty
        <p class="empty">Belum ada daftar perjalanan. <a href="{{ route('daftar.create') }}">Buat daftar pertama</a>.</p>
        @endforelse
    </div>
</section>
@endsection
