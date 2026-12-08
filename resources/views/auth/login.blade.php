<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Sistem - SehatAnak.id</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>

<body class="bg-light d-flex align-items-center min-vh-100">
    <div class="container" style="max-width: 460px;">
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <div class="text-center mb-4">
                <i class="bi bi-heart-pulse-fill text-primary fs-1"></i>
                <h4 class="fw-bold mt-2">SehatAnak<span class="text-primary">.id</span></h4>
                <p class="text-muted small">Sistem Pakar Konsultasi Awal Kesehatan Anak</p>
            </div>

            @if($errors->any())
            <div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Alamat Email</label>
                    <input type="email" name="email" id="emailInput" class="form-control" required value="{{ old('email') }}">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Kata Sandi</label>
                    <input type="password" name="password" id="passInput" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 fw-bold py-2">Masuk ke Sistem</button>
            </form>

            <div class="text-center mt-3 small">
                Orang tua baru? <a href="{{ route('register') }}" class="text-decoration-none fw-semibold">Daftar Akun</a>
            </div>

            <hr class="my-4">
            <div class="small text-muted text-center mb-2">Akses Cepat Simulasi Peran:</div>
            <div class="d-grid gap-2">
                <button type="button" onclick="isiAkun('ortu@sehatanak.id')" class="btn btn-outline-primary btn-sm text-start">
                    <i class="bi bi-person me-2"></i><strong>Orang Tua / Wali</strong> (ortu@sehatanak.id)
                </button>
                <button type="button" onclick="isiAkun('admin@sehatanak.id')" class="btn btn-outline-dark btn-sm text-start">
                    <i class="bi bi-gear me-2"></i><strong>Administrator Sistem</strong> (admin@sehatanak.id)
                </button>
                <button type="button" onclick="isiAkun('dokter@sehatanak.id')" class="btn btn-outline-success btn-sm text-start">
                    <i class="bi bi-shield-check me-2"></i><strong>Pakar / Dokter Anak</strong> (dokter@sehatanak.id)
                </button>
            </div>
        </div>
    </div>
    <script>
        function isiAkun(email) {
            document.getElementById('emailInput').value = email;
            document.getElementById('passInput').value = 'password123';
        }
    </script>
</body>

</html>