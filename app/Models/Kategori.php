<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    use HasFactory;

    protected $fillable = ['nama'];

    /**
     * Relasi ke Proyek
     */
    public function proyeks()
    {
        return $this->hasMany(Proyek::class, 'kategori', 'nama');
    }
}