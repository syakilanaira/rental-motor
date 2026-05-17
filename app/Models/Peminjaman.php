<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjamans';

    protected $fillable = [
        'motor_id',
        'penyewa_id',
        'tanggal_mulai',
        'tanggal_selesai',
        'total_hari',
        'total_bayar',
        'status',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_mulai'   => 'date',
        'tanggal_selesai' => 'date',
    ];

    /**
     * Relasi: Peminjaman milik satu motor
     */
    public function motor()
    {
        return $this->belongsTo(Motor::class, 'motor_id');
    }

    /**
     * Relasi: Peminjaman milik satu penyewa
     */
    public function penyewa()
    {
        return $this->belongsTo(Penyewa::class, 'penyewa_id');
    }

    /**
     * Format total bayar ke Rupiah
     */
    public function getTotalBayarFormatAttribute()
    {
        return 'Rp ' . number_format($this->total_bayar, 0, ',', '.');
    }
}
