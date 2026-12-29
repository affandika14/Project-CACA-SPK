@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h4 class="fw-bold mb-4">Konsultasi Strategi Digital Marketing</h4>
            
            <form action="{{ route('user.consultation.process') }}" method="POST">
                @csrf
                
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-primary text-white py-3">
                        <h6 class="mb-0">1. Profil Bisnis</h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Nama Bisnis / Brand</label>
                            <input type="text" name="business_name" class="form-control" placeholder="Masukkan nama brand Anda" required>
                        </div>
                        <div class="mb-0">
                            <label class="form-label">Kategori Industri</label>
                            <select name="category" class="form-select" required>
    <option value="">Pilih Kategori Bisnis...</option>
    <option value="Kuliner / F&B">Kuliner / F&B</option>
    <option value="Fashion & Lifestyle">Fashion & Lifestyle</option>
    <option value="Kecantikan / Skincare">Kecantikan / Skincare</option>
    <option value="Teknologi & Gadget">Teknologi & Gadget</option>
    <option value="Pendidikan / Kursus">Pendidikan / Kursus</option>
    <option value="Jasa / Service">Jasa / Service</option>
    <option value="Properti">Properti</option>
    <option value="Otomotif">Otomotif</option>
</select>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-primary text-white py-3">
                        <h6 class="mb-0">2. Tentukan Prioritas Kebutuhan Anda</h6>
                    </div>
                    <div class="card-body">
                        <p class="text-muted small mb-4">Berikan nilai seberapa penting kriteria berikut bagi bisnis Anda (1 = Tidak Penting, 5 = Sangat Penting)</p>
                        
                        @foreach($criterias as $c)
                        <div class="mb-4 border-bottom pb-3">
                            <label class="fw-bold d-block mb-2">{{ $c->name }} ({{ $c->code }})</label>
                            <div class="d-flex justify-content-between">
                                @for($i = 1; $i <= 5; $i++)
                                <div class="form-check form-check-inline text-center">
                                    <input class="form-check-input d-block mx-auto mb-1" type="radio" name="weights[{{ $c->id }}]" id="w{{ $c->id }}{{ $i }}" value="{{ $i }}" {{ $i == 3 ? 'checked' : '' }} required>
                                    <label class="form-check-label small" for="w{{ $c->id }}{{ $i }}">{{ $i }}</label>
                                </div>
                                @endfor
                            </div>
                            <div class="d-flex justify-content-between mt-1">
                                <span class="text-muted tiny" style="font-size: 0.7rem;">Tidak Penting</span>
                                <span class="text-muted tiny" style="font-size: 0.7rem;">Sangat Penting</span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="d-grid mb-5">
                    <button type="submit" class="btn btn-primary btn-lg shadow">
                        Hitung Rekomendasi <i class="bi bi-cpu ms-2"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection