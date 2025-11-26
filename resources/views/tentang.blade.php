@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
<div class="container py-5">
    <h1 class="text-center mb-4 text-white bg-dark p-3 rounded">Tentang Meat Ball Mart</h1>

    <div class="card shadow p-4">
        <p class="lead text-center">
            Meat Ball Mart adalah tempat terbaik untuk menikmati bakso lezat buatan tangan,
            menggunakan bahan segar dan resep tradisional khas Indonesia.
        </p>
        <p class="text-center">
            Kami berkomitmen untuk menghadirkan cita rasa terbaik dan pengalaman makan yang menyenangkan
            bagi setiap pelanggan.
        </p>
    </div>

    <div class="text-center mt-5">
        <a href="{{ route('home') }}" class="btn btn-primary">Kembali ke Beranda</a>
    </div>
</div>
@endsection
