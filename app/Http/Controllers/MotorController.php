<?php

namespace App\Http\Controllers;

use App\Models\Motor;
use Illuminate\Http\Request;

class MotorController extends Controller
{
    /**
     * Menampilkan daftar semua motor
     */
    public function index()
    {
        $motors = Motor::orderBy('nama_motor')->paginate(10);
        return view('motors.index', compact('motors'));
    }

    /**
     * Menampilkan form tambah motor baru
     */
    public function create()
    {
        return view('motors.create');
    }

    /**
     * Menyimpan motor baru ke database
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_motor'    => 'required|string|max:100',
            'merk'          => 'required|string|max:50',
            'tahun'         => 'required|integer|min:2000|max:' . date('Y'),
            'plat_nomor'    => 'required|string|max:15|unique:motors,plat_nomor',
            'harga_per_hari' => 'required|numeric|min:1',
            'status'        => 'required|in:tersedia,disewa,perawatan',
        ], [
            'nama_motor.required'    => 'Nama motor wajib diisi.',
            'merk.required'          => 'Merk wajib diisi.',
            'tahun.required'         => 'Tahun wajib diisi.',
            'plat_nomor.required'    => 'Plat nomor wajib diisi.',
            'plat_nomor.unique'      => 'Plat nomor sudah terdaftar.',
            'harga_per_hari.required' => 'Harga sewa wajib diisi.',
        ]);

        Motor::create($request->all());

        return redirect()->route('motors.index')
                         ->with('success', 'Motor berhasil ditambahkan!');
    }

    /**
     * Menampilkan detail satu motor
     */
    public function show(Motor $motor)
    {
        $peminjamans = $motor->peminjamans()->with('penyewa')
                             ->orderByDesc('created_at')->take(5)->get();
        return view('motors.show', compact('motor', 'peminjamans'));
    }

    /**
     * Menampilkan form edit motor
     */
    public function edit(Motor $motor)
    {
        return view('motors.edit', compact('motor'));
    }

    /**
     * Update data motor
     */
    public function update(Request $request, Motor $motor)
    {
        $request->validate([
            'nama_motor'    => 'required|string|max:100',
            'merk'          => 'required|string|max:50',
            'tahun'         => 'required|integer|min:2000|max:' . date('Y'),
            'plat_nomor'    => 'required|string|max:15|unique:motors,plat_nomor,' . $motor->id,
            'harga_per_hari' => 'required|numeric|min:1',
            'status'        => 'required|in:tersedia,disewa,perawatan',
        ]);

        $motor->update($request->all());

        return redirect()->route('motors.index')
                         ->with('success', 'Data motor berhasil diperbarui!');
    }

    /**
     * Hapus motor dari database
     */
    public function destroy(Motor $motor)
    {
        $motor->delete();
        return redirect()->route('motors.index')
                         ->with('success', 'Motor berhasil dihapus!');
    }
}
