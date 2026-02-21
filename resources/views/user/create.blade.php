@extends('layouts.app')

@section('content')
<h2>Management User</h2>

<hr>

<form method="POST" action="{{ route('user.store') }}">
    @csrf
    <table cellpadding="5">
        <tr>
            <td>Username:</td>
            <td>
                <input type="text" name="username" required maxlength="50">
            </td>
        </tr>
        
        <tr>
            <td>Name:</td>
            <td>
                <input type="text" name="name" required maxlength="50">
            </td>
        </tr>
        
        <tr>
            <td>Nis:</td>
            <td>
                <input type="text" name="nis" required maxlength="10">
            </td>
        </tr>

        <tr>
            <td>Kelas:</td>
            <td>
                <input type="text" name="kelas" required maxlength="10">
            </td>
        </tr>

        
        <tr>
            <td>Password</td>
            <td>
                <input type="password" name="password" required>
            </td>
        </tr>
        
        <tr>
            <td>Konfirmasi Password</td>
            <td>
                <input type="password" name="password_confirmation" required>
            </td>
        </tr>

        <tr>
            <td align="center" colspan="2">
                <button type="submit">Tambah User</button>
            </td>
        </tr>
    </table>
</form>

<hr>

{{-- tampilkan error validasi --}}
@if ($errors->any())
    <ul style="color: red;">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

@endsection
