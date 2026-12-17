@extends('layouts.app')

@section('title', 'Edit Daftar')

@section('content')
<div class="form-page">
    <p class="eyebrow">Edit Daftar</p>
    <h1>Ubah Daftar Perjalanan</h1>

    <form action="{{ route('daftar.update', $daftar) }}" method="POST" style="margin-top:28px">
        @csrf
        @method('PUT')
        @include('daftar._form')
        <div class="form-footer">
            <button type="submit" class="btn btn-accent">Simpan Perubahan</button>
            <a href="{{ route('daftar.show', $daftar) }}" class="back-link">Kembali</a>
        </div>
    </form>
</div>
@endsection
