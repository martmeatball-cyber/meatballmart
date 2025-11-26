@extends('layouts.auth')

@section('title', 'Daftar - Meat Ball Mart')

@section('content')
<div class="auth-card text-center">
    <img src="{{ asset('images/logo mbm1.png') }}" alt="Logo" class="logo">
    <h3 class="mb-3">Daftar Sekarang</h3>
    <p class="text-muted mb-4">Bergabunglah dengan komunitas eksklusif Meat Ball Mart</p>

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="mb-3 text-start">
            <label for="name" class="form-label">Nama Lengkap</label>
            <input type="text" class="form-control" id="name" name="name" required>
        </div>

        <div class="mb-3 text-start">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" required>
        </div>

        <div class="mb-3 text-start">
            <label for="password" class="form-label">Kata Sandi</label>
            <input type="password" class="form-control" id="password" name="password" required>
        </div>

        <div class="mb-3 text-start">
            <label for="password_confirmation" class="form-label">Konfirmasi Kata Sandi</label>
            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
        </div>

        <div class="silver-line"></div>

        <button type="submit" class="btn auth-btn w-100 mb-3">Daftar Sekarang</button>

        <p class="small">Sudah punya akun?
            <a href="{{ route('login') }}">Masuk Sekarang</a>
        </p>
    </form>
</div>
@endsection
