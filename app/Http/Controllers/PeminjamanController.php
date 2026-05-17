<?php

namespace App\Http\Controllers;

use App\Models\Motor;
use App\Models\Peminjaman;
use App\Models\Penyewa;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    /**
     * Menampilkan semua data peminjaman
     */
    public function index()
    {
        $peminjamans = Peminjaman::with(['motor', 'penyewa'])
                                 ->orderByDesc('created_at')
                                 ->paginate(10);
        return view('peminjaman.index', compact('peminjamans'));
    }

    /**
     * Form tambah peminjaman baru
     */
    public function create()
    {
        $motors   = Motor::tersedia()->orderBy('nama_motor')->get();
        $penyewas = Penyewa::orderBy('nama')->get();
        return view('peminjaman.create', compact('motors', 'penyewas'));
    }

    /**
     * Simpan peminjaman baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'motor_id'        => 'required|exists:motors,id',
            'penyewa_id'      => 'required|exists:penyewas,id',
            'tanggal_mulai'   => 'required|date|after_or_equal:today',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
            'keterangan'      => 'nullable|string',
        ], [
            'motor_id.required'        => 'Motor wajib dipilih.',
            'penyewa_id.required'      => 'Penyewa wajib dipilih.',
            'tanggal_mulai.required'   => 'Tanggal mulai wajib diisi.',
            'tanggal_selesai.required' => 'Tanggal selesai wajib diisi.',
            'tanggal_selesai.after'    => 'Tanggal selesai harus setelah tanggal mulai.',
        ]);

        $motor       = Motor::findOrFail($request->motor_id);
        $mulai       = \Carbon\Carbon::parse($request->tanggal_mulai);
        $selesai     = \Carbon\Carbon::parse($request->tanggal_selesai);
        $totalHari   = $mulai->diffInDays($selesai);
        $totalBayar  = $totalHari * $motor->harga_per_hari;

        Peminjaman::create([
            'motor_id'        => $request->motor_id,
            'penyewa_id'      => $request->penyewa_id,
            'tanggal_mulai'   => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'total_hari'      => $totalHari,
            'total_bayar'     => $totalBayar,
            'status'          => 'aktif',
            'keterangan'      => $request->keterangan,
        ]);

        // Update status motor menjadi 'disewa'
        $motor->update(['status' => 'disewa']);

        return redirect()->route('peminjaman.index')
                         ->with('success', 'Peminjaman berhasil dibuat!');
    }

    /**
     * Detail peminjaman
     */
    public function show(Peminjaman $peminjaman)
    {
        $peminjaman->load(['motor', 'penyewa']);
        return view('peminjaman.show', compact('peminjaman'));
    }

    /**
     * Selesaikan peminjaman (kembalikan motor)
     */
    public function selesai(Peminjaman $peminjaman)
    {
        $peminjaman->update(['status' => 'selesai']);
        $peminjaman->motor->update(['status' => 'tersedia']);

        return redirect()->route('peminjaman.index')
                         ->with('success', 'Peminjaman selesai, motor berhasil dikembalikan!');
    }

    /**
     * Hapus data peminjaman
     */
    public function destroy(Peminjaman $peminjaman)
    {
        // Jika masih aktif, kembalikan motor ke tersedia
        if ($peminjaman->status === 'aktif') {
            $peminjaman->motor->update(['status' => 'tersedia']);
        }
        $peminjaman->delete();

        return redirect()->route('peminjaman.index')
                         ->with('success', 'Data peminjaman berhasil dihapus!');
    }
}
