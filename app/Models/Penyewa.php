<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penyewa extends Model
{
    use HasFactory;

    protected $table = 'penyewas';

    protected $fillable = [
        'nama',
        'nik',
        'no_hp',
        'alamat',
    ];

    /**
     * Relasi: Satu penyewa bisa memiliki banyak peminjaman
     */
    public function peminjamans()
    {
        return $this->hasMany(Peminjaman::class, 'penyewa_id');
    }
}
