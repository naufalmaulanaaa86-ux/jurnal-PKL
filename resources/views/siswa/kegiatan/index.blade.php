@extends('layouts.app')

@section('title', 'Kegiatan')

@section('content')

<section class="section">
    @if(session('success'))
    <div class="alert alert-success small">{{ session('success')}}</div>
    @endif
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title">
                <i class="bi bi-calendar-event me-1"></i>Data Kegiatan
            </h5>
            <a class="btn btn-primary btn-sm" href="{{ route('siswa.kegiatan.create') }}">
                <i class="bi bi-plus-circle me-1"></i> Tambah Kegiatan
            </a>
        </div>

        <div class="card-body">
            <table class="table table-striped" id="table1">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Tanggal</th>
                        <th>Kegiatan</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kegiatan as $no => $data)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $data->siswa->user->name }}</td>
                        <td>{{ \Carbon\Carbon::parse($data->jam_mulai)->translatedFormat('d F Y') }}</td>
                        <td>{{ $data->kegiatan }}</td>
                        <td class="text-center align-middle">
                            <div class="d-flex justify-content-center align-items-center gap-2">
                                <a href="{{ route('siswa.kegiatan.edit', $data->id) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>

                                <form action="{{ route('siswa.kegiatan.destroy', $data->id) }}" method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>
                                <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#detailKegiatan{{ $data->id }}">
                                    <i class="fa fa-info-circle"></i> Detail
                                </button>
                            </div>
                        </td>

                    </tr>
                    <!-- Modal -->
                    <div class="modal fade" id="detailKegiatan{{ $data->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-dialog modal-dialog-centered modal-md">
                                <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden">

                                    <!-- Header -->
                                    <div class="modal-header border-0 text-white rounded-top-4 bg-gradient bg-dark bg-opacity-75">
                                        <h1 class="modal-title fs-5 fw-semibold" id="exampleModalLabel">Detail Kegiatan</h1>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>

                                    <!-- Body -->
                                    <div class="modal-body text-light rounded-bottom-4 p-4 bg-gradient bg-black bg-opacity-100">

                                        <!-- Nama -->
                                        <div class="row mb-3">
                                            <div class="col-12">
                                                <p class="mb-0">
                                                    <span class="text-info fw-semibold"><i class="bi bi-person me-1"></i>Nama : </span>
                                                    <span class="text-secondary text-capitalize fw-bold">{{ $data->siswa->user->name }}</span>
                                                </p>
                                            </div>
                                        </div>

                                        <!-- tanggal -->
                                        <div class="row mb-3">
                                            <div class="col-12">
                                                <p class="mb-0">
                                                    <span class="text-info fw-semibold"><i class="bi bi-person me-1"></i>Tanggal : </span>
                                                    <span class="text-secondary text-capitalize fw-bold">{{ \Carbon\Carbon::parse($data->jam_mulai)->translatedFormat('d F Y') }}</span>
                                                </p>
                                            </div>
                                        </div>


                                        <!-- Jam Mulai & Jam Selesai sejajar -->
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <p class="text-info fw-semibold mb-1"><i class="bi bi-clock-history me-1"></i>Waktu:</p>
                                                <p class="text-secondary mb-0">{{ \Carbon\Carbon::parse($data->jam_mulai)->translatedFormat('H:i') }} -
                                                    {{ \Carbon\Carbon::parse($data->jam_selesai)->translatedFormat('H:i') }}
                                                </p> 
                                            </div>
                                        </div>

                                        <!-- Kegiatan -->
                                        <div class="row mb-3">
                                            <div class="col-12">
                                                <p class="text-info fw-semibold mb-1"><i class="bi bi-clipboard-check me-1"></i>Kegiatan:</p>
                                                <div class="p-3 rounded-3 bg-secondary bg-opacity-25 border border-secondary">
                                                    <p class="text-secondary mb-0">{{ $data->kegiatan }}</p>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Catatan Pembimbing -->
                                        <div class="row mb-3">
                                            <div class="col-12">
                                                <p class="text-info fw-semibold mb-1"><i class="bi bi-chat-left-dots me-1"></i>Catatan Pembimbing:</p>
                                                <div class="p-3 rounded-3 bg-secondary bg-opacity-25 border border-secondary">
                                                    <p class="text-secondary mb-0">{{ $data->catatan_pembimbing }}</p>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Dokumentasi -->
                                        <div class="row text-center">
                                            <div class="col-12">
                                                <p class="text-info fw-semibold mb-2"><i class="bi bi-image me-1"></i>Dokumentasi:</p>
                                                <img src="{{ asset('storage/' . $data->dokumentasi) }}"
                                                    alt="dokumentasi"
                                                    class="img-fluid rounded-4 shadow border border-secondary w-75">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            <i class="bi bi-info-circle"></i> Belum ada kegiatan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</section>
@endsection