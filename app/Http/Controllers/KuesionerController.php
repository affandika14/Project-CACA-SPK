<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kriteria;
use Illuminate\Support\Facades\DB;

class KuesionerController extends Controller
{
    public function index()
    {
        // Mengambil kriteria untuk referensi mapping nantinya
        $kriterias = Kriteria::all();
        return view('user.kuesioner.index', compact('kriterias'));
    }

    public function proses(Request $request)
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
        // 1. Simpan Header Usaha (Tabel usahas)
        $idUsaha = DB::table('usahas')->insertGetId([
            'user_id'    => auth()->id(),
            'nama_usaha' => $request->nama_usaha,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 2. Jalankan perhitungan dinamis
        $topsisController = new PerhitunganTOPSISController();
        $rankingFinal = $topsisController->calculateForUser($request->all()); 

        // 3. Panggil fungsi simpan (finalizeResults) dengan membawa ID Usaha
        // Pastikan finalizeResults di PerhitunganTOPSISController adalah PUBLIC
        DB::commit();
        
        return $topsisController->finalizeResults($rankingFinal, $idUsaha);

    } catch (\Exception $e) {
        DB::rollBack();
        return redirect()->back()->with('error', 'Gagal: ' . $e->getMessage());
    }
}
}