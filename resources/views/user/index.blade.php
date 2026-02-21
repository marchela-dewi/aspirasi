@extends('layouts.app')

@section('content')

@if(session('success'))
    <p style="color:green;">{{ session('success') }}</p>
    @endif
<a href="{{ route('create') }}">
    <button>+ Tambah Akun</button>
</a>

<br>
<table border="1" cellspasing="0" cellpading="8">
    <thead>
        <tr>
            <th>#</th>
            <th>Nama</th>
            <th>Username</th>
            <th>Nis</th>
            <th>Kelas</th>
            <th>role</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($users as $user)
        <tr>
            <td>{{ $loop->index+1 }}</td>
            <td>{{ $user->name }}</td>
            <td>{{ $user->username }}</td>
            <td>{{ $user->nis }}</td>
            <td>{{ $user->kelas }}</td>
            <td>{{ $user->role }}</td>
            <td>
                <a href="{{ route('user.edit', $user->id)}}">Edit</a>
                <form method="POST" action="{{ route('user.destroy', $user->id) }}" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button style="background:none; color:red; cursor:pointer;" onclick="return confirm('Yakin ingin menghapus user ini?')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection