@extends('layouts.app')

@section('title', 'Tambah Peminjaman')
@section('page-title', 'Tambah Peminjaman Baru')

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-7">

        <div class="modern-card">

            <div class="card-header d-flex align-items-center">
                <h6 class="mb-0 fw-bold">
                    <i class="bi bi-journal-plus me-2 text-primary"></i>
                    Form Peminjaman Motor
                </h6>
            </div>

            <div class="card-body p-4">

                <form action="{{ route('peminjaman.store') }}" method="POST">
                    @csrf

                    <!-- MOTOR -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Motor <span class="text-danger">*</span>
                        </label>

                        <select name="motor_id"
                                id="motor_id"
                                class="form-select @error('motor_id') is-invalid @enderror"
                                onchange="hitungTotal()">

                            <option value="">-- Pilih Motor --</option>

                            @foreach($motors as $motor)
                                <option value="{{ $motor->id }}"
                                        data-harga="{{ $motor->harga_per_hari }}"
                                        {{ old('motor_id') == $motor->id ? 'selected' : '' }}>

                                    {{ $motor->nama_motor }}
                                    ({{ $motor->plat_nomor }})

                                    — Rp {{ number_format($motor->harga_per_hari, 0, ',', '.') }}/hari

                                </option>
                            @endforeach

                        </select>

                        @error('motor_id')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- PENYEWA -->
                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Penyewa <span class="text-danger">*</span>
                        </label>

                        <div class="d-flex gap-2">

                            <select name="penyewa_id"
                                    class="form-select @error('penyewa_id') is-invalid @enderror">

                                <option value="">-- Pilih Penyewa --</option>

                                @foreach($penyewas as $penyewa)
                                    <option value="{{ $penyewa->id }}"
                                            {{ old('penyewa_id') == $penyewa->id ? 'selected' : '' }}>

                                        {{ $penyewa->nama }}
                                        (NIK: {{ $penyewa->nik }})

                                    </option>
                                @endforeach

                            </select>

                            <!-- BUTTON TAMBAH -->
                            <button type="button"
                                    class="btn btn-primary px-3"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalPenyewa">

                                <i class="bi bi-plus-lg"></i>

                            </button>

                        </div>

                        @error('penyewa_id')
                            <div class="invalid-feedback d-block">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <!-- TANGGAL -->
                    <div class="row g-3">

                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                Tanggal Mulai
                                <span class="text-danger">*</span>
                            </label>

                            <input type="date"
                                   name="tanggal_mulai"
                                   id="tanggal_mulai"
                                   class="form-control @error('tanggal_mulai') is-invalid @enderror"
                                   value="{{ old('tanggal_mulai', date('Y-m-d')) }}"
                                   min="{{ date('Y-m-d') }}"
                                   onchange="hitungTotal()">

                            @error('tanggal_mulai')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                Tanggal Selesai
                                <span class="text-danger">*</span>
                            </label>

                            <input type="date"
                                   name="tanggal_selesai"
                                   id="tanggal_selesai"
                                   class="form-control @error('tanggal_selesai') is-invalid @enderror"
                                   value="{{ old('tanggal_selesai') }}"
                                   onchange="hitungTotal()">

                            @error('tanggal_selesai')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>

                    <!-- PREVIEW -->
                    <div id="preview-harga"
                         class="alert alert-info mt-4 d-none"
                         style="border-radius:18px;">

                        <div class="row text-center">

                            <div class="col">
                                <div class="small text-muted">
                                    Total Hari
                                </div>

                                <div class="fw-bold fs-5"
                                     id="total-hari">
                                    -
                                </div>
                            </div>

                            <div class="col">
                                <div class="small text-muted">
                                    Harga/Hari
                                </div>

                                <div class="fw-bold fs-5"
                                     id="harga-per-hari">
                                    -
                                </div>
                            </div>

                            <div class="col">
                                <div class="small text-muted">
                                    Total Bayar
                                </div>

                                <div class="fw-bold fs-5 text-success"
                                     id="total-bayar">
                                    -
                                </div>
                            </div>

                        </div>

                    </div>

                    <!-- KETERANGAN -->
                    <div class="mb-3 mt-4">

                        <label class="form-label fw-semibold">
                            Keterangan
                        </label>

                        <textarea name="keterangan"
                                  class="form-control"
                                  rows="3"
                                  placeholder="cth: Sewa untuk liburan ke Sabang...">{{ old('keterangan') }}</textarea>

                    </div>

                    <!-- BUTTON -->
                    <div class="d-flex gap-2 mt-4">

                        <button type="submit"
                                class="btn btn-primary px-4">

                            <i class="bi bi-save me-1"></i>
                            Simpan

                        </button>

                        <a href="{{ route('peminjaman.index') }}"
                           class="btn btn-light px-4">

                            Batal

                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>
</div>

<!-- MODAL TAMBAH PENYEWA -->
<div class="modal fade" id="modalPenyewa" tabindex="-1">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content border-0 shadow-lg"
             style="border-radius:24px; overflow:hidden;">

            <form action="{{ route('penyewa.store') }}"
                  method="POST">

                @csrf

                <div class="modal-header border-0 pb-0">

                    <div>
                        <h5 class="modal-title fw-bold">
                            Tambah Penyewa
                        </h5>

                        <small class="text-muted">
                            Tambahkan data penyewa baru
                        </small>
                    </div>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"></button>

                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Nama
                        </label>

                        <input type="text"
                               name="nama"
                               class="form-control"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            NIK
                        </label>

                        <input type="text"
                               name="nik"
                               class="form-control"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            No HP
                        </label>

                        <input type="text"
                               name="no_hp"
                               class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Alamat
                        </label>

                        <textarea name="alamat"
                                  rows="3"
                                  class="form-control"></textarea>
                    </div>

                </div>

                <div class="modal-footer border-0 pt-0">

                    <button type="button"
                            class="btn btn-light"
                            data-bs-dismiss="modal">

                        Batal

                    </button>

                    <button type="submit"
                            class="btn btn-primary">

                        Simpan Penyewa

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection

@push('scripts')
<script>

function hitungTotal() {

    const motorSel = document.getElementById('motor_id');
    const mulai    = document.getElementById('tanggal_mulai').value;
    const selesai  = document.getElementById('tanggal_selesai').value;
    const preview  = document.getElementById('preview-harga');

    if (!motorSel.value || !mulai || !selesai) {
        preview.classList.add('d-none');
        return;
    }

    const harga   = parseFloat(motorSel.selectedOptions[0].dataset.harga);

    const d1      = new Date(mulai);
    const d2      = new Date(selesai);

    const selisih = Math.ceil((d2 - d1) / (1000 * 60 * 60 * 24));

    if (selisih <= 0) {
        preview.classList.add('d-none');
        return;
    }

    const total = selisih * harga;

    document.getElementById('total-hari').textContent =
        selisih + ' hari';

    document.getElementById('harga-per-hari').textContent =
        'Rp ' + harga.toLocaleString('id-ID');

    document.getElementById('total-bayar').textContent =
        'Rp ' + total.toLocaleString('id-ID');

    preview.classList.remove('d-none');
}

hitungTotal();

</script>
@endpush