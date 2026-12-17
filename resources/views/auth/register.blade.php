@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="auth-wrap">
    <p class="eyebrow">Akun Baru</p>
    <h1>Register</h1>
    <p class="lede">Buat akun untuk mulai menyimpan negara dan rencana perjalanan.</p>

    <form action="{{ route('register') }}" method="POST">
        @csrf
        <div class="field">
            <label for="name">Nama</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" autofocus>
        </div>
        <div class="field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}">
        </div>
        <div class="field">
            <label for="password">Password</label>
            <input type="password" id="password" name="password">
            <span class="hint">Minimal 8 karakter.</span>
        </div>
        <div class="field">
            <label for="password_confirmation">Konfirmasi Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation">
        </div>
        <div class="form-footer">
            <button type="submit" class="btn btn-accent">Register</button>
            <a href="{{ route('login') }}" class="back-link">Sudah punya akun? Login</a>
        </div>
    </form>
</div>
@endsection
