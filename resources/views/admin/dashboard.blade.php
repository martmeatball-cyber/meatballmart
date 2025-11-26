@extends('layouts.app') 

@section('title', 'Dashboard Admin')

@section('content')
<style>
    body {
        background: linear-gradient(135deg, #f6e6c2, #c6a56a, #8b6b3c);
        background-attachment: fixed;
        font-family: 'Poppins', sans-serif;
    }

    .admin-card {
        background: rgba(255, 255, 255, 0.15);
        border: 1px solid rgba(255, 255, 255, 0.25);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        color: #fff;
        transition: 0.3s ease;
    }

    .admin-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(255, 255, 255, 0.2);
    }

    .admin-header {
        color: #ffffff;
        font-weight: 700;
        letter-spacing: 2px;
        text-shadow: 0 0 10px rgba(255, 255, 255, 0.4);
    }

    .btn-premium {
        background: linear-gradient(135deg, #c0a060, #a7844d);
        border: none;
        color: #fff;
        font-weight: 600;
        border-radius: 10px;
        transition: 0.3s ease;
    }

    .btn-premium:hover {
        background: linear-gradient(135deg, #d6b46b, #b99555);
        color: #fff;
        box-shadow: 0 4px 15px rgba(255, 255, 255, 0.3);
    }

    .section-title {
        color: #f9f7f3;
        font-size: 20px;
        text-transform: uppercase;
        font-weight: 600;
        letter-spacing: 1px;
    }

    .footer-note {
        color: #f5f5f5;
        font-size: 13px;
        margin-top: 50px;
    }
</style>

<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="admin-header">🌟 Dashboard Admin</h1>
        <p class="text-light">Selamat datang, <strong>{{ Auth::user()->name }}</strong>!  
            Kelola data dan menu Meat Ball Mart di sini.</p>
    </div>

    <div class="row justify-content-center g-4">
        <div class="col-md-4">
            <div class="admin-card text-center p-4">
                <h4 class="section-title mb-3">🍜 Menu</h4>
                <p>Kelola daftar bakso, mie, dan bumbu Meat Ball Mart.</p>
                <a href="{{ route('menu.index') }}" class="btn btn-premium mt-3 px-4">Kelola Menu</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="admin-card text-center p-4">
                <h4 class="section-title mb-3">🧑‍💼 Pengguna</h4>
                <p>Lihat daftar pelanggan dan admin yang terdaftar.</p>
                <a href="#" class="btn btn-premium mt-3 px-4">Kelola Pengguna</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="admin-card text-center p-4">
                <h4 class="section-title mb-3">📦 Pesanan</h4>
                <p>Pantau pesanan masuk dan status pembelian pelanggan.</p>
                <a href="#" class="btn btn-premium mt-3 px-4">Lihat Pesanan</a>
            </div>
        </div>
    </div>

    <div class="text-center footer-note">
        <p>✨ Meat Ball Mart Admin Panel — Versi Premium © {{ date('Y') }}</p>
    </div>
</div>
@endsection
