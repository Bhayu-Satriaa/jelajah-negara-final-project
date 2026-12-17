@extends('layouts.app')

@section('title', 'Negara Tersimpan')

@section('content')
<div class="page-head">
    <div>
        <p class="eyebrow">Koleksi</p>
        <h1>Negara Tersimpan</h1>
        <p class="lede">Semua negara yang sudah kamu simpan dari REST Countries, lengkap dengan statusnya.</p>
    </div>
    <div class="actions">
        <a href="{{ route('negara.cari') }}" class="btn btn-accent">Cari Negara</a>
    </div>
</div>

<section class="section">
    <div class="list">
        @forelse ($negaras as $item)
        <div class="row row-negara">
            <div>
                @if ($item->bendera)
                    <img src="{{ $item->bendera }}" alt="Bendera {{ $item->nama }}" class="flag">
                @endif
            </div>
            <div>
                <h2 class="item-title">{{ $item->nama }}</h2>
                <p class="item-sub mono">{{ $item->kode }} · {{ $item->ibu_kota ?? '-' }}</p>
            </div>
            <div>
                <span class="meta-label">Daftar</span>
                <span class="meta-value">{{ $item->daftar->nama_daftar }}</span>
            </div>
            <div>
                <span class="status status-{{ $item->status }}">{{ $item->status === 'dikunjungi' ? 'Dikunjungi' : 'Rencana' }}</span>
            </div>
            <div>
                <span class="meta-label">Kunjungan</span>
                <span class="meta-value num">{{ $item->kunjungan_count }} kali</span>
            </div>
            <div class="row-actions">
                <a href="{{ route('negara.edit', $item) }}" class="btn btn-sm btn-ghost">Edit</a>
            </div>
        </div>
        @empty
        <p class="empty">Belum ada negara tersimpan. Mulai dari <a href="{{ route('negara.cari') }}">Cari Negara</a>.</p>
        @endforelse
    </div>
</section>
@endsection
