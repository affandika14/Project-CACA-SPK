<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\SubKriteria;
use Illuminate\Http\Request;

class KriteriaController extends Controller
{
    // Menampilkan data (Bagian dari kelolaDataKriteria)
    public function index()
{
    // Mengambil kriteria beserta relasi sub_kriterias-nya
    // Pastikan di Model Kriteria sudah ada function subKriterias()
    $kriterias = Kriteria::with('subKriterias')->get(); 
    return view('admin.criteria.index', compact('kriterias'));
}

    // Implementasi Method: tambahKriteria()
    // Implementasi Method: tambahKriteria()
public function store(Request $request)
{
    if ($request->is_sub == '1') {
        // Simpan ke tabel sub_kriterias
        \App\Models\SubKriteria::create([
            'id_kriteria'       => $request->parent_id,
            'nama_subkriteria'  => $request->nama_kriteria,
            'bobot_subkriteria' => 0 // Gunakan nama kolom yang benar sesuai schema
        ]);
        $pesan = 'Sub-Kriteria berhasil ditambahkan.';
    } else {
        // Simpan ke tabel kriterias
        \App\Models\Kriteria::create([
            'nama_kriteria' => $request->nama_kriteria,
            'bobot'         => 0 
        ]);
        $pesan = 'Kriteria Utama berhasil ditambahkan.';
    }

    return redirect()->back()->with('success', $pesan);
}

    // Implementasi Method: editKriteria()
    public function update(Request $request, $id)
{
    $kriteria = Kriteria::findOrFail($id);
    
    $kriteria->update([
        'nama_kriteria' => $request->nama_kriteria,
        'deskripsi'     => $request->deskripsi, // Tambahkan baris ini
        'parent_id'     => $request->is_sub == '1' ? $request->parent_id : null,
    ]);

    return redirect()->back()->with('success', 'Data kriteria berhasil diubah.');
}

    // Implementasi Method: hapusKriteria()
    public function destroy($id)
    {
        Kriteria::destroy($id);
        return redirect()->back()->with('success', 'Kriteria berhasil dihapus.');
    }

    public function adminDashboard()
    {
        $totalCriteria = \App\Models\Kriteria::count();
        $totalAlternative = \App\Models\Alternatif::all()->count();
        
        // Cek apakah bobot kriteria sudah diisi (AHP selesai jika bobot tidak 0)
        $isAhpCalculated = \App\Models\Kriteria::where('bobot', '>', 0)->count() == $totalCriteria && $totalCriteria > 0;
        
        // Cek apakah tabel perhitungan topsis sudah ada isinya
        $isTopsisReady = \App\Models\PerhitunganTOPSIS::exists();

        return view('admin.dashboard', compact(
            'totalCriteria', 
            'totalAlternative', 
            'isAhpCalculated', 
            'isTopsisReady'
        ));
    }

