@extends('layouts.app')
@section('title', 'Daftar Pembeli | '.config('toko.nama'))
@section('content')
@component('partials.auth-card', ['eyebrow' => 'Akun Pembeli', 'title' => 'Daftar', 'subtitle' => 'Buat akun untuk menyimpan riwayat belanja Anda.', 'image' => 'category-lilin.jpg', 'artTitle' => 'Bergabung dengan keluarga besar pelanggan kami.'])
    <form action="{{ route('customer.register.store') }}" method="POST" class="d-grid gap-3">
        @csrf
        @include('admin.messages')
        <div class="form-floating">
            <input class="form-control" id="name" name="name" value="{{ old('name') }}" required maxlength="255" autocomplete="name" autofocus placeholder="Nama lengkap">
            <label for="name">Nama lengkap</label>
        </div>
        <div class="form-floating">
            <input class="form-control" id="email" name="email" type="email" value="{{ old('email') }}" required maxlength="255" autocomplete="email" placeholder="nama@email.com">
            <label for="email">Email</label>
        </div>
        <div class="row g-3">
            <div class="col-md-6 form-floating">
                <input class="form-control" id="password" name="password" type="password" required minlength="8" maxlength="72" autocomplete="new-password" placeholder="Password">
                <label for="password" class="ms-2">Password</label>
            </div>
            <div class="col-md-6 form-floating">
                <input class="form-control" id="password_confirmation" name="password_confirmation" type="password" required minlength="8" maxlength="72" autocomplete="new-password" placeholder="Konfirmasi">
                <label for="password_confirmation" class="ms-2">Konfirmasi password</label>
            </div>
        </div>
        <p class="stock-note">Gunakan password minimal 8 karakter.</p>
        <button class="btn btn-primary btn-lg btn-shine" type="submit">Daftar</button>
        <p class="small mb-0">Sudah punya akun? <a href="{{ route('customer.login') }}">Masuk</a></p>
    </form>
@endcomponent
@endsection
