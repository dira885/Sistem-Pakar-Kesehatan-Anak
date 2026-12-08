<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Validator Medis (Pakar) - SehatAnak.id</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>

<body class="bg-light">
    <nav class="navbar navbar-dark bg-success px-4">
        <span class="navbar-brand fw-bold"><i class="bi bi-shield-check me-2"></i>Validator Medis (Pakar Pediatri)</span>
        <div class="d-flex align-items-center gap-3">
            <span class="text-white small">Halo, {{ auth()->user()->name }}</span>
            <a href="{{ route('konsultasi.index') }}" class="btn btn-outline-light btn-sm">Uji Konsultasi</a>
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button class="btn btn-light btn-sm text-success fw-bold">Keluar</button>
            </form>
        </div>
    </nav>

    <div class="container py-4">
        @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <!-- BAGIAN 1: VALIDASI ATURAN FORWARD CHAINING & EDUKASI RUJUKAN -->
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white p-3 border-bottom">
                <h6 class="fw-bold mb-0 text-success"><i class="bi bi-diagram-3 me-2"></i>1. Validasi Alur Aturan IF-THEN & Solusi Edukasi Awal</h6>
            </div>
            <div class="card-body">
                @foreach($aturans as $aturan)
                <div class="border rounded-3 p-3 mb-3 {{ $aturan->status_validasi == 'menunggu' ? 'border-warning bg-warning bg-opacity-10' : 'bg-white' }}">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div>
                            <span class="badge bg-dark me-1">{{ $aturan->kode }}</span>
                            <strong class="fs-6">THEN: {{ $aturan->penyakit->nama ?? '-' }}</strong>
                        </div>
                        <span class="badge bg-{{ $aturan->status_validasi == 'disetujui' ? 'success' : ($aturan->status_validasi == 'revisi' ? 'danger' : 'warning text-dark') }}">
                            Status: {{ strtoupper($aturan->status_validasi) }}
                        </span>
                    </div>

                    <div class="mb-2 small">
                        <strong>IF (Gejala):</strong>
                        @foreach($aturan->gejalas as $g)
                        <span class="badge bg-light text-dark border">{{ $g->kode }} - {{ $g->nama }} (Bobot: {{ $g->bobot }})</span>
                        @endforeach
                    </div>

                    <form action="{{ route('pakar.validasi.aturan', $aturan->id) }}" method="POST" class="row g-2 align-items-end mt-2 pt-2 border-top">
                        @csrf
                        <div class="col-md-5">
                            <label class="small text-muted">Tinjau / Edit Solusi Medis Awal:</label>
                            <textarea name="solusi_medis" class="form-control form-control-sm" rows="2">{{ $aturan->penyakit->solusi ?? '' }}</textarea>
                        </div>
                        <div class="col-md-4">
                            <label class="small text-muted">Catatan Klinis Pakar:</label>
                            <input type="text" name="catatan_pakar" class="form-control form-control-sm" value="{{ $aturan->catatan_pakar }}" placeholder="Catatan kelayakan medis...">
                        </div>
                        <div class="col-md-3 d-flex gap-1">
                            <button type="submit" name="status_validasi" value="disetujui" class="btn btn-success btn-sm w-100 fw-bold">Setujui</button>
                            <button type="submit" name="status_validasi" value="revisi" class="btn btn-outline-danger btn-sm w-100">Minta Revisi</button>
                        </div>
                    </form>
                </div>
                @endforeach
            </div>
        </div>

        <!-- BAGIAN 2: VALIDASI DAFTAR GEJALA & BOBOT KLINIS -->
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white p-3 border-bottom">
                <h6 class="fw-bold mb-0 text-primary"><i class="bi bi-list-check me-2"></i>2. Validasi Kelayakan Gejala & Pembobotan Klinis</h6>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-sm align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Nama Gejala</th>
                            <th>Kategori</th>
                            <th>Status</th>
                            <th>Atur Bobot & Validasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($gejalas as $g)
                        <tr class="{{ !$g->is_validated ? 'table-warning' : '' }}">
                            <td><span class="badge bg-dark">{{ $g->kode }}</span></td>
                            <td class="fw-semibold">{{ $g->nama }}</td>
                            <td class="small text-muted">{{ $g->kategori }}</td>
                            <td>
                                @if($g->is_validated)
                                <span class="badge bg-success">Aktif / Tervalidasi</span>
                                @else
                                <span class="badge bg-warning text-dark">Baru (Perlu Review)</span>
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('pakar.validasi.gejala', $g->id) }}" method="POST" class="d-flex gap-2 align-items-center">
                                    @csrf
                                    <input type="number" name="bobot" value="{{ $g->bobot }}" min="1" max="5" class="form-control form-control-sm" style="width: 65px;" title="Bobot Klinis">
                                    <button type="submit" name="action" value="setujui" class="btn btn-success btn-sm">Validasi</button>
                                    <button type="submit" name="action" value="nonaktifkan" class="btn btn-outline-secondary btn-sm">Tangguhkan</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

</html>