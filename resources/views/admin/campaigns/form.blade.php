
@extends('layouts.app')

@section('title', isset($campaign) ? 'Edit Campaign' : 'Tambah Campaign')
@section('header', isset($campaign) ? 'Edit Campaign' : 'Tambah Campaign')

@section('content')

<div class="container-fluid py-4">

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <h4 class="mb-4">
                {{ isset($campaign) ? 'Edit Campaign' : 'Tambah Campaign' }}
            </h4>

            <form action="{{ isset($campaign) ? route('admin.campaigns.update', $campaign->id_campaign) : route('admin.campaigns.store') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  novalidate>

                @csrf

                @if(isset($campaign))
                    @method('PUT')
                @endif

                {{-- Brand --}}
                <div class="mb-3">
                    <label class="form-label">Brand</label>
                    <input type="text"
                           name="brand"
                           class="form-control"
                           value="{{ old('brand', $campaign->brand ?? '') }}"
                           placeholder="Nama brand atau klien">
                </div>

                {{-- Nama Campaign --}}
                <div class="mb-3">
                    <label class="form-label">Nama Campaign</label>
                    <input type="text"
                           name="nama_campaign"
                           class="form-control"
                           value="{{ old('nama_campaign', $campaign->nama_campaign ?? '') }}"
                           placeholder="Nama campaign iklan">
                </div>

                {{-- Nama Produk --}}
                <div class="mb-3">
                    <label class="form-label">
    Nama Produk <span class="text-danger">*</span>
</label>

                    <input type="text"
                           name="nama_produk"
                           class="form-control @error('nama_produk') is-invalid @enderror"
                           value="{{ old('nama_produk', $campaign->nama_produk ?? '') }}">

                    @error('nama_produk')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Platform --}}
                <div class="mb-3">
                   <label class="form-label">
    Platform <span class="text-danger">*</span>
</label>

                    <select name="platform"
                            class="form-select @error('platform') is-invalid @enderror">

                        <option value="">Pilih Platform</option>

                        @foreach(['Instagram', 'TikTok', 'YouTube', 'Facebook', 'X'] as $platform)
                            <option value="{{ $platform }}"
                                {{ old('platform', $campaign->platform ?? '') == $platform ? 'selected' : '' }}>
                                {{ $platform }}
                            </option>
                        @endforeach

                    </select>

                    @error('platform')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Durasi --}}
                <div class="mb-3">
                    <label class="form-label">
    Durasi Campaign <span class="text-danger">*</span>
</label>

                    <input type="text"
                           name="durasi"
                           class="form-control @error('durasi') is-invalid @enderror"
                           value="{{ old('durasi', $campaign->durasi ?? '') }}"
                           placeholder="Contoh: 30 hari">

                    @error('durasi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Periode Campaign --}}
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal Mulai</label>
                        <input type="date"
                               name="tanggal_mulai"
                               class="form-control"
                               value="{{ old('tanggal_mulai', isset($campaign->tanggal_mulai) ? $campaign->tanggal_mulai->format('Y-m-d') : '') }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal Selesai</label>
                        <input type="date"
                               name="tanggal_selesai"
                               class="form-control @error('tanggal_selesai') is-invalid @enderror"
                               value="{{ old('tanggal_selesai', isset($campaign->tanggal_selesai) ? $campaign->tanggal_selesai->format('Y-m-d') : '') }}">
                        @error('tanggal_selesai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Status --}}
                <div class="mb-3">
                    <label class="form-label">Status Campaign <span class="text-danger">*</span></label>
                    <select name="status" class="form-select" required>
                        @foreach(['Draft', 'Aktif', 'Selesai'] as $status)
                            <option value="{{ $status }}"
                                {{ old('status', $campaign->status ?? 'Draft') == $status ? 'selected' : '' }}>
                                {{ $status }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Konsep --}}
                <div class="mb-3">
                    <label class="form-label">Konsep Campaign</label>
                    <textarea name="konsep"
                              rows="5"
                              class="form-control @error('konsep') is-invalid @enderror"
                              placeholder="Tuliskan konsep, arah visual, dan cerita campaign...">{{ old('konsep', $campaign->konsep ?? '') }}</textarea>

                    @error('konsep')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Brief --}}
                <div class="mb-3">
                    <label class="form-label">Brief Campaign</label>
                    <textarea name="brief"
                              rows="4"
                              class="form-control"
                              placeholder="Ringkas kebutuhan, tujuan, dan deliverable campaign...">{{ old('brief', $campaign->brief ?? '') }}</textarea>
                </div>

                {{-- Target Audiens --}}
                <div class="mb-3">
                    <label class="form-label">Target Audiens</label>
                    <input type="text"
                           name="target_audiens"
                           class="form-control"
                           value="{{ old('target_audiens', $campaign->target_audiens ?? '') }}"
                           placeholder="Contoh: Wanita usia 18-25 tahun">
                </div>

                {{-- Talent master --}}
                <div class="mb-4">
                    <label class="form-label">Talent Campaign</label>
                    @php
                        $selectedTalents = isset($campaign)
                            ? $campaign->talents->pluck('id_talent')->all()
                            : (array) old('talent_ids', []);
                    @endphp

                    @forelse($talents as $talent)
                        @php
                            $selected = in_array($talent->id_talent, $selectedTalents);
                            $selectedRole = isset($campaign)
                                ? optional($campaign->talents->firstWhere('id_talent', $talent->id_talent))->pivot->peran
                                : null;
                        @endphp
                        <div class="border rounded p-3 mb-2">
                            <div class="form-check">
                                <input type="checkbox"
                                       name="talent_ids[]"
                                       value="{{ $talent->id_talent }}"
                                       class="form-check-input"
                                       id="talent-{{ $talent->id_talent }}"
                                       {{ $selected ? 'checked' : '' }}>
                                <label class="form-check-label" for="talent-{{ $talent->id_talent }}">
                                    {{ $talent->nama_talent }} <small class="text-muted">({{ $talent->kategori }})</small>
                                </label>
                            </div>
                            <input type="text"
                                   name="peran[{{ $talent->id_talent }}]"
                                   class="form-control form-control-sm mt-2"
                                   value="{{ old('peran.' . $talent->id_talent, $selectedRole) }}"
                                   placeholder="Peran dalam campaign, contoh: Model utama">
                        </div>
                    @empty
                        <p class="text-muted mb-0">
                            Belum ada data talent.
                            <a href="{{ route('admin.talents.create') }}">Tambah talent</a>
                        </p>
                    @endforelse
                </div>

                {{-- Biaya --}}
                <div class="mb-3">
                    <label class="form-label">
    Biaya Campaign (Rp) <span class="text-danger">*</span>
</label>

                    <input type="number"
                           name="biaya"
                           class="form-control @error('biaya') is-invalid @enderror"
                           value="{{ old('biaya', $campaign->biaya ?? '') }}"
                           min="0"
                           step="0.01">

                    @error('biaya')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Gambar --}}
                
<div class="mb-4">
    <label class="form-label">
    Gambar Produk <span class="text-danger">*</span>
</label>
        @if(!isset($campaign))
            <span class="text-danger">*</span>
        @endif
    </label>

   
{{-- Preview Gambar --}}
<div class="mb-3">
    <img
        id="preview-gambar"
        src="{{ isset($campaign) ? $campaign->gambar_url : '' }}"
        alt="Preview Gambar Produk"
        width="150"
        height="170"
        style="object-fit: cover; {{ isset($campaign) && $campaign->gambar ? '' : 'display:none;' }}"
    >
</div>


    {{-- Input Gambar --}}
    <input type="file"
           name="gambar"
           id="gambar"
           accept=".jpg,.jpeg,.png,.webp"
           class="form-control @error('gambar') is-invalid @enderror">

    @error('gambar')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    <small class="text-muted">
        Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
        @if(isset($campaign))
            Kosongkan jika tidak ingin mengganti gambar.
        @endif
    </small>
</div>


                {{-- Tombol --}}
                <div class="d-flex gap-2">

                    <button type="submit" class="btn btn-dark">
                        {{ isset($campaign) ? 'Simpan Perubahan' : 'Simpan Campaign' }}
                    </button>

                    <a href="{{ route('admin.campaigns.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>

                </div>

            </form>

        </div>
    </div>

</div>


<script>
    document.getElementById('gambar').addEventListener('change', function(event) {

        const file = event.target.files[0];
        const preview = document.getElementById('preview-gambar');

        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        }
    });
</script>


@endsection
