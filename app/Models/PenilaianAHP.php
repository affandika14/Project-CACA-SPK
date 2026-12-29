<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenilaianAHP extends Model
{
    protected $table = 'penilaian_ahps';
    protected $primaryKey = 'id_penilaian';
    protected $fillable = ['id_user', 'id_kriteria1', 'id_kriteria2', 'nilai_perbandingan'];

    // Method sesuai Class Diagram
    public function inputNilai() { }
    public function hitungBobotAHP() { }
    public function cekKonsistensi() { }
}