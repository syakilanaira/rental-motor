@extends('layouts.app')

@section('title', 'Edit Motor')
@section('page-title', 'Edit Data Motor')

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card shadow-sm">
            <div class="card-header bg-white border-bottom">
                <h6 class="mb-0 fw-semibold"><i class="bi bi-pencil me-2 text-warning"></i>Edit: {{ $motor->nama_motor }}</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('motors.update', $motor) }}" method="POST">
                    @csrf @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Motor <span class="text-danger">*</span></label>
                        <input type="text" name="nama_motor" class="form-control @error('nama_motor') is-invalid @enderror"
                               value="{{ old('nama_motor', $motor->nama_motor) }}">
                        @error('nama_motor')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Merk <span class="text-danger">*</span></label>
                            <select name="merk" class="form-select @error('merk') is-invalid @enderror">
                                @foreach(['Honda','Yamaha','Suzuki','Kawasaki','TVS'] as $merk)
                                    <option value="{{ $merk }}" {{ old('merk',$motor->merk)==$merk ? 'selected' : '' }}>
                                        {{ $merk }}
                                    </option>
                                @endforeach
                            </select>
                            @error('merk')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tahun <span class="text-danger">*</span></label>
                            <input type="number" name="tahun" class="form-control @error('tahun') is-invalid @enderror"
                                   value="{{ old('tahun', $motor->tahun) }}" min="2000" max="{{ date('Y') }}">
                            @error('tahun')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="mb-3 mt-3">
                        <label class="form-label fw-semibold">Plat Nomor <span class="text-danger">*</span></label>
                        <input type="text" name="plat_nomor" class="form-control @error('plat_nomor') is-invalid @enderror"
                               value="{{ old('plat_nomor', $motor->plat_nomor) }}">
                        @error('plat_nomor')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Harga Sewa/Hari (Rp) <span class="text-danger">*</span></label>
                            <input type="number" name="harga_per_hari" class="form-control @error('harga_per_hari') is-invalid @enderror"
                                   value="{{ old('harga_per_hari', $motor->harga_per_hari) }}" min="1">
                            @error('harga_per_hari')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select @error('status') is-invalid @enderror">
                                @foreach(['tersedia','disewa','perawatan'] as $s)
                                    <option value="{{ $s }}" {{ old('status',$motor->status)==$s ? 'selected':'' }}>
                                        {{ ucfirst($s) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-warning px-4">
                            <i class="bi bi-save me-1"></i> Perbarui
                        </button>
                        <a href="{{ route('motors.index') }}" class="btn btn-outline-secondary px-4">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
