
@extends('layouts.app')

@section('title', 'Tambah Campaign')
@section('header', 'Tambah Campaign')

@section('content')

<div class="container-fluid py-4">

    <div class="mb-4">
        <small class="text-muted">MODE. / CAMPAIGN</small>
        <h2>Tambah Campaign</h2>
        <p class="text-muted">Masukkan informasi produk campaign.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('admin.campaigns.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="mb-3">
                    <label class="form-label">Gambar Produk</label>
                    <input type="file" name="gambar"
                           class="form-control @error('gambar') is-invalid @enderror"
                           accept="image/*" required>
                    @error('gambar')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="nama_produk"
                           class="form-control"
                           value="{{ old('nama_produk') }}"
                           required>
                    @error('nama_produk')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Platform</label>
                    <select name="platform" class="form-select" required>
                        <option value="">Pilih Platform</option>
                        @foreach(['Instagram', 'TikTok', 'YouTube', 'Facebook', 'X'] as $platform)
                            <option value="{{ $platform }}"
                                {{ old('platform') == $platform ? 'selected' : '' }}>
                                {{ $platform }}
                            </option>
                        @endforeach
                    </select>
                    @error('platform')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Durasi</label>
                    <input type="text" name="durasi"
                           class="form-control"
                           value="{{ old('durasi') }}"
                           placeholder="Contoh: 30 hari" required>
                    @error('durasi')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">Biaya (Rp)</label>
                    <input type="number" name="biaya"
                           class="form-control"
                           value="{{ old('biaya') }}"
                           min="0" required>
                    @error('biaya')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-dark">
                    Simpan Campaign
                </button>

                <a href="{{ route('admin.campaigns.index') }}"
                   class="btn btn-outline-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>

</div>

@endsection
