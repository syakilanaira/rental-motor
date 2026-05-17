<?php

namespace App\Http\Controllers;

use App\Models\Motor;
use App\Models\Peminjaman;
use App\Models\Penyewa;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik ringkasan
        $totalMotor      = Motor::count();
        $motorTersedia   = Motor::where('status', 'tersedia')->count();
        $motorDisewa     = Motor::where('status', 'disewa')->count();
        $totalPenyewa    = Penyewa::count();
        $sewaBerjalan    = Peminjaman::where('status', 'aktif')->count();

        // Pendapatan bulan ini
        $pendapatanBulanIni = Peminjaman::where('status', 'selesai')
            ->whereMonth('updated_at', now()->month)
            ->sum('total_bayar');

        // Peminjaman aktif terbaru
        $peminjamanAktif = Peminjaman::with(['motor', 'penyewa'])
            ->where('status', 'aktif')
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalMotor',
            'motorTersedia',
            'motorDisewa',
            'totalPenyewa',
            'sewaBerjalan',
            'pendapatanBulanIni',
            'peminjamanAktif'
        ));
    }
}
