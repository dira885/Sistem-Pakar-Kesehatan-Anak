<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Gejala;
use App\Models\Penyakit;
use App\Models\Aturan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('aturan_gejala')->truncate();
        Aturan::truncate();
        Penyakit::truncate();
        Gejala::truncate();
        User::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 1. Akun Demo untuk 3 Peran Pengguna
        User::create([
            'name'     => 'Ibu Rina (Orang Tua)',
            'email'    => 'ortu@sehatanak.id',
            'password' => Hash::make('password123'),
            'role'     => 'user',
        ]);

        User::create([
            'name'     => 'Administrator Sistem',
            'email'    => 'admin@sehatanak.id',
            'password' => Hash::make('password123'),
            'role'     => 'admin',
        ]);

        User::create([
            'name'     => 'dr. Amanda Putri, Sp.A',
            'email'    => 'dokter@sehatanak.id',
            'password' => Hash::make('password123'),
            'role'     => 'pakar',
        ]);

        // 2. Data Gejala Dinamis [Nama, Kategori, Bobot]
        $gejalas = [
            'G01' => ['Demam tinggi mendadak', 'Demam & Kondisi Umum', 1],
            'G02' => ['Batuk kering atau berdahak', 'Saluran Pernapasan & Tenggorokan', 1],
            'G03' => ['Pilek / hidung tersumbat', 'Saluran Pernapasan & Tenggorokan', 1],
            'G04' => ['Sakit kepala / pusing', 'Demam & Kondisi Umum', 1],
            'G05' => ['Ruam atau bintik merah pada kulit', 'Kulit & Area Mata', 2],
            'G06' => ['Anak tampak lesu / lemas', 'Demam & Kondisi Umum', 1],
            'G07' => ['Nafsu makan berkurang drastis', 'Demam & Kondisi Umum', 1],
            'G08' => ['Sakit tenggorokan / sulit menelan', 'Saluran Pernapasan & Tenggorokan', 3],
            'G09' => ['Mual dan muntah', 'Pencernaan & Cairan Tubuh', 2],
            'G10' => ['Diare / BAB cair lebih dari 3x sehari', 'Pencernaan & Cairan Tubuh', 3],
            'G11' => ['Nyeri perut / kram perut', 'Pencernaan & Cairan Tubuh', 2],
            'G12' => ['Mata merah dan berair', 'Kulit & Area Mata', 3],
            'G13' => ['Sesak napas / napas berbunyi (mengi)', 'Saluran Pernapasan & Tenggorokan', 3],
            'G14' => ['Bintik merah berair (lenting) gatal', 'Kulit & Area Mata', 4],
            'G15' => ['Bibir kering dan mata cekung (tanda dehidrasi)', 'Pencernaan & Cairan Tubuh', 3],
        ];

        foreach ($gejalas as $kode => $detail) {
            Gejala::create([
                'kode'         => $kode,
                'nama'         => $detail[0],
                'kategori'     => $detail[1],
                'bobot'        => $detail[2],
                'is_validated' => true,
            ]);
        }

        // 3. Basis Pengetahuan Penyakit & Aturan
        $rules = [
            ['P01', 'ISPA / Common Cold (Flu)', ['G01', 'G02', 'G03', 'G06'], 'Perbanyak asupan cairan hangat, pastikan anak istirahat cukup, gunakan pelembap udara (humidifier), dan berikan parasetamol sesuai dosis berat badan jika demam tinggi.'],
            ['P02', 'Demam Berdarah Dengue (DBD)', ['G01', 'G04', 'G05', 'G06', 'G07', 'G09'], 'Segera periksakan ke dokter/IGD untuk cek darah lengkap (trombosit & hematokrit). Berikan cairan elektrolit/air putih sesering mungkin dan hindari ibuprofen/aspirin.'],
            ['P03', 'Faringitis (Radang Tenggorokan)', ['G01', 'G02', 'G07', 'G08'], 'Berikan makanan lunak dan hangat, hindari makanan berminyak/dingin, jaga hidrasi tubuh, dan konsultasikan ke dokter jika demam berlangsung lebih dari 3 hari.'],
            ['P04', 'Gastroenteritis (Diare Akut)', ['G01', 'G06', 'G09', 'G10', 'G11', 'G15'], 'Berikan larutan oralit setiap kali anak BAB cair untuk mencegah dehidrasi, lanjutkan pemberian ASI/makanan lembut, dan berikan suplemen Zinc selama 10 hari sesuai anjuran dokter.'],
            ['P05', 'Morbili (Campak)', ['G01', 'G02', 'G03', 'G05', 'G12'], 'Isolasi anak sementara untuk mencegah penularan, jaga asupan cairan dan nutrisi bergizi, redupkan cahaya ruangan jika mata silau, dan bawa ke dokter untuk pemberian vitamin A.'],
            ['P06', 'Varisela (Cacar Air)', ['G01', 'G04', 'G06', 'G07', 'G14'], 'Jaga kebersihan kulit dengan mandi air hangat, potong pendek kuku anak agar lenting tidak pecah/infeksi sekunder, oleskan bedak salisil/losion kalamin, dan istirahatkan di rumah.'],
            ['P07', 'Bronkopneumonia / Asma Anak', ['G01', 'G02', 'G06', 'G13'], 'Segera bawa anak ke fasilitas kesehatan atau IGD terdekat terutama jika terlihat tarikan dinding dada ke dalam, napas cepat, atau bibir tampak kebiruan.'],
        ];

        $hasDeskripsi = Schema::hasColumn('penyakits', 'deskripsi');

        foreach ($rules as $index => $item) {
            $dataPenyakit = [
                'kode'   => $item[0],
                'nama'   => $item[1],
                'solusi' => $item[3],
            ];
            if ($hasDeskripsi) {
                $dataPenyakit['deskripsi'] = 'Kondisi medis pediatri yang teridentifikasi berdasarkan pencocokan gejala klinis pada sistem pakar.';
            }

            $penyakit = Penyakit::create($dataPenyakit);

            $aturan = Aturan::create([
                'kode'            => 'R' . str_pad($index + 1, 2, '0', STR_PAD_LEFT),
                'penyakit_id'     => $penyakit->id,
                'status_validasi' => 'disetujui',
                'catatan_pakar'   => 'Tervalidasi sesuai panduan klinis pediatri dasar.',
            ]);

            $gejalaIds = Gejala::whereIn('kode', $item[2])->pluck('id')->toArray();
            $aturan->gejalas()->attach($gejalaIds);
        }
    }
}
