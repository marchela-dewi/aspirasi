@extends('layouts.app')

@section('content')
<form method="POST" action="{{ route('aspirasi.store') }}"
enctype="multipart/form-data">
@csrf
<table cellpadding="5">
    <tr>
        <td>Judul</td>
        <td><input type="text" name="title" required></td>
    </tr>
    <tr>
        <td>Kategori</td> 
        <td>
            <select name="kategori_id">
                @foreach ($kategori as $k)
                <option value="{{ $k->id }}">
                    {{ $k->nama_kategori}}
                </option>
                @endforeach
            </select>
        </td>
    </tr>
     <tr>
        <td>Deskripsi</td>
        <td><input type="text" name="description" required></td>
    </tr>
    <tr>
        <td>Foto (opsional)</td>
        <td><input type="file"  name="photo" accept="image/*"></td>
    </tr>

    <tr>
        <td><button type="submit">Kirim</button></td>
    </tr>
</table>
</form>
@endsection

