@extends('layout')

@section('isi')
<h1>Di kulkasmu ada apa?</h1>
<form method="GET">
    <div style="width:100%">
        @foreach (['bayam', 'sosis', 'nugget', 'telur', 'tempe', 'wortel', 'kentang', 'nasi', 'ayam', 'mi'] as $b)
            <label style="margin-right:14px; white-space:nowrap">
                <input type="checkbox" name="pilih[]" value="{{ $b }}" @checked(in_array($b, $pilih))> {{ $b }}
            </label>
        @endforeach
    </div>
    <input name="bahan" value="{{ $cari }}" placeholder="Bahan lain, pisahkan dengan koma">
    <select name="jenis">
        <option value="">Semua</option>
        @foreach (['Makanan', 'Minuman'] as $j)
            <option @selected($jenis === $j)>{{ $j }}</option>
        @endforeach
    </select>
    <button>Cari resep</button>
</form>

<div class="daftar">
    @forelse ($reseps as $resep)
        <a href="{{ route('resep.show', $resep) }}">
          @if ($resep->foto_url)
    <img src="{{ $resep->foto_url }}" alt="{{ $resep->nama }}">
@else
    @php
        $ikon = '🥘';
        foreach (['Nasi' => '🍚', 'Mi ' => '🍜', 'Sup' => '🍲', 'Bakwan' => '🧆', 'Sosis' => '🌭', 'Nugget' => '🍗', 'Telur' => '🍳', 'Bayam' => '🥬'] as $kata => $gambar) {
            if (str_contains($resep->nama, $kata)) { $ikon = $gambar; break; }
        }
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="400" height="300"><rect width="400" height="300" fill="#fdf1d6"/><text x="200" y="190" font-size="120" text-anchor="middle">'.$ikon.'</text></svg>';
    @endphp
    <img src="data:image/svg+xml;base64,{{ base64_encode($svg) }}" alt="{{ $resep->nama }}">
@endif
            <h2>{{ $resep->nama }}</h2>
            <p>{{ $resep->jenis }}, {{ $resep->waktu }}<br>{{ $resep->keterangan }}</p>
        </a>
    @empty
        <p>Belum ada resep yang cocok. Coba bahan lain.</p>
    @endforelse
</div>
@endsection
