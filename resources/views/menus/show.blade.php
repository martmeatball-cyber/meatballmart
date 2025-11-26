@extends('layouts.app')

@section('title', $menu->name)

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-6">
            @if($menu->image)
                <img src="{{ asset($menu->image) }}" class="img-fluid rounded shadow-sm">
            @endif
        </div>
        <div class="col-md-6">
            <h2 class="fw-bold">{{ $menu->name }}</h2>
            <h4 class="text-success">Rp {{ number_format($menu->price, 0, ',', '.') }}</h4>
            <p class="mt-3">{{ $menu->description }}</p>

            @auth
                <a href="{{ route('menus.edit', $menu) }}" class="btn btn-warning mt-3">Edit</a>
                <form action="{{ route('menus.destroy', $menu) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger mt-3" onclick="return confirm('Hapus menu ini?')">Hapus</button>
                </form>
            @endauth
        </div>
    </div>
</div>
@endsection
