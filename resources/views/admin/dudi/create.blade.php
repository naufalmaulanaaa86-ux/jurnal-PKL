@extends('layouts.app')

@section('title', 'Tambah Dudi')

@section('content')
<header class="mb-3">
    <a href="#" class="burger-btn d-block d-xl-none">
        <i class="bi bi-justify fs-3"></i>
    </a>
</header>

<div class="page-content">
    <section class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header border-0 py-3 px-4 d-flex align-items-center justify-content-between"
                     style="background-color: var(--bs-primary);">
                    <h5 class="mb-0 fw-semibold text-white">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Dudi
                    </h5>
                </div><br>

                <div class="card-body">
                    <div class="container">
                        <form action="{{ route('admin.dudi.store') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label for="nama_dudi" class="form-label fw-semibold">Nama Dudi</label>
                                <input type="text" name="nama_dudi" id="nama_dudi"
                                       class="form-control @error('nama_dudi') is-invalid @enderror"
                                       placeholder="Masukkan nama DUDI" value="{{ old('nama_dudi') }}">
                                @error('nama_dudi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="bidang_usaha" class="form-label fw-semibold">Bidang Usaha</label>
                                <input type="text" name="bidang_usaha" id="bidang_usaha"
                                       class="form-control @error('bidang_usaha') is-invalid @enderror"
                                       placeholder="Masukkan bidang usaha" value="{{ old('bidang_usaha') }}">
                                @error('bidang_usaha')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="alamat" class="form-label fw-semibold">Alamat</label>
                                <textarea name="alamat" id="alamat" rows="3"
                                          class="form-control @error('alamat') is-invalid @enderror"
                                          placeholder="Masukkan alamat lengkap">{{ old('alamat') }}</textarea>
                                @error('alamat')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="direktur" class="form-label fw-semibold">Direktur</label>
                                <input type="text" name="direktur" id="direktur"
                                       class="form-control @error('direktur') is-invalid @enderror"
                                       placeholder="Masukkan nama direktur" value="{{ old('direktur') }}">
                                @error('direktur')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="pembimbing_dudi" class="form-label fw-semibold">Pembimbing Dudi</label>
                                <input type="text" name="pembimbing_dudi"
                                       class="form-control @error('pembimbing_dudi') is-invalid @enderror"
                                       placeholder="Masukkan nama Pembimbing DUDI" value="{{ old('pembimbing_dudi') }}">
                                @error('pembimbing_dudi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="kontak" class="form-label fw-semibold">Kontak</label>
                                <input type="text" name="kontak" id="kontak"
                                       class="form-control @error('kontak') is-invalid @enderror"
                                       placeholder="Masukkan nomor telepon atau email" value="{{ old('kontak') }}">
                                @error('kontak')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-between align-items-center">
                                <a class="btn btn-secondary btn-sm" href="{{ route('admin.dudi.index') }}">
                                    <i class="bi bi-arrow-left-circle me-1"></i> Kembali
                                </a>
                                <button type="submit" class="btn btn-primary btn-sm">
                                    <i class="bi bi-save me-1"></i> Simpan
                                </button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
