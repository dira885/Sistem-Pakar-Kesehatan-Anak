<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Pemeriksaan Awal - SehatAnak.id</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f4f7fb;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }

        .ai-response ul,
        .ai-response ol {
            padding-left: 1.4rem;
            margin-bottom: 1rem;
        }

        .ai-response li {
            margin-bottom: 0.4rem;
            line-height: 1.6;
        }

        .ai-response h1,
        .ai-response h2,
        .ai-response h3,
        .ai-response h4,
        .ai-response strong {
            color: #1e293b;
        }

        .ai-response h1,
        .ai-response h2,
        .ai-response h3,
        .ai-response h4 {
            font-size: 1.05rem;
            font-weight: 700;
            color: #0d6efd;
            margin-top: 1.2rem;
        }

        .ai-response p {
            margin-bottom: 0.7rem;
            line-height: 1.65;
            color: #334155;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            .accordion-collapse {
                display: block !important;
            }

            body {
                background-color: white !important;
            }

            .card {
                box-shadow: none !important;
                border: 1px solid #cbd5e1 !important;
            }
        }
    </style>
</head>

<body>
    <div class="container py-4" style="max-width: 960px;">
        <!-- Navigasi Atas -->
        <div class="d-flex justify-content-between align-items-center mb-4 no-print flex-wrap gap-2">
            <a href="{{ route('konsultasi.index') }}" class="btn btn-white bg-white border shadow-sm fw-medium">
                <i class="bi bi-arrow-left me-1 text-primary"></i> Cek Keluhan Lain
            </a>
            <div class="d-flex gap-2">
                <a href="{{ route('konsultasi.riwayat') }}" class="btn btn-white bg-white border shadow-sm">
                    <i class="bi bi-clock-history me-1"></i> Riwayat
                </a>
                <button onclick="window.print()" class="btn btn-dark shadow-sm">
                    <i class="bi bi-printer me-1"></i> Cetak Hasil
                </button>
            </div>
        </div>

        @php
        $persen = $riwayat->persentase;
        if ($persen >= 70) {
        $warnaStatus = 'danger';
        $ikonStatus = 'bi-exclamation-octagon-fill';
        $labelStatus = 'Kecocokan Tinggi — Disarankan Periksa ke Dokter';
        } elseif ($persen >= 35) {
        $warnaStatus = 'warning';
        $ikonStatus = 'bi-exclamation-triangle-fill';
        $labelStatus = 'Kecocokan Sedang — Pantau Kondisi Anak';
        } else {
        $warnaStatus = 'info';
        $ikonStatus = 'bi-info-circle-fill';
        $labelStatus = 'Gejala Umum — Baca Analisis Dokter AI di Bawah';
        }
        @endphp

        <!-- Kartu 1: Ringkasan Hasil yang Mudah Dipahami Orang Tua -->
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
            <div class="bg-{{ $warnaStatus }} bg-opacity-10 border-bottom border-{{ $warnaStatus }} border-opacity-25 p-4">
                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">
                    <span class="badge bg-{{ $warnaStatus }} {{ $warnaStatus == 'warning' ? 'text-dark' : '' }} px-3 py-2 rounded-pill">
                        <i class="bi {{ $ikonStatus }} me-1"></i> {{ $labelStatus }}
                    </span>
                    <span class="text-muted small">No. Catatan #{{ str_pad($riwayat->id, 4, '0', STR_PAD_LEFT) }} • {{ $riwayat->created_at->format('d M Y, H:i') }}</span>
                </div>

                <div class="row align-items-center mt-3">
                    <div class="col-md-8">
                        <div class="small text-muted text-uppercase fw-semibold">Perkiraan Kondisi Utama:</div>
                        <h2 class="fw-bold text-dark mb-1">
                            {{ $riwayat->penyakit->nama ?? 'Membutuhkan Evaluasi Dokter AI' }}
                        </h2>
                        <p class="text-muted mb-0 small">Berdasarkan {{ $gejalaDipilih->count() }} keluhan yang Anda pilih</p>
                    </div>
                    <div class="col-md-4 text-md-end mt-3 mt-md-0">
                        <div class="bg-white rounded-3 p-3 d-inline-block border shadow-sm text-center" style="min-width: 140px;">
                            <div class="small text-muted">Tingkat Kecocokan</div>
                            <div class="fs-2 fw-bold text-{{ $warnaStatus == 'warning' ? 'dark' : $warnaStatus }}">{{ $persen }}%</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-body p-4 bg-white">
                <!-- Gejala yang Dipilih -->
                <div class="mb-4">
                    <div class="small fw-bold text-muted mb-2">KELUHAN YANG DIALAMI ANAK:</div>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($gejalaDipilih as $g)
                        <span class="badge bg-light text-dark border px-3 py-2 fw-normal fs-6">
                            <i class="bi bi-check-circle-fill text-primary me-1"></i> {{ $g->nama }}
                        </span>
                        @endforeach
                    </div>
                </div>

                <!-- Solusi Cepat dari Basis Pengetahuan Pakar -->
                @if($riwayat->penyakit && !empty($riwayat->penyakit->solusi))
                <div class="alert alert-success bg-success bg-opacity-10 border-success border-opacity-25 rounded-3 p-3 mb-0">
                    <h6 class="fw-bold text-success mb-1"><i class="bi bi-shield-plus me-1"></i> Langkah Pertolongan Pertama:</h6>
                    <p class="mb-0 text-dark">{{ $riwayat->penyakit->solusi }}</p>
                </div>
                @endif
            </div>
        </div>

        <!-- Kartu 2: Penjelasan Lengkap dari Asisten Dokter AI -->
        @if(!empty($aiInsight))
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white border-bottom p-4 d-flex align-items-center">
                <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-3 me-3">
                    <i class="bi bi-robot fs-3"></i>
                </div>
                <div>
                    <h5 class="mb-0 fw-bold text-dark">Penjelasan & Panduan Perawatan di Rumah</h5>
                    <small class="text-muted">Disusun oleh Asisten Dokter AI sesuai kombinasi gejala anak Anda</small>
                </div>
            </div>
            <div class="card-body p-4 ai-response bg-white rounded-bottom-4">
                {!! \Illuminate\Support\Str::markdown($aiInsight) !!}

                <div class="alert alert-light border mt-4 mb-0 d-flex align-items-start small text-muted">
                    <i class="bi bi-info-circle-fill text-primary me-2 mt-1"></i>
                    <div>
                        <strong>Catatan Penting:</strong> Informasi di atas adalah panduan awal untuk membantu orang tua. Jika kondisi anak tidak membaik atau muncul tanda bahaya, segera bawa anak ke Dokter Spesialis Anak atau IGD terdekat.
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Kartu 3: Detail Teknis Forward Chaining (Bisa dibuka untuk Demo Dosen) -->
        @if(!empty($hasil))
        <div class="accordion-body bg-white border-top">
            <div class="alert alert-primary bg-primary bg-opacity-10 border-0 small mb-3">
                <strong>Alur Penalaran Maju (Forward Chaining):</strong><br>
                <strong>Working Memory (Fakta Input):</strong>
                @foreach($gejalaDipilih as $g)
                <span class="badge bg-primary">{{ $g->kode }}</span>
                @endforeach
                &rarr; Mesin mencocokkan fakta terhadap premis <code>IF</code> pada basis aturan tervalidasi untuk menarik kesimpulan <code>THEN</code>.
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Aturan</th>
                            <th>Konklusi (THEN)</th>
                            <th>Evaluasi Premis (IF)</th>
                            <th>Status Pemicuan</th>
                            <th style="width: 22%;">Keyakinan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($hasil as $item)
                        <tr>
                            <td><span class="badge bg-dark">{{ $item['aturan'] ?? '-' }}</span></td>
                            <td class="fw-semibold">{{ $item['penyakit']->nama }}</td>
                            <td class="small">
                                <div><span class="text-success fw-bold">Cocok ({{ count($item['gejala_cocok'] ?? []) }}/{{ $item['total_syarat'] ?? '-' }}):</span> {{ implode(', ', $item['gejala_cocok'] ?? []) }}</div>
                                @if(!empty($item['gejala_kurang']))
                                <div class="text-muted">Belum terpenuhi: {{ implode(', ', $item['gejala_kurang']) }}</div>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ str_contains($item['status_aturan'] ?? '', 'PENUH') ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $item['status_aturan'] ?? 'TERPICU' }}
                                </span>
                            </td>
                            <td>
                                @php $lebar = $item['persen'] . '%'; @endphp
                                <div class="progress" style="height: 20px;">
                                    <div class="progress-bar {{ $loop->first ? 'bg-primary' : 'bg-secondary' }}"
                                        role="progressbar"
                                        @style(['width: ' . $lebar])>
                                                    {{ $item['persen'] }}%
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>