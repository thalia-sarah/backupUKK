@extends('layouts.app')
@section('content')
<article>
    <header>
        <h2>{{ $aspirasi->title }}</h2>
        <p>Status: <strong>{{ $aspirasi->status }}</strong></p>
    </header>
    <section>
        <p>Deskripsi: {{ $aspirasi->description }}</p>
        @if($aspirasi->photo)
        <p>Foto Pendukung:</p>
        <img src="{{ asset('storage/' .  $aspirasi->photo) }}" alt="Foto Pengaduan" style="max-width: 180px; height: auto; border: 1px solid #ccc; padding: 4px;">
        @endif
    </section>
    <section>
        <h3>Balasan</h3>
        @if ($aspirasi->responses->isEmpty())
        <p>Belum ada Balasan</p>
        @else
        <table>
            @foreach ($aspirasi->responses as $r)
            <tr>
                <td><strong>{{ $r->user->name }}</strong></td>
                <td>:</td>
                <td>{{ $r->feedback }}</td>
            </tr>
            @endforeach
        </table>
        @endif
    </section>
    @if(auth()->user()->role == 'admin' || auth()->id() == $aspirasi->user_id)
    <section>
        <h3>Kirim Balasan</h3>
        <form method="POST" action="{{ route('responses.store', $aspirasi) }}">
            @csrf
            <table>
                <tr>
                    <td><label for="feedback">Pesan:</label></td>
                </tr>
                <tr>
                    <td><textarea name="feedback" id="feedback"></textarea></td>
                </tr>
                <tr>
                    <td colspan="2" align="right">
                        <button type="submit">Kirim Balasan</button>
                    </td>
                </tr>
            </table>
        </form>
    </section>
    @endif
</article>
@endsection