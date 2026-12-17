@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<section class="hero">
    <p class="eyebrow">Catatan Perjalanan · REST Countries</p>
    <h1>Jelajah dunia, satu negara satu waktu.</h1>
    <p class="lede">
        Cari data negara dari REST Countries, simpan ke daftar perjalanan, lalu isi catatan, status, dan foto.
        Halo, {{ auth()->user()->name }}.
    </p>
    <div class="actions" style="margin-top:24px">
        <a href="{{ route('negara.cari') }}" class="btn btn-accent">Cari Negara</a>
        <a href="{{ route('daftar.index') }}" class="btn btn-ghost">Lihat Daftar</a>
    </div>

    <div class="stats">
        <div class="stat">
            <span class="stat-value">{{ $jumlahDaftar }}</span>
            <span class="stat-label">Daftar Perjalanan</span>
        </div>
        <div class="stat">
            <span class="stat-value">{{ $jumlahNegara }}</span>
            <span class="stat-label">Negara Tersimpan</span>
        </div>
        <div class="stat">
            <span class="stat-value">{{ $jumlahDikunjungi }}</span>
            <span class="stat-label">Sudah Dikunjungi</span>
        </div>
        <div class="stat">
            <span class="stat-value">{{ $jumlahKunjungan }}</span>
            <span class="stat-label">Catatan Kunjungan</span>
        </div>
    </div>

    <div class="howto">
        <div class="howto-item">
            <p class="eyebrow" style="margin-bottom:0">01 — Kelompokkan</p>
            <h2>Buat daftar perjalanan</h2>
            <p>Pisahkan rencana perjalanan sesuai tema, misalnya Asia Timur atau Eropa.</p>
            <a href="{{ route('daftar.create') }}" class="btn btn-sm btn-ghost">Tambah Daftar</a>
        </div>
        <div class="howto-item">
            <p class="eyebrow" style="margin-bottom:0">02 — Simpan</p>
            <h2>Cari dan simpan negara</h2>
            <p>Data negara diambil dari REST Countries lewat Guzzle, lalu disimpan ke database.</p>
            <a href="{{ route('negara.cari') }}" class="btn btn-sm btn-ghost">Buka Pencarian</a>
        </div>
        <div class="howto-item">
            <p class="eyebrow" style="margin-bottom:0">03 — Catat</p>
            <h2>Isi catatan &amp; kunjungan</h2>
            <p>Beri status, catatan pribadi, foto, dan catat setiap kunjungan beserta rating.</p>
            <a href="{{ route('kunjungan.create') }}" class="btn btn-sm btn-ghost">Tambah Kunjungan</a>
        </div>
    </div>
</section>
@endsection
