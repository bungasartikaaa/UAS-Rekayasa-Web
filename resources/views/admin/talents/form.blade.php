@extends('layouts.app')

@section('title', isset($talent) ? 'Edit Talent' : 'Tambah Talent')
@section('header', isset($talent) ? 'Edit Talent' : 'Tambah Talent')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ isset($talent) ? route('admin.talents.update', $talent->id_talent) : route('admin.talents.store') }}"
              method="POST"
              enctype="multipart/form-data">
            @csrf
            @if(isset($talent))
                @method('PUT')
            @endif

            <div class="mb-3">
                <label class="form-label">Nama Talent <span class="text-danger">*</span></label>
                <input type="text" name="nama_talent" class="form-control"
                       value="{{ old('nama_talent', $talent->nama_talent ?? '') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori <span class="text-danger">*</span></label>
                <input type="text" name="kategori" class="form-control"
                       value="{{ old('kategori', $talent->kategori ?? '') }}"
                       placeholder="Contoh: Model, Fotografer, Influencer" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Kontak</label>
                <input type="text" name="kontak" class="form-control"
                       value="{{ old('kontak', $talent->kontak ?? '') }}"
                       placeholder="Nomor telepon atau email">
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" rows="4" class="form-control">{{ old('deskripsi', $talent->deskripsi ?? '') }}</textarea>
            </div>

            <div class="mb-4">
                <label class="form-label">Foto Talent @if(!isset($talent))<span class="text-danger">*</span>@endif</label>
                @if(isset($talent) && $talent->foto)
                    <div class="mb-2">
                        <img src="{{ $talent->foto_url }}" alt="{{ $talent->nama_talent }}"
                             width="120" height="140" style="object-fit:cover">
                    </div>
                @endif
                <input type="file" name="foto" accept=".jpg,.jpeg,.png,.webp" class="form-control"
                       @if(!isset($talent)) required @endif>
                @error('foto')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-dark">Simpan Talent</button>
                <a href="{{ route('admin.talents.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection
