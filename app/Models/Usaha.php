<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Usaha extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'nama_usaha'];

    // Relasi: Satu usaha memiliki banyak baris hasil rekomendasi
    public function hasilRekomendasis()
    {
        return $this->hasMany(HasilRekomendasi::class, 'usaha_id');
    }

    // Relasi: Usaha dimiliki oleh satu user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}