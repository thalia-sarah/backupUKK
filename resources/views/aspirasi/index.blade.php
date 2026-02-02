@extends('layouts.app')
@section('content')

@if(session('success'))
    <p>{{ session('success') }}</p>
@endif

<table border="1" cellspacing="0" cellpadding="5">
    <thead>
        <tr>
            <th>#</th>
            @if(auth()->user()->role == 'admin')
            <th>Nama Pelapor</th>
            @endif
            <th>Tanggal Pengaduan</th>
            <th>Judul Pengaduan</th>
            <th>Kategori</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($aspirasi as $a)
        <tr>
            <td>{{ $loop->index+1 }}</td>
            @if(auth()->user()->role == 'admin')
            <td>{{ $a->user->name ?? '-' }} 
                @if(!empty($a->user->nis))
                    ({{ $a->user->nis}})
                    @endif
            </td>
            @endif
            <td align="center">{{ $a->created_at->format('d F Y') }}</td>
            <td>
                <a href="{{ route('aspirasi.show', $a->id) }}">{{ $a->title }}</a>
            </td>
            <td>{{ $a->kategoris->ket_kategori ?? '-' }}</td>
            <td>
                @if(auth()->user()->role == 'admin')
                <form method="POST" action="{{ route('aspirasi.updateStatus', $a) }}">
                        @csrf
                        <select name="status" onchange="this.form.submit()">
                            <option value="diajukan" {{ $a->status == 'diajukan' ? 'selected' : '' }}>Diajukan</option>
                            <option value="diproses" {{ $a->status == 'diproses' ? 'selected' : '' }}>Diproses</option>
                            <option value="selesai" {{ $a->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                </form>
                @else
                    {{$a->status}}
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection