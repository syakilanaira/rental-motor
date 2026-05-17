@extends('layouts.app')

@section('title', 'Detail Peminjaman')
@section('page-title', 'Detail Peminjaman')

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card shadow-sm">
            <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-semibold"><i class="bi bi-journal-text me-2 text-primary"></i>Bukti Peminjaman</h6>
                @if($peminjaman->status === 'aktif')
                    <span class="badge badge-aktif px-3 py-2 rounded-pill">Aktif</span>
                @elseif($peminjaman->status === 'selesai')
                    <span class="badge badge-selesai px-3 py-2 rounded-pill">Selesai</span>
                @else
                    <span class="badge badge-dibatalkan px-3 py-2 rounded-pill">Dibatalkan</span>
                @endif
            </div>
            <div class="card-body">
                <h6 class="text-muted mb-3 small text-uppercase fw-semibold">Data Penyewa</h6>
                <table class="table table-borderless mb-4">
                    <tr>
                        <td class="text-muted" style="width:40%">Nama</td>
                        <td class="fw-semibold">{{ $peminjaman->penyewa->nama }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">NIK</td>
                        <td>{{ $peminjaman->penyewa->nik }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">No. HP</td>
                        <td>{{ $peminjaman->penyewa->no_hp }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Alamat</td>
                        <td>{{ $peminjaman->penyewa->alamat }}</td>
                    </tr>
                </table>

                <h6 class="text-muted mb-3 small text-uppercase fw-semibold">Data Motor</h6>
                <table class="table table-borderless mb-4">
                    <tr>
                        <td class="text-muted" style="width:40%">Motor</td>
                        <td class="fw-semibold">{{ $peminjaman->motor->nama_motor }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Plat Nomor</td>
                        <td><code>{{ $peminjaman->motor->plat_nomor }}</code></td>
                    </tr>
                </table>

                <h6 class="text-muted mb-3 small text-uppercase fw-semibold">Detail Sewa</h6>
                <table class="table table-borderless mb-0">
                    <tr>
                        <td class="text-muted" style="width:40%">Tanggal Mulai</td>
                        <td>{{ $peminjaman->tanggal_mulai->format('d F Y') }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Tanggal Selesai</td>
                        <td>{{ $peminjaman->tanggal_selesai->format('d F Y') }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Durasi</td>
                        <td>{{ $peminjaman->total_hari }} hari</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Keterangan</td>
                        <td>{{ $peminjaman->keterangan ?? '-' }}</td>
                    </tr>
                    <tr class="border-top">
                        <td class="fw-bold">Total Bayar</td>
                        <td class="fw-bold fs-5 text-success">
                            Rp {{ number_format($peminjaman->total_bayar, 0, ',', '.') }}
                        </td>
                    </tr>
                </table>
            </div>
            <div class="card-footer bg-white d-flex gap-2">
                @if($peminjaman->status === 'aktif')
                    <form action="{{ route('peminjaman.selesai', $peminjaman) }}" method="POST"
                          onsubmit="return confirm('Tandai selesai?')">
                        @csrf @method('PATCH')
                        <button class="btn btn-success btn-sm">
                            <i class="bi bi-check-circle me-1"></i>Selesaikan
                        </button>
                    </form>
                @endif
                <a href="{{ route('peminjaman.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
            </div>
        </div>
    </div>
</div>

@endsection
