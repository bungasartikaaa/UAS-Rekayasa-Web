
@extends('layouts.app')

@php
    $isEdit = isset($campaign);

    $campaignTalents = $isEdit ? $campaign->talents : collect();

    $selectedTalents = old(
        'talent_ids',
        $campaignTalents->pluck('id_talent')->all()
    );

    $selectedTalents = array_map('strval', (array) $selectedTalents);

    $savedRoles = $campaignTalents->pluck('pivot.peran', 'id_talent')->all();
@endphp

@section('title', $isEdit ? 'Edit Campaign' : 'Tambah Campaign')
@section('header', $isEdit ? 'Edit Campaign' : 'Tambah Campaign')

@section('content')
<div class="container-fluid px-0 py-2">

    {{-- HEADER --}}
    <div class="mb-4">
        <small class="text-uppercase text-muted">MODE. / CAMPAIGN</small>
        <h2 class="mb-1">{{ $isEdit ? 'Edit Campaign' : 'Tambah Campaign' }}</h2>
        <p class="text-muted mb-0">
            {{ $isEdit ? 'Perbarui informasi campaign dan talent.' : 'Masukkan informasi campaign dan pilih talent.' }}
        </p>
    </div>

    {{-- ERROR VALIDATION --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data berikut:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form
                action="{{ $isEdit
                    ? route('admin.campaigns.update', $campaign->id_campaign)
                    : route('admin.campaigns.store') }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf

                @if ($isEdit)
                    @method('PUT')

                    <div class="mb-4">
                        <label class="form-label fw-semibold">ID Campaign</label>
                        <input
                            type="text"
                            class="form-control"
                            value="{{ $campaign->id_campaign }}"
                            disabled
                        >
                    </div>
                @endif

                {{-- INFORMASI CAMPAIGN --}}
                <h5 class="fw-semibold mb-3">Informasi Campaign</h5>

                <div class="row g-3 mb-4">

                    <div class="col-md-6">
                        <label class="form-label">Brand</label>
                        <input
                            type="text"
                            name="brand"
                            class="form-control @error('brand') is-invalid @enderror"
                            value="{{ old('brand', $campaign->brand ?? '') }}"
                            placeholder="Contoh: Miu Miu"
                        >
                        @error('brand')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Nama Campaign</label>
                        <input
                            type="text"
                            name="nama_campaign"
                            class="form-control @error('nama_campaign') is-invalid @enderror"
                            value="{{ old('nama_campaign', $campaign->nama_campaign ?? '') }}"
                            placeholder="Contoh: The New Classic"
                        >
                        @error('nama_campaign')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">
                            Nama Produk <span class="text-danger">*</span>
                        </label>
                        <input
                            type="text"
                            name="nama_produk"
                            class="form-control @error('nama_produk') is-invalid @enderror"
                            value="{{ old('nama_produk', $campaign->nama_produk ?? '') }}"
                            placeholder="Masukkan nama produk"
                            required
                        >
                        @error('nama_produk')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">
                            Platform <span class="text-danger">*</span>
                        </label>
                        <select
                            name="platform"
                            class="form-select @error('platform') is-invalid @enderror"
                            required
                        >
                            <option value="">Pilih Platform</option>

                            @foreach (['Instagram', 'TikTok', 'YouTube', 'Facebook', 'X'] as $platform)
                                <option
                                    value="{{ $platform }}"
                                    {{ old('platform', $campaign->platform ?? '') === $platform ? 'selected' : '' }}
                                >
                                    {{ $platform }}
                                </option>
                            @endforeach
                        </select>
                        @error('platform')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-12">
                        <label class="form-label">Target Audiens</label>
                        <input
                            type="text"
                            name="target_audiens"
                            class="form-control @error('target_audiens') is-invalid @enderror"
                            value="{{ old('target_audiens', $campaign->target_audiens ?? '') }}"
                            placeholder="Contoh: Perempuan usia 20–30 tahun"
                        >
                        @error('target_audiens')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <hr class="my-4">

                {{-- JADWAL DAN ANGGARAN --}}
                <h5 class="fw-semibold mb-3">Jadwal dan Anggaran</h5>

                <div class="row g-3 mb-4">

                    <div class="col-md-4">
                        <label class="form-label">
                            Durasi <span class="text-danger">*</span>
                        </label>
                        <input
                            type="text"
                            name="durasi"
                            class="form-control @error('durasi') is-invalid @enderror"
                            value="{{ old('durasi', $campaign->durasi ?? '') }}"
                            placeholder="Contoh: 30 hari"
                            required
                        >
                        @error('durasi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Tanggal Mulai</label>
                        <input
                            type="date"
                            name="tanggal_mulai"
                            class="form-control @error('tanggal_mulai') is-invalid @enderror"
                            value="{{ old('tanggal_mulai', isset($campaign) && $campaign->tanggal_mulai ? $campaign->tanggal_mulai->format('Y-m-d') : '') }}"
                        >
                        @error('tanggal_mulai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Tanggal Selesai</label>
                        <input
                            type="date"
                            name="tanggal_selesai"
                            class="form-control @error('tanggal_selesai') is-invalid @enderror"
                            value="{{ old('tanggal_selesai', isset($campaign) && $campaign->tanggal_selesai ? $campaign->tanggal_selesai->format('Y-m-d') : '') }}"
                        >
                        @error('tanggal_selesai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">
                            Status <span class="text-danger">*</span>
                        </label>
                        <select
                            name="status"
                            class="form-select @error('status') is-invalid @enderror"
                            required
                        >
                            @foreach (['Draft', 'Aktif', 'Selesai'] as $status)
                                <option
                                    value="{{ $status }}"
                                    {{ old('status', $campaign->status ?? 'Draft') === $status ? 'selected' : '' }}
                                >
                                    {{ $status }}
                                </option>
                            @endforeach
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">
                            Biaya (Rp) <span class="text-danger">*</span>
                        </label>
                        <input
                            type="number"
                            name="biaya"
                            class="form-control @error('biaya') is-invalid @enderror"
                            value="{{ old('biaya', $campaign->biaya ?? '') }}"
                            min="0"
                            placeholder="Contoh: 15000000"
                            required
                        >
                        @error('biaya')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <hr class="my-4">

                {{-- GAMBAR CAMPAIGN --}}
                <h5 class="fw-semibold mb-3">Gambar Campaign</h5>

                <div class="mb-4">
                    <label for="gambar" class="form-label">
                        Pilih Gambar
                        @unless ($isEdit)
                            <span class="text-danger">*</span>
                        @endunless
                    </label>

                    <input
                        type="file"
                        name="gambar"
                        id="gambar"
                        class="form-control @error('gambar') is-invalid @enderror"
                        accept="image/jpeg,image/png,image/webp"
                        onchange="previewImage(event)"
                        {{ $isEdit ? '' : 'required' }}
                    >

                    @error('gambar')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <small class="text-muted d-block mt-2">
                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                        @if ($isEdit)
                            Kosongkan jika tidak ingin mengganti gambar.
                        @endif
                    </small>

                    <div class="mt-3">
                        <p class="form-label fw-semibold mb-2">Preview Gambar</p>

                        <img
                            id="preview"
                            src="{{ $isEdit && $campaign->gambar ? $campaign->gambar_url : '' }}"
                            alt="Preview Campaign"
                            style="
                                width: 220px;
                                height: 160px;
                                object-fit: cover;
                                border-radius: 8px;
                                border: 1px solid #ddd;
                                {{ $isEdit && $campaign->gambar ? '' : 'display: none;' }}
                            "
                        >

                        <p id="preview-empty" class="text-muted small mb-0"
                           style="{{ $isEdit && $campaign->gambar ? 'display: none;' : '' }}">
                            Belum ada gambar yang dipilih.
                        </p>
                    </div>
                </div>

                <hr class="my-4">

                {{-- KONSEP DAN BRIEF --}}
                <h5 class="fw-semibold mb-3">Konsep dan Brief</h5>

                <div class="row g-3 mb-4">

                    <div class="col-md-6">
                        <label class="form-label">Konsep</label>
                        <textarea
                            name="konsep"
                            rows="5"
                            class="form-control @error('konsep') is-invalid @enderror"
                            placeholder="Tuliskan konsep visual campaign"
                        >{{ old('konsep', $campaign->konsep ?? '') }}</textarea>
                        @error('konsep')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Brief</label>
                        <textarea
                            name="brief"
                            rows="5"
                            class="form-control @error('brief') is-invalid @enderror"
                            placeholder="Tuliskan brief campaign"
                        >{{ old('brief', $campaign->brief ?? '') }}</textarea>
                        @error('brief')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <hr class="my-4">

                {{-- PILIH TALENT --}}
                <h5 class="fw-semibold mb-2">Talent Campaign</h5>
                <p class="text-muted small mb-3">
                    Pilih talent yang terlibat dalam campaign ini.
                </p>

                @error('talent_ids')
                    <div class="text-danger small mb-2">{{ $message }}</div>
                @enderror

                <div class="row g-3 mb-4">

                    @forelse ($talents as $talent)
                        @php
                            $talentId = (string) $talent->id_talent;
                            $isSelected = in_array($talentId, $selectedTalents, true);
                        @endphp

                        <div class="col-md-6">
                            <div class="border rounded p-3 h-100">

                                <div class="form-check">
                                    <input
                                        type="checkbox"
                                        name="talent_ids[]"
                                        id="talent_{{ $loop->index }}"
                                        value="{{ $talent->id_talent }}"
                                        class="form-check-input"
                                        {{ $isSelected ? 'checked' : '' }}
                                    >

                                    <label
                                        class="form-check-label fw-semibold"
                                        for="talent_{{ $loop->index }}"
                                    >
                                        {{ $talent->nama_talent }}
                                    </label>
                                </div>

                                <div class="mt-2">
                                    <label class="form-label small">Peran Talent</label>
                                    <input
                                        type="text"
                                        name="peran[{{ $talent->id_talent }}]"
                                        class="form-control form-control-sm"
                                        value="{{ old('peran.' . $talent->id_talent, $savedRoles[$talent->id_talent] ?? '') }}"
                                        placeholder="Contoh: Model utama"
                                    >
                                </div>

                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="alert alert-light border">
                                Belum ada data talent. Tambahkan talent terlebih dahulu.
                            </div>
                        </div>
                    @endforelse

                </div>

                {{-- TOMBOL --}}
                <div class="d-flex flex-wrap gap-2 pt-2">
                    <button type="submit" class="btn btn-dark px-4">
                        {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Campaign' }}
                    </button>

                    <a
                        href="{{ route('admin.campaigns.index') }}"
                        class="btn btn-outline-secondary px-4"
                    >
                        Kembali
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>

{{-- PREVIEW GAMBAR --}}
<script>
    function previewImage(event) {
        const preview = document.getElementById('preview');
        const emptyText = document.getElementById('preview-empty');
        const file = event.target.files[0];

        if (!file) {
            return;
        }

        preview.src = URL.createObjectURL(file);
        preview.style.display = 'block';

        if (emptyText) {
            emptyText.style.display = 'none';
        }
    }
</script>
@endsection
