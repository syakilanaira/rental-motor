@extends('layouts.app')

@section('title', 'Tambah Motor')
@section('page-title', 'Tambah Motor Baru')

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card shadow-sm">
            <div class="card-header bg-white border-bottom">
                <h6 class="mb-0 fw-semibold"><i class="bi bi-plus-circle me-2 text-primary"></i>Form Tambah Motor</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('motors.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Motor <span class="text-danger">*</span></label>
                        <input type="text" name="nama_motor" class="form-control @error('nama_motor') is-invalid @enderror"
                               value="{{ old('nama_motor') }}" placeholder="cth: Honda Beat Street">
                        @error('nama_motor')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Merk <span class="text-danger">*</span></label>
                            <select name="merk" class="form-select @error('merk') is-invalid @enderror">
                                <option value="">-- Pilih Merk --</option>
                                @foreach(['Honda','Yamaha','Suzuki','Kawasaki','TVS'] as $merk)
                                    <option value="{{ $merk }}" {{ old('merk') == $merk ? 'selected' : '' }}>
                                        {{ $merk }}
                                    </option>
                                @endforeach
                            </select>
                            @error('merk')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tahun <span class="text-danger">*</span></label>
                            <input type="number" name="tahun" class="form-control @error('tahun') is-invalid @enderror"
                                   value="{{ old('tahun', date('Y')) }}" min="2000" max="{{ date('Y') }}">
                            @error('tahun')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="mb-3 mt-3">
                        <label class="form-label fw-semibold">Plat Nomor <span class="text-danger">*</span></label>
                        <input type="text" name="plat_nomor" class="form-control @error('plat_nomor') is-invalid @enderror"
                               value="{{ old('plat_nomor') }}" placeholder="cth: BL 1234 AB">
                        @error('plat_nomor')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Harga Sewa/Hari (Rp) <span class="text-danger">*</span></label>
                            <input type="number" name="harga_per_hari" class="form-control @error('harga_per_hari') is-invalid @enderror"
                                   value="{{ old('harga_per_hari') }}" placeholder="cth: 75000" min="1">
                            @error('harga_per_hari')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select @error('status') is-invalid @enderror">
                                <option value="tersedia" {{ old('status','tersedia')=='tersedia' ? 'selected' : '' }}>Tersedia</option>
                                <option value="perawatan" {{ old('status')=='perawatan' ? 'selected' : '' }}>Perawatan</option>
                            </select>
                            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-save me-1"></i> Simpan
                        </button>
                        <a href="{{ route('motors.index') }}" class="btn btn-outline-secondary px-4">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