    // Method untuk update data di tabel sub_kriterias
public function updateSub(Request $request, $id)
{
    // 1. Validasi agar Nama dan Bobot wajib diisi
    $request->validate([
        'nama_subkriteria'  => 'required|string|max:255',
        'bobot_subkriteria' => 'required|numeric|min:1|max:4',
    ]);

    $sub = \App\Models\SubKriteria::findOrFail($id);

    // 2. Update kedua kolom sekaligus
    $sub->update([
        'nama_subkriteria'  => $request->nama_subkriteria,
        'bobot_subkriteria' => $request->bobot_subkriteria,
    ]);

    return redirect()->back()->with('success', 'Data sub-kriteria berhasil diperbarui.');
}

// Method untuk hapus data di tabel sub_kriterias
public function destroySub($id)
{
    \App\Models\SubKriteria::destroy($id);
    return redirect()->back()->with('success', 'Sub-Kriteria berhasil dihapus.');
}

public function showAHP()
{
    $kriterias = Kriteria::all(); 
    
    // Ambil semua data dari matrix_kriterias dan jadikan array untuk pencarian cepat
    $savedRatios = \DB::table('matrix_kriterias')
        ->get()
        ->groupBy('id_kriteria_1')
        ->map(function($item) {
            return $item->keyBy('id_kriteria_2');
        });

    return view('admin.ahp.index', compact('kriterias', 'savedRatios'));
}

public function calculateAHP(Request $request)
{
    $ratios = $request->input('ratio');
    $kriterias = \App\Models\Kriteria::all();
    $n = $kriterias->count();

    if ($n < 2) return redirect()->back()->with('error', 'Minimal 2 kriteria.');

    // --- BAGIAN SIMPAN KE DATABASE ---
    // Kosongkan tabel matrix lama agar tidak menumpuk
    // --- PROSES SIMPAN GANDA ---
    
    // 1. Kosongkan data lama di kedua tabel
    \DB::table('matrix_kriterias')->truncate();
    \App\Models\PenilaianAHP::truncate(); 

    foreach ($ratios as $id1 => $targets) {
        foreach ($targets as $id2 => $val) {
            $nilai = floatval($val);

            // SIMPAN KE 1: matrix_kriterias (Untuk View Dashboard)
            \DB::table('matrix_kriterias')->insert([
                'id_kriteria_1' => $id1,
                'id_kriteria_2' => $id2,
                'nilai'         => $nilai,
                'created_at'    => now(),
                'updated_at'    => now(),
            ]);

            // SIMPAN KE 2: penilaian_ahps (Untuk Keperluan Export/PenilaianAHPController)
            // Simpan nilai asli
            \App\Models\PenilaianAHP::create([
                'id_kriteria1'        => $id1,
                'id_kriteria2'        => $id2,
                'nilai_perbandingan'  => $nilai,
                'id_user'             => auth()->id(), // Mengisi id_user
                'user_id'             => auth()->id(), // Mengisi user_id sesuai struktur tabel Anda
                'created_at'    => now(),
                'updated_at'    => now(),
            ]);

            // Simpan nilai kebalikan (Invers) agar matriks di tabel penilaian_ahps lengkap
            \App\Models\PenilaianAHP::create([
                'id_kriteria1'        => $id2,
                'id_kriteria2'        => $id1,
                'nilai_perbandingan'  => 1 / ($nilai ?: 1),
                'id_user'             => auth()->id(),
                'user_id'             => auth()->id(),
                'created_at'    => now(),
                'updated_at'    => now(),
            ]);
        }
    }

    // 1. Inisialisasi & Isi Matriks (Termasuk Nilai Kebalikan)
    $matrix = [];
    foreach ($kriterias as $k1) {
        foreach ($kriterias as $k2) {
            $matrix[$k1->id_kriteria][$k2->id_kriteria] = ($k1->id_kriteria == $k2->id_kriteria) ? 1 : 0;
        }
    }

    foreach ($ratios as $id1 => $targets) {
        foreach ($targets as $id2 => $value) {
            $matrix[$id1][$id2] = floatval($value);
            $matrix[$id2][$id1] = 1 / floatval($value); // Kebalikan sesuai Tabel 3
        }
    }

    // 2. Penjumlahan Kolom
    $colSum = [];
    foreach ($kriterias as $kj) {
        $sum = 0;
        foreach ($kriterias as $ki) {
            $sum += $matrix[$ki->id_kriteria][$kj->id_kriteria];
        }
        $colSum[$kj->id_kriteria] = $sum;
    }

    // 3. Normalisasi & Hitung Bobot (Priority Vector)
    $bobots = [];
    foreach ($kriterias as $ki) {
        $rowSumNormalized = 0;
        foreach ($kriterias as $kj) {
            $rowSumNormalized += ($matrix[$ki->id_kriteria][$kj->id_kriteria] / $colSum[$kj->id_kriteria]);
        }
        $bobots[$ki->id_kriteria] = $rowSumNormalized / $n;
    }

    // 4. Hitung Consistency (Pengecekan Konsistensi)
    // a. Hitung Weighted Sum Vector (Matrix * Bobot)
    $weightedSum = [];
    foreach ($kriterias as $ki) {
        $sum = 0;
        foreach ($kriterias as $kj) {
            $sum += $matrix[$ki->id_kriteria][$kj->id_kriteria] * $bobots[$kj->id_kriteria];
        }
        $weightedSum[$ki->id_kriteria] = $sum;
    }

    // b. Hitung Lambda Max (Avg of weightedSum / bobot)
    $lambdaMax = 0;
    foreach ($kriterias as $k) {
        $lambdaMax += ($weightedSum[$k->id_kriteria] / $bobots[$k->id_kriteria]);
    }
    $lambdaMax = $lambdaMax / $n;

    // c. Hitung CI (Consistency Index)
    $ci = ($lambdaMax - $n) / ($n - 1);

    // d. Daftar RI (Random Index) berdasarkan tabel Saaty
    $ri_list = [1 => 0, 2 => 0, 3 => 0.58, 4 => 0.90, 5 => 1.12, 6 => 1.24, 7 => 1.32, 8 => 1.41, 9 => 1.45];
    $ri = $ri_list[$n] ?? 1.49;

    // e. Hitung CR (Consistency Ratio)
    $cr = ($ri > 0) ? $ci / $ri : 0;

    // 5. Validasi Konsistensi
    if ($cr > 0.1) {
        return redirect()->back()->with('error', "Hasil tidak konsisten (CR = " . number_format($cr, 4) . "). Harap ulangi perbandingan!");
    }

    // 6. Jika Konsisten, Simpan ke Database
    foreach ($kriterias as $k) {
        $k->update(['bobot' => $bobots[$k->id_kriteria]]);
    }

    return redirect()->route('criteria.index')->with('success', "AHP Konsisten (CR = " . number_format($cr, 4) . "). Bobot diperbarui.");
}

public function showMatrixResult()
{
    $kriterias = \App\Models\Kriteria::all();
    $n = $kriterias->count();
    
    if ($n < 2) return redirect()->route('admin.ahp.index');

    // 1. Ambil data matriks dari database
    $dbMatrix = \DB::table('matrix_kriterias')->get();
    
    $matrix = [];
    foreach ($kriterias as $k1) {
        foreach ($kriterias as $k2) {
            $matrix[$k1->id_kriteria][$k2->id_kriteria] = ($k1->id_kriteria == $k2->id_kriteria) ? 1 : 0;
        }
    }

    foreach ($dbMatrix as $m) {
        $matrix[$m->id_kriteria_1][$m->id_kriteria_2] = $m->nilai;
        $matrix[$m->id_kriteria_2][$m->id_kriteria_1] = 1 / $m->nilai;
    }

    // 2. Hitung Jumlah Kolom
    $colSum = [];
    foreach ($kriterias as $kj) {
        $sum = 0;
        foreach ($kriterias as $ki) {
            $sum += $matrix[$ki->id_kriteria][$kj->id_kriteria];
        }
        $colSum[$kj->id_kriteria] = $sum;
    }

    // 3. Hitung Pengecekan Konsistensi (CI & CR)
    $weightedSum = [];
    foreach ($kriterias as $ki) {
        $sw = 0;
        foreach ($kriterias as $kj) {
            $sw += $matrix[$ki->id_kriteria][$kj->id_kriteria] * $kj->bobot;
        }
        $weightedSum[$ki->id_kriteria] = $sw;
    }

    $lambdaMax = 0;
    foreach ($kriterias as $k) {
        $lambdaMax += ($weightedSum[$k->id_kriteria] / ($k->bobot ?: 1));
    }
    $lambdaMax = $lambdaMax / $n;

    $ci = ($lambdaMax - $n) / max($n - 1, 1);
    $ri_list = [1=>0, 2=>0, 3=>0.58, 4=>0.90, 5=>1.12, 6=>1.24, 7=>1.32, 8=>1.41, 9=>1.45];
    $ri = $ri_list[$n] ?? 1.49;
    $cr = ($ri > 0) ? $ci / $ri : 0;

    return view('admin.ahp.result', compact('kriterias', 'matrix', 'colSum', 'ci', 'ri', 'cr', 'n'));
}
}