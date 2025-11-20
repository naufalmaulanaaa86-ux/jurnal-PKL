@extends('layouts.app')

@section('title', 'Siswa')

@section('content')

<section class="section">
    @if(session('success'))
    <div class="alert alert-success small">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title">
                <i class="bi bi-people-fill me-1"></i> Data Siswa
            </h5>
        </div>

        <div class="card-body">
            <table class="table table-striped" id="table1">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>NIS</th>
                        <th>Jenis Kelamin</th>
                        <th>Kelas</th>
                        <th>DUDI</th>
                        <th>Pembimbing</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($siswa as $data)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $data->user->name }}</td>
                        <td>{{ $data->nis }}</td>
                        <td>{{ $data->jenis_kelamin }}</td>
                        <td>{{ $data->kelas->nama_kelas }}</td>
                        <td>{{ $data->dudi->nama_dudi }}</td>
                        <td>{{ $data->pembimbing->name }}</td>

                        <td class="text-center align-middle">
                            <div class="d-flex flex-column gap-2">

                                <a href="{{ route('pembimbing.siswa.kegiatan', $data->id) }}"
                                    class="btn btn-sm btn-info text-white">
                                    <i class="bi bi-journal-text me-1"></i> Kegiatan
                                </a>


                                <a href="{{ route('pembimbing.siswa.absensi', $data->id) }}"
                                    class="btn btn-sm btn-secondary">
                                    <i class="bi bi-clipboard-check me-1"></i> Absensi
                                </a>

                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center text-muted py-4">
                            <i class="bi bi-info-circle"></i> Belum ada data siswa.
                        </td>
                    </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </div>
</section>

@endsection