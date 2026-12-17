@extends('layouts.app')

@section('title', 'Cari Negara')

@section('content')
<div class="page-head">
    <div>
        <p class="eyebrow">REST Countries · v5</p>
        <h1>Cari Negara</h1>
        <p class="lede">Ketik nama negara, lihat datanya, lalu simpan ke salah satu daftar perjalananmu.</p>
    </div>
</div>

<section class="section">
    <form action="{{ route('negara.cari') }}" method="GET" class="search-form">
        <label for="q" class="label" style="position:absolute;left:-9999px">Nama negara</label>
        <input type="text" id="q" name="q" value="{{ request('q') }}" placeholder="contoh: Indonesia, Japan, Singapore" autofocus>
        <button type="submit" class="btn btn-accent">Cari</button>
    </form>

    @if ($hasil !== null)
        @if (count($hasil) === 0)
            <p class="empty" style="margin-top:28px">Negara dengan kata kunci “{{ request('q') }}” tidak ditemukan. Coba nama lain atau ejaan bahasa Inggris.</p>
        @else
            <p class="info-row">{{ count($hasil) }} negara ditemukan untuk “{{ request('q') }}”.</p>
            <div class="list">
                @foreach ($hasil as $item)
                <div class="row row-cari">
                    <div>
                        @if ($item['bendera'])
                            <img src="{{ $item['bendera'] }}" alt="Bendera {{ $item['nama'] }}" class="flag">
                        @endif
                    </div>
                    <div>
                        <h2 class="item-title">{{ $item['nama'] }}</h2>
                        <p class="item-sub mono">{{ $item['kode'] }} · {{ $item['region'] }}</p>
                    </div>
                    <div>
                        <span class="meta-label">Ibu Kota</span>
                        <span class="meta-value">{{ $item['ibu_kota'] }}</span>
                    </div>
                    <div>
                        <span class="meta-label">Populasi</span>
                        <span class="meta-value num">{{ $item['populasi'] ? number_format($item['populasi'], 0, ',', '.') : '-' }}</span>
                    </div>
                    <div>
                        <span class="meta-label">Mata Uang</span>
                        <span class="meta-value">{{ $item['mata_uang'] }}</span>
                    </div>
                    <div>
                        @if ($daftars->isEmpty())
                            <a href="{{ route('daftar.create') }}" class="btn btn-sm btn-ghost">Buat daftar dulu</a>
                        @else
                            <form action="{{ route('negara.simpan') }}" method="POST" class="save-form">
                                @csrf
                                <input type="hidden" name="kode" value="{{ $item['kode'] }}">
                                <label for="daftar-{{ $loop->index }}" class="label" style="position:absolute;left:-9999px">Daftar perjalanan</label>
                                <select name="daftar_id" id="daftar-{{ $loop->index }}">
                                    @foreach ($daftars as $d)
                                        <option value="{{ $d->id }}">{{ $d->nama_daftar }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn btn-sm btn-accent">Simpan</button>
                            </form>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    @endif
</section>
@endsection
