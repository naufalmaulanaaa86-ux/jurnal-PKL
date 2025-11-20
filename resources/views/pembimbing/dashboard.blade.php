@extends('layouts.app')

@section('title', 'Dashboard Pembimbing')

@section('content')
<section class="row g-3">

    <div class="col-12 col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-body px-4 py-4 d-flex align-items-center">
                <div class="stats-icon blue d-flex align-items-center justify-content-center rounded-circle me-3" style="width: 50px; height: 50px;">
                    <i class="fas fa-users fa-lg text-white"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1">Total Siswa Bimbingan</h6>
                    <h4 class="fw-bold mb-0">{{ $totalSiswa }}</h4>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-body px-4 py-4 d-flex align-items-center">
                <div class="stats-icon blue d-flex align-items-center justify-content-center rounded-circle me-3" style="width: 50px; height: 50px;">
                    <i class="fas fa-building fa-lg text-white"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1">Total DUDI</h6>
                    <h4 class="fw-bold mb-0">{{ $totalDudi }}</h4>
                </div>
            </div>
        </div>
    </div>
    
</section>
@endsection
