@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

{{-- STAT CARD --}}
<div class="row g-4 mb-4">

    <!-- TOTAL MOTOR -->
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body d-flex align-items-center gap-3">

                <div class="icon icon-blue">
                    <i class="bi bi-scooter"></i>
                </div>

                <div>
                    <div class="text-muted small mb-1">
                        Total Motor
                    </div>

                    <div class="fs-3 fw-bold text-dark">
                        {{ $totalMotor }}
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- TERSEDIA -->
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body d-flex align-items-center gap-3">

                <div class="icon icon-green">
                    <i class="bi bi-check-circle-fill"></i>
                </div>

                <div>
                    <div class="text-muted small mb-1">
                        Motor Tersedia
                    </div>

                    <div class="fs-3 fw-bold text-dark">
                        {{ $motorTersedia }}
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- SEWA BERJALAN -->
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body d-flex align-items-center gap-3">

                <div class="icon icon-orange">
                    <i class="bi bi-journal-check"></i>
                </div>

                <div>
                    <div class="text-muted small mb-1">
                        Sewa Berjalan
                    </div>

                    <div class="fs-3 fw-bold text-dark">
                        {{ $sewaBerjalan }}
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- PENDAPATAN -->
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body d-flex align-items-center gap-3">

                <div class="icon icon-red">
                    <i class="bi bi-cash-coin"></i>
                </div>

                <div>
                    <div class="text-muted small mb-1">
                        Pendapatan Bulan Ini
                    </div>

                    <div class="fs-5 fw-bold text-dark">
                        Rp {{ number_format($pendapatanBulanIni, 0, ',', '.') }}
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>

{{-- TABEL PEMINJAMAN --}}
<div class="modern-card">

    <!-- HEADER -->
    <div class="card-header d-flex justify-content-between align-items-center">

        <div>
            <h5 class="mb-1 fw-bold text-dark">
                <i class="bi bi-clock-history text-primary me-2"></i>
                Peminjaman Aktif
            </h5>

            <small class="text-muted">
                Daftar motor yang sedang disewa saat ini
            </small>
        </div>

        <a href="{{ route('peminjaman.index') }}"
           class="btn btn-outline-primary btn-sm px-3">
            Lihat Semua
        </a>

    </div>

    <!-- BODY -->
    <div class="card-body p-0">

        @if($peminjamanAktif->isEmpty())

            <div class="text-center py-5 text-muted">

                <i class="bi bi-inbox fs-1 d-block mb-3"></i>

                <h6 class="fw-semibold">
                    Belum Ada Peminjaman
                </h6>

                <small>
                    Tidak ada peminjaman aktif saat ini.
                </small>

            </div>

        @else

            <div class="table-responsive">

                <table class="table align-middle mb-0">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Penyewa</th>
                            <th>Motor</th>
                            <th>Tanggal Mulai</th>
                            <th>Tanggal Selesai</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($peminjamanAktif as $i => $p)

                            <tr>

                                <td class="fw-semibold">
                                    {{ $i + 1 }}
                                </td>

                                <td>
                                    <div class="fw-semibold text-dark">
                                        {{ $p->penyewa->nama }}
                                    </div>
                                </td>

                                <td>
                                    {{ $p->motor->nama_motor }}
                                </td>

                                <td>
                                    {{ $p->tanggal_mulai->format('d/m/Y') }}
                                </td>

                                <td>
                                    {{ $p->tanggal_selesai->format('d/m/Y') }}
                                </td>

                                <td class="fw-bold text-primary">
                                    Rp {{ number_format($p->total_bayar, 0, ',', '.') }}
                                </td>

                                <td>
                                    <span class="badge badge-aktif">
                                        Aktif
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

@endsection