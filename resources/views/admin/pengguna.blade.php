@extends('layouts.app')

@section('title', 'Pengguna')

@section('content')
<div class="page-head">
    <div>
        <p class="eyebrow">Admin</p>
        <h1>Daftar Pengguna</h1>
        <p class="lede">Semua akun terdaftar beserta role dan jumlah daftar perjalanan yang dibuat.</p>
    </div>
</div>

<section class="section">
    <div class="table-scroll">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Jumlah Daftar</th>
                    <th>Terdaftar</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $item)
                <tr>
                    <td class="idx">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->email }}</td>
                    <td><span class="status {{ $item->role === 'admin' ? 'status-dikunjungi' : 'status-rencana' }}">{{ $item->role }}</span></td>
                    <td class="num">{{ $item->daftar_count }}</td>
                    <td class="mono">{{ $item->created_at->format('d-m-Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>
@endsection
