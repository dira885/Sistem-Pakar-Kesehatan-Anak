<?php

namespace App\Http\Controllers;

use App\Models\Gejala;
use App\Models\Aturan;
use App\Models\Riwayat;
use App\Models\Penyakit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class KonsultasiController extends Controller
{
    public function index()
    {
        // Hanya tampilkan gejala yang sudah divalidasi oleh Pakar/Dokter (Dinamis)
        $gejalas = Gejala::where('is_validated', true)->orderBy('kode')->get();
        $totalPenyakit = Penyakit::count();
        $totalAturan = Aturan::where('status_validasi', 'disetujui')->count();

        return view('konsultasi', compact('gejalas', 'totalPenyakit', 'totalAturan'));
    }

    public function proses(Request $request)
    {
        $request->validate([
            'gejala'   => 'required|array|min:1',
            'gejala.*' => 'exists:gejalas,id',
        ]);

        // 1. WORKING MEMORY (Fakta Awal yang Diinput Pengguna)
        $gejalaDipilih = Gejala::whereIn('id', $request->gejala)->get();
        $workingMemory = $gejalaDipilih->pluck('kode')->toArray();
        $namaGejala = $gejalaDipilih->pluck('nama')->implode(', ');

        // Ambil bobot klinis & aturan yang sudah disetujui Pakar secara dinamis dari DB
        $bobotGejala = Gejala::pluck('bobot', 'kode')->toArray();
        $aturans = Aturan::where('status_validasi', 'disetujui')
            ->with(['gejalas', 'penyakit'])
            ->orderBy('kode')
            ->get();

        $hasil = [];
        $jejakInferensi = [];

        // 2. INFERENCE ENGINE: WEIGHTED FORWARD CHAINING (DATA-DRIVEN)
        foreach ($aturans as $aturan) {
            if (!$aturan->penyakit) continue;

            // Hanya hitung premis gejala yang aktif & tervalidasi
            $gejalaValidAturan = $aturan->gejalas->where('is_validated', true);
            $kodePremis = $gejalaValidAturan->pluck('kode')->toArray();
            $totalSyarat = count($kodePremis);

            if ($totalSyarat === 0) continue;

            // Evaluasi Premis: Mencocokkan fakta di Working Memory dengan syarat aturan (IF)
            $faktaCocok = array_values(array_intersect($workingMemory, $kodePremis));
            $faktaKurang = array_values(array_diff($kodePremis, $workingMemory));
            $faktaTidakRelevan = array_values(array_diff($workingMemory, $kodePremis));

            $jumlahCocok = count($faktaCocok);

            if ($jumlahCocok > 0) {
                $totalBobotPremis = array_sum(array_map(fn($k) => $bobotGejala[$k] ?? 1, $kodePremis));
                $bobotTerpenuhi = array_sum(array_map(fn($k) => $bobotGejala[$k] ?? 1, $faktaCocok));

                // Status Pemicuan Aturan (Rule Firing Status)
                $isExactMatch = ($jumlahCocok === $totalSyarat && count($faktaTidakRelevan) === 0);
                $isAllPremiseMet = ($jumlahCocok === $totalSyarat);

                // Perhitungan Tingkat Keyakinan (Weighted Specificity + Relevance Penalty)
                $skorDasar = ($bobotTerpenuhi / $totalBobotPremis) * 100;
                $penalti = count($faktaTidakRelevan) * 5;
                $persen = $isExactMatch ? 100 : max(5, min(99, round($skorDasar - $penalti)));

                $statusAturan = $isAllPremiseMet
                    ? 'TERPICU PENUH (Exact Rule Fired)'
                    : 'TERPICU PARSIAL (Partial Match)';

                $jejakInferensi[] = [
                    'kode_aturan'   => $aturan->kode,
                    'premis_if'     => $kodePremis,
                    'konklusi_then' => $aturan->penyakit->nama,
                    'fakta_cocok'   => $faktaCocok,
                    'fakta_kurang'  => $faktaKurang,
                    'status'        => $statusAturan,
                    'skor'          => $persen,
                ];

                // 3. CONFLICT RESOLUTION (Ambil nilai tertinggi jika ada beberapa aturan menuju penyakit sama)
                if (!isset($hasil[$aturan->penyakit_id]) || $hasil[$aturan->penyakit_id]['persen'] < $persen) {
                    $hasil[$aturan->penyakit_id] = [
                        'penyakit'      => $aturan->penyakit,
                        'persen'        => $persen,
                        'gejala_cocok'  => $faktaCocok,
                        'gejala_kurang' => $faktaKurang,
                        'total_syarat'  => $totalSyarat,
                        'aturan'        => $aturan->kode,
                        'status_aturan' => $statusAturan,
                    ];
                }
            }
        }

        // --- KONDISI A: TIDAK ADA ATURAN YANG TERPICU (AI FALLBACK) ---
        if (empty($hasil)) {
            $prompt = "Awali jawaban dengan sapaan hangat 'Halo Ayah/Ibu,'. Pasien anak mengalami keluhan: {$namaGejala}. Basis pengetahuan sistem pakar tidak menemukan aturan yang terpicu. Berikan edukasi medis awal dalam Bahasa Indonesia yang empatik dengan 3 poin jelas:\n1. **Kemungkinan Kondisi Medis**\n2. **Pertolongan Pertama & Perawatan di Rumah**\n3. **Tanda Bahaya (Red Flags) ke Dokter/IGD**";
            $aiInsight = $this->panggilAI($prompt);

            $riwayat = Riwayat::create([
                'user_id'        => Auth::id(),
                'gejala_dipilih' => $workingMemory,
                'penyakit_id'    => null,
                'persentase'     => 0,
            ]);

            return redirect()->route('konsultasi.hasil', $riwayat->id)->with([
                'hasil'           => [],
                'jejakInferensi'  => [],
                'gejalaDipilih'   => $gejalaDipilih,
                'ai_insight'      => $aiInsight
            ]);
        }

        // Urutkan hasil konklusi dari tingkat keyakinan tertinggi
        usort($hasil, fn($a, $b) => $b['persen'] <=> $a['persen']);

        $riwayat = Riwayat::create([
            'user_id'        => Auth::id(),
            'gejala_dipilih' => $workingMemory,
            'penyakit_id'    => $hasil[0]['penyakit']->id,
            'persentase'     => $hasil[0]['persen'],
        ]);

        $penyakitTeratas = $hasil[0]['penyakit']->nama;
        $persenTeratas = $hasil[0]['persen'];
        $prompt = "Awali jawaban dengan sapaan hangat 'Halo Ayah/Ibu,'. Hasil inferensi Forward Chaining menunjukkan anak mengalami keluhan: {$namaGejala}, mengarah pada **{$penyakitTeratas}** (Tingkat kecocokan: {$persenTeratas}%). Berikan panduan untuk orang tua dalam Bahasa Indonesia yang empatik dan mudah dipahami dengan 3 poin jelas:\n1. **Penjelasan Kondisi {$penyakitTeratas}**\n2. **Panduan Perawatan Awal di Rumah**\n3. **Tanda Bahaya (Red Flags) ke Dokter/IGD**";

        $aiInsight = $this->panggilAI($prompt);

        return redirect()->route('konsultasi.hasil', $riwayat->id)->with([
            'hasil'           => $hasil,
            'jejakInferensi'  => $jejakInferensi,
            'gejalaDipilih'   => $gejalaDipilih,
            'ai_insight'      => $aiInsight
        ]);
    }

    public function hasil(int $id)
    {
        $riwayat = Riwayat::with('penyakit')->findOrFail($id);
        $hasil          = session('hasil', []);
        $jejakInferensi = session('jejakInferensi', []);
        $gejalaDipilih  = session('gejalaDipilih', collect());
        $aiInsight      = session('ai_insight', '');

        if ($gejalaDipilih->isEmpty() && is_array($riwayat->gejala_dipilih)) {
            $gejalaDipilih = Gejala::whereIn('kode', $riwayat->gejala_dipilih)->get();
        }

        return view('hasil', compact('riwayat', 'hasil', 'jejakInferensi', 'gejalaDipilih', 'aiInsight'));
    }

    public function riwayat()
    {
        $query = Riwayat::with(['penyakit', 'user'])->latest();
        if (Auth::user()->role === 'user') {
            $query->where('user_id', Auth::id());
        }
        $riwayats = $query->paginate(10);
        return view('riwayat', compact('riwayats'));
    }

    private function panggilAI(string $prompt)
    {
        try {
            $apiKey = trim(env('GROQ_API_KEY', ''));
            if (empty($apiKey)) {
                return 'Catatan AI tidak aktif: GROQ_API_KEY belum dikonfigurasi di file .env.';
            }

            $modelRes = Http::withoutVerifying()
                ->withToken($apiKey)
                ->timeout(10)
                ->get('https://api.groq.com/openai/v1/models');

            $kandidatModel = [];
            if ($modelRes->successful()) {
                $models = collect($modelRes->json('data', []))->pluck('id');
                $kandidatModel = $models->filter(function ($id) {
                    return !str_contains($id, 'whisper')
                        && !str_contains($id, 'guard')
                        && !str_contains($id, 'vision')
                        && !str_contains($id, 'tts');
                })->values()->toArray();
            }

            if (empty($kandidatModel)) {
                return 'Layanan AI sementara tidak tersedia (tidak ada model aktif).';
            }

            $lastError = '';
            foreach ($kandidatModel as $model) {
                $response = Http::withoutVerifying()
                    ->withToken($apiKey)
                    ->timeout(25)
                    ->post('https://api.groq.com/openai/v1/chat/completions', [
                        'model'       => $model,
                        'messages'    => [
                            [
                                'role'    => 'system',
                                'content' => 'Kamu adalah Dokter Spesialis Anak (Sp.A) yang ramah dan empatik. Selalu awali penjelasan dengan sapaan "Halo Ayah/Ibu," lalu berikan 3 poin panduan yang jelas, menenangkan, dan terstruktur dalam Bahasa Indonesia (sekitar 150-200 kata).'
                            ],
                            [
                                'role'    => 'user',
                                'content' => $prompt . ' /no_think'
                            ]
                        ],
                        'temperature' => 0.35,
                        'max_tokens'  => 450
                    ]);

                if ($response->successful()) {
                    $hasilTeks = $response->json('choices.0.message.content');
                    $hasilTeks = preg_replace('/<think>.*?<\/think>/s', '', $hasilTeks);
                    return trim($hasilTeks);
                }

                $lastError = 'Catatan AI belum dapat dimuat (Status ' . $response->status() . ').';
            }

            return $lastError;
        } catch (\Exception $e) {
            return 'Catatan AI sementara tidak dapat terhubung: ' . $e->getMessage();
        }
    }
}
