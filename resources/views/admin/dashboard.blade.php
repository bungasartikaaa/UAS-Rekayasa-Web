
@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('header', 'Dashboard')

@section('content')

<div class="mb-4">
    <h4>Selamat Datang, {{ Auth::user()->name }}!</h4>
    <p class="text-muted">Berikut ringkasan data campaign iklan kamu.</p>
</div>

<div class="row g-4">

    <div class="col-12 col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm p-4 dashboard-stat-card">
            <p class="text-muted mb-2">Total Campaign</p>
            <h2 class="fw-bold">{{ $totalCampaign }}</h2>
            <small class="text-muted">Jumlah campaign yang tersimpan</small>
        </div>
    </div>

    <div class="col-12 col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm p-4 dashboard-stat-card">
            <p class="text-muted mb-2">Total Biaya Campaign</p>
            <h2 class="fw-bold">
                Rp {{ number_format($totalBiaya, 0, ',', '.') }}
            </h2>
            <small class="text-muted">Akumulasi biaya seluruh campaign</small>
        </div>
    </div>

    <div class="col-12 col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm p-4 dashboard-stat-card">
            <p class="text-muted mb-2">Campaign Aktif</p>
            <h2 class="fw-bold">{{ $campaignAktif }}</h2>
            <small class="text-muted">Status Aktif</small>
        </div>
    </div>

    <div class="col-12 col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm p-4 dashboard-stat-card">
            <p class="text-muted mb-2">Total Talent</p>
            <h2 class="fw-bold">{{ $totalTalent }}</h2>
            <small class="text-muted">Talent terdaftar</small>
        </div>
    </div>

</div>

<div class="card border-0 shadow-sm p-4 mt-4">
    <h5 class="mb-2">Kelola Campaign</h5>
    <p class="text-muted">Tambahkan dan kelola data campaign iklan melalui halaman data campaign.</p>

    <a href="{{ route('admin.campaigns.index') }}" class="btn btn-dark">
        Lihat Data Campaign
    </a>
</div>

@endsection
