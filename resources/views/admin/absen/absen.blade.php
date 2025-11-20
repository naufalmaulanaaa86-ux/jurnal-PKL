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
                    <i class="bi bi-card-checklist me-1"></i>Data Absen
                </h5>
            </div>

            <div class="card-body">
                <table class="table table-striped align-middle" id="table1">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th>Dudi</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($absen as $no => $data)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $data->siswa->user->name }}</td>
                            <td>{{ $data->siswa->kelas->nama_kelas}}</td>
                            <td>{{ $data->siswa->dudi->nama_dudi}}</td>
                            <td>{{ $data->tanggal}}</td>
                            <td>{{ ucfirst($data->status) }}</td>
                            <td>{{ $data->keterangan ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="bi bi-info-circle"></i> Belum ada absensi.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>

@endsection
