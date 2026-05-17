@extends('layouts.app')

@section('title', 'Data Motor')
@section('page-title', 'Data Motor')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <p class="text-muted mb-0">Daftar semua unit motor yang terdaftar.</p>
    <a href="{{ route('motors.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i> Tambah Motor
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama Motor</th>
                        <th>Merk</th>
                        <th>Tahun</th>
                        <th>Plat Nomor</th>
                        <th>Harga/Hari</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($motors as $i => $motor)
                        <tr>
                            <td>{{ $motors->firstItem() + $i }}</td>
                            <td class="fw-semibold">{{ $motor->nama_motor }}</td>
                            <td>{{ $motor->merk }}</td>
                            <td>{{ $motor->tahun }}</td>
                            <td><code>{{ $motor->plat_nomor }}</code></td>
                            <td>Rp {{ number_format($motor->harga_per_hari, 0, ',', '.') }}</td>
                            <td>
                                @if($motor->status === 'tersedia')
                                    <span class="badge badge-tersedia rounded-pill px-2">Tersedia</span>
                                @elseif($motor->status === 'disewa')
                                    <span class="badge badge-disewa rounded-pill px-2">Disewa</span>
                                @else
                                    <span class="badge badge-perawatan rounded-pill px-2">Perawatan</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('motors.show', $motor) }}"
                                   class="btn btn-sm btn-outline-info" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('motors.edit', $motor) }}"
                                   class="btn btn-sm btn-outline-warning" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('motors.destroy', $motor) }}" method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin hapus motor ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                Belum ada data motor.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($motors->hasPages())
        <div class="card-footer bg-white">
            {{ $motors->links() }}
        </div>
    @endif
</div>

@endsection
