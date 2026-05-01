<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPK Marketing - MealByCafi</title>
    
    <!-- Panggil Bootstrap via CDN agar tampilan langsung rapi -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        body {
            background: linear-gradient(135deg, #6610f2 0%, #0d6efd 100%) !important;
            background-attachment: fixed !important;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card { transition: transform 0.3s ease; border-radius: 1rem !important; }
        .card:hover { transform: translateY(-10px); }
        .tracking-widest { letter-spacing: 0.2em; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="text-center w-100">
        <div class="mb-5 text-white">
            <h6 class="text-uppercase tracking-widest opacity-75 small">Sistem Pendukung Keputusan</h6>
            <h2 class="fw-bold">Pemilihan Platform Digital Marketing UMKM MealByCafi</h2>
            <p class="opacity-75">Menggunakan Metode AHP-TOPSIS untuk Rekomendasi Platform Marketing Terbaik</p>
            <span class="badge rounded-pill bg-light text-primary px-3 py-2 small">Analytical Hierarchy Process & TOPSIS</span>
        </div>

        <div class="row justify-content-center g-4">
            <!-- Admin Card -->
            <div class="col-md-5 col-lg-4">
                <div class="card h-100 border-0 shadow-lg p-4">
                    <div class="card-body d-flex flex-column">
                        <div class="mb-4">
                            <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex p-3 mb-3">
                                <i class="bi bi-person-fill text-primary fs-1"></i>
                            </div>
                            <h4 class="fw-bold text-dark">Admin Dashboard</h4>
                            <p class="text-muted small">Kelola alternatif, kriteria, dan sub kriteria</p>
                        </div>
                        
                        <ul class="list-unstyled text-start mb-5 small text-dark">
                            <li class="mb-2"><i class="bi bi-check2 text-success me-2"></i> Kelola data alternatif & kriteria</li>
                            <li class="mb-2"><i class="bi bi-check2 text-success me-2"></i> Atur bobot metode AHP</li>
                            <li class="mb-2"><i class="bi bi-check2 text-success me-2"></i> Monitoring hasil analisis</li>
                        </ul>

                        <div class="mt-auto">
                            <a href="{{ route('login') }}" class="btn btn-primary w-100 py-3 rounded-pill fw-bold shadow-sm">
                                Masuk sebagai Admin
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- User Card -->
            <div class="col-md-5 col-lg-4">
                <div class="card h-100 border-0 shadow-lg p-4">
                    <div class="card-body d-flex flex-column">
                        <div class="mb-4">
                            <div class="bg-info bg-opacity-10 rounded-circle d-inline-flex p-3 mb-3">
                                <i class="bi bi-people-fill text-info fs-1"></i>
                            </div>
                            <h4 class="fw-bold text-dark">Dashboard User</h4>
                            <p class="text-muted small">Dapatkan rekomendasi platform terbaik</p>
                        </div>
                        
                        <ul class="list-unstyled text-start mb-5 small text-dark">
                            <li class="mb-2"><i class="bi bi-check2 text-success me-2"></i> Isi form preferensi bisnis</li>
                            <li class="mb-2"><i class="bi bi-check2 text-success me-2"></i> Lihat hasil perhitungan</li>
                            <li class="mb-2"><i class="bi bi-check2 text-success me-2"></i> Rekomendasi kebutuhan</li>
                        </ul>

                        <div class="mt-auto">
                            <a href="{{ route('login') }}" class="btn btn-info text-white w-100 py-3 rounded-pill fw-bold shadow-sm">
                                Masuk Sebagai User
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Link Tambahan -->
        <div class="mt-5">
            @if (Route::has('register'))
                <p class="text-white opacity-75">Belum punya akun? <a href="{{ route('register') }}" class="text-white fw-bold">Daftar Sekarang</a></p>
            @endif
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>