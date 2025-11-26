@extends('layouts.app')

@section('title', 'Tambah Menu')

@section('content')
<style>
    body {
        background: linear-gradient(to bottom right, #f8f3e7, #d7bfa7, #b99778);
        font-family: 'Poppins', sans-serif;
    }

    .card-premium {
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(8px);
        border-radius: 20px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        border: 1px solid rgba(180, 150, 120, 0.4);
        padding: 40px;
        transition: 0.4s ease;
    }

    .card-premium:hover {
        transform: scale(1.02);
        box-shadow: 0 10px 35px rgba(0, 0, 0, 0.25);
    }

    h3 {
        font-weight: 700;
        color: #7a4b28;
        text-shadow: 0px 1px 3px rgba(120, 80, 40, 0.4);
    }

    label {
        font-weight: 600;
        color: #5d3c1e;
    }

    .form-control {
        border: 1px solid #d1bfa8;
        border-radius: 10px;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        border-color: #cfa77e;
        box-shadow: 0 0 10px rgba(207, 167, 126, 0.6);
    }

    .btn-premium {
        background: linear-gradient(145deg, #c0c0c0, #e0e0e0);
        color: #333;
        font-weight: 600;
        border: none;
        border-radius: 12px;
        padding: 12px 25px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        position: relative;
        overflow: hidden;
    }

    .btn-premium::after {
        content: "";
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(120deg, transparent, rgba(255,255,255,0.6), transparent);
        transition: all 0.6s ease;
    }

    .btn-premium:hover::after {
        left: 100%;
    }

    .btn-premium:hover {
        transform: scale(1.05);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.25);
    }

</style>

<div class="container py-5">
    <div class="mx-auto card-premium" style="max-width: 600px;">
        <h3 class="mb-4 text-center">✨ Tambah Menu Premium ✨</h3>

        <form method="POST" action="{{ route('menu.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label>Nama Menu</label>
                <input type="text" name="name" value="{{ old('name') }}" class="form-control" placeholder="Masukkan nama menu..." required>
            </div>

            <div class="mb-3">
                <label>Harga</label>
                <input type="number" name="price" value="{{ old('price') }}" class="form-control" placeholder="Masukkan harga..." required>
            </div>

            <div class="mb-3">
                <label>Stok</label>
                <input type="number" name="stock" value="{{ old('stock', 0) }}" class="form-control" placeholder="Jumlah stok tersedia">
            </div>

            <div class="mb-3">
                <label>Deskripsi</label>
                <textarea name="description" class="form-control" rows="4" placeholder="Tuliskan deskripsi menu...">{{ old('description') }}</textarea>
            </div>

            <div class="mb-3">
                <label>Kategori</label>
                <select name="category" class="form-control" required>
                    <option value="">-- Pilih Kategori --</option>
                    <option value="bakso">Bakso</option>
                    <option value="mie">Mie</option>
                    <option value="bumbu">Bumbu</option>
                </select>
            </div>

            <div class="mb-4">
                <label>Gambar Menu</label>
                <input type="file" name="image" class="form-control">
            </div>

            <div class="text-center">
                <button class="btn btn-premium">
                    💾 Simpan Menu
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
