<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\Alternatif;
use App\Models\PerhitunganTOPSIS;
use App\Models\HasilRekomendasi;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PerhitunganTOPSISController extends Controller
{
    public function calculate($usaha_id = null)
{
    $kriterias = Kriteria::all();
    $alternatifs = Alternatif::all();

    if ($kriterias->isEmpty() || $alternatifs->isEmpty()) {
        return redirect()->back()->with('error', 'Data kriteria atau alternatif masih kosong.');
    }

    $bobotUser = session('user_custom_weights') ?? $kriterias->pluck('bobot', 'id_kriteria')->toArray();

    // 1. Matriks Keputusan
    $matrix = [];
    foreach ($alternatifs as $alt) {
        foreach ($kriterias as $kri) {
            $penilaian = \DB::table('penilaians')
                ->join('sub_kriterias', 'penilaians.id_sub_kriteria', '=', 'sub_kriterias.id_subkriteria')
                ->where('penilaians.id_alternatif', $alt->id_alternatif)
                ->where('penilaians.id_kriteria', $kri->id_kriteria)
                ->first();

            $matrix[$alt->id_alternatif][$kri->id_kriteria] = $penilaian->bobot_subkriteria ?? 0;
        }
    }

    // 2. Hitung Pembagi (√Σx²) per kriteria
    $pembagi = [];
    foreach ($kriterias as $kri) {
        $sumSquare = 0;
        foreach ($alternatifs as $alt) {
            $sumSquare += pow($matrix[$alt->id_alternatif][$kri->id_kriteria], 2);
        }
        $pembagi[$kri->id_kriteria] = sqrt($sumSquare);
    }

    // 3. Normalisasi & Perkalian Bobot, lalu simpan ke DB
    PerhitunganTOPSIS::truncate();
    foreach ($alternatifs as $alt) {
        foreach ($kriterias as $kri) {
            $normalized = $matrix[$alt->id_alternatif][$kri->id_kriteria] / max($pembagi[$kri->id_kriteria], 0.0001);
            $weighted = $normalized * ($bobotUser[$kri->id_kriteria] ?? 0);

            PerhitunganTOPSIS::create([
                'id_kriteria'   => $kri->id_kriteria,
                'id_alternatif' => $alt->id_alternatif,
                'nilai'         => $weighted,
            ]);
        }
    }

    return $this->hitungPreferensi($usaha_id);
}

public function hitungPreferensi($usaha_id = null)
{
    $kriterias = Kriteria::all();
    $alternatifs = Alternatif::all();

    // A. Solusi Ideal Positif (A+) dan Negatif (A-) dengan pembeda Cost/Benefit
    $idealPos = [];
    $idealNeg = [];
    foreach ($kriterias as $k) {
        $values = PerhitunganTOPSIS::where('id_kriteria', $k->id_kriteria)->pluck('nilai')->toArray();

        $isCost = str_contains(strtolower($k->nama_kriteria), 'biaya') || 
                  str_contains(strtolower($k->nama_kriteria), 'cost');

        if ($isCost) {
            $idealPos[$k->id_kriteria] = min($values); // Cost: terkecil = terbaik
            $idealNeg[$k->id_kriteria] = max($values);
        } else {
            $idealPos[$k->id_kriteria] = max($values); // Benefit: terbesar = terbaik
            $idealNeg[$k->id_kriteria] = min($values);
        }
    }

    // B. Jarak D+ dan D-, lalu Nilai Preferensi V
    $results = [];
    foreach ($alternatifs as $a) {
        $distPos = 0;
        $distNeg = 0;
        $logs = PerhitunganTOPSIS::where('id_alternatif', $a->id_alternatif)->get();

        foreach ($logs as $log) {
            $distPos += pow($log->nilai - $idealPos[$log->id_kriteria], 2);
            $distNeg += pow($log->nilai - $idealNeg[$log->id_kriteria], 2);
        }

        $dPlus = sqrt($distPos);
        $dMin  = sqrt($distNeg);
        $v     = ($dMin + $dPlus) > 0 ? $dMin / ($dMin + $dPlus) : 0;

        PerhitunganTOPSIS::where('id_alternatif', $a->id_alternatif)->update([
            'jarak_positif'    => $dPlus,
            'jarak_negatif'    => $dMin,
            'nilai_preferensi' => $v
        ]);

        $results[] = [
            'id_alternatif'    => $a->id_alternatif,
            'nilai_preferensi' => $v
        ];
    }

    return $this->finalizeResults($results, $usaha_id);
}

//     public function finalizeResults($results, $usaha_id = null) 
// {
//     usort($results, fn($a, $b) => $b['nilai_preferensi'] <=> $a['nilai_preferensi']);

//     foreach ($results as $index => $res) {
//         \App\Models\HasilRekomendasi::create([
//             'user_id'          => auth()->id(),
//             'id_alternatif'    => $res['id_alternatif'],
//             'nilai_preferensi' => $res['nilai_preferensi'],
//             'peringkat'        => $index + 1,
//             'tanggal_hasil'    => now()->format('Y-m-d'),
//             'kategori'         => 'user',
//             'usaha_id'         => $usaha_id // Sekarang variabel ini sudah terdefinisi
//         ]);
//     }

//     return redirect()->route('admin.topsis.ranking')->with('success', 'Perhitungan TOPSIS Selesai.');
// }

public function finalizeResults($results, $usaha_id = null) 
{
    usort($results, fn($a, $b) => $b['nilai_preferensi'] <=> $a['nilai_preferensi']);

    foreach ($results as $index => $res) {
        \App\Models\HasilRekomendasi::create([
            'user_id'           => auth()->id(),
            'id_alternatif'     => $res['id_alternatif'],
            'nilai_preferensi'  => $res['nilai_preferensi'],
            'peringkat'         => $index + 1,
            'tanggal_hasil'     => now()->format('Y-m-d'),
            'kategori'          => auth()->user()->role == 'admin' ? 'admin' : 'user', // Otomatis pilih kategori
            'usaha_id'          => $usaha_id 
        ]);
    }

    // LOGIKA DINAMIS: Cek siapa yang sedang menekan tombol
    if (auth()->user()->role == 'admin') {
        // Jika Admin, tetap di area Admin
        return redirect()->route('admin.topsis.ranking')->with('success', 'Perhitungan TOPSIS Selesai.');
    } else {
        // Jika User (dari kuesioner), ke halaman hasil rekomendasi mereka
        return redirect()->route('user.result.index')->with('success', 'Rekomendasi platform berhasil dibuat!');
    }
}

    public function calculateTopsis()
{
    $alternatifs = Alternatif::all();
    $kriterias = Kriteria::all();
    $bobotAHP = $kriterias->pluck('bobot', 'id_kriteria'); // Ambil bobot dari hasil AHP tadi

    // 1. Matriks Keputusan (Tabel 3.6)
    $matrix = [];
    foreach ($alternatifs as $alt) {
        foreach ($kriterias as $kri) {
            $penilaian = Penilaian::where('id_alternatif', $alt->id_alternatif)
                                  ->where('id_kriteria', $kri->id_kriteria)
                                  ->first();
            // Ambil skor dari sub-kriteria
            $matrix[$alt->id_alternatif][$kri->id_kriteria] = $penilaian->subKriteria->skor ?? 0;
        }
    }

    // 2. Hitung Pembagi (Akar kuadrat jumlah kuadrat)
    $pembagi = [];
    foreach ($kriterias as $kri) {
        $sumSquare = 0;
        foreach ($alternatifs as $alt) {
            $sumSquare += pow($matrix[$alt->id_alternatif][$kri->id_kriteria], 2);
        }
        $pembagi[$kri->id_kriteria] = sqrt($sumSquare);
    }

    // 3. Matriks Ternormalisasi (Tabel 3.7)
    $normalized = [];
    foreach ($alternatifs as $alt) {
        foreach ($kriterias as $kri) {
            $normalized[$alt->id_alternatif][$kri->id_kriteria] = 
                $matrix[$alt->id_alternatif][$kri->id_kriteria] / ($pembagi[$kri->id_kriteria] ?: 1);
        }
    }

    // 4. Matriks Ternormalisasi Terbobot (Tabel 3.8)
    $weighted = [];
    foreach ($alternatifs as $alt) {
        foreach ($kriterias as $kri) {
            $weighted[$alt->id_alternatif][$kri->id_kriteria] = 
                $normalized[$alt->id_alternatif][$kri->id_kriteria] * $bobotAHP[$kri->id_kriteria];
        }
    }

    // 5. Solusi Ideal Positif (A+) & Negatif (A-) (Tabel 3.9)
    $aplus = []; $aminus = [];
    foreach ($kriterias as $kri) {
        $columnValues = array_column($weighted, $kri->id_kriteria);
        
        // Tentukan Cost atau Benefit (Contoh: ID 1 adalah Biaya/Cost)
        if ($kri->nama_kriteria == 'Biaya Iklan (Cost)') {
            $aplus[$kri->id_kriteria] = min($columnValues);
            $aminus[$kri->id_kriteria] = max($columnValues);
        } else {
            $aplus[$kri->id_kriteria] = max($columnValues);
            $aminus[$kri->id_kriteria] = min($columnValues);
        }
    }

    // 6. Jarak Solusi Ideal Positif (D+) & Negatif (D-) (Tabel 3.10 & 3.11)
    $dplus = []; $dminus = [];
    foreach ($alternatifs as $alt) {
        $sumDplus = 0; $sumDminus = 0;
        foreach ($kriterias as $kri) {
            $sumDplus += pow($weighted[$alt->id_alternatif][$kri->id_kriteria] - $aplus[$kri->id_kriteria], 2);
            $sumDminus += pow($weighted[$alt->id_alternatif][$kri->id_kriteria] - $aminus[$kri->id_kriteria], 2);
        }
        $dplus[$alt->id_alternatif] = sqrt($sumDplus);
        $dminus[$alt->id_alternatif] = sqrt($sumDminus);
    }

    // 7. Nilai Preferensi (V) & Ranking (Tabel 3.12)
    $preferensi = [];
    foreach ($alternatifs as $alt) {
        $preferensi[$alt->id_alternatif] = [
            'nama' => $alt->nama_alternatif,
            'nilai' => $dminus[$alt->id_alternatif] / (($dminus[$alt->id_alternatif] + $dplus[$alt->id_alternatif]) ?: 1)
        ];
    }
    
    // Urutkan berdasarkan nilai tertinggi
    uasort($preferensi, fn($a, $b) => $b['nilai'] <=> $a['nilai']);

    return view('admin.topsis.index', compact('matrix', 'normalized', 'weighted', 'aplus', 'aminus', 'dplus', 'dminus', 'preferensi', 'kriterias', 'alternatifs'));
}

public function index()
{
    $alternatifs = \App\Models\Alternatif::all();
    $kriterias = \App\Models\Kriteria::with('subKriterias')->get();
    
    $penilaians = \DB::table('penilaians')->get()->groupBy('id_alternatif')->map(function($item) {
        return $item->keyBy('id_kriteria');
    });

    // Arahkan ke folder topsis
    return view('admin.topsis.index', compact('alternatifs', 'kriterias', 'penilaians'));
}

public function storePenilaian(Request $request)
{
    $scores = $request->input('skor');

    foreach ($scores as $id_alt => $kri_data) {
        foreach ($kri_data as $id_kri => $id_sub) {
            \DB::table('penilaians')->updateOrInsert(
                ['id_alternatif' => $id_alt, 'id_kriteria' => $id_kri],
                ['id_sub_kriteria' => $id_sub, 'updated_at' => now()]
            );
        }
    }

    // Redirect kembali ke index topsis
    return redirect()->route('admin.topsis.index')->with('success', 'Data penilaian berhasil disimpan.');
}

public function showTopsisResult()
{
    $alternatifs = \App\Models\Alternatif::all();
    $kriterias = \App\Models\Kriteria::all();
    
    // Pastikan data tersedia
    if ($alternatifs->isEmpty() || $kriterias->isEmpty()) {
        return redirect()->back()->with('error', 'Data Alternatif atau Kriteria belum lengkap.');
    }

    // --- LOGIKA PERHITUNGAN (Sama seperti sebelumnya) ---
    // 1. Matriks Keputusan
    $matrix = [];
    foreach ($alternatifs as $alt) {
        foreach ($kriterias as $kri) {
            // Tambahkan 'penilaians.' di depan nama kolom agar tidak ambigu
$penilaian = \DB::table('penilaians')
    ->join('sub_kriterias', 'penilaians.id_sub_kriteria', '=', 'sub_kriterias.id_subkriteria')
    ->where('penilaians.id_alternatif', $alt->id_alternatif)
    ->where('penilaians.id_kriteria', $kri->id_kriteria)
    ->first();
            $matrix[$alt->id_alternatif][$kri->id_kriteria] = $penilaian->bobot_subkriteria ?? 0;
        }
    }
// 2. Normalisasi Matriks (Tabel 3.7) - Pembagi Akar
    $pembagi = [];
    foreach ($kriterias as $kri) {
        $sumSquare = 0;
        foreach ($alternatifs as $alt) {
            $sumSquare += pow($matrix[$alt->id_alternatif][$kri->id_kriteria], 2);
        }
        $pembagi[$kri->id_kriteria] = sqrt($sumSquare);
    }

    $normalized = [];
    foreach ($alternatifs as $alt) {
        foreach ($kriterias as $kri) {
            $normalized[$alt->id_alternatif][$kri->id_kriteria] = $matrix[$alt->id_alternatif][$kri->id_kriteria] / max($pembagi[$kri->id_kriteria], 0.0001);
        }
    }

    // 3. Matriks Terbobot (Tabel 3.8)
    $weighted = [];
    foreach ($alternatifs as $alt) {
        foreach ($kriterias as $kri) {
            $weighted[$alt->id_alternatif][$kri->id_kriteria] = $normalized[$alt->id_alternatif][$kri->id_kriteria] * $kri->bobot;
        }
    }

    // 4. Solusi Ideal Positif & Negatif (Tabel 3.9)
    $idealPositif = []; $idealNegatif = [];
    foreach ($kriterias as $kri) {
        $column = array_map(fn($row) => $row[$kri->id_kriteria], $weighted);
        // Tentukan Cost/Benefit (Sesuai Proposal: K1/Biaya Iklan biasanya COST)
        if (str_contains(strtolower($kri->nama_kriteria), 'biaya') || str_contains(strtolower($kri->nama_kriteria), 'cost')) {
            $idealPositif[$kri->id_kriteria] = min($column);
            $idealNegatif[$kri->id_kriteria] = max($column);
        } else {
            $idealPositif[$kri->id_kriteria] = max($column);
            $idealNegatif[$kri->id_kriteria] = min($column);
        }
    }

    // 5. Jarak Solusi Ideal (D+ & D-) (Tabel 3.10 & 3.11)
    $dPlus = []; $dMinus = [];
    foreach ($alternatifs as $alt) {
        $sumDPlus = 0; $sumDMinus = 0;
        foreach ($kriterias as $kri) {
            $sumDPlus += pow($weighted[$alt->id_alternatif][$kri->id_kriteria] - $idealPositif[$kri->id_kriteria], 2);
            $sumDMinus += pow($weighted[$alt->id_alternatif][$kri->id_kriteria] - $idealNegatif[$kri->id_kriteria], 2);
        }
        $dPlus[$alt->id_alternatif] = sqrt($sumDPlus);
        $dMinus[$alt->id_alternatif] = sqrt($sumDMinus);
    }

    // 6. Nilai Preferensi & Ranking (Tabel 3.12)
    $results = [];
    foreach ($alternatifs as $alt) {
        $v = $dMinus[$alt->id_alternatif] / (max(($dMinus[$alt->id_alternatif] + $dPlus[$alt->id_alternatif]), 0.0001));
        $results[] = [
            'nama' => $alt->nama_alternatif,
            'd_plus' => $dPlus[$alt->id_alternatif],
            'd_minus' => $dMinus[$alt->id_alternatif],
            'v' => $v
        ];
    }

    // Sorting Descending berdasarkan V
    usort($results, fn($a, $b) => $b['v'] <=> $a['v']);

    // Ambil variabel hasil akhir untuk ditampilkan di halaman yang sama
    return view('admin.topsis.result', compact(
        'kriterias', 'alternatifs', 'matrix', 'normalized', 
        'weighted', 'idealPositif', 'idealNegatif', 
        'dPlus', 'dMinus', 'results'
    ));
}

public function showRanking()
{
    $alternatifs = \App\Models\Alternatif::all();
    $kriterias = \App\Models\Kriteria::all();
    
    // Validasi data awal
    if ($alternatifs->isEmpty() || $kriterias->where('bobot', '>', 0)->isEmpty()) {
        return redirect()->route('admin.topsis.index')->with('error', 'Pastikan data penilaian dan bobot AHP kriteria sudah terisi.');
    }

    // 1. Matriks Keputusan (X)
    $matrix = [];
    foreach ($alternatifs as $alt) {
        foreach ($kriterias as $kri) {
            $penilaian = \DB::table('penilaians')
                ->join('sub_kriterias', 'penilaians.id_sub_kriteria', '=', 'sub_kriterias.id_subkriteria')
                ->where('penilaians.id_alternatif', $alt->id_alternatif)
                ->where('penilaians.id_kriteria', $kri->id_kriteria)
                ->first();
            
            // Mengambil skor (bobot_subkriteria) dari tabel sub_kriterias
            $matrix[$alt->id_alternatif][$kri->id_kriteria] = $penilaian->bobot_subkriteria ?? 0;
        }
    }

    // 2. Menghitung Pembagi untuk Normalisasi (Akar kuadrat jumlah kuadrat per kriteria)
    $pembagi = [];
    foreach ($kriterias as $kri) {
        $sumSquare = 0;
        foreach ($alternatifs as $alt) {
            $sumSquare += pow($matrix[$alt->id_alternatif][$kri->id_kriteria], 2);
        }
        $pembagi[$kri->id_kriteria] = sqrt($sumSquare);
    }

    // 3. Normalisasi Matriks (R) dan Matriks Terbobot (Y)
    $weighted = [];
    foreach ($alternatifs as $alt) {
        foreach ($kriterias as $kri) {
            // Normalisasi (r)
            $r = $matrix[$alt->id_alternatif][$kri->id_kriteria] / (max($pembagi[$kri->id_kriteria], 0.0001));
            // Terbobot (y = r * bobot AHP)
            $weighted[$alt->id_alternatif][$kri->id_kriteria] = $r * $kri->bobot;
        }
    }

    // 4. Menentukan Solusi Ideal Positif (A+) & Negatif (A-)
    $idealPositif = []; $idealNegatif = [];
    foreach ($kriterias as $kri) {
        $columnValues = array_column($weighted, $kri->id_kriteria);
        
        // Logika Cost/Benefit (K1/Biaya Iklan biasanya COST)
        if (str_contains(strtolower($kri->nama_kriteria), 'biaya') || str_contains(strtolower($kri->nama_kriteria), 'cost')) {
            $idealPositif[$kri->id_kriteria] = min($columnValues);
            $idealNegatif[$kri->id_kriteria] = max($columnValues);
        } else {
            $idealPositif[$kri->id_kriteria] = max($columnValues);
            $idealNegatif[$kri->id_kriteria] = min($columnValues);
        }
    }

    // 5. Menghitung Jarak Solusi Ideal (D+ dan D-)
    $results = [];
    foreach ($alternatifs as $alt) {
        $sumDPlus = 0; $sumDMinus = 0;
        foreach ($kriterias as $kri) {
            $sumDPlus += pow($weighted[$alt->id_alternatif][$kri->id_kriteria] - $idealPositif[$kri->id_kriteria], 2);
            $sumDMinus += pow($weighted[$alt->id_alternatif][$kri->id_kriteria] - $idealNegatif[$kri->id_kriteria], 2);
        }
        
        $dPlus = sqrt($sumDPlus);
        $dMinus = sqrt($sumDMinus);

        // 6. Menghitung Nilai Preferensi (V = D- / (D- + D+))
        $v = ($dMinus + $dPlus) > 0 ? $dMinus / ($dMinus + $dPlus) : 0;

        $results[] = [
            'id' => $alt->id_alternatif,
            'nama' => $alt->nama_alternatif,
            'v' => $v
        ];
    }

    // 7. Urutkan Ranking (Sorting Descending berdasarkan nilai V)
    usort($results, function($a, $b) {
        return $b['v'] <=> $a['v'];
    });

    return view('admin.topsis.ranking', compact('results'));
}

public function simpanHasil(Request $request)
{
    $results = json_decode($request->results, true); 

    if (!$results) {
        return back()->with('error', 'Tidak ada data untuk disimpan.');
    }

    try {
        \DB::beginTransaction();

        // 1. Buat Header Sesi Admin
        $perhitunganId = \DB::table('perhitungan_admins')->insertGetId([
            'user_id'    => auth()->id(),
            'keterangan' => 'Perhitungan Sistem ' . now()->format('d/m/Y H:i'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 2. Simpan Detail dengan perhitungan_admin_id
        foreach ($results as $index => $res) {
            \DB::table('hasil_rekomendasis')->insert([
                'user_id'              => auth()->id(),
                'perhitungan_admin_id' => $perhitunganId, // Relasi ke header baru
                'usaha_id'             => null, 
                'id_alternatif'        => $res['id'],
                'nilai_preferensi'     => $res['v'],
                'peringkat'            => $index + 1,
                'kategori'             => 'admin', 
                'tanggal_hasil'        => now()->format('Y-m-d'),
                'created_at'           => now(),
                'updated_at'           => now(),
            ]);
        }

        \DB::commit();
        return redirect()->route('admin.history.index')->with('success', 'Hasil perhitungan admin berhasil diarsipkan!');
    } catch (\Exception $e) {
        \DB::rollback();
        return back()->with('error', 'Gagal menyimpan hasil: ' . $e->getMessage());
    }
}

public function indexRiwayat(Request $request)
{
    $query = \DB::table('hasil_rekomendasis')
        ->join('alternatifs', 'hasil_rekomendasis.id_alternatif', '=', 'alternatifs.id_alternatif')
        ->where('kategori', 'admin') // HANYA menampilkan riwayat resmi Admin
        ->select('hasil_rekomendasis.*', 'alternatifs.nama_alternatif');

    if ($request->has('tanggal') && $request->tanggal != '') {
        $query->where('hasil_rekomendasis.tanggal_hasil', $request->tanggal);
    }

    $riwayat = $query->orderBy('hasil_rekomendasis.tanggal_hasil', 'desc')
        ->orderBy('hasil_rekomendasis.peringkat', 'asc')
        ->get()
        ->groupBy('tanggal_hasil');

    $daftarTanggal = \DB::table('hasil_rekomendasis')
        ->where('kategori', 'admin')
        ->select('tanggal_hasil')
        ->distinct()
        ->pluck('tanggal_hasil');

    return view('admin.topsis.riwayat', compact('riwayat', 'daftarTanggal'));
}

// app\Http\Controllers\HasilRekomendasiController.php

public function prosesKuesioner(Request $request)
{
    $request->validate([
        'nama_usaha' => 'required|string|max:255',
        'prioritas_utama' => 'required',
        'budget' => 'required',
        'konten' => 'required',
        'target' => 'required',
    ]);

    DB::beginTransaction();

    try {
        // 1. Simpan Header Usaha
        $idUsaha = DB::table('usahas')->insertGetId([
            'user_id' => auth()->id(),
            'nama_usaha' => $request->nama_usaha,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 2. Panggil Logika TOPSIS dari Controller Sebelah
        // Kita instansiasi controller tersebut untuk mengambil hasil perhitungannya
        $topsisController = new PerhitunganTOPSISController();
        $rankingFinal = $topsisController->calculateForUser($request->all()); 

        // 3. Simpan Detail Ranking dengan usaha_id
        foreach ($rankingFinal as $index => $item) {
            HasilRekomendasi::create([
                'user_id' => auth()->id(),
                'usaha_id' => $idUsaha, 
                'id_alternatif' => $item['id_alternatif'],
                'nilai_preferensi' => $item['nilai_preferensi'],
                'peringkat' => $index + 1,
                'kategori' => 'user',
                'created_at' => now(),
            ]);
        }

        DB::commit();
        return redirect()->route('user.result.index')->with('success', 'Analisis berhasil disimpan!');

    } catch (\Exception $e) {
        DB::rollBack();
        return redirect()->back()->with('error', 'Gagal: ' . $e->getMessage());
    }
}

public function calculateForUser($inputKuesioner)
{
    $alternatifs = \App\Models\Alternatif::all();
    $kriterias = \App\Models\Kriteria::all();

    // 1. Bobot Dinamis dari Kuesioner
    $bobotUser = [];
    foreach ($kriterias as $kri) {
        $bobotBase = $kri->bobot;

        if ($inputKuesioner['prioritas_utama'] == 'biaya' && str_contains(strtolower($kri->nama_kriteria), 'biaya')) {
            $bobotBase *= 1.5;
        } elseif ($inputKuesioner['prioritas_utama'] == 'jangkauan' && str_contains(strtolower($kri->nama_kriteria), 'jangkauan')) {
            $bobotBase *= 1.5;
        }

        if (str_contains(strtolower($kri->nama_kriteria), 'biaya')) {
            $bobotBase *= $inputKuesioner['budget'];
        } elseif (str_contains(strtolower($kri->nama_kriteria), 'konten')) {
            $bobotBase *= $inputKuesioner['konten'];
        } elseif (str_contains(strtolower($kri->nama_kriteria), 'jangkauan')) {
            $bobotBase *= $inputKuesioner['target'];
        }

        $bobotUser[$kri->id_kriteria] = $bobotBase;
    }

    // NORMALISASI ULANG bobot agar jumlah = 1
    $totalBobot = array_sum($bobotUser);
    if ($totalBobot > 0) {
        foreach ($bobotUser as $key => $val) {
            $bobotUser[$key] = $val / $totalBobot;
        }
    }

    // 2. Matriks Keputusan
    $matrix = [];
    foreach ($alternatifs as $alt) {
        foreach ($kriterias as $kri) {
            $penilaian = \DB::table('penilaians')
                ->join('sub_kriterias', 'penilaians.id_sub_kriteria', '=', 'sub_kriterias.id_subkriteria')
                ->where('penilaians.id_alternatif', $alt->id_alternatif)
                ->where('penilaians.id_kriteria', $kri->id_kriteria)
                ->first();

            $matrix[$alt->id_alternatif][$kri->id_kriteria] = $penilaian->bobot_subkriteria ?? 0;
        }
    }

    // 3. Normalisasi Matriks (R) — pembagi √Σx²
    $pembagi = [];
    foreach ($kriterias as $kri) {
        $sumSquare = 0;
        foreach ($alternatifs as $alt) {
            $sumSquare += pow($matrix[$alt->id_alternatif][$kri->id_kriteria], 2);
        }
        $pembagi[$kri->id_kriteria] = sqrt($sumSquare);
    }

    $normalized = [];
    foreach ($alternatifs as $alt) {
        foreach ($kriterias as $kri) {
            $normalized[$alt->id_alternatif][$kri->id_kriteria] =
                $matrix[$alt->id_alternatif][$kri->id_kriteria] / max($pembagi[$kri->id_kriteria], 0.0001);
        }
    }

    // 4. Matriks Terbobot (Y)
    $weighted = [];
    foreach ($alternatifs as $alt) {
        foreach ($kriterias as $kri) {
            $weighted[$alt->id_alternatif][$kri->id_kriteria] =
                $normalized[$alt->id_alternatif][$kri->id_kriteria] * $bobotUser[$kri->id_kriteria];
        }
    }

    // 5. Solusi Ideal A+ dan A- dengan pembeda Cost/Benefit
    $idealPos = [];
    $idealNeg = [];
    foreach ($kriterias as $kri) {
        $column = array_map(fn($row) => $row[$kri->id_kriteria], $weighted);

        $isCost = str_contains(strtolower($kri->nama_kriteria), 'biaya') ||
                  str_contains(strtolower($kri->nama_kriteria), 'cost');

        if ($isCost) {
            $idealPos[$kri->id_kriteria] = min($column);
            $idealNeg[$kri->id_kriteria] = max($column);
        } else {
            $idealPos[$kri->id_kriteria] = max($column);
            $idealNeg[$kri->id_kriteria] = min($column);
        }
    }

    // 6. Jarak D+ dan D-, lalu Nilai Preferensi V
    $results = [];
    foreach ($alternatifs as $alt) {
        $sumDPlus  = 0;
        $sumDMinus = 0;
        foreach ($kriterias as $kri) {
            $sumDPlus  += pow($weighted[$alt->id_alternatif][$kri->id_kriteria] - $idealPos[$kri->id_kriteria], 2);
            $sumDMinus += pow($weighted[$alt->id_alternatif][$kri->id_kriteria] - $idealNeg[$kri->id_kriteria], 2);
        }

        $dPlus = sqrt($sumDPlus);
        $dMinus = sqrt($sumDMinus);
        $v = ($dMinus + $dPlus) > 0 ? $dMinus / ($dMinus + $dPlus) : 0;

        $results[] = [
            'id_alternatif'    => $alt->id_alternatif,
            'nilai_preferensi' => $v
        ];
    }

    // 7. Sorting descending
    usort($results, fn($a, $b) => $b['nilai_preferensi'] <=> $a['nilai_preferensi']);

    return $results;
}

public function indexHistory(Request $request)
{
    $user = auth()->user();

    // 1. Ambil daftar tanggal unik untuk dropdown filter
    $daftarTanggal = \DB::table('perhitungan_admins')
        ->where('user_id', $user->id)
        ->select(\DB::raw('DATE(created_at) as tanggal'))
        ->distinct()
        ->orderBy('tanggal', 'desc')
        ->pluck('tanggal');

    // 2. Query dasar untuk list history
    $query = \DB::table('perhitungan_admins')
        ->where('user_id', $user->id);

    // 3. Tambahkan logika filter jika tanggal dipilih
    if ($request->has('tanggal') && $request->tanggal != '') {
        $query->whereDate('created_at', $request->tanggal);
    }

    $historyGroups = $query->orderBy('created_at', 'desc')->get();

    // 4. Kirim kedua variabel ke view
    return view('admin.history.index', compact('historyGroups', 'daftarTanggal'));
}
public function showHistory($id)
{
    // Menampilkan detail ranking berdasarkan ID Sesi
    $sesi = \DB::table('perhitungan_admins')->where('id', $id)->first();
    
    $results = \App\Models\HasilRekomendasi::with('alternatif')
        ->where('perhitungan_admin_id', $id)
        ->orderBy('peringkat', 'asc')
        ->get();

    return view('admin.history.show', compact('results', 'sesi'));
}

public function downloadPDF($id)
{
    $sesi = \DB::table('perhitungan_admins')->where('id', $id)->first();
    
    $results = \App\Models\HasilRekomendasi::with('alternatif')
        ->where('perhitungan_admin_id', $id)
        ->orderBy('peringkat', 'asc')
        ->get();

    $data = [
        'sesi' => $sesi,
        'results' => $results,
        'date' => now()->format('d/m/Y H:i')
    ];

    $pdf = Pdf::loadView('admin.history.pdf', $data);
    
    return $pdf->download('Laporan_Ranking_Sesi_'.$id.'.pdf');
}
public function previewPDF(Request $request)
{
    $tempResults = json_decode($request->results, true);

    if (!$tempResults) {
        return back()->with('error', 'Data tidak valid.');
    }

    $sesi = (object)[
        'id' => 'TEMP-' . now()->format('His'),
        'created_at' => now(),
        'keterangan' => 'Hasil Perhitungan Sementara'
    ];

    $results = collect($tempResults)->map(function($item, $index) {
        return (object)[
            'peringkat' => $index + 1,
            'nilai_preferensi' => $item['v'],
            'alternatif' => (object)['nama_alternatif' => $item['nama']]
        ];
    });

    $data = [
        'sesi' => $sesi,
        'results' => $results,
        'date' => now()->format('d/m/Y H:i')
    ];

    $pdf = \Pdf::loadView('admin.history.pdf', $data);

    // GANTI stream() MENJADI download()
    return $pdf->download('Laporan_Ranking_Platform_' . now()->format('dmyHis') . '.pdf');
}

public function exportExcel()
{
    $alternatifs = \App\Models\Alternatif::all();
    $kriterias = \App\Models\Kriteria::all();
    
    if ($alternatifs->isEmpty() || $kriterias->isEmpty()) {
        return redirect()->back()->with('error', 'Data tidak lengkap untuk diekspor.');
    }

    // --- LOGIKA PERHITUNGAN (Identik dengan showTopsisResult) ---
    $matrix = [];
    foreach ($alternatifs as $alt) {
        foreach ($kriterias as $kri) {
            $penilaian = \DB::table('penilaians')
                ->join('sub_kriterias', 'penilaians.id_sub_kriteria', '=', 'sub_kriterias.id_subkriteria')
                ->where('penilaians.id_alternatif', $alt->id_alternatif)
                ->where('penilaians.id_kriteria', $kri->id_kriteria)
                ->first();
            $matrix[$alt->id_alternatif][$kri->id_kriteria] = $penilaian->bobot_subkriteria ?? 0;
        }
    }

    $pembagi = [];
    foreach ($kriterias as $kri) {
        $sumSquare = 0;
        foreach ($alternatifs as $alt) {
            $sumSquare += pow($matrix[$alt->id_alternatif][$kri->id_kriteria], 2);
        }
        $pembagi[$kri->id_kriteria] = sqrt($sumSquare);
    }

    $normalized = [];
    foreach ($alternatifs as $alt) {
        foreach ($kriterias as $kri) {
            $normalized[$alt->id_alternatif][$kri->id_kriteria] = $matrix[$alt->id_alternatif][$kri->id_kriteria] / max($pembagi[$kri->id_kriteria], 0.0001);
        }
    }

    $weighted = [];
    foreach ($alternatifs as $alt) {
        foreach ($kriterias as $kri) {
            $weighted[$alt->id_alternatif][$kri->id_kriteria] = $normalized[$alt->id_alternatif][$kri->id_kriteria] * ($kri->bobot ?: 0);
        }
    }

    $idealPositif = []; $idealNegatif = [];
    foreach ($kriterias as $kri) {
        $column = array_map(fn($row) => $row[$kri->id_kriteria], $weighted);
        if (str_contains(strtolower($kri->nama_kriteria), 'biaya') || str_contains(strtolower($kri->nama_kriteria), 'cost')) {
            $idealPositif[$kri->id_kriteria] = min($column);
            $idealNegatif[$kri->id_kriteria] = max($column);
        } else {
            $idealPositif[$kri->id_kriteria] = max($column);
            $idealNegatif[$kri->id_kriteria] = min($column);
        }
    }

    $dPlus = []; $dMinus = [];
    foreach ($alternatifs as $alt) {
        $sumDPlus = 0; $sumDMinus = 0;
        foreach ($kriterias as $kri) {
            $sumDPlus += pow($weighted[$alt->id_alternatif][$kri->id_kriteria] - $idealPositif[$kri->id_kriteria], 2);
            $sumDMinus += pow($weighted[$alt->id_alternatif][$kri->id_kriteria] - $idealNegatif[$kri->id_kriteria], 2);
        }
        $dPlus[$alt->id_alternatif] = sqrt($sumDPlus);
        $dMinus[$alt->id_alternatif] = sqrt($sumDMinus);
    }

    $results = [];
    foreach ($alternatifs as $alt) {
        $v = $dMinus[$alt->id_alternatif] / (max(($dMinus[$alt->id_alternatif] + $dPlus[$alt->id_alternatif]), 0.0001));
        $results[] = [
            'nama' => $alt->nama_alternatif,
            'v' => $v
        ];
    }
    usort($results, fn($a, $b) => $b['v'] <=> $a['v']);

    $data = compact('kriterias', 'alternatifs', 'matrix', 'normalized', 'weighted', 'idealPositif', 'idealNegatif', 'dPlus', 'dMinus', 'results');

    return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\TopsisExport($data), 'Hasil_Perhitungan_TOPSIS.xlsx');
}
}