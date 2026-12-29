<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HasilRekomendasi extends Model
{
    protected $table = 'hasil_rekomendasis';
    protected $primaryKey = 'id_hasil';

protected $fillable = [
    'user_id',
    'usaha_id', 
    'id_alternatif',
    'nilai_preferensi',
    'peringkat',
    'kategori',
    'tanggal_hasil', // Penting agar tidak error 1364
    'created_at',
    'updated_at',    // Tambahkan ini
];

public function user() {
    return $this->belongsTo(User::class);
}

    // Method sesuai Class Diagram
    public function simpanHasil() { }
    public function tampilkanHasil() { }
    public function cetakLaporan() { }

    // Relasi: Hasil ini merujuk ke satu header usaha
public function usaha()
{
    return $this->belongsTo(Usaha::class, 'usaha_id');
}

// Relasi: Hasil ini memiliki detail alternatif (Platform)
public function alternatif()
{
    return $this->belongsTo(Alternatif::class, 'id_alternatif');
}
}