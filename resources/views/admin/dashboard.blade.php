@extends('layouts.app')

@section('title', 'Dashboard')
@section('breadcrumb', 'Dashboard')

@section('content')
<div class="row">
    <!-- Info boxes -->
    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box">
            <span class="info-box-icon bg-info elevation-1">
                <i class="fas fa-users"></i>
            </span>
            <div class="info-box-content">
                <span class="info-box-text">Total User</span>
                <span class="info-box-number">{{ $totalUsers }}</span>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box">
            <span class="info-box-icon bg-success elevation-1">
                <i class="fas fa-user-shield"></i>
            </span>
            <div class="info-box-content">
                <span class="info-box-text">Total Admin</span>
                <span class="info-box-number">{{ $totalAdmins }}</span>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box">
            <span class="info-box-icon bg-warning elevation-1">
                <i class="fas fa-chart-line"></i>
            </span>
            <div class="info-box-content">
                <span class="info-box-text">Revenue</span>
                <span class="info-box-number">Rp 0</span>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box">
            <span class="info-box-icon bg-danger elevation-1">
                <i class="fas fa-star"></i>
            </span>
            <div class="info-box-content">
                <span class="info-box-text">Rating</span>
                <span class="info-box-number">5.0/5</span>
            </div>
        </div>
    </div>
</div>

<!-- Welcome Card -->
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-primary">
                <h3 class="card-title text-white">
                    <i class="fas fa-hand-wave"></i> Selamat Datang, {{ auth()->user()->name }}!
                </h3>
            </div>
            <div class="card-body">
                <p class="mb-0">
                    Anda login sebagai <strong>Administrator</strong> pada {{ now()->format('d F Y H:i') }}. 
                    Gunakan menu di sebelah kiri untuk navigasi dan kelola sistem ini.
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Features -->
<div class="row mt-4">
    <div class="col-md-4">
        <div class="card card-default">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-users"></i> Manajemen User
                </h3>
            </div>
            <div class="card-body text-center">
                <p>Kelola pengguna sistem dengan mudah</p>
                <a href="#" class="btn btn-sm btn-primary">Kelola User</a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-default">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-cog"></i> Pengaturan Sistem
                </h3>
            </div>
            <div class="card-body text-center">
                <p>Atur konfigurasi aplikasi</p>
                <a href="#" class="btn btn-sm btn-primary">Pengaturan</a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-default">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-chart-bar"></i> Laporan
                </h3>
            </div>
            <div class="card-body text-center">
                <p>Lihat laporan dan statistik</p>
                <a href="#" class="btn btn-sm btn-primary">Laporan</a>
            </div>
        </div>
    </div>
</div>
@endsection
