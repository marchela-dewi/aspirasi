@extends('layouts.app')

@section('content')

<form method="POST" action="{{ route('user.update', $user->id) }}">
    @csrf
    @method('PUT')

    <table>
        <tr>
            <td>Username:</td>
            <td><input type="text" name="username" value="{{ $user->username }}"></td>
        </tr>
        
        <tr>
            <td>Nama:</td>
            <td><input type="text" name="name" value="{{ $user->name }}"></td>
        </tr>

        <tr>
            <td>Nis:</td>
            <td><input type="text" name="nis" value="{{ $user->nis }}"></td>
        </tr>

        <tr>
            <td>Kelas:</td>
            <td><input type="text" name="kelas" value="{{ $user->kelas }}"></td>
        </tr>

        <tr>
            <td>Password:</td>
            <td><input type="password" name="password"></td>
        </tr>
        <tr>
            <td>Konfirmasi Password:</td>
            <td><input type="password" name="password_confirmation"></td>
        </tr>

        <tr>
            <td align="center" colspan="15">
                <button type="submit">Update</button>
                <a href="{{ route('index') }}">Batal</a>
            </td>
        </tr>
    </table>
</form>
@endsection

