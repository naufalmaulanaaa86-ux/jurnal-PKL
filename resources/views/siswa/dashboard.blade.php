@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<section class="row g-3">
    <!-- Card Total Kegiatan -->
    <div class="col-12 col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-body px-4 py-4 d-flex align-items-center">
                <div class="stats-icon green d-flex align-items-center justify-content-center rounded-circle me-3" style="width: 50px; height: 50px;">
                    <i class="fas fa-calendar fa-lg text-white"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1">Total Kegiatan</h6>
                    <h4 class="fw-bold mb-0">{{ $totalKegiatan }}</h4>
                </div>
            </div>
        </div>
    </div>

    <!-- Card Total Absensi -->
    <div class="col-12 col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-body px-4 py-4 d-flex align-items-center">
                <div class="stats-icon red d-flex align-items-center justify-content-center rounded-circle me-3" style="width: 50px; height: 50px;">
                    <i class="fas fa-clipboard-check fa-lg text-white"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1">Total Absensi</h6>
                    <h4 class="fw-bold mb-0">{{ $totalAbsensi }}</h4>
                </div>
            </div>
        </div>
    </div>
</section>


@endsection