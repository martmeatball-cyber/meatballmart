@extends('layouts.auth')

@section('title', 'Masuk - Meat Ball Mart')

@section('content')
<div class="auth-card text-center">
    <img src="{{ asset('images/logo mbm1.png') }}" alt="Logo" class="logo">
    <h3 class="mb-3">Masuk ke Akun Anda</h3>
    <p class="text-muted mb-4">Nikmati pengalaman berbelanja di Meat Ball Mart</p>

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="mb-3 text-start">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" required autofocus>
        </div>

        <div class="mb-3 text-start">
            <label for="password" class="form-label">Kata Sandi</label>
            <input type="password" class="form-control" id="password" name="password" required>
        </div>

        <div class="silver-line"></div>

        <button type="submit" class="btn auth-btn w-100 mb-3">Masuk Sekarang</button>

        <p class="small">Belum punya akun?
            <a href="{{ route('register') }}">Daftar Sekarang</a>
        </p>
    </form>
</div>
@endsection
