<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profil extends Model
{
    use HasFactory;

   protected $fillable = [
    'nama_tk',
    'alamat',
    'telepon',
    'deskripsi',
    'logo',
    'foto_sekolah',
    'nama_kepsek',
    'foto_kepsek',
    'sambutan',
];
}