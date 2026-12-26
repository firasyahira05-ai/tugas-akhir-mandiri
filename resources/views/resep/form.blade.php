@extends('layout')

@section('isi')
<h1>{{ $resep->exists ? 'Edit resep' : 'Tambah resep' }}</h1>
@foreach ($errors->all() as $e) <p style="color:#b00020">{{ $e }}</p> @endforeach

<form method="POST" enctype="multipart/form-data" style="flex-direction:column"
      action="{{ $resep->exists ? route('resep.update', $resep) : route('resep.store') }}">
    @csrf
    @if ($resep->exists) @method('PUT') @endif

    <label>Nama <input name="nama" value="{{ old('nama', $resep->nama) }}"></label>
    <label>Jenis
        <select name="jenis">
            @foreach (['Makanan', 'Minuman'] as $j)
                <option @selected(old('jenis', $resep->jenis) === $j)>{{ $j }}</option>
            @endforeach
        </select>
    </label>
    <label>Keterangan <input name="keterangan" value="{{ old('keterangan', $resep->keterangan) }}"></label>
    <label>Porsi <input name="porsi" value="{{ old('porsi', $resep->porsi) }}"></label>
    <label>Waktu <input name="waktu" value="{{ old('waktu', $resep->waktu) }}"></label>
    <label for="bahan">Bahan (satu per baris)</label>
    <textarea id="bahan" name="bahan" rows="6">{{ old('bahan', implode("\n", $resep->bahan ?? [])) }}</textarea>
    <label for="langkah">Cara membuat (satu langkah per baris)</label>
    <textarea id="langkah" name="langkah" rows="6">{{ old('langkah', implode("\n", $resep->langkah ?? [])) }}</textarea>
    <label>Foto (maksimal 2 MB) <input type="file" name="gambar" accept="image/*"></label>
    <button>Simpan resep</button>
</form>
@endsection
