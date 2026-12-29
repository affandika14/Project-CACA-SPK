<?php

namespace App\Http\Controllers;

use App\Models\HasilRekomendasi;
use App\Models\Alternatif;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf; // Pastikan library DomPDF terinstall
use Illuminate\Support\Facades\DB;

class HasilRekomendasiController extends Controller
{
    // 1. Implementasi Method: tampilkanHasil()
    public function index()
{
    $user = auth()->user();

    // 1. VALIDASI ROLE: Jika yang login adalah ADMIN
    if ($user->role === 'admin') {
        $results = \App\Models\HasilRekomendasi::with('alternatif')
            ->where('kategori', 'admin')
            ->whereNull('usaha_id') // Admin tidak memiliki usaha_id
            ->orderBy('peringkat', 'asc')
            ->get();

        return view('user.result.index', compact('results'));
    }

    // 2. VALIDASI ROLE: Jika yang login adalah USER
    // Cari usaha_id terbaru milik user ini
    $latestUsaha = \DB::table('usahas')
        ->where('user_id', $user->id)
        ->latest()
        ->first();

    // Jika user belum pernah melakukan kuesioner (tabel usahas kosong)
    if (!$latestUsaha) {
        return view('user.result.index', ['results' => collect()]);
    }

    // Ambil detail ranking hanya untuk usaha_id tersebut
    $results = \App\Models\HasilRekomendasi::with('alternatif')
        ->where('usaha_id', $latestUsaha->id)
        ->where('user_id', $user->id)
        ->where('kategori', 'user')
        ->orderBy('peringkat', 'asc')
        ->get();

    return view('user.result.index', compact('results'));
}

