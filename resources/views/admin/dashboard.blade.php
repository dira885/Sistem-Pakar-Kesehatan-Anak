<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Administrator - SehatAnak.id</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>

<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark px-4">
        <span class="navbar-brand fw-bold"><i class="bi bi-gear-fill me-2"></i>Admin Panel — SehatAnak.id</span>
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('konsultasi.index') }}" class="btn btn-outline-light btn-sm">Simulasi Konsultasi</a>
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button class="btn btn-danger btn-sm">Keluar</button>
            </form>
        </div>
    </nav>

    <div class="container py-4">
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}</div>
        @endif

        <ul class="nav nav-tabs mb-4" id="adminTab" role="tablist">
            <li class="nav-item"><button class="nav-link active fw-semibold" data-bs-toggle="tab" data-bs-target="#tabGejala">1. Data Gejala Dinamis ({{ $gejalas->count() }})</button></li>
            <li class="nav-item"><button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#tabPenyakit">2. Kondisi Penyakit ({{ $penyakits->count() }})</button></li>
            <li class="nav-item"><button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#tabAturan">3. Aturan Forward Chaining ({{ $aturans->count() }})</button></li>
            <li class="nav-item"><button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#tabUser">4. Pengguna & Arsip</button></li>
        </ul>

        <div class="tab-content">
            <!-- TAB 1: GEJALA DINAMIS -->
            <div class="tab-pane fade show active" id="tabGejala">
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm p-3">
                            <h6 class="fw-bold mb-3">Tambah Gejala Baru</h6>
                            <form action="{{ route('admin.gejala.store') }}" method="POST">
                                @csrf
                                <div class="mb-2">
                                    <label class="small fw-semibold">Kode Gejala</label>
                                    <input type="text" name="kode" class="form-control form-control-sm" placeholder="Contoh: G16" required>
                                </div>
                                <div class="mb-2">
                                    <label class="small fw-semibold">Nama Keluhan / Gejala</label>
                                    <input type="text" name="nama" class="form-control form-control-sm" placeholder="Contoh: Mimisan atau gusi berdarah" required>
                                </div>
                                <div class="mb-2">
                                    <label class="small fw-semibold">Kategori Pengelompokan</label>
                                    <select name="kategori" class="form-select form-select-sm">
                                        <option>Demam & Kondisi Umum</option>
                                        <option>Saluran Pernapasan & Tenggorokan</option>
                                        <option>Pencernaan & Cairan Tubuh</option>
                                        <option>Kulit & Area Mata</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="small fw-semibold">Bobot Klinis (1=Umum, 4=Sangat Khas)</label>
                                    <input type="number" name="bobot" class="form-control form-control-sm" value="2" min="1" max="5" required>
                                </div>
                                <button class="btn btn-primary btn-sm w-100 fw-bold">Simpan Gejala</button>
                            </form>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="card border-0 shadow-sm p-3">
                            <table class="table table-sm align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Kode</th>
                                        <th>Nama Gejala</th>
                                        <th>Kategori</th>
                                        <th>Bobot</th>
                                        <th>Status Pakar</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($gejalas as $g)
                                    <tr>
                                        <td><span class="badge bg-dark">{{ $g->kode }}</span></td>
                                        <td>{{ $g->nama }}</td>
                                        <td class="small text-muted">{{ $g->kategori }}</td>
                                        <td><span class="badge bg-info text-dark">{{ $g->bobot }}</span></td>
                                        <td>
                                            @if($g->is_validated)
                                            <span class="badge bg-success">Tervalidasi</span>
                                            @else
                                            <span class="badge bg-warning text-dark">Menunggu Dokter</span>
                                            @endif
                                        </td>
                                        <td>
                                            <form action="{{ route('admin.gejala.destroy', $g->id) }}" method="POST">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-outline-danger btn-sm py-0" onclick="return confirm('Hapus gejala ini?')">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 2: PENYAKIT -->
            <div class="tab-pane fade" id="tabPenyakit">
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm p-3">
                            <h6 class="fw-bold mb-3">Tambah Kondisi Penyakit</h6>
                            <form action="{{ route('admin.penyakit.store') }}" method="POST">
                                @csrf
                                <div class="mb-2"><input type="text" name="kode" class="form-control form-control-sm" placeholder="Kode (P08)" required></div>
                                <div class="mb-2"><input type="text" name="nama" class="form-control form-control-sm" placeholder="Nama Kondisi Penyakit" required></div>
                                <div class="mb-3"><textarea name="solusi" class="form-control form-control-sm" rows="3" placeholder="Saran pertolongan pertama..." required></textarea></div>
                                <button class="btn btn-primary btn-sm w-100 fw-bold">Simpan Kondisi</button>
                            </form>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="card border-0 shadow-sm p-3">
                            <table class="table table-sm align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Kode</th>
                                        <th>Nama Kondisi</th>
                                        <th>Solusi Awal</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($penyakits as $p)
                                    <tr>
                                        <td><span class="badge bg-primary">{{ $p->kode }}</span></td>
                                        <td class="fw-semibold">{{ $p->nama }}</td>
                                        <td class="small">{{ Str::limit($p->solusi, 70) }}</td>
                                        <td>
                                            <form action="{{ route('admin.penyakit.destroy', $p->id) }}" method="POST">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-outline-danger btn-sm py-0">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 3: ATURAN FORWARD CHAINING -->
            <div class="tab-pane fade" id="tabAturan">
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm p-3">
                            <h6 class="fw-bold mb-3">Rakit Aturan IF-THEN Baru</h6>
                            <form action="{{ route('admin.aturan.store') }}" method="POST">
                                @csrf
                                <div class="mb-2">
                                    <label class="small fw-semibold">Kode Aturan</label>
                                    <input type="text" name="kode" class="form-control form-control-sm" placeholder="Contoh: R08" required>
                                </div>
                                <div class="mb-2">
                                    <label class="small fw-semibold">THEN (Kesimpulan Kondisi)</label>
                                    <select name="penyakit_id" class="form-select form-select-sm" required>
                                        @foreach($penyakits as $p)
                                        <option value="{{ $p->id }}">{{ $p->kode }} - {{ $p->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="small fw-semibold">IF (Pilih Gejala Syarat)</label>
                                    <div class="border rounded p-2" style="max-height: 200px; overflow-y: auto;">
                                        @foreach($gejalas as $g)
                                        <div class="form-check small">
                                            <input class="form-check-input" type="checkbox" name="gejala_ids[]" value="{{ $g->id }}" id="ag{{ $g->id }}">
                                            <label class="form-check-label" for="ag{{ $g->id }}">{{ $g->kode }} - {{ $g->nama }}</label>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                                <button class="btn btn-primary btn-sm w-100 fw-bold">Simpan Aturan</button>
                            </form>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="card border-0 shadow-sm p-3">
                            <table class="table table-sm align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Kode</th>
                                        <th>Premis Gejala (IF)</th>
                                        <th>Hasil (THEN)</th>
                                        <th>Validasi Pakar</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($aturans as $a)
                                    <tr>
                                        <td><span class="badge bg-dark">{{ $a->kode }}</span></td>
                                        <td>
                                            @foreach($a->gejalas as $ag)
                                            <span class="badge bg-light text-dark border">{{ $ag->kode }}</span>
                                            @endforeach
                                        </td>
                                        <td class="fw-semibold">{{ $a->penyakit->nama ?? '-' }}</td>
                                        <td>
                                            <span class="badge bg-{{ $a->status_validasi == 'disetujui' ? 'success' : ($a->status_validasi == 'revisi' ? 'danger' : 'warning text-dark') }}">
                                                {{ ucfirst($a->status_validasi) }}
                                            </span>
                                            @if($a->catatan_pakar)<div class="small text-muted fst-italic">{{ $a->catatan_pakar }}</div>@endif
                                        </td>
                                        <td>
                                            <form action="{{ route('admin.aturan.destroy', $a->id) }}" method="POST">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-outline-danger btn-sm py-0">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 4: KELOLA PENGGUNA & ARSIP -->
            <div class="tab-pane fade" id="tabUser">
                <div class="row g-4">
                    <div class="col-md-5">
                        <div class="card border-0 shadow-sm p-3 mb-3">
                            <h6 class="fw-bold mb-2">Tambah Akun Pengguna / Pakar</h6>
                            <form action="{{ route('admin.users.store') }}" method="POST">
                                @csrf
                                <div class="mb-2"><input type="text" name="name" class="form-control form-control-sm" placeholder="Nama Lengkap" required></div>
                                <div class="mb-2"><input type="email" name="email" class="form-control form-control-sm" placeholder="Email" required></div>
                                <div class="mb-2"><input type="password" name="password" class="form-control form-control-sm" placeholder="Password" required></div>
                                <div class="mb-2">
                                    <select name="role" class="form-select form-select-sm">
                                        <option value="user">Pengguna Umum (Orang Tua)</option>
                                        <option value="pakar">Pakar / Validator Domain (Dokter)</option>
                                        <option value="admin">Administrator Sistem</option>
                                    </select>
                                </div>
                                <button class="btn btn-dark btn-sm w-100">Buat Akun</button>
                            </form>
                        </div>
                        <div class="card border-0 shadow-sm p-3">
                            <h6 class="fw-bold mb-2">Daftar Akun Terdaftar</h6>
                            <ul class="list-group list-group-flush small">
                                @foreach($users as $u)
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <div><strong>{{ $u->name }}</strong><br><span class="text-muted">{{ $u->email }}</span></div>
                                    <span class="badge bg-secondary">{{ strtoupper($u->role) }}</span>
                                </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-7">
                        <div class="card border-0 shadow-sm p-3">
                            <h6 class="fw-bold mb-3">Arsip Konsultasi Terbaru</h6>
                            <table class="table table-sm small">
                                <thead class="table-light">
                                    <tr>
                                        <th>Waktu</th>
                                        <th>Pengguna</th>
                                        <th>Hasil</th>
                                        <th>Skor</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($riwayats as $r)
                                    <tr>
                                        <td>{{ $r->created_at->format('d/m/Y H:i') }}</td>
                                        <td>{{ $r->user->name ?? 'Tamu' }}</td>
                                        <td>{{ $r->penyakit->nama ?? 'Analisis AI' }}</td>
                                        <td>{{ $r->persentase }}%</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>