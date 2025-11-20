@extends('layouts.app')

@section('title', 'Absen')

@section('content')

<div class="container mt-3">
    <section class="section">
        @if(session('success'))
        <div class="alert alert-success small">{{ session('success') }}</div>
        @endif

        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="bi bi-card-checklist me-1"></i>
                    Data Absen - {{ $siswa->user->name }}
                </h5>

                <div class="d-flex gap-3">
                    <span class="badge bg-primary p-2 px-3 fs-6">
                        <i class="bi bi-people-fill me-1"></i>
                        Kelas: {{ $siswa->kelas->nama_kelas }}
                    </span>

                    <span class="badge bg-success p-2 px-3 fs-6">
                        <i class="bi bi-building me-1"></i>
                        Dudi: {{ ucfirst($siswa->dudi->nama_dudi) }}
                    </span>
                </div>
            </div>

            <div class="card-body">
                <table class="table table-striped align-middle" id="table1">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Jam Masuk</th>
                            <th>Jam Keluar</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($absen as $no => $data)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $data->tanggal }}</td>
                            <td>{{ ucfirst($data->status) }}</td>
                            <td>{{ $data->jam_masuk ?? '-' }}</td>
                            <td>{{ $data->jam_keluar ?? '-' }}</td>
                            <td>{{ $data->keterangan ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                <i class="bi bi-info-circle"></i> Belum ada absensi.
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
</div>

@endsection
