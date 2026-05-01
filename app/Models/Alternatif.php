<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alternatif extends Model
{
    use HasFactory;

    protected $table = 'alternatifs';
    protected $primaryKey = 'id_alternatif';
    protected $fillable = ['nama_alternatif', 'deskripsi', 'category'];

    // Method sesuai Class Diagram
    public function tambahAlternatif() { }
    public function editAlternatif() { }
    public function hapusAlternatif() { }
}