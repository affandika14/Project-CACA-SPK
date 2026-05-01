<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PerhitunganTOPSIS extends Model
{
    protected $table = 'perhitungan_topsis';
    protected $primaryKey = 'id_perhitungan';
    protected $fillable = [
        'id_kriteria', 
        'id_alternatif', 
        'nilai', 
        'jarak_positif', 
        'jarak_negatif', 
        'nilai_preferensi'
    ];

    // Method sesuai Class Diagram
    public function hitungNormalisasi() { }
    public function hitungBobot() { }
    public function hitungPreferensi() { }
}