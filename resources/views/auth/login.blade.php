@extends('layouts.app')
@section('title', 'Masuk Pembeli | '.config('toko.nama'))
@section('content')
@component('partials.auth-card', ['eyebrow' => 'Akun Pembeli', 'title' => 'Masuk', 'subtitle' => 'Masuk untuk checkout dan melihat riwayat pesanan Anda.'])
    <form action="{{ route('customer.login.store') }}" method="POST" class="d-grid gap-3">
        @csrf
        @include('admin.messages')
        <div class="form-floating">
            <input class="form-control" id="email" name="email" type="email" value="{{ old('email') }}" required maxlength="255" autocomplete="username" autofocus placeholder="nama@email.com">
            <label for="email">Email</label>
        </div>
        <div class="form-floating">
            <input class="form-control" id="password" name="password" type="password" required autocomplete="current-password" placeholder="Password">
            <label for="password">Password</label>
        </div>
        <button class="btn btn-primary btn-lg btn-shine" type="submit">Masuk</button>
        <p class="small mb-0">Belum punya akun? <a href="{{ route('customer.register') }}">Daftar sekarang</a></p>
        <a class="small" href="{{ route('products.index') }}"><i class="bi bi-arrow-left me-1"></i>Kembali ke koleksi</a>
    </form>
@endcomponent
@endsection
