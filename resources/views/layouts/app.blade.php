<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aspirasi</title>
</head>
<body>
    <h1>Aspirasi</h1>
    <hr>
    <nav style="display: flex; align-items: center; gap: 10px">
    <a href="{{ route('aspirasi.index')}}">Home</a> 
    @auth
    @if (auth()->user()->role  == 'user')
    <a href="{{ route('aspirasi.create')}}">Buat Aspirasi Baru</a>
    @elseif (auth()->user()->role == 'admin')
    <a href="{{ route('index')}}">Management User</a>
    @endif
    <p style="margin: 0;">Hai, {{ auth()->user()->name }}</p>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Logout</button>
    </form>
    
    @endauth
    </nav>
<hr>
<h2>{{ ($title) }}</h2>
@yield('content')
</body>
</html>