    // 2. Implementasi Method: simpanHasil()
    // Catatan: Logika simpan sebenarnya sudah dijalankan di akhir proses TOPSIS,
    // Method ini bisa digunakan jika ingin menyimpan "Snapshot" permanen ke tabel lain.
    public function store(Request $request)
{
    // 1. Validasi input nama usaha
    $request->validate([
        'nama_usaha' => 'required|string|max:255',
    ]);

    // Mulai Transaksi Database
    DB::beginTransaction();

    try {
        // 2. Tahap 1: Simpan ke tabel 'usahas'
        $idUsaha = DB::table('usahas')->insertGetId([
            'user_id'    => auth()->id(),
            'nama_usaha' => $request->nama_usaha,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 3. Tahap 2: Persiapkan data ranking (Hasil dari perhitungan TOPSIS Anda)
        // Asumsi: Anda memiliki array $finalRanking yang berisi skor & id_alternatif
        foreach ($finalRanking as $rank => $data) {
            HasilRekomendasi::create([
                'user_id'          => auth()->id(),
                'usaha_id'         => $idUsaha, // Menghubungkan ke ID usaha yang baru dibuat
                'id_alternatif'    => $data['id_alternatif'],
                'nilai_preferensi' => $data['skor'],
                'peringkat'        => $rank + 1,
                'kategori'         => 'user',
                'created_at'       => now(),
            ]);
        }

        // Jika semua berhasil, simpan permanen
        DB::commit();

        return redirect()->route('user.result.index')->with('success', 'Analisis berhasil disimpan ke riwayat.');

    } catch (\Exception $e) {
        // Jika ada error, batalkan semua perubahan di database
        DB::rollBack();
        return redirect()->back()->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
    }
}

    // 3. Implementasi Method: cetakLaporan()
    // FUNGSI 1: Untuk Cetak dari Riwayat (Database)
public function cetakLaporan($id)
{
    $usaha = \App\Models\Usaha::where('id', $id)
                ->where('user_id', auth()->id())
                ->firstOrFail();

    $rankings = \App\Models\HasilRekomendasi::with('alternatif')
                ->where('usaha_id', $id)
                ->orderBy('peringkat', 'asc')
                ->get();

    $data = [
        'sesi'    => $usaha,
        'results' => $rankings,
        'date'    => now()->format('d/m/Y'),
        'nama_usaha' => $usaha->nama_usaha
    ];

    $pdf = Pdf::loadView('user.result.pdf', $data);
    return $pdf->download('Laporan_Riwayat_' . $usaha->nama_usaha . '.pdf');
}

// FUNGSI 2: Untuk Cetak Langsung Setelah Hitung (Form/Sementara)
public function cetakLaporanSementata(Request $request)
{
    $rawData = json_decode($request->pdf_data);
    
    // Ambil sesi usaha terakhir yang baru dibuat
    $sesi = \App\Models\Usaha::where('user_id', auth()->id())
                ->orderBy('created_at', 'desc')
                ->first();

    $data = [
        'sesi'    => $sesi,
        'results' => $rawData,
        'date'    => now()->format('d/m/Y'),
        'nama_usaha' => $sesi->nama_usaha ?? 'Hasil Rekomendasi'
    ];

    $pdf = Pdf::loadView('user.result.pdf', $data);
    return $pdf->download('Laporan_Baru.pdf');
}

    public function indexHistory()
{
    // Mengambil data dari tabel usahas milik user yang sedang login
    $historyGroups = \DB::table('usahas')
        ->where('user_id', auth()->id())
        ->orderBy('created_at', 'desc')
        ->get();

    // Pastikan path view sesuai dengan lokasi file blade Anda
    return view('user.history.index', compact('historyGroups'));
}

    public function showHistory($id_usaha) 
{
    // 1. Ambil data usaha untuk header (nama usaha, dll)
    $usaha = \App\Models\Usaha::where('id', $id_usaha)
        ->where('user_id', auth()->id())
        ->firstOrFail();

    // 2. Ambil data ranking yang spesifik untuk id_usaha tersebut
    $rankings = \App\Models\HasilRekomendasi::with('alternatif')
        ->where('usaha_id', $id_usaha)
        ->where('user_id', auth()->id())
        ->orderBy('peringkat', 'asc')
        ->get();

    // 3. RETURN KE VIEW YANG BENAR (user.history.show)
    return view('user.history.show', compact('usaha', 'rankings'));
}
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
        // 1. Simpan ke tabel usahas (Header)
        $idUsaha = DB::table('usahas')->insertGetId([
            'user_id'    => auth()->id(),
            'nama_usaha' => $request->nama_usaha,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 2. Jalankan logika perhitungan bobot dinamis
        $topsisController = new PerhitunganTOPSISController();
        $rankingFinal = $topsisController->calculateForUser($request->all()); 

        // 3. PERBAIKAN: Panggil finalizeResults melalui instance $topsisController
        // Serta kirimkan $idUsaha agar kolom usaha_id di DB tidak NULL
        return $topsisController->finalizeResults($rankingFinal, $idUsaha);

    } catch (\Exception $e) {
        DB::rollBack();
        return redirect()->back()->with('error', 'Gagal: ' . $e->getMessage());
    }
}

// // app\Http\Controllers\PerhitunganTOPSISController.php

// public function calculateForUser($inputKuesioner)
// {
//     $alternatifs = \App\Models\Alternatif::all();
//     $kriterias = \App\Models\Kriteria::all();

//     // 1. PENENTUAN BOBOT DINAMIS BERDASARKAN KUESIONER
//     // Kita menyesuaikan bobot kriteria dasar dari admin dengan preferensi user
//     $bobotUser = [];
//     foreach ($kriterias as $kri) {
//         $bobotBase = $kri->bobot; // Bobot awal dari AHP Admin

//         // Penyesuaian berdasarkan pilihan prioritas di Step 1 Kuesioner
//         if ($inputKuesioner['prioritas_utama'] == 'biaya' && str_contains(strtolower($kri->nama_kriteria), 'biaya')) {
//             $bobotBase *= 1.5; 
//         } elseif ($inputKuesioner['prioritas_utama'] == 'jangkauan' && str_contains(strtolower($kri->nama_kriteria), 'jangkauan')) {
//             $bobotBase *= 1.5;
//         }

//         // Penyesuaian berdasarkan Step 2 (Anggaran, Konten, Target)
//         // Nilai input 1, 3, 5 digunakan sebagai pengali tambahan
//         if (str_contains(strtolower($kri->nama_kriteria), 'biaya')) {
//             $bobotBase *= $inputKuesioner['budget'];
//         } elseif (str_contains(strtolower($kri->nama_kriteria), 'konten')) {
//             $bobotBase *= $inputKuesioner['konten'];
//         } elseif (str_contains(strtolower($kri->nama_kriteria), 'jangkauan')) {
//             $bobotBase *= $inputKuesioner['target'];
//         }

//         $bobotUser[$kri->id_kriteria] = $bobotBase;
//     }

//     // 2. MATRIKS KEPUTUSAN (X)
//     $matrix = [];
//     foreach ($alternatifs as $alt) {
//         foreach ($kriterias as $kri) {
//             $penilaian = \DB::table('penilaians')
//                 ->join('sub_kriterias', 'penilaians.id_sub_kriteria', '=', 'sub_kriterias.id_subkriteria')
//                 ->where('penilaians.id_alternatif', $alt->id_alternatif)
//                 ->where('penilaians.id_kriteria', $kri->id_kriteria)
//                 ->first();
            
//             $matrix[$alt->id_alternatif][$kri->id_kriteria] = $penilaian->bobot_subkriteria ?? 0;
//         }
//     }

//     // 3. NORMALISASI MATRIKS (R)
//     $pembagi = [];
//     foreach ($kriterias as $kri) {
//         $sumSquare = 0;
//         foreach ($alternatifs as $alt) {
//             $sumSquare += pow($matrix[$alt->id_alternatif][$kri->id_kriteria], 2);
//         }
//         $pembagi[$kri->id_kriteria] = sqrt($sumSquare);
//     }

//     $normalized = [];
//     foreach ($alternatifs as $alt) {
//         foreach ($kriterias as $kri) {
//             $normalized[$alt->id_alternatif][$kri->id_kriteria] = 
//                 $matrix[$alt->id_alternatif][$kri->id_kriteria] / (max($pembagi[$kri->id_kriteria], 0.0001));
//         }
//     }

//     // 4. MATRIKS TERBOBOT (Y)
//     $weighted = [];
//     foreach ($alternatifs as $alt) {
//         foreach ($kriterias as $kri) {
//             $weighted[$alt->id_alternatif][$kri->id_kriteria] = 
//                 $normalized[$alt->id_alternatif][$kri->id_kriteria] * $bobotUser[$kri->id_kriteria];
//         }
//     }

//     // 5. SOLUSI IDEAL POSITIF (A+) & NEGATIF (A-)
//     $idealPos = []; $idealNeg = [];
//     foreach ($kriterias as $kri) {
//         $column = array_column($weighted, $kri->id_kriteria);
//         if (str_contains(strtolower($kri->nama_kriteria), 'biaya') || str_contains(strtolower($kri->nama_kriteria), 'cost')) {
//             $idealPos[$kri->id_kriteria] = min($column);
//             $idealNeg[$kri->id_kriteria] = max($column);
//         } else {
//             $idealPos[$kri->id_kriteria] = max($column);
//             $idealNeg[$kri->id_kriteria] = min($column);
//         }
//     }

//     // 6. JARAK SOLUSI IDEAL (D+ & D-) DAN PREFERENSI (V)
//     $results = [];
//     foreach ($alternatifs as $alt) {
//         $sumDPlus = 0; $sumDMinus = 0;
//         foreach ($kriterias as $kri) {
//             $sumDPlus += pow($weighted[$alt->id_alternatif][$kri->id_kriteria] - $idealPos[$kri->id_kriteria], 2);
//             $sumDMinus += pow($weighted[$alt->id_alternatif][$kri->id_kriteria] - $idealNeg[$kri->id_kriteria], 2);
//         }
        
//         $dPlus = sqrt($sumDPlus);
//         $dMinus = sqrt($sumDMinus);
//         $v = ($dMinus + $dPlus) > 0 ? $dMinus / ($dMinus + $dPlus) : 0;

//         $results[] = [
//             'id_alternatif' => $alt->id_alternatif,
//             'nilai_preferensi' => $v
//         ];
//     }

//     // 7. PENGURUTAN HASIL
//     usort($results, fn($a, $b) => $b['nilai_preferensi'] <=> $a['nilai_preferensi']);

//     return $results; // Mengembalikan array untuk diproses HasilRekomendasiController
// }
}