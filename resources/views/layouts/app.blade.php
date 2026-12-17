<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'JelajahNegara')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<header class="site-header">
    <div class="container">
        @include('partials.navbar')
    </div>
</header>

<main class="container">
    @if (session('success'))
        <p class="banner banner-success">{{ session('success') }}</p>
    @endif

    @if (session('error'))
        <p class="banner banner-error">{{ session('error') }}</p>
    @endif

    @if ($errors->any())
        <div class="banner banner-error">
            <ul>
                @foreach ($errors->all() as $pesan)
                    <li>{{ $pesan }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>

<footer class="site-footer">
    <div class="container">
        <p>JelajahNegara — Proyek Akhir Pemrograman Web Lanjut · Data negara dari REST Countries</p>
    </div>
</footer>
</body>
</html>
