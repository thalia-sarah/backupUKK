@extends('layouts.app')
@section('content')

<form method="POST" action="{{ route('siswa.update', $siswa) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <table cellpadding="5">
        <tr>
            <td>Nama Siswa</td>
            <td><input type="text" name="name" value="{{ $siswa->name }}" required></td>
        </tr>
        <tr>
            <td>Nis</td>
            <td><input type="text" name="nis" value="{{ $siswa->nis }}"></td>
        </tr>
        <tr>
            <td>Kelas</td>
            <td><input type="text" name="kelas" value="{{ $siswa->kelas }}"></td>
        </tr>
        <tr>
            <td>Username</td>
            <td><input type="text" name="username" value="{{ $siswa->username }}"></td>
        </tr>
        <tr>
            <td>Password</td>
            <td><input type="password" name="password" placeholder="Ganti Password User"></td>
        </tr>
        <tr>
            <td><button type="submit">Kirim</button></td>
        </tr>
    </table>
</form>
@endsection