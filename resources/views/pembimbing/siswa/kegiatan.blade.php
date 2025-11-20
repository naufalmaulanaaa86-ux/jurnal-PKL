@extends('layouts.app')

@section('title', 'Kegiatan Siswa')

@section('content')

<section class="section">
    @if(session('success'))
    <div class="alert alert-success small">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title">
                <i class="bi bi-calendar-event me-1"></i>
                Kegiatan - {{ $siswa->user->name }}
            </h5>

            <div class="d-flex gap-3">
                    <span class="badge bg-primary p-2 px-3 fs-6">
                        <i class="bi bi-people-fill me-1"></i>
                        Kelas: {{ ($siswa->kelas->nama_kelas) }}
                    </span>

                    <span class="badge bg-success p-2 px-3 fs-6">
                        <i class="bi bi-building me-1"></i>
                        Dudi: {{ ucfirst($siswa->dudi->nama_dudi) }}
                    </span>
                </div>
        </div>

        <div class="card-body">
            <table class="table table-striped" id="table1">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Jam Mulai</th>
                        <th>Jam Selesai</th>
                        <th>Kegiatan</th>
                        <th>Catatan Pembimbing</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($kegiatan as $data)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $data->jam_mulai }}</td>
                        <td>{{ $data->jam_selesai }}</td>
                        <td>{{ $data->kegiatan }}</td>
                        <td>{{ $data->catatan_pembimbing ?? '-' }}</td>

                        <td class="text-center">

                            <!-- Tombol Detail -->
                            <button type="button" class="btn btn-sm btn-info text-white"
                                data-bs-toggle="modal" data-bs-target="#detailKegiatan{{ $data->id }}">
                                <i class="fa fa-info-circle"></i> Detail
                            </button>

                            <!-- Tombol Edit Catatan -->
                            <button type="button" class="btn btn-sm btn-warning text-white"
                                data-bs-toggle="modal" data-bs-target="#editCatatan{{ $data->id }}">
                                <i class="bi bi-pencil-square"></i> Catatan
                            </button>

                        </td>
                    </tr>

                    <!-- Modal Detail -->
                    <div class="modal fade" id="detailKegiatan{{ $data->id }}" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered modal-md">
                            <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden">

                                <div class="modal-header border-0 text-white rounded-top-4 bg-dark">
                                    <h5 class="modal-title fw-semibold">Detail Kegiatan</h5>
                                    <button type="button" class="btn-close btn-close-white"
                                        data-bs-dismiss="modal"></button>
                                </div>

                                <div class="modal-body bg-black bg-opacity-100 text-light p-4">

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <p class="text-info fw-semibold mb-1"><i class="bi bi-clock-history me-1"></i>Jam Mulai:</p>
                                            <p class="text-secondary mb-0">{{ $data->jam_mulai }}</p>
                                        </div>

                                        <div class="col-md-6">
                                            <p class="text-info fw-semibold mb-1"><i class="bi bi-clock me-1"></i>Jam Selesai:</p>
                                            <p class="text-secondary mb-0">{{ $data->jam_selesai }}</p>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <p class="text-info fw-semibold mb-1"><i class="bi bi-clipboard-check me-1"></i>Kegiatan:</p>
                                        <div class="p-3 rounded bg-secondary bg-opacity-25 border border-secondary">
                                            <p class="mb-0 text-secondary">{{ $data->kegiatan }}</p>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <p class="text-info fw-semibold mb-1"><i class="bi bi-chat-left-dots me-1"></i>Catatan Pembimbing:</p>
                                        <div class="p-3 rounded bg-secondary bg-opacity-25 border border-secondary">
                                            <p class="mb-0 text-secondary">{{ $data->catatan_pembimbing ?? '-' }}</p>
                                        </div>
                                    </div>

                                    <div class="text-center">
                                        <p class="text-info fw-semibold mb-2"><i class="bi bi-image me-1"></i>Dokumentasi:</p>

                                        @if($data->dokumentasi)
                                        <img src="{{ asset('storage/' . $data->dokumentasi) }}"
                                            class="img-fluid rounded-4 shadow border border-secondary w-75">
                                        @else
                                        <p class="text-secondary">Tidak ada dokumentasi</p>
                                        @endif
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>


                    <!-- Modal Edit Catatan -->
                    <div class="modal fade" id="editCatatan{{ $data->id }}" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content rounded-4 shadow">

                                <div class="modal-header bg-primary text-white">
                                    <h5 class="modal-title">Edit Catatan Pembimbing</h5>
                                    <button type="button" class="btn-close btn-close-white"
                                        data-bs-dismiss="modal"></button>
                                </div>

                                <form action="{{ route('pembimbing.siswa.kegiatan.catatan', $data->id) }}"
                                    method="POST">
                                    @csrf
                                    @method('PUT')

                                    <div class="modal-body">
                                        <label class="fw-bold">Catatan Pembimbing:</label>
                                        <textarea name="catatan_pembimbing"
                                            class="form-control"
                                            rows="4"
                                            required>{{ $data->catatan_pembimbing }}</textarea>
                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-primary">Simpan</button>
                                    </div>

                                </form>
                            </div>
                        </div>
                    </div>


                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            <i class="bi bi-info-circle"></i> Belum ada kegiatan siswa ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            <a class="btn btn-secondary btn-sm" href="{{ route('pembimbing.siswa.index') }}">
                <i class="bi bi-arrow-left-circle me-1"></i> Kembali
            </a>
        </div>
    </div>
</section>

@endsection