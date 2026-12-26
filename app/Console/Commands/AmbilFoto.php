<?php

namespace App\Console\Commands;

use App\Models\Resep;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class AmbilFoto extends Command
{
    protected $signature = 'foto:ambil';
    protected $description = 'Isi foto resep yang kosong dari Wikimedia Commons';

    private array $simpanan = [];

    public function handle(): void
    {
        // Kata cadangan kalau foto dengan nama persis tidak ada
        $cadangan = [
            'Nasi Goreng' => 'Nasi goreng', 'Mi Goreng' => 'Mie goreng', 'Bakwan' => 'Bakwan',
            'Sup' => 'Sayur sop', 'Saus Tiram' => 'Oyster sauce dish', 'Tumis' => 'Tumis',
            'Sayur Bening' => 'Sayur bayam', 'Sosis' => 'Sausage dish', 'Telur' => 'Telur dadar',
            'Tempe' => 'Orek tempe', 'Nugget' => 'Chicken nuggets',
        ];

        foreach (Resep::where('foto', '')->get() as $resep) {
            $url = $this->cari($resep->nama);
            foreach ($cadangan as $kunci => $kata) {
                if ($url) break;
                if (str_contains($resep->nama, $kunci)) $url = $this->cari($kata);
            }
            $url = $url ?: $this->cari('Indonesian food');

            if ($url) $resep->update(['foto' => $url]);
            $this->line($resep->nama.($url ? ' : ada' : ' : belum dapat'));
        }
    }

    private function cari(string $kata): ?string
    {
        if (array_key_exists($kata, $this->simpanan)) return $this->simpanan[$kata];

        sleep(1); // jeda supaya tidak diblokir
        $res = Http::withUserAgent('TugasKuliahResep/1.0')->timeout(20)
            ->get('https://commons.wikimedia.org/w/api.php', [
                'action' => 'query', 'format' => 'json', 'generator' => 'search',
                'gsrsearch' => $kata.' filetype:bitmap', 'gsrnamespace' => 6, 'gsrlimit' => 1,
                'prop' => 'imageinfo', 'iiprop' => 'url', 'iiurlwidth' => 800,
            ]);
        if ($res->failed()) return null;

        $hasil = collect($res->json('query.pages', []))->first();
        return $this->simpanan[$kata] = $hasil['imageinfo'][0]['thumburl'] ?? null;
    }
}
