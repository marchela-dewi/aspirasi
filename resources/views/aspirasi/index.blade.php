@extends('layouts.app')

@section('content')
@if(session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

<table border="1" cellspacing="0" cellpadding="5">
    <thead>
        <tr>
            <th>#</th>
            <th>Tanggal</th>
            @if(auth()->user()->role == 'admin')
            <th>Nama</th>
            <th>Nis</th>
            <th>Kelas</th>
            @endif
            <th>Judul</th>
            <th>Kategori</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
    @foreach ($aspirasi as $Aspirasi)
        <tr>  
            <td>{{ $loop->index + 1 }}</td>
            <td>{{ $Aspirasi->created_at->format('d-m-Y') }}</td>
            @if(auth()->user()->role == 'admin')
            <td>{{ $Aspirasi->user->name}}</td>
            <td>{{ $Aspirasi->user->nis}}</td>
            <td>{{ $Aspirasi->user->kelas}}</td>
            @endif
            <td>
                <a href="{{ route('aspirasi.show', $Aspirasi->id) }}">
                    {{ $Aspirasi->title }}
                </a>
            </td>
            <td>{{ $Aspirasi->kategori->nama_kategori ?? '-' }}</td>
            <td>
                @if(auth()->user()->role == 'admin')
                    <form method="POST" action="{{ route('aspirasi.updateStatus', $Aspirasi) }}">
                        @csrf
                        <select name="status" onchange="this.form.submit()">
                            <option value="menunggu" {{ $Aspirasi->status == 'menunggu'
                            ? 'selected' : '' }}>Menunggu</option>
                            <option value="diproses" {{ $Aspirasi->status == 'diproses' 
                            ? 'selected' : '' }}>Diproses</option>
                            <option value="selesai" {{ $Aspirasi->status == 'selesai' 
                            ? 'selected' : '' }}>Selesai</option>
                        </select>
                    </form>
                @else
                    {{ $Aspirasi->status ?? '-' }}
                @endif
            </td>
        </tr>
    @endforeach
    </tbody>
</table>

@endsection
