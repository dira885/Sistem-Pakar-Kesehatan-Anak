<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Cek Kesehatan - SehatAnak.id</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f4f7fb;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
        <div class="container" style="max-width: 960px;">
            <a class="navbar-brand fw-bold text-primary d-flex align-items-center" href="{{ route('konsultasi.index') }}">
                <i class="bi bi-heart-pulse-fill fs-4 me-2"></i>
                <span>SehatAnak<span class="text-dark">.id</span></span>
            </a>
            <div class="ms-auto">
                <a href="{{ route('konsultasi.index') }}" class="btn btn-primary btn-sm fw-medium">
                    <i class="bi bi-plus-circle me-1"></i> Cek Baru
                </a>
            </div>
        </div>
    </nav>

    <div class="container py-4" style="max-width: 960px;">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-white p-4 border-bottom">
                <h5 class="mb-1 fw-bold"><i class="bi bi-journal-medical me-2 text-primary"></i>Riwayat Pemeriksaan Awal</h5>
                <p class="text-muted small mb-0">Daftar catatan pengecekan gejala yang pernah dilakukan sebelumnya</p>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Tanggal & Waktu</th>
                                <th>Gejala Dipilih</th>
                                <th>Hasil Perkiraan</th>
                                <th>Kecocokan</th>
                                <th class="text-end pe-4">Laporan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($riwayats as $r)
                            <tr>
                                <td class="ps-4 small text-muted">
                                    {{ $r->created_at->format('d M Y, H:i') }}
                                </td>
                                <td>
                                    @if(is_array($r->gejala_dipilih))
                                    @foreach($r->gejala_dipilih as $kode)
                                    <span class="badge bg-light text-dark border">{{ $kode }}</span>
                                    @endforeach
                                    @endif
                                </td>
                                <td class="fw-semibold text-dark">
                                    {{ $r->penyakit->nama ?? 'Analisis Umum Dokter AI' }}
                                </td>
                                <td>
                                    <span class="badge rounded-pill bg-{{ $r->persentase >= 70 ? 'danger' : ($r->persentase >= 35 ? 'warning text-dark' : 'secondary') }}">
                                        {{ $r->persentase }}%
                                    </span>
                                </td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('konsultasi.hasil', $r->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                        Buka Hasil
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="bi bi-clipboard-x fs-1 d-block mb-2 opacity-50"></i>
                                    Belum ada riwayat pengecekan.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($riwayats->hasPages())
            <div class="card-footer bg-white p-3">
                {{ $riwayats->links() }}
            </div>
            @endif
        </div>
    </div>
</body>

</html>