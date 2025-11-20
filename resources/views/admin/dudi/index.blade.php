@extends('layouts.app')

@section('title', 'DUDI')

@section('content')

<section class="section">
    @if(session('success'))
        <div class="alert alert-success small">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger small">{{ session('error') }}</div>
    @endif

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title">
                <i class="bi bi-building me-1"></i>Data DUDI
            </h5>
            <a class="btn btn-primary btn-sm" href="{{ route('admin.dudi.create') }}">
                <i class="bi bi-plus-circle me-1"></i> Tambah DUDI
            </a>
        </div>

        <div class="card-body">
            <table class="table table-striped" id="table1">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama DUDI</th>
                        <th>Bidang Usaha</th>
                        <th>Alamat</th>
                        <th>Direktur</th>
                        <th>Pembimbing DUDI</th>
                        <th>Kontak</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($dudi as $no => $data)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $data->nama_dudi }}</td>
                        <td>{{ $data->bidang_usaha }}</td>
                        <td>{{ $data->alamat }}</td>
                        <td>{{ $data->direktur }}</td>
                        <td>{{ $data->pembimbing_dudi }}</td>
                        <td>{{ $data->kontak }}</td>
                        <td class="text-center align-middle">
                            <div class="d-flex justify-content-center align-items-center gap-2">
                                <a href="{{ route('admin.dudi.edit', $data->id) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>

                                <form action="{{ route('admin.dudi.destroy', $data->id) }}" method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            <i class="bi bi-info-circle"></i> Belum ada data DUDI.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</section>

@endsection
