<?php

namespace App\Http\Controllers;

use App\Models\Resep;
use Illuminate\Http\Request;

class ResepController extends Controller
{
    public function index(Request $request)
    {
        $jenis = $request->query('jenis');
        $pilih = (array) $request->query('pilih', []);
        $cari = trim((string) $request->query('bahan'));
        $kata = array_unique(array_filter(array_map('trim', explode(',', strtolower($cari.','.implode(',', $pilih))))));

        $reseps = Resep::when($jenis, fn ($q) => $q->where('jenis', $jenis))->get()
            ->map(function ($r) use ($kata) {
                $teks = strtolower($r->nama.' '.implode(' ', $r->bahan));
                $r->cocok = count(array_filter($kata, fn ($k) => str_contains($teks, $k)));
                return $r;
            })
            ->filter(fn ($r) => !$kata || $r->cocok > 0)
            ->sortByDesc('cocok');

        return view('resep.index', compact('reseps', 'jenis', 'cari', 'pilih'));
    }

    public function show(Resep $resep)
    {
        return view('resep.show', compact('resep'));
    }

    public function create()
    {
        return view('resep.form', ['resep' => new Resep]);
    }

    public function store(Request $request)
    {
        $resep = Resep::create($this->data($request) + ['foto' => '']);
        $this->simpanFoto($request, $resep);
        return redirect()->route('resep.show', $resep);
    }

    public function edit(Resep $resep)
    {
        return view('resep.form', compact('resep'));
    }

    public function update(Request $request, Resep $resep)
    {
        $resep->update($this->data($request));
        $this->simpanFoto($request, $resep);
        return redirect()->route('resep.show', $resep);
    }

    public function destroy(Resep $resep)
    {
        $resep->delete();
        return redirect()->route('resep.index');
    }

    private function data(Request $request): array
    {
        $data = $request->validate([
            'nama' => 'required|max:100', 'jenis' => 'required|in:Makanan,Minuman',
            'keterangan' => 'required', 'porsi' => 'required', 'waktu' => 'required',
            'bahan' => 'required', 'langkah' => 'required', 'gambar' => 'nullable|image|max:2048',
        ]);
        unset($data['gambar']);
        foreach (['bahan', 'langkah'] as $k) {
            $data[$k] = array_values(array_filter(array_map('trim', explode("\n", $data[$k]))));
        }
        return $data;
    }

    private function simpanFoto(Request $request, Resep $resep): void
    {
        if ($file = $request->file('gambar')) {
            $nama = time().'.'.$file->extension();
            $file->move(public_path('uploads'), $nama);
            $resep->update(['foto' => 'uploads/'.$nama]);
        }
    }
}
