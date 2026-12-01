<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Galeri extends Model
{
    use HasFactory;

    
protected $fillable = [
    'judul',
    'gambar',
    'id_admin',
];
public function admin()
{
    return $this->belongsTo(User::class, 'id_admin');
}
}