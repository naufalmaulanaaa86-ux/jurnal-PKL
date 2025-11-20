@extends('layouts.app')

@section('title', 'Edit Kelas')

@section('content')
<div class="page-content">
    <section class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header border-0 py-3 px-4 d-flex align-items-center justify-content-between"
                     style="background-color: var(--bs-primary);">
                    <h5 class="mb-0 fw-semibold text-white">
                        <i class="bi bi-pencil-square me-2 text-white"></i> Edit Kelas
                    </h5>
                </div><br>

                <div class="card-body">
                    <div class="container">
                        <form action="{{ route('admin.kelas.update', $kelas->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="nama_kelas" class="form-label fw-semibold">Nama Kelas</label>
                                <input 
                                    type="text" name="nama_kelas" id="nama_kelas" 
                                    value="{{ old('nama_kelas', $kelas->nama_kelas) }}" 
                                    class="form-control @error('nama_kelas') is-invalid @enderror" 
                                    placeholder="Masukkan nama kelas" required>
                                @error('nama_kelas')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-between align-items-center">
                                <a class="btn btn-secondary btn-sm" href="{{ route('admin.kelas.index') }}">
                                    <i class="bi bi-arrow-left-circle me-1"></i> Kembali
                                </a>
                                <button type="submit" class="btn btn-primary btn-sm">
                                    <i class="bi bi-save me-1"></i> Update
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
