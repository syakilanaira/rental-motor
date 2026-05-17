@extends('layouts.app')

@section('title', 'Detail Motor')
@section('page-title', 'Detail Motor')

@section('content')

<div class="row">
    <div class="col-md-5">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white border-bottom">
                <h6 class="mb-0 fw-semibold"><i class="bi bi-bicycle me-2 text-primary"></i>Informasi Motor</h6>
            </div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr>
                        <td class="text-muted" style="width:40%">Nama Motor</td>
                        <td class="fw-semibold">{{ $motor->nama_motor }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Merk</td>
                        <td>{{ $motor->merk }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Tahun</td>
                        <td>{{ $motor->tahun }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Plat Nomor</td>
                        <td><code>{{ $motor->plat_nomor }}</code></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Harga Sewa</td>
                        <td class="fw-semibold text-success">{{ $motor->harga_format }}/hari</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Status</td>
                        <td>
                            @if($motor->status === 'tersedia')
                                <span class="badge badge-tersedia rounded-pill px-2">Tersedia</span>
                            @elseif($motor->status === 'disewa')
                                <span class="badge badge-disewa rounded-pill px-2">Disewa</span>
                            @else
                                <span class="badge badge-perawatan rounded-pill px-2">Perawatan</span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
            <div class="card-footer bg-white d-flex gap-2">
                <a href="{{ route('motors.edit', $motor) }}" class="btn btn-warning btn-sm">
                    <i class="bi bi-pencil me-1"></i>Edit
                </a>
                <a href="{{ route('motors.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
            </div>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-header bg-white border-bottom">
                <h6 class="mb-0 fw-semibold"><i class="bi bi-clock-history me-2 text-primary"></i>Riwayat Peminjaman Terakhir</h6>
            </div>
            <div class="card-body p-0">
                @if($peminjamans->isEmpty())
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                        Belum ada riwayat peminjaman.
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Penyewa</th>
                                    <th>Mulai</th>
                                    <th>Selesai</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($peminjamans as $p)
                                    <tr>
                                        <td>{{ $p->penyewa->nama }}</td>
                                        <td>{{ $p->tanggal_mulai->format('d/m/Y') }}</td>
                                        <td>{{ $p->tanggal_selesai->format('d/m/Y') }}</td>
                                        <td>Rp {{ number_format($p->total_bayar, 0, ',', '.') }}</td>
                                        <td>
                                            <span class="badge badge-{{ $p->status }} rounded-pill px-2">
                                                {{ ucfirst($p->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection
