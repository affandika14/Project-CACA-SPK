<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubKriteria extends Model
{
    protected $table = 'sub_kriterias'; // Nama tabel yang benar
    protected $primaryKey = 'id_subkriteria'; // Sesuaikan jika PK-nya berbeda
    protected $fillable = ['id_kriteria', 'nama_subkriteria', 'bobot_subkriteria'];
    
    public function kriteria()
    {
        return $this->belongsTo(Kriteria::class, 'id_kriteria', 'id_kriteria');
    }
}