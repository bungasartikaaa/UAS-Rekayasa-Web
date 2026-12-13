@extends('layouts.app')

@section('title', 'Data Talent')
@section('header', 'Data Talent')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1">Daftar Talent</h4>
        <small class="text-muted">Kelola talent untuk digunakan pada campaign.</small>
    </div>
    <a href="{{ route('admin.talents.create') }}" class="btn btn-dark">Tambah Talent</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID Talent</th>
                        <th>Foto</th>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th>Kontak</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($talents as $talent)
                        <tr>
                            <td>{{ $talent->id_talent }}</td>
                            <td>
                                @if($talent->foto)
                                    <img src="{{ $talent->foto_url }}" alt="{{ $talent->nama_talent }}"
                                         width="65" height="75" style="object-fit:cover">
                                @endif
                            </td>
                            <td>{{ $talent->nama_talent }}</td>
                            <td>{{ $talent->kategori }}</td>
                            <td>{{ $talent->kontak ?: '-' }}</td>
                            <td class="text-center">
                                <a href="{{ route('admin.talents.edit', $talent->id_talent) }}"
                                   class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('admin.talents.destroy', $talent->id_talent) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus talent ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">Belum ada talent.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $talents->links() }}
    </div>
</div>
@endsection
