@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="mb-0">Manajemen Kuota Produksi - Sissy Cookies</h4>
            <small class="text-muted">Atur kapasitas maksimal produksi kue harian dan pantau sisa kuota.</small>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm">
            &larr; Kembali ke Dashboard
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form Tambah Kuota Produksi --}}
    <div class="card mb-4">
        <div class="card-header fw-bold">Tambah Kuota Produksi Baru</div>
        <div class="card-body">
            <form action="{{ route('admin.production-quotas.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Nama Produk Kue</label>
                        <input type="text" name="nama_produk" class="form-control" placeholder="Contoh: Nastar Wijsman" value="{{ old('nama_produk') }}" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Tanggal Produksi</label>
                        <input type="date" name="tanggal_produksi" class="form-control" value="{{ old('tanggal_produksi', date('Y-m-d')) }}" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Kuota Maksimal (Toples)</label>
                        <input type="number" name="kuota_maksimal" class="form-control" min="1" placeholder="50" value="{{ old('kuota_maksimal') }}" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Kuota Terpakai</label>
                        <input type="number" name="kuota_terpakai" class="form-control" min="0" value="{{ old('kuota_terpakai', 0) }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Catatan (Opsional)</label>
                        <input type="text" name="catatan" class="form-control" placeholder="Batch pagi / PO Lebaran" value="{{ old('catatan') }}">
                    </div>
                </div>
                <div class="mt-3 text-end">
                    <button type="submit" class="btn btn-primary">+ Simpan Kuota Produksi</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Filter Tanggal & Tabel Daftar Kuota --}}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span class="fw-bold">Daftar Kuota Produksi</span>
            <form action="{{ route('admin.production-quotas.index') }}" method="GET" class="d-flex gap-2">
                <input type="date" name="tanggal" class="form-control form-control-sm" value="{{ request('tanggal') }}">
                <button type="submit" class="btn btn-sm btn-secondary">Filter</button>
                @if(request('tanggal'))
                    <a href="{{ route('admin.production-quotas.index') }}" class="btn btn-sm btn-outline-danger">Reset</a>
                @endif
            </form>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Tanggal Produksi</th>
                        <th>Nama Produk</th>
                        <th class="text-center">Kuota Maksimal</th>
                        <th class="text-center">Terpakai</th>
                        <th class="text-center">Sisa Kuota</th>
                        <th class="text-center">Status</th>
                        <th>Catatan</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($quotas as $index => $quota)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $quota->tanggal_produksi->format('d M Y') }}</td>
                            <td class="fw-semibold">{{ $quota->nama_produk }}</td>
                            <td class="text-center">{{ $quota->kuota_maksimal }}</td>
                            <td class="text-center">{{ $quota->kuota_terpakai }}</td>
                            <td class="text-center fw-bold">{{ $quota->sisa_kuota }}</td>
                            <td class="text-center">
                                @if($quota->sisa_kuota == 0)
                                    <span class="badge bg-danger">Penuh</span>
                                @elseif($quota->sisa_kuota <= ($quota->kuota_maksimal * 0.2))
                                    <span class="badge bg-warning text-dark">Hampir Penuh</span>
                                @else
                                    <span class="badge bg-success">Tersedia</span>
                                @endif
                            </td>
                            <td>{{ $quota->catatan ?? '-' }}</td>
                            <td class="text-center">
                                <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal{{ $quota->id }}">
                                    Edit
                                </button>
                                <form action="{{ route('admin.production-quotas.destroy', $quota->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data kuota produksi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>

                        {{-- Modal Edit Kuota --}}
                        <div class="modal fade" id="editModal{{ $quota->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="{{ route('admin.production-quotas.update', $quota->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Kuota Produksi</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label">Nama Produk Kue</label>
                                                <input type="text" name="nama_produk" class="form-control" value="{{ $quota->nama_produk }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Tanggal Produksi</label>
                                                <input type="date" name="tanggal_produksi" class="form-control" value="{{ $quota->tanggal_produksi->format('Y-m-d') }}" required>
                                            </div>
                                            <div class="row">
                                                <div class="col-6 mb-3">
                                                    <label class="form-label">Kuota Maksimal</label>
                                                    <input type="number" name="kuota_maksimal" class="form-control" min="1" value="{{ $quota->kuota_maksimal }}" required>
                                                </div>
                                                <div class="col-6 mb-3">
                                                    <label class="form-label">Kuota Terpakai</label>
                                                    <input type="number" name="kuota_terpakai" class="form-control" min="0" value="{{ $quota->kuota_terpakai }}" required>
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Catatan</label>
                                                <input type="text" name="catatan" class="form-control" value="{{ $quota->catatan }}">
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">Belum ada data kuota produksi yang diatur.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection