@extends('layout')
@section('judul', $resep->nama)

@section('isi')
@if ($resep->foto_url) <img src="{{ $resep->foto_url }}" alt="{{ $resep->nama }}"> @endif
<h1>{{ $resep->nama }}</h1>
<p>{{ $resep->keterangan }}<br>{{ $resep->jenis }}, {{ $resep->porsi }}, {{ $resep->waktu }}</p>

<h2>Bahan</h2>
<ul>
    @foreach ($resep->bahan as $b)
        <li>{{ $b }}</li>
    @endforeach
</ul>

<h2>Cara membuat</h2>
<ol>
    @foreach ($resep->langkah as $l)
        <li>{{ $l }}</li>
    @endforeach
</ol>
<form method="POST" action="{{ route('resep.destroy', $resep) }}" onsubmit="return confirm('Hapus resep ini?')">
    @csrf @method('DELETE')
    <a href="{{ route('resep.edit', $resep) }}">Edit resep</a>
    <button>Hapus</button>
</form>
@endsection
