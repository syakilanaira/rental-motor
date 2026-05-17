<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Motor extends Model
{
    use HasFactory;

    protected $table = 'motors';

    protected $fillable = [
        'nama_motor',
        'merk',
        'tahun',
        'plat_nomor',
        'harga_per_hari',
        'status',
        'foto',
    ];

    /**
     * Relasi: Satu motor bisa memiliki banyak peminjaman
     */
    public function peminjamans()
    {
        return $this->hasMany(Peminjaman::class, 'motor_id');
    }

    /**
     * Format harga ke Rupiah
     */
    public function getHargaFormatAttribute()
    {
        return 'Rp ' . number_format($this->harga_per_hari, 0, ',', '.');
    }

    /**
     * Scope: hanya motor yang tersedia
     */
    public function scopeTersedia($query)
    {
        return $query->where('status', 'tersedia');
    }
}
