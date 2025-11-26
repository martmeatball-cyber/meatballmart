@extends('layouts.app')

@section('title','Manajemen User')

@section('content')
<div class="container py-5">
    <h3>Manajemen User</h3>
    <table class="table">
        <thead><tr><th>#</th><th>Name</th><th>Email</th><th>Aksi</th></tr></thead>
        <tbody>
            @foreach($users as $u)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $u->name }}</td>
                <td>{{ $u->email }}</td>
                <td>
                    <a href="{{ route('users.edit', $u) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('users.destroy', $u) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus user?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="d-flex justify-content-center">{{ $users->links() }}</div>
</div>
@endsection
