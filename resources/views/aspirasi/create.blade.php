@extends('layouts.app')
@section('content')
<form method="POST" action="{{ route('aspirasi.store') }}" enctype="multipart/form-data">
    @csrf
    <table cellpadding="5">
        <tr>
            <td>Judul Pengaduan</td>
            <td><input type="text" name="title" required></td>
        </tr>
        <tr>
            <td>Description</td>
            <td><textarea name="description" required></textarea></td>
        </tr>
        <tr>
            <td>Kategori</td>
            <td><select name="kategoris_id" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($kategori as $k)
                    <option value="{{ $k->id }}">{{ $k->ket_kategori }}</option>
                    @endforeach
                </select>
        </tr>
        <tr>
            <td>Foto (Opsional)</td>
            <td><input type="file" name="photo" accept="image/*"></td>
        </tr>
        <tr>
            <td><button type="submit">Kirim</button></td>
        </tr>
    </table>
</form>
@endsection