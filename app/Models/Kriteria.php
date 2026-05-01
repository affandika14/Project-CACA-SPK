<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kriteria extends Model
{
    use HasFactory;

    protected $table = 'kriterias';
    protected $primaryKey = 'id_kriteria'; // Sesuai diagram
    protected $fillable = ['nama_kriteria', 'deskripsi', 'bobot'];

    // Method sesuai Class Diagram
    public function tambahKriteria() { }
    public function editKriteria() { }
    public function hapusKriteria() { }

    // Pindahkan ke sini dari Controller
    public function subKriterias()
{
    // Pastikan foreign key-nya adalah id_kriteria
    return $this->hasMany(SubKriteria::class, 'id_kriteria', 'id_kriteria');
}
}