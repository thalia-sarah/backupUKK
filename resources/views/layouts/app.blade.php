<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaduan Sarana Sekolah</title>
</head>
<body>
    <h1>Pengaduan Sarana Sekolah</h1>
    <hr>
    <nav style="display: flex; align-items: center; gap: 10px">
        <a href="{{ route('aspirasi.index') }}">Home | </a>
        @if(auth()->user()->role == 'user')
        <a href="{{ route('aspirasi.create') }}">Buat Pengaduan | </a>
        @endif
        @if(auth()->user()->role == 'admin')
        <a href="{{ route('siswa.index') }}">Manajemen Akun | </a>
        @endif
        <p style="margin: 0;">Hai, {{ auth()->user()->name }}</p>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </nav>
    </hr>
    <hr>
    @yield('content')
    </hr>
</body>
</html>