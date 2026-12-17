@extends('layouts.app')

@section('title', 'Tambah Kunjungan')

@section('content')
<div class="form-page">
    <p class="eyebrow">Jurnal Baru</p>
    <h1>Tambah Catatan Kunjungan</h1>

    <form action="{{ route('kunjungan.store') }}" method="POST" style="margin-top:28px">
        @csrf
        @include('kunjungan._form')
        <div class="form-footer">
            <button type="submit" class="btn btn-accent">Simpan Kunjungan</button>
            <a href="{{ route('kunjungan.index') }}" class="back-link">Kembali</a>
        </div>
    </form>
</div>
@endsection
