<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Kesehatan Anak - SehatAnak.id</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f4f7fb;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }

        .hero-box {
            background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
            border-radius: 16px;
            color: white;
        }

        .step-badge {
            width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-weight: bold;
        }

        .gejala-card {
            cursor: pointer;
            transition: all 0.2s ease;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            background: #ffffff;
        }

        .gejala-card:hover {
            border-color: #93c5fd;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(13, 110, 253, 0.08);
        }

        .gejala-card:has(.form-check-input:checked) {
            border-color: #0d6efd;
            background-color: #eff6ff;
        }

        .form-check-input:checked+.gejala-label {
            color: #0d6efd;
            font-weight: 600;
        }

        .floating-bar {
            position: sticky;
            bottom: 20px;
            z-index: 100;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(8px);
            border: 1px solid #cbd5e1;
            border-radius: 16px;
        }
    </style>
</head>

<body>
    <!-- Navigasi Berdasarkan Peran -->
    <nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
        <div class="container" style="max-width: 960px;">
            <a class="navbar-brand fw-bold text-primary d-flex align-items-center" href="{{ route('konsultasi.index') }}">
                <i class="bi bi-heart-pulse-fill fs-4 me-2"></i>
                <span>SehatAnak<span class="text-dark">.id</span></span>
            </a>
            <div class="ms-auto d-flex align-items-center gap-2">
                @if(auth()->user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}" class="btn btn-dark btn-sm"><i class="bi bi-gear me-1"></i> Panel Admin</a>
                @elseif(auth()->user()->role === 'pakar')
                <a href="{{ route('pakar.dashboard') }}" class="btn btn-success btn-sm"><i class="bi bi-shield-check me-1"></i> Panel Pakar</a>
                @endif
                <a href="{{ route('konsultasi.riwayat') }}" class="btn btn-light border btn-sm fw-medium">
                    <i class="bi bi-clock-history me-1 text-primary"></i> Riwayat Cek
                </a>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm">Keluar</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container py-4" style="max-width: 960px;">
        <!-- Banner Panduan -->
        <div class="hero-box p-4 mb-4 shadow-sm">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="small opacity-75 mb-1">Halo, {{ auth()->user()->name }}</div>
                    <h3 class="fw-bold mb-2">Asisten Cek Kesehatan Anak</h3>
                    <p class="mb-3 opacity-90">Pilih keluhan atau gejala yang sedang dialami si kecil untuk mendapatkan perkiraan kondisi kesehatan awal dan panduan pertolongan pertama.</p>
                    <div class="d-flex flex-wrap gap-3 small">
                        <div class="d-flex align-items-center">
                            <span class="step-badge bg-white text-primary me-2">1</span> Pilih Keluhan Anak
                        </div>
                        <div class="d-flex align-items-center">
                            <span class="step-badge bg-white text-primary me-2">2</span> Klik Cek Sekarang
                        </div>
                        <div class="d-flex align-items-center">
                            <span class="step-badge bg-white text-primary me-2">3</span> Baca Saran Dokter AI
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                    <div class="bg-white bg-opacity-10 rounded-3 p-3 text-start d-inline-block">
                        <div class="small opacity-75">Basis Pengetahuan Tervalidasi:</div>
                        <div class="fw-bold fs-5">{{ $totalPenyakit }} Kondisi & {{ $gejalas->count() }} Gejala</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kotak Pencarian & Form Gejala Dinamis -->
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-3 p-md-4">
                <div class="row g-2 align-items-center mb-4">
                    <div class="col-md-8">
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                            <input type="text" id="searchGejala" class="form-control bg-light border-start-0" placeholder="Ketik keluhan anak (contoh: demam, batuk, diare, bintik)...">
                        </div>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <button type="button" id="btnReset" class="btn btn-outline-secondary btn-sm w-100 w-md-auto">
                            <i class="bi bi-arrow-counterclockwise me-1"></i> Hapus Semua Pilihan
                        </button>
                    </div>
                </div>

                @if ($errors->any())
                <div class="alert alert-warning border-0 rounded-3 d-flex align-items-center">
                    <i class="bi bi-exclamation-triangle-fill fs-4 me-3 text-warning"></i>
                    <div>Silakan pilih minimal <strong>1 gejala atau keluhan</strong> yang dialami anak terlebih dahulu.</div>
                </div>
                @endif

                <form action="{{ route('konsultasi.proses') }}" method="POST" id="formDiagnosa">
                    @csrf

                    @php
                    $ikonKategori = [
                    'Demam & Kondisi Umum' => 'bi-thermometer-half text-danger',
                    'Saluran Pernapasan & Tenggorokan' => 'bi-lungs text-primary',
                    'Pencernaan & Cairan Tubuh' => 'bi-bandaid text-warning',
                    'Kulit & Area Mata' => 'bi-eye text-success',
                    ];
                    @endphp

                    @forelse($gejalas->groupBy('kategori') as $judulKategori => $itemsKategori)
                    <div class="kategori-section mb-4">
                        <h6 class="fw-bold text-secondary mb-3 d-flex align-items-center">
                            <i class="bi {{ $ikonKategori[$judulKategori] ?? 'bi-clipboard2-pulse text-primary' }} fs-5 me-2"></i>
                            {{ $judulKategori }}
                        </h6>
                        <div class="row g-2">
                            @foreach($itemsKategori as $gejala)
                            <div class="col-md-6 gejala-item">
                                <label class="card gejala-card p-3 h-100 d-flex flex-row align-items-center mb-0" for="gejala{{ $gejala->id }}">
                                    <input class="form-check-input me-3 fs-5 mt-0"
                                        type="checkbox"
                                        name="gejala[]"
                                        value="{{ $gejala->id }}"
                                        id="gejala{{ $gejala->id }}">
                                    <div class="gejala-label d-flex justify-content-between align-items-center w-100">
                                        <span>{{ $gejala->nama }}</span>
                                        <span class="badge bg-light text-muted border ms-2">{{ $gejala->kode }}</span>
                                    </div>
                                </label>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @empty
                    <div class="alert alert-info">Belum ada data gejala yang divalidasi oleh Pakar.</div>
                    @endforelse

                    <!-- Bilah Aksi Mengambang -->
                    <div class="floating-bar p-3 shadow d-flex justify-content-between align-items-center flex-wrap gap-2 mt-4">
                        <div>
                            <span class="fw-bold text-dark fs-6" id="selectedCount">Belum ada keluhan dipilih</span>
                            <div class="small text-muted">Centang semua gejala yang terlihat pada anak</div>
                        </div>
                        <button type="submit" id="btnSubmit" class="btn btn-primary btn-lg px-4 fw-bold rounded-3">
                            <i class="bi bi-check2-circle me-2"></i>Cek Kondisi Anak Sekarang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('searchGejala').addEventListener('keyup', function() {
            let keyword = this.value.toLowerCase();
            document.querySelectorAll('.gejala-item').forEach(item => {
                item.style.display = item.innerText.toLowerCase().includes(keyword) ? '' : 'none';
            });
            document.querySelectorAll('.kategori-section').forEach(sec => {
                let visibleItems = sec.querySelectorAll('.gejala-item:not([style*="display: none"])').length;
                sec.style.display = visibleItems > 0 ? '' : 'none';
            });
        });

        const checkboxes = document.querySelectorAll('input[type="checkbox"]');
        const countDisplay = document.getElementById('selectedCount');

        function updateCounter() {
            let checked = document.querySelectorAll('input[type="checkbox"]:checked').length;
            if (checked === 0) {
                countDisplay.innerHTML = 'Belum ada keluhan dipilih';
                countDisplay.className = 'fw-bold text-muted fs-6';
            } else {
                countDisplay.innerHTML = '<span class="badge bg-primary me-1">' + checked + '</span> Keluhan dipilih';
                countDisplay.className = 'fw-bold text-primary fs-6';
            }
        }
        checkboxes.forEach(cb => cb.addEventListener('change', updateCounter));

        document.getElementById('btnReset').addEventListener('click', () => {
            checkboxes.forEach(cb => cb.checked = false);
            updateCounter();
        });

        document.getElementById('formDiagnosa').addEventListener('submit', function() {
            let btn = document.getElementById('btnSubmit');
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menganalisis Gejala...';
            btn.classList.add('disabled');
        });
    </script>
</body>

</html>