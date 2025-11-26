@extends('layouts.app')

@section('title', 'Edit Menu')

@section('content')
<div class="container py-5">
    <h3>Edit Menu</h3>
    <form method="POST" action="{{ route('menus.update', $menu) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Nama Menu</label>
            <input type="text" name="name" value="{{ old('name', $menu->name) }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="price" value="{{ old('price', $menu->price) }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Stok</label>
            <input type="number" name="stock" value="{{ old('stock', $menu->stock) }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="description" class="form-control" rows="4">{{ old('description', $menu->description) }}</textarea>
        </div>

<div class="mb-3">
    <label>Kategori</label>
    <select name="category" class="form-control" required>
        <option value="bakso" {{ $menu->category == 'bakso' ? 'selected' : '' }}>Bakso</option>
        <option value="mie" {{ $menu->category == 'mie' ? 'selected' : '' }}>Mie</option>
        <option value="bumbu" {{ $menu->category == 'bumbu' ? 'selected' : '' }}>Bumbu</option>
    </select>
</div>


        <div class="mb-3">
            <label>Gambar (biarkan kosong untuk tidak mengganti)</label>
            <input type="file" name="image" class="form-control">
            @if($menu->image)
                <img src="{{ asset($menu->image) }}" style="height:100px;margin-top:8px;">
            @endif
        </div>

        <button class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
