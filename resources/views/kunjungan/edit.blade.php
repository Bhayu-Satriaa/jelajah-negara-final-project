@extends('layouts.app')

@section('title', 'Edit Kunjungan')

@section('content')
<div class="form-page">
    <p class="eyebrow">Edit Jurnal</p>
    <h1>Ubah Catatan Kunjungan</h1>

    <form action="{{ route('kunjungan.update', $kunjungan) }}" method="POST" style="margin-top:28px">
        @csrf
        @method('PUT')
        @include('kunjungan._form')
        <div class="form-footer">
            <button type="submit" class="btn btn-accent">Simpan Perubahan</button>
            <a href="{{ route('kunjungan.index') }}" class="back-link">Kembali</a>
        </div>
    </form>
</div>
@endsection
