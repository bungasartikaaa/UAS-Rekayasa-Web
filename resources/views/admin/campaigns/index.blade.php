
@extends('layouts.app')

@section('title', 'Data Campaign')
@section('header', 'Data Campaign')

@section('content')

<div class="container-fluid py-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <p class="text-muted small mb-1">MODE / ADMINISTRATION</p>
            <h2 class="fw-semibold mb-1">Data Campaign</h2>
            <p class="text-muted mb-0">
                Kelola seluruh campaign iklan produk.
            </p>
        </div>

        <div class="d-flex gap-2">

    <a href="{{ route('admin.campaigns.exportPdf') }}"
       class="btn btn-danger" target="_blank">
        Export PDF
    </a>

    <a href="{{ route('admin.campaigns.create') }}"
       class="btn btn-dark">
        Tambah Campaign
    </a>

</div>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- SEARCH --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('admin.campaigns.index') }}"
                  method="GET">

                <div class="row g-2">
                    <div class="col-md-9">
                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Cari nama produk atau platform..."
                               value="{{ request('search') }}">
                    </div>

                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit"
                                class="btn btn-dark w-100">
                            Cari
                        </button>

                    </div>
                </div>

            </form>
        </div>
    </div>

    {{-- TABEL --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-semibold mb-0">Daftar Campaign</h5>

                <small class="text-muted">
                    Total: {{ $campaigns->total() }} data
                </small>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered campaign-table align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>ID Campaign</th>
                            <th>Gambar</th>
                            <th>Nama Produk</th>
                            <th>Platform</th>
                            <th>Durasi</th>
                            <th>Status</th>
                            <th>Periode</th>
                            <th>Biaya</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($campaigns as $campaign)

                            <tr>
                                <td>
                                    {{ $campaign->id_campaign }}
                                </td>

                                <td>
                                    <img                                     src="{{ $campaign->gambar_url }}"
                                        alt="{{ $campaign->nama_produk }}"
                                        width="65"
                                        height="75"
                                    loading="eager"
                                    decoding="sync"
                                        style="object-fit: cover;"
                                        onerror="this.onerror=null;this.src='{{ asset('assets/images/bguas.jpeg') }}';">
                                </td>

                                <td class="fw-semibold">
                                    {{ $campaign->nama_produk }}
                                </td>

                                <td>{{ $campaign->platform }}</td>

                                <td>{{ $campaign->durasi }}</td>

                                <td>
                                    @php
                                        $statusClass = match($campaign->status) {
                                            'Aktif' => 'success',
                                            'Selesai' => 'secondary',
                                            default => 'warning',
                                        };
                                    @endphp
                                    <span class="badge bg-{{ $statusClass }}">
                                        {{ $campaign->status ?: 'Draft' }}
                                    </span>
                                </td>

                                <td>
                                    @if($campaign->tanggal_mulai && $campaign->tanggal_selesai)
                                        {{ $campaign->tanggal_mulai->format('d/m/Y') }} -
                                        {{ $campaign->tanggal_selesai->format('d/m/Y') }}
                                    @else
                                        -
                                    @endif
                                </td>

                                <td>
                                    Rp {{ number_format($campaign->biaya, 0, ',', '.') }}
                                </td>

                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1 flex-wrap">

                                        <a href="{{ route('admin.campaigns.singlePdf', $campaign->id_campaign) }}"
   class="btn btn-sm btn-secondary"
   target="_blank">
    PDF
</a>

                                        <a href="{{ route('admin.campaigns.edit', $campaign->id_campaign) }}"
                                           class="btn btn-sm btn-warning">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.campaigns.destroy', $campaign->id_campaign) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus campaign ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-danger">
                                                Hapus
                                            </button>

                                        </form>

                                    </div>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="9" class="text-center py-5">
                                    <p class="fw-semibold mb-1">
                                        Data campaign belum ditemukan.
                                    </p>

                                    <small class="text-muted">
                                        Coba gunakan kata pencarian lain.
                                    </small>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>

            {{-- PAGINATION --}}
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">

                <small class="text-muted">
                    Menampilkan {{ $campaigns->count() }}
                    dari {{ $campaigns->total() }} data
                </small>

                {{ $campaigns->links() }}

            </div>

        </div>
    </div>

</div>

@endsection
