@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container">
    <section class="row g-3">

        <!-- Card Total Kelas -->
        <div class="col-12 col-md-6 col-lg-3">
            <div class="card shadow-sm border-0">
                <div class="card-body px-4 py-4 d-flex align-items-center">
                    <div class="stats-icon purple d-flex align-items-center justify-content-center rounded-circle me-3" style="width: 50px; height: 50px;">
                        <i class="fas fa-chalkboard fa-lg text-white"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1">Kelas</h6>
                        <h5 class="fw-bold mb-0">{{ $totalKelas }}</h5>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card Total Dudi -->
        <div class="col-12 col-md-6 col-lg-3">
            <div class="card shadow-sm border-0">
                <div class="card-body px-4 py-4 d-flex align-items-center">
                    <div class="stats-icon blue d-flex align-items-center justify-content-center rounded-circle me-3" style="width: 50px; height: 50px;">
                        <i class="fas fa-building fa-lg text-white"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1">Dudi</h6>
                        <h5 class="fw-bold mb-0">{{ $totalDudi }}</h5>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card Total Pembimbing -->
        <div class="col-12 col-md-6 col-lg-3">
            <div class="card shadow-sm border-0">
                <div class="card-body px-4 py-4 d-flex align-items-center">
                    <div class="stats-icon green d-flex align-items-center justify-content-center rounded-circle me-3" style="width: 50px; height: 50px;">
                        <i class="fas fa-users fa-lg text-white"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1">Pembimbing</h6>
                        <h5 class="fw-bold mb-0">{{ $totalPembimbing }}</h5>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card Total Siswa -->
        <div class="col-12 col-md-6 col-lg-3">
            <div class="card shadow-sm border-0">
                <div class="card-body px-4 py-4 d-flex align-items-center">
                    <div class="stats-icon red d-flex align-items-center justify-content-center rounded-circle me-3" style="width: 50px; height: 50px;">
                        <i class="fas fa-user-graduate fa-lg text-white"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1">Siswa</h6>
                        <h5 class="fw-bold mb-0">{{ $totalSiswa }}</h5>
                    </div>
                </div>
            </div>
        </div>

    </section>
</div>
@endsection
