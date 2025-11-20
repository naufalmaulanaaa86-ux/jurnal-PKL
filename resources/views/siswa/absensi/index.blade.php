@extends('layouts.app')

@section('title', 'Absensi')

@section('content')
<section class="section">

    @if(session('success'))
        <div class="alert alert-success small">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger small">
            {{ session('error') }}
        </div>
    @endif

    <div class="card">

        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">
                <i class="bi bi-card-checklist me-1"></i> Data Absensi
            </h5>

            {{-- Form Absen Masuk --}}
            <form action="{{ route('siswa.absensi.store') }}" method="post" class="d-flex align-items-end gap-2">
                @csrf

                <div class="form-group mb-0">
                    <label for="status" class="form-label mb-1">Status:</label>
                    <select name="status" id="status" class="form-select form-select">
                        <option value="hadir">Hadir</option>
                        <option value="izin">Izin</option>
                        <option value="sakit">Sakit</option>
                        <option value="libur">Libur</option>
                    </select>
                </div>

                <div class="form-group mb-0">
                    <label for="keterangan" class="form-label mb-1">Keterangan:</label>
                    <input type="text" name="keterangan" id="keterangan" class="form-control form-control">
                </div>

                <button type="submit" class="btn btn-danger btn mt-3">Masuk</button>
            </form>
        </div>

        <div class="card-body">

            <table class="table table-striped" id="table1">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Nama</th>
                        <th>Jam Masuk</th>
                        <th>Jam Keluar</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($absen as $data)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $data->tanggal }}</td>
                            <td>{{ $data->siswa->user->name }}</td>
                            <td>{{ $data->jam_masuk ?? '-' }}</td>
                            <td>{{ $data->jam_keluar ?? '-' }}</td>
                            <td>{{ ucfirst($data->status) }}</td>
                            <td>{{ $data->keterangan ?? '-' }}</td>

                            <td class="text-center">
                                {{-- Jika hadir tapi belum pulang --}}
                                @if($data->status === 'hadir' && is_null($data->jam_keluar))
                                    <form action="{{ route('siswa.absensi.pulang', $data->id) }}" method="post">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="btn btn-success btn-sm">Pulang</button>
                                    </form>

                                {{-- Jika hadir dan sudah pulang --}}
                                @elseif($data->status === 'hadir')
                                    <span class="badge bg-secondary">Sudah Pulang</span>

                                {{-- Selain hadir --}}
                                @else
                                    <span class="badge bg-info">Tidak Hadir</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class="bi bi-info-circle"></i> Belum ada absensi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const statusSelect = document.getElementById('status');
        const ketInput = document.getElementById('keterangan');

        function toggleKeterangan() {
            if (statusSelect.value === 'hadir') {
                ketInput.disabled = true;
                ketInput.value = '';
                ketInput.placeholder = 'Tidak perlu diisi';
            } else {
                ketInput.disabled = false;
                ketInput.placeholder = 'Masukkan keterangan';
            }
        }

        toggleKeterangan();
        statusSelect.addEventListener('change', toggleKeterangan);
    });
</script>
@endsection
