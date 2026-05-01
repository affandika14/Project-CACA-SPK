<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\PenilaianAHP;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenilaianAHPController extends Controller
{
    public function index()
    {
        $kriterias = Kriteria::all();
        // Menampilkan form perbandingan berpasangan (Pairwise)
        return view('user.ahp.index', compact('kriterias'));
    }

    // 1. Implementasi Method: inputNilai()
    public function store(Request $request)
    {
        $ratios = $request->input('ratio'); // Data dari form: [id1-id2 => nilai]

        // Tambahkan baris ini untuk mencegah error "null given"
    if (!$ratios) {
        return redirect()->back()->with('error', 'Silakan isi penilaian terlebih dahulu atau pastikan data kriteria sudah ada.');
    }

        DB::transaction(function () use ($ratios) {
            foreach ($ratios as $pair => $value) {
                [$k1, $k2] = explode('-', $pair);

                // Simpan perbandingan utama
                PenilaianAHP::updateOrCreate(
                    ['id_kriteria1' => $k1, 'id_kriteria2' => $k2],
                    ['nilai_perbandingan' => $value]
                );

                // Simpan kebalikan (Invers) secara otomatis
                PenilaianAHP::updateOrCreate(
                    ['id_kriteria1' => $k2, 'id_kriteria2' => $k1],
                    ['nilai_perbandingan' => 1 / $value]
                );
            }
        });

        return $this->hitungBobotAHP();
    }

    // 2. Implementasi Method: hitungBobotAHP()
    public function hitungBobotAHP()
    {
        $kriterias = Kriteria::all();
        $n = $kriterias->count();
        $matrix = [];
        $columnSums = array_fill(0, $n, 0);

        // A. Susun Matriks Perbandingan
        foreach ($kriterias as $i => $k1) {
            foreach ($kriterias as $j => $k2) {
                if ($i == $j) {
                    $matrix[$i][$j] = 1;
                } else {
                    $penilaian = PenilaianAHP::where('id_kriteria1', $k1->id_kriteria)
                        ->where('id_kriteria2', $k2->id_kriteria)
                        ->first();
                    $matrix[$i][$j] = $penilaian ? $penilaian->nilai_perbandingan : 1;
                }
                $columnSums[$j] += $matrix[$i][$j];
            }
        }

        // B. Normalisasi & Hitung Eigenvector (Bobot)
        $priorities = [];
        foreach ($matrix as $i => $row) {
            $rowSum = 0;
            foreach ($row as $j => $value) {
                $rowSum += ($value / $columnSums[$j]);
            }
            $priorities[$i] = $rowSum / $n;
            
            // Update bobot ke tabel Kriteria (Penting untuk TOPSIS nanti)
            Kriteria::where('id_kriteria', $kriterias[$i]->id_kriteria)
                ->update(['bobot' => $priorities[$i]]);
        }

        return $this->cekKonsistensi($matrix, $priorities, $n);
    }

    // 3. Implementasi Method: cekKonsistensi()
    public function cekKonsistensi($matrix, $priorities, $n)
    {
        // Hitung Weighted Sum Vector (Ax)
        $weightedSum = [];
        for ($i = 0; $i < $n; $i++) {
            $sum = 0;
            for ($j = 0; $j < $n; $j++) {
                $sum += $matrix[$i][$j] * $priorities[$j];
            }
            $weightedSum[$i] = $sum;
        }

        // Hitung Lambda Max
        $lambdaMax = 0;
        for ($i = 0; $i < $n; $i++) {
            $lambdaMax += ($weightedSum[$i] / $priorities[$i]);
        }
        $lambdaMax = $lambdaMax / $n;

        // Hitung Consistency Index (CI)
        $ci = ($lambdaMax - $n) / ($n - 1);

        // Random Index (RI) standar AHP
        $riTable = [0, 0, 0, 0.58, 0.9, 1.12, 1.24, 1.32, 1.41, 1.45];
        $ri = $riTable[$n] ?? 1.49;

        // Hitung Consistency Ratio (CR)
        $cr = ($ri > 0) ? $ci / $ri : 0;

        if ($cr <= 0.1) {
            return redirect()->route('perhitungan.topsis')
                ->with('success', 'Penilaian Konsisten (CR: '.round($cr, 4).'). Melanjutkan ke TOPSIS.');
        } else {
            return redirect()->back()
                ->with('error', 'Penilaian Tidak Konsisten (CR: '.round($cr, 4).'). Silakan isi kembali.');
        }
    }
}