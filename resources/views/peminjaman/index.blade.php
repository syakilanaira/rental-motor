@extends('layouts.app')

@section('title', 'Data Peminjaman')
@section('page-title', 'Data Peminjaman')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <p class="text-muted mb-0">Semua transaksi sewa motor.</p>
    <a href="{{ route('peminjaman.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i> Tambah Peminjaman
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Penyewa</th>
                        <th>Motor</th>
                        <th>Tgl Mulai</th>
                        <th>Tgl Selesai</th>
                        <th>Hari</th>
                        <th>Total Bayar</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjamans as $i => $p)
                        <tr>
                            <td>{{ $peminjamans->firstItem() + $i }}</td>
                            <td class="fw-semibold">{{ $p->penyewa->nama }}</td>
                            <td>{{ $p->motor->nama_motor }}</td>
                            <td>{{ $p->tanggal_mulai->format('d/m/Y') }}</td>
                            <td>{{ $p->tanggal_selesai->format('d/m/Y') }}</td>
                            <td>{{ $p->total_hari }} hari</td>
                            <td class="fw-semibold">Rp {{ number_format($p->total_bayar, 0, ',', '.') }}</td>
                            <td>
                                @if($p->status === 'aktif')
                                    <span class="badge badge-aktif rounded-pill px-2">Aktif</span>
                                @elseif($p->status === 'selesai')
                                    <span class="badge badge-selesai rounded-pill px-2">Selesai</span>
                                @else
                                    <span class="badge badge-dibatalkan rounded-pill px-2">Dibatalkan</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('peminjaman.show', $p) }}"
                                   class="btn btn-sm btn-outline-info" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @if($p->status === 'aktif')
                                    <form action="{{ route('peminjaman.selesai', $p) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Tandai peminjaman ini selesai?')">
                                        @csrf @method('PATCH')
                                        <button class="btn btn-sm btn-outline-success" title="Selesai">
                                            <i class="bi bi-check-lg"></i>
                                        </button>
                                    </form>
                                @endif
                                <form action="{{ route('peminjaman.destroy', $p) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin hapus data ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                Belum ada data peminjaman.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($peminjamans->hasPages())
        <div class="card-footer bg-white">
            {{ $peminjamans->links() }}
        </div>
    @endif
</div>

@endsection
