@extends('layouts.app')

@section('content')
<div class="container mb-5">
    <div class="row justify-content-center mb-4">
        <div class="col-md-10">
            <div class="card border-0 shadow-sm bg-primary text-white">
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h4 class="fw-bold mb-1">Hasil Rekomendasi Strategi</h4>
                            <p class="mb-0 opacity-75">Berdasarkan profil bisnis dan prioritas kebutuhan Anda</p>
                        </div>
                        <div class="col-md-4 text-md-end mt-3 mt-md-0">
                            <button onclick="window.print()" class="btn btn-light shadow-sm">
                                <i class="bi bi-printer me-2"></i> Cetak Laporan
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <h6 class="fw-bold text-muted mb-3 text-uppercase small">Profil Bisnis</h6>
                            <h5 class="fw-bold text-primary mb-1">{{ $profile['business_name'] }}</h5>
                            <p class="text-secondary mb-0">{{ $profile['category'] }}</p>
                            <hr>
                            <p class="small text-muted mb-0 italic">"Sistem telah menganalisis data berdasarkan preferensi kriteria yang Anda berikan."</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-8 mb-4">
                    @php 
                        $bestAltId = array_key_first($ranking); 
                        $bestScore = $ranking[$bestAltId];
                    @endphp
                    <div class="card border-0 shadow-sm bg-light h-100 border-start border-4 border-success">
                        <div class="card-body">
                            <h6 class="fw-bold text-success mb-3 text-uppercase small">Rekomendasi Utama</h6>
                            <div class="d-flex align-items-center">
                                <div class="display-4 fw-bold text-dark me-3">#1</div>
                                <div>
                                    <h3 class="fw-bold mb-0 text-dark">{{ $alternatives[$bestAltId]->name }}</h3>
                                    <p class="text-muted mb-0">Skor Preferensi: <span class="fw-bold text-success">{{ number_format($bestScore, 4) }}</span></p>
                                </div>
                            </div>
                            <p class="mt-3 mb-0 text-secondary">
                                Platform <strong>{{ $alternatives[$bestAltId]->name }}</strong> dinilai paling optimal karena memiliki kesesuaian tertinggi terhadap kriteria yang Anda prioritaskan.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">Daftar Peringkat Seluruh Platform</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4" width="100">Peringkat</th>
                                    <th>Nama Platform</th>
                                    <th class="text-center">Skor Preferensi</th>
                                    <th class="text-end pe-4">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $no = 1; @endphp
                                @foreach($ranking as $altId => $v)
                                <tr>
                                    <td class="ps-4 fw-bold">#{{ $no }}</td>
                                    <td>
                                        <span class="fw-bold">{{ $alternatives[$altId]->name }}</span>
                                    </td>
                                    <td class="text-center">
                                        <div class="progress" style="height: 8px; width: 100px; margin: 0 auto;">
                                            <div class="progress-bar bg-success" style="width: {{ $v * 100 }}%"></div>
                                        </div>
                                        <span class="small fw-bold">{{ number_format($v, 4) }}</span>
                                    </td>
                                    <td class="text-end pe-4">
                                        @if($no <= 3)
                                            <span class="badge bg-success-soft text-success">Sangat Direkomendasikan</span>
                                        @else
                                            <span class="badge bg-light text-muted">Pertimbangan</span>
                                        @endif
                                    </td>
                                </tr>
                                @php $no++; @endphp
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="text-center mt-4 no-print">
                <a href="{{ route('user.consultation.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i> Hitung Ulang Konsultasi
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    @media print {
        .no-print { display: none !important; }
        .card { border: 1px solid #ddd !important; shadow: none !important; }
    }
    .bg-success-soft { background-color: #e8f5e9; }
</style>
@endsection