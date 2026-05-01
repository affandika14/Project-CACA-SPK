@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold">Hasil Perankingan TOPSIS</h4>
        <a href="{{ route('decision.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali ke Input
        </a>
    </div>

    {{-- Tabel Utama: Peringkat --}}
    <div class="card border-0 shadow-sm mb-5">
        <div class="card-header bg-white py-3">
            <h6 class="mb-0 fw-bold text-primary">Peringkat Alternatif (Platform Digital Marketing)</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th width="80" class="text-center">Rank</th>
                            <th>Nama Platform</th>
                            <th class="text-center">Nilai Preferensi (V)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $no = 1; @endphp
                        @foreach($ranking as $altId => $v)
                        <tr class="{{ $no <= 3 ? 'table-success fw-bold' : '' }}">
                            <td class="text-center">
                                @if($no == 1) 🥇 @elseif($no == 2) 🥈 @elseif($no == 3) 🥉 @else {{ $no }} @endif
                            </td>
                            <td>{{ $alternatives[$altId]->name }}</td>
                            <td class="text-center">{{ number_format($v, 4) }}</td>
                        </tr>
                        @php $no++; @endphp
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="alert alert-info border-0 shadow-sm mb-5">
        <strong>Keterangan:</strong> Nilai Preferensi (V) bergerak dari 0 hingga 1. Semakin mendekati 1, semakin disarankan platform tersebut berdasarkan kriteria AHP Anda (Biaya, Jangkauan, Konversi, dll).
    </div>

    <hr class="my-5">
    <div class="mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-secondary mb-0">Detail Perhitungan (Lampiran Bab 4)</h3>
        <button class="btn btn-outline-secondary btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#collapseDetailPerhitungan" aria-expanded="false" aria-controls="collapseDetailPerhitungan">
            Tampilkan Detail <i class="bi bi-chevron-down ms-1"></i>
        </button>
    </div>

    <div class="collapse" id="collapseDetailPerhitungan">
        {{-- Perhitungan Logika di Blade untuk Tabel Detail --}}
        @php
            // 1. Hitung Divider
            $dividers = [];
            foreach($criterias as $c) {
                $sumSquare = 0;
                foreach($alternatives as $alt) {
                    $sumSquare += pow($decisionMatrix[$alt->id][$c->id] ?? 0, 2);
                }
                $dividers[$c->id] = sqrt($sumSquare);
            }

            // 2. Bangun Matriks Y (Terbobot)
            $matrixY = [];
            foreach($alternatives as $alt) {
                foreach($criterias as $c) {
                    $score = $decisionMatrix[$alt->id][$c->id] ?? 0;
                    $normalized = $dividers[$c->id] > 0 ? ($score / $dividers[$c->id]) : 0;
                    $matrixY[$alt->id][$c->id] = $normalized * ($weights[$c->id] ?? 0);
                }
            }

            // 3. Solusi Ideal Positif & Negatif
            $aplus = [];
            $amin = [];
            foreach($criterias as $c) {
                $columnValues = array_column($matrixY, $c->id);
                if($c->type == 'benefit') {
                    $aplus[$c->id] = max($columnValues);
                    $amin[$c->id] = min($columnValues);
                } else {
                    $aplus[$c->id] = min($columnValues);
                    $amin[$c->id] = max($columnValues);
                }
            }

            // 4. Jarak Solusi (D+ & D-)
            $dPlus = [];
            $dMinus = [];
            foreach($alternatives as $alt) {
                $sumDPlus = 0;
                $sumDMinus = 0;
                foreach($criterias as $c) {
                    $sumDPlus += pow($aplus[$c->id] - $matrixY[$alt->id][$c->id], 2);
                    $sumDMinus += pow($matrixY[$alt->id][$c->id] - $amin[$c->id], 2);
                }
                $dPlus[$alt->id] = sqrt($sumDPlus);
                $dMinus[$alt->id] = sqrt($sumDMinus);
            }
        @endphp

        {{-- Tabel 3.8 --}}
        <h5 class="fw-bold">Tabel 3.8 Matriks Ternormalisasi Terbobot (Y)</h5>
        <div class="card border-0 shadow-sm mb-5">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-sm text-center">
                        <thead class="table-dark">
                            <tr>
                                <th>Alternatif</th>
                                @foreach($criterias as $c) <th>{{ $c->code }}</th> @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($alternatives as $alt)
                            <tr>
                                <td class="text-start fw-bold">{{ $alt->name }}</td>
                                @foreach($criterias as $c)
                                    <td>{{ number_format($matrixY[$alt->id][$c->id], 4) }}</td>
                                @endforeach
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Tabel 3.9 --}}
        <h5 class="fw-bold">Tabel 3.9 Solusi Ideal Positif ($A^+$) dan Negatif ($A^-$)</h5>
        <div class="card border-0 shadow-sm mb-5">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered text-center">
                        <thead class="table-dark">
                            <tr>
                                <th>Solusi Ideal</th>
                                @foreach($criterias as $c) <th>{{ $c->code }}</th> @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="fw-bold">Positif ($A^+$)</td>
                                @foreach($criterias as $c) <td>{{ number_format($aplus[$c->id], 4) }}</td> @endforeach
                            </tr>
                            <tr>
                                <td class="fw-bold">Negatif ($A^-$)</td>
                                @foreach($criterias as $c) <td>{{ number_format($amin[$c->id], 4) }}</td> @endforeach
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="row">
            {{-- Tabel 3.10 & 3.11 --}}
            <div class="col-md-6">
                <h5 class="fw-bold">Tabel 3.10 & 3.11 Jarak Solusi ($D^+$ & $D^-$)</h5>
                <div class="card border-0 shadow-sm mb-5">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered text-center">
                                <thead class="table-secondary">
                                    <tr>
                                        <th>Alternatif</th>
                                        <th>$D^+$</th>
                                        <th>$D^-$</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($alternatives as $alt)
                                    <tr>
                                        <td class="text-start">{{ $alt->name }}</td>
                                        <td>{{ number_format($dPlus[$alt->id], 4) }}</td>
                                        <td>{{ number_format($dMinus[$alt->id], 4) }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tabel 3.12 --}}
            <div class="col-md-6">
                <h5 class="fw-bold">Tabel 3.12 Nilai Preferensi ($V$)</h5>
                <div class="card border-0 shadow-sm mb-5">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered text-center">
                                <thead class="table-primary">
                                    <tr>
                                        <th>Alternatif</th>
                                        <th>Nilai ($V$)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($ranking as $altId => $v)
                                    <tr>
                                        <td class="text-start">{{ $alternatives[$altId]->name }}</td>
                                        <td class="fw-bold">{{ number_format($v, 4) }}</td>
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
</div>

</div>

<script>
    // Script opsional untuk mengubah teks tombol saat diklik
    const collapseBtn = document.querySelector('[data-bs-target="#collapseDetailPerhitungan"]');
    const collapseEl = document.getElementById('collapseDetailPerhitungan');

    collapseEl.addEventListener('show.bs.collapse', function () {
        collapseBtn.innerHTML = 'Sembunyikan Detail <i class="bi bi-chevron-up ms-1"></i>';
    });

    collapseEl.addEventListener('hide.bs.collapse', function () {
        collapseBtn.innerHTML = 'Tampilkan Detail <i class="bi bi-chevron-down ms-1"></i>';
    });
</script>
@endsection