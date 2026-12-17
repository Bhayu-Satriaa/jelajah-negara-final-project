@extends('layouts.app')

@section('title', 'Akses Ditolak')

@section('content')
<div class="auth-wrap">
    <p class="eyebrow">Error 403</p>
    <h1>Akses ditolak</h1>
    <p class="lede">Halaman ini hanya bisa dibuka oleh pemilik data atau admin.</p>
    <div class="actions" style="margin-top:24px">
        <a href="{{ route('dashboard') }}" class="btn btn-accent">Kembali ke Dashboard</a>
    </div>
</div>
@endsection
