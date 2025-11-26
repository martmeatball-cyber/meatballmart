@extends('layouts.app')

@section('title','Edit User')

@section('content')
<div class="container py-5">
    <h3>Edit User</h3>
    <form action="{{ route('users.update', $user) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3"><label>Nama</label><input name="name" value="{{ old('name', $user->name) }}" class="form-control"></div>
        <div class="mb-3"><label>Email</label><input name="email" value="{{ old('email', $user->email) }}" class="form-control"></div>
        <div class="mb-3"><label>Password (isi jika ingin ganti)</label><input name="password" class="form-control"></div>
        <div class="mb-3"><label>Konfirmasi Password</label><input name="password_confirmation" class="form-control"></div>
        <button class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
