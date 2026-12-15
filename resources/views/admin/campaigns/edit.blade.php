
@extends('admin.layouts.app')

@section('title', 'Edit Campaign')
@section('header', 'Edit Campaign')

@section('content')

<div class="container-fluid py-4">

    <div class="mb-4">
        <small class="text-muted">MODE. / CAMPAIGN</small>
        <h2>Edit Campaign</h2>
        <p class="text-muted">Perbarui informasi campaign produk.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('admin.campaigns.update', $campaign->id_campaign) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">ID Campaign</label>
                    <input type="text" class="form-control"
                           value="{{ $campaign->id_campaign }}" disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label">Gambar Produk</label>

                    <div class="mb-3">
                        <img src="{{ $campaign->gambar_url }}"
                            width="150"
                            alt="Gambar produk"
                            onerror="this.onerror=null;this.src='{{ asset('assets/images/bguas.jpeg') }}';">
                    </div>

                    <input type="file" name="gambar"
                           class="form-control"
                           accept="image/*">

                    @error('gambar')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror

                    <small class="text-muted">
                        Kosongkan jika tidak ingin mengganti gambar.
                    </small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="nama_produk"
                           class="form-control"
                           value="{{ old('nama_produk', $campaign->nama_produk) }}"
                           required>
                    @error('nama_produk')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Platform</label>
                    <select name="platform" class="form-select" required>
                        @foreach(['Instagram', 'TikTok', 'YouTube', 'Facebook', 'X'] as $platform)
                            <option value="{{ $platform }}"
                                {{ old('platform', $campaign->platform) == $platform ? 'selected' : '' }}>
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
                           value="{{ old('durasi', $campaign->durasi) }}"
                           required>
                    @error('durasi')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">Biaya (Rp)</label>
                    <input type="number" name="biaya"
                           class="form-control"
                           value="{{ old('biaya', $campaign->biaya) }}"
                           min="0" required>
                    @error('biaya')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-dark">
                    Simpan Perubahan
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
