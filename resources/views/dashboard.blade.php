{{-- Menggunakan layout/template 'app.blade.php' --}}
@extends('layouts.app')

{{-- Mengisi bagian 'title' di layout --}}
@section('title', 'Dashboard Utama')

{{-- Mengisi bagian 'content' di layout --}}
@section('content')

{{-- (Di sini kita bisa tambahkan class animasi seperti 'wow fadeIn' atau 'aos-fade-up') --}}
<div class="row g-4">
    
    <div class="col-md-6 col-lg-4">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center">
                <div class="card-title-icon icon-sales">
                    <i class="bi bi-cash-stack"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1">Penjualan Hari Ini</h6>
                    <h4 class="fw-bold mb-0">Rp {{ number_format($total_penjualan_hari_ini, 0, ',', '.') }}</h4>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-4">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center">
                <div class="card-title-icon icon-trans">
                    <i class="bi bi-receipt"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1">Total Transaksi</h6>
                    <h4 class="fw-bold mb-0">{{ $total_transaksi }} Transaksi</h4>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-4">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center">
                <div class="card-title-icon icon-fuel">
                    <i class="bi bi-fuel-pump"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1">Stok Pertalite</h6>
                    <h4 class="fw-bold mb-0">{{ number_format($stok['pertalite'], 0, ',', '.') }} Liter</h4>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mt-3">
    <div class="col-md-7">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title fw-semibold">Grafik Penjualan Mingguan</h5>
                <p class="text-muted">(Di sini akan ada chart/grafik)</p>
                
            </div>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title fw-semibold">Stok BBM Saat Ini</h5>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Pertalite
                        <span class="badge bg-success rounded-pill">{{ $stok['pertalite'] }} L</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Pertamax
                        <span class="badge bg-primary rounded-pill">{{ $stok['pertamax'] }} L</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Solar
                        <span class="badge bg-dark rounded-pill">{{ $stok['solar'] }} L</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

@endsection