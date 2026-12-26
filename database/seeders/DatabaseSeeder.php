<?php

namespace Database\Seeders;

use App\Models\Resep;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['Nasi Goreng', 'Makanan', 'Nasi goreng manis gurih, cocok untuk sarapan.', 'Nasi_goreng_indonesia.jpg', '2 porsi', '20 menit',
                ['2 piring nasi putih dingin', '2 butir telur', '3 siung bawang merah', '2 siung bawang putih', '3 cabai merah', '2 sdm kecap manis', '1/2 sdt garam', '2 sdm minyak goreng', 'Mentimun dan tomat secukupnya'],
                ['Haluskan bawang merah, bawang putih, dan cabai.', 'Panaskan minyak, tumis bumbu sampai harum.', 'Sisihkan bumbu, masukkan telur lalu orak-arik.', 'Masukkan nasi, kecap, dan garam. Aduk dengan api besar 3–5 menit.', 'Sajikan dengan mentimun dan tomat.']],
            ['Soto Ayam', 'Makanan', 'Sup ayam berkuah kuning yang hangat.', 'Soto ayam.JPG', '4 porsi', '60 menit',
                ['500 g ayam', '1,5 liter air', '6 siung bawang merah', '4 siung bawang putih', '3 cm kunyit', '2 cm jahe', '3 butir kemiri', '2 batang serai', '4 lembar daun jeruk', '2 sdt garam', '2 sdm minyak goreng', '100 g soun', '100 g taoge', '2 butir telur rebus', 'Daun bawang, bawang goreng, dan jeruk nipis'],
                ['Rebus ayam dalam air sampai mendidih, buang busanya.', 'Haluskan bawang, kunyit, jahe, dan kemiri.', 'Tumis bumbu halus bersama serai dan daun jeruk sampai matang.', 'Masukkan tumisan dan garam ke rebusan, masak sampai ayam empuk.', 'Angkat ayam, goreng sebentar, lalu suwir.', 'Seduh soun, lalu tata bersama taoge, ayam, dan telur. Siram kuah panas.']],
            ['Es Cendol', 'Minuman', 'Cendol hijau dengan santan dan gula merah.', 'Cendol_in_a_Glass.JPG', '4 gelas', '60 menit',
                ['100 g tepung beras', '25 g tepung sagu', '500 ml air', '1/4 sdt pasta pandan', '1/4 sdt garam', '400 ml santan', '200 g gula merah', '100 ml air untuk sirup', 'Es batu secukupnya', 'Air es untuk menampung cendol'],
                ['Campur tepung, 500 ml air, pasta pandan, dan garam.', 'Masak sambil diaduk sampai kental dan meletup.', 'Tekan adonan panas lewat cetakan cendol ke dalam air es.', 'Rebus santan sambil diaduk, lalu dinginkan.', 'Masak gula merah dengan 100 ml air, saring, dinginkan.', 'Susun sirup, cendol, es, dan santan di gelas.']],
            ['Es Lemon Tea', 'Minuman', 'Teh dingin segar dengan perasan lemon.', 'NCI_iced_tea.jpg', '2 gelas', '10 menit',
                ['2 kantong teh', '300 ml air panas', '3 sdm gula pasir', '1 buah lemon', 'Es batu secukupnya'],
                ['Seduh teh dengan air panas selama 3–5 menit.', 'Angkat kantong teh, larutkan gula.', 'Biarkan agak dingin, lalu beri perasan lemon.', 'Tuang ke gelas berisi es batu.']],
            ['Sayur Bening Bayam', 'Makanan', 'Sayur segar untuk keluarga.', '', '4 porsi', '20 menit', ['1 ikat bayam', '1 buah jagung manis', '3 siung bawang merah', '1 liter air', '1 sdt garam', '1 sdt gula'], ['Didihkan air bersama irisan bawang merah.', 'Masukkan jagung, masak sampai empuk.', 'Masukkan bayam, garam, dan gula. Masak 2 menit.']],
            ['Tumis Bayam Telur', 'Makanan', 'Lauk sayur yang cepat dibuat.', '', '2 porsi', '15 menit', ['1 ikat bayam', '2 butir telur', '3 siung bawang putih', '1/2 sdt garam', '1 sdm minyak goreng'], ['Tumis bawang putih sampai harum.', 'Masukkan telur, orak-arik.', 'Masukkan bayam dan garam, aduk sampai layu.']],
            ['Nugget Saus Pedas Manis', 'Makanan', 'Nugget renyah dibalut saus.', 'McDonalds-Chicken-McNuggets.jpg', '3 porsi', '20 menit', ['10 potong nugget', '3 sdm saus sambal', '2 sdm saus tomat', '1 sdm kecap manis', '2 siung bawang putih', 'Minyak goreng'], ['Goreng nugget sampai keemasan.', 'Tumis bawang putih, masukkan semua saus dan sedikit air.', 'Masukkan nugget, aduk rata.']],
            ['Sosis Asam Manis', 'Makanan', 'Favorit anak-anak.', '', '3 porsi', '15 menit', ['5 buah sosis', '1 buah bawang bombai', '3 sdm saus tomat', '1 sdm saus sambal', '1 sdt gula', '1 sdm minyak goreng'], ['Kerat dan potong sosis.', 'Tumis bombai, lalu masukkan sosis.', 'Tambahkan saus, gula, dan sedikit air. Masak sampai mengental.']],
            ['Sup Sosis Sayur', 'Makanan', 'Sup hangat rumahan.', '', '4 porsi', '30 menit', ['4 buah sosis', '2 buah wortel', '2 buah kentang', '1 batang seledri', '3 siung bawang putih', '1 liter air', '1 sdt garam', '1/2 sdt merica'], ['Didihkan air, masukkan wortel dan kentang.', 'Tumis bawang putih, tuang ke rebusan.', 'Masukkan sosis, garam, merica, dan seledri. Masak sampai empuk.']],
            ['Telur Dadar Sosis', 'Makanan', 'Sarapan praktis.', '', '2 porsi', '10 menit', ['3 butir telur', '2 buah sosis', '1 batang daun bawang', '1/4 sdt garam', '1 sdm minyak goreng'], ['Kocok telur dengan irisan sosis, daun bawang, dan garam.', 'Tuang ke wajan panas.', 'Balik dan masak sampai matang.']],
            ['Orek Tempe', 'Makanan', 'Lauk tahan lama.', '', '4 porsi', '25 menit', ['1 papan tempe', '4 siung bawang merah', '2 siung bawang putih', '3 buah cabai merah', '3 sdm kecap manis', 'Minyak goreng'], ['Potong kecil tempe lalu goreng.', 'Tumis bawang dan cabai.', 'Masukkan tempe dan kecap, aduk sampai meresap.']],
            ['Mi Goreng Rumahan', 'Makanan', 'Mi goreng dengan sayur.', 'Mi Goreng GM.jpg', '2 porsi', '20 menit', ['200 g mi telur', '1 butir telur', '1 ikat sawi', '3 siung bawang putih', '2 sdm kecap manis', '1/2 sdt garam', 'Minyak goreng'], ['Rebus mi, tiriskan.', 'Tumis bawang putih dan telur.', 'Masukkan sawi, mi, kecap, dan garam. Aduk rata.']],
            ['Es Buah', 'Minuman', 'Segar untuk siang hari.', 'Es_Buah_2.JPG', '4 gelas', '15 menit', ['1/4 buah melon', '1/4 buah pepaya', '5 buah stroberi', '4 sdm sirup', '3 sdm susu kental manis', 'Es batu', '500 ml air'], ['Potong kecil semua buah.', 'Campur dengan air, sirup, dan susu.', 'Tambahkan es batu.']],
        ];

        foreach ($data as [$nama, $jenis, $keterangan, $foto, $porsi, $waktu, $bahan, $langkah]) {
            Resep::firstOrCreate(['nama' => $nama], compact('jenis', 'keterangan', 'foto', 'porsi', 'waktu', 'bahan', 'langkah'));
        }

        // Akun login
        if (!User::where('username', 'admin')->exists()) {
            (new User)->forceFill([
                'name' => 'Admin', 'username' => 'admin',
                'email' => 'admin@dapur.test', 'password' => Hash::make('admin123'),
            ])->save();
        }

        // Variasi resep: setiap bahan x setiap cara masak
        $utama = [
            'Ayam' => ['300 g ayam', 'Potong kecil ayam, lalu rebus sampai matang.'],
            'Telur' => ['3 butir telur', 'Kocok telur, orak-arik sampai matang.'],
            'Tahu' => ['4 buah tahu', 'Potong dadu tahu, goreng sebentar.'],
            'Tempe' => ['1 papan tempe', 'Potong dadu tempe, goreng sebentar.'],
            'Sosis' => ['5 buah sosis', 'Iris serong sosis.'],
            'Nugget' => ['8 potong nugget', 'Goreng nugget, lalu potong-potong.'],
            'Bakso' => ['10 butir bakso', 'Belah bakso menjadi dua.'],
            'Udang' => ['200 g udang', 'Kupas dan cuci udang, masak sampai berubah warna.'],
            'Ikan' => ['300 g fillet ikan', 'Potong ikan, goreng sampai matang.'],
            'Daging Sapi' => ['250 g daging sapi', 'Rebus daging sampai empuk, lalu iris tipis.'],
            'Jamur' => ['200 g jamur tiram', 'Suwir jamur, cuci, lalu peras.'],
            'Kentang' => ['3 buah kentang', 'Potong dadu kentang, goreng sampai empuk.'],
            'Wortel' => ['3 buah wortel', 'Iris tipis wortel, rebus sebentar.'],
            'Bayam' => ['1 ikat bayam', 'Petik dan cuci bayam.'],
            'Kangkung' => ['1 ikat kangkung', 'Petik dan cuci kangkung.'],
            'Sawi' => ['1 ikat sawi', 'Cuci dan potong sawi.'],
            'Buncis' => ['200 g buncis', 'Iris serong buncis, rebus sebentar.'],
            'Brokoli' => ['1 bonggol brokoli', 'Potong brokoli per kuntum, rendam air garam lalu bilas.'],
            'Terong' => ['2 buah terong', 'Potong terong, goreng sebentar.'],
            'Kol' => ['1/4 buah kol', 'Iris kasar kol, cuci bersih.'],
        ];
        $cara = [
            'Tumis %s Bawang' => ['20 menit', ['4 siung bawang merah', '2 siung bawang putih', 'Garam', 'Minyak goreng'],
                ['Tumis irisan bawang sampai harum.', 'Masukkan bahan utama, garam, dan sedikit air. Masak sampai matang.']],
            '%s Saus Tiram' => ['20 menit', ['2 siung bawang putih', '1/2 buah bawang bombai', '2 sdm saus tiram', 'Minyak goreng'],
                ['Tumis bawang putih dan bombai.', 'Masukkan bahan utama, saus tiram, dan sedikit air. Masak sampai meresap.']],
            'Sup %s' => ['30 menit', ['1 liter air', '3 siung bawang putih', '1 batang seledri', '1 sdt garam', '1/2 sdt merica'],
                ['Didihkan air, tambahkan tumisan bawang putih.', 'Masukkan bahan utama, garam, merica, dan seledri. Masak sampai matang.']],
            'Nasi Goreng %s' => ['20 menit', ['2 piring nasi', '4 siung bawang merah', '2 sdm kecap manis', 'Garam', 'Minyak goreng'],
                ['Tumis bawang merah sampai harum, masukkan bahan utama.', 'Masukkan nasi, kecap, dan garam. Aduk dengan api besar.']],
            'Mi Goreng %s' => ['25 menit', ['200 g mi telur', '3 siung bawang putih', '2 sdm kecap manis', 'Garam', 'Minyak goreng'],
                ['Rebus mi lalu tiriskan.', 'Tumis bawang putih, masukkan bahan utama, mi, kecap, dan garam.']],
            'Bakwan %s' => ['30 menit', ['150 g tepung terigu', '150 ml air', '2 siung bawang putih halus', '1 sdt garam', 'Minyak goreng'],
                ['Cincang bahan utama, campur dengan tepung, air, bawang, dan garam.', 'Goreng per sendok sampai keemasan dan matang di bagian dalam.']],
        ];
        foreach ($utama as $b => [$takaran, $siapkan]) {
            foreach ($cara as $pola => [$waktu, $bumbu, $langkah]) {
                Resep::firstOrCreate(['nama' => sprintf($pola, $b)], [
                    'jenis' => 'Makanan', 'keterangan' => 'Masakan rumahan berbahan '.strtolower($b).'.',
                    'foto' => '', 'porsi' => '3 porsi', 'waktu' => $waktu,
                    'bahan' => array_merge([$takaran], $bumbu),
                    'langkah' => array_merge([$siapkan], $langkah),
                ]);
            }
        }
    }
}
