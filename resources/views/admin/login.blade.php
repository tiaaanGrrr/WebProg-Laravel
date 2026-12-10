@extends('layouts.app')
@section('title', 'Login Admin | '.config('toko.nama'))
@section('content')
@component('partials.auth-card', ['eyebrow' => 'Pengelolaan Toko', 'title' => 'Login Admin', 'subtitle' => 'Masuk untuk mengelola koleksi '.config('toko.nama').'.', 'image' => 'category-aksesoris.jpg', 'artTitle' => 'Kelola produk, stok, dan pesanan dari satu tempat.', 'artText' => 'Khusus pengelola toko.'])
    <form action="{{ route('admin.login') }}" method="POST" class="d-grid gap-3">
        @csrf
        @include('admin.messages')
        <div class="form-floating">
            <input class="form-control" id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="username" autofocus placeholder="admin@email.com">
            <label for="email">Email</label>
        </div>
        <div class="form-floating">
            <input class="form-control" id="password" name="password" type="password" required autocomplete="current-password" placeholder="Password">
            <label for="password">Password</label>
        </div>
        <button class="btn btn-primary btn-lg btn-shine" type="submit">Masuk</button>
        <a class="small" href="{{ route('home') }}"><i class="bi bi-arrow-left me-1"></i>Kembali ke beranda</a>
    </form>
@endcomponent
@endsection
