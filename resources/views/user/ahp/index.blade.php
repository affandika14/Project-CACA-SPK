@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow border-0">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold text-primary"><i class="bi bi-patch-check me-2"></i>Perbandingan Berpasangan Kriteria (AHP)</h5>
                    <p class="text-muted small mb-0">Tentukan tingkat kepentingan antara satu kriteria dengan kriteria lainnya.</p>
                </div>
                <div class="card-body">
                    <form action="{{ route('user.ahp.store') }}" method="POST">
                        @csrf
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th class="text-center">Kriteria 1</th>
                                        <th class="text-center" style="width: 40%;">Nilai Kepentingan (1-9)</th>
                                        <th class="text-center">Kriteria 2</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $n = count($kriterias); @endphp
                                    @for($i = 0; $i < $n; $i++)
                                        @for($j = $i + 1; $j < $n; $j++)
                                            <tr>
                                                <td class="text-end fw-bold">{{ $kriterias[$i]->nama_kriteria }}</td>
                                                <td>
                                                    <select name="ratio[{{ $kriterias[$i]->id_kriteria }}-{{ $kriterias[$j]->id_kriteria }}]" class="form-select shadow-sm border-primary">
                                                        <option value="1">1 - Sama penting</option>
                                                        <option value="2">2 - Mendekati sedikit lebih penting</option>
                                                        <option value="3">3 - Sedikit lebih penting</option>
                                                        <option value="4">4 - Mendekati lebih penting</option>
                                                        <option value="5">5 - Lebih penting</option>
                                                        <option value="6">6 - Mendekati sangat penting</option>
                                                        <option value="7">7 - Sangat penting</option>
                                                        <option value="8">8 - Mendekati mutlak lebih penting</option>
                                                        <option value="9">9 - Mutlak lebih penting</option>
                                                    </select>
                                                </td>
                                                <td class="text-start fw-bold">{{ $kriterias[$j]->nama_kriteria }}</td>
                                            </tr>
                                        @endfor
                                    @endfor
                                </tbody>
                            </table>
                        </div>

                        <div class="alert alert-info small mt-3">
                            <i class="bi bi-info-circle me-2"></i><strong>Tips Sidang:</strong> Nilai 1 berarti kedua kriteria sama penting, sedangkan 9 berarti kriteria di sebelah kiri mutlak lebih penting dari kriteria di kanan.
                        </div>

                        <div class="text-center mt-4">
                            <button type="submit" class="btn btn-primary px-5 py-2 fw-bold shadow">
                                <i class="bi bi-calculator me-2"></i>Hitung Bobot Kriteria
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection