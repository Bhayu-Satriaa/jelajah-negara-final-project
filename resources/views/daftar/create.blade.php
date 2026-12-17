@extends('layouts.app')

@section('title', 'Tambah Daftar')

@section('content')
<div class="form-page">
    <p class="eyebrow">Daftar Baru</p>
    <h1>Tambah Daftar Perjalanan</h1>

    <form action="{{ route('daftar.store') }}" method="POST" style="margin-top:28px">
        @csrf
        @include('daftar._form')
        <div class="form-footer">
            <button type="submit" class="btn btn-accent">Simpan Daftar</button>
            <a href="{{ route('daftar.index') }}" class="back-link">Kembali</a>
        </div>
    </form>
</div>
@endsection
