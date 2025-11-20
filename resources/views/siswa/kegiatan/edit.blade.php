@extends('layouts.app')

@section('title', 'Edit Kegiatan')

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
                        <i class="bi bi-pencil-square me-2 text-white"></i> Edit Kegiatan
                    </h5>
                </div><br>

                <div class="card-body">
                    <div class="container">

                        <form action="{{ route('siswa.kegiatan.update', $kegiatan->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="jam_mulai" class="form-label fw-semibold">Jam Mulai</label>
                                <input type="datetime-local" name="jam_mulai" id="jam_mulai"
                                    class="form-control @error('jam_mulai') is-invalid @enderror"
                                    value="{{ old('jam_mulai', $kegiatan->jam_mulai) }}">
                                @error('jam_mulai')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="jam_selesai" class="form-label fw-semibold">Jam Selesai</label>
                                <input type="datetime-local" name="jam_selesai" id="jam_selesai"
                                    class="form-control @error('jam_selesai') is-invalid @enderror"
                                    value="{{ old('jam_selesai', $kegiatan->jam_selesai) }}">
                                @error('jam_selesai')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="kegiatan" class="form-label fw-semibold">Kegiatan</label>
                                <textarea name="kegiatan" id="kegiatan" rows="5"
                                    class="form-control @error('kegiatan') is-invalid @enderror"
                                    placeholder="Masukkan kegiatan">{{ old('kegiatan', $kegiatan->kegiatan) }}</textarea>
                                @error('kegiatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="dokumentasi" class="form-label fw-semibold">Dokumentasi</label><br>
                                <img src="{{ asset('storage/'.  $kegiatan->dokumentasi) }}" alt="Dokumentasi" width="250px" class="m-1 rounded-3 border">
                                <input type="file" name="dokumentasi" id="dokumentasi"
                                    class="form-control @error('dokumentasi') is-invalid @enderror"
                                    value="{{ old('dokumentasi') }}">
                                @error('dokumentasi')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-between align-items-center">
                                <a class="btn btn-secondary btn-sm" href="{{ route('siswa.kegiatan.index') }}">
                                    <i class="bi bi-arrow-left-circle me-1"></i> Kembali
                                </a>
                                <button type="submit" class="btn btn-primary">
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
