@extends('layouts.app')

@section('content')
<div class="card shadow">
    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Matriks Keputusan (Rating Alternatif)</h5>
        <a href="{{ route('decision.process') }}" class="btn btn-success btn-sm">Lihat Hasil Ranking TOPSIS</a>
    </div>
    <div class="card-body">
        <div class="alert alert-warning small">
            Masukkan nilai performa alternatif pada tiap kriteria dengan skala **1 - 5**.
        </div>

        <form action="{{ route('decision.store') }}" method="POST">
            @csrf
            <div class="table-responsive" style="max-height: 600px; overflow-y: auto;">
                <table class="table table-sm table-bordered table-hover align-middle">
                    <thead class="table-light sticky-top">
                        <tr>
                            <th width="50">No</th>
                            <th>Alternatif Platform</th>
                            @foreach($criterias as $c)
                                <th class="text-center">{{ $c->code }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($alternatives as $index => $alt)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="fw-bold">{{ $alt->name }}</td>
                            @foreach($criterias as $crit)
                                <td>
                                    <input type="number" 
                                           name="scores[{{ $alt->id }}][{{ $crit->id }}]" 
                                           class="form-control form-control-sm text-center" 
                                           value="{{ isset($scores[$alt->id]) ? ($scores[$alt->id]->where('criteria_id', $crit->id)->first()->rating ?? 0) : 0 }}"
                                           min="1" max="5" required>
                                </td>
                            @endforeach
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white text-end">
                <button type="submit" class="btn btn-primary px-5">Simpan Semua Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection