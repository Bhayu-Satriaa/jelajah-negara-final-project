@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="auth-wrap">
    <p class="eyebrow">Masuk</p>
    <h1>Login</h1>
    <p class="lede">Masuk untuk mengelola daftar perjalanan dan catatan kunjungan.</p>

    <form action="{{ route('login') }}" method="POST">
        @csrf
        <div class="field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" autofocus>
        </div>
        <div class="field">
            <label for="password">Password</label>
            <input type="password" id="password" name="password">
        </div>
        <div class="form-footer">
            <button type="submit" class="btn btn-accent">Login</button>
            <a href="{{ route('register') }}" class="back-link">Belum punya akun? Register</a>
        </div>
    </form>
</div>
@endsection
