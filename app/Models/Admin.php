<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    protected $table = 'admins';
    protected $primaryKey = 'id_admin'; // Sesuai diagram
    protected $fillable = ['username', 'password', 'email'];

    public function login() { }
    public function kelolaDataKriteria() { }
    public function kelolaDataAlternatif() { }
    public function lihatHasilRekomendasi() { }
    public function logout() { }
}