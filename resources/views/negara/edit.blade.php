@extends('layouts.app')

@section('title', 'Edit Negara')

@section('content')
<div class="form-page">
    <p class="eyebrow">Edit Negara · {{ $negara->kode }}</p>
    <h1>{{ $negara->nama }}</h1>
    <p class="lede">
        {{ $negara->ibu_kota ?? '-' }} · {{ $negara->region ?? '-' }} · {{ $negara->mata_uang ?? '-' }}
    </p>
    @if ($negara->bendera)
        <img src="{{ $negara->bendera }}" alt="Bendera {{ $negara->nama }}" class="flag" style="width:64px;margin-top:18px">
    @endif

    <form action="{{ route('negara.update', $negara) }}" method="POST" enctype="multipart/form-data" style="margin-top:28px">
        @csrf
        @method('PUT')
        @include('negara._form')
        <div class="form-footer">
            <button type="submit" class="btn btn-accent">Simpan Perubahan</button>
            <a href="{{ route('daftar.show', $negara->daftar_id) }}" class="back-link">Kembali ke Daftar</a>
        </div>
    </form>
</div>
@endsection
