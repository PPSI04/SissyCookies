@extends('layouts.app')

@section('title', 'Kuota Produksi — Sissy Cookies')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h3 fw-bold sc-title mb-1">Kuota Produksi</h1>
            <p class="text-muted small mb-0">
                Kelola jadwal produksi harian dan batas maksimal kuota (1 unit = 1 toples kue kering).
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('schedules.index') }}"
               class="sc-pill {{ $status === '' ? 'active' : '' }}">Semua</a>
            <a href="{{ route('schedules.index', ['status' => 'open']) }}"
               class="sc-pill {{ $status === 'open' ? 'active' : '' }}">Buka</a>
            <a href="{{ route('schedules.index', ['status' => 'closed']) }}"
               class="sc-pill {{ $status === 'closed' ? 'active' : '' }}">Tutup</a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form Tambah Jadwal Produksi --}}
    <div class="sc-card p-3 p-md-4 mb-4">
        <h2 class="h6 fw-bold sc-title mb-3">Tambah Jadwal Produksi Baru</h2>
        <form action="{{ route('schedules.store') }}" method="POST" class="row g-3 align-items-end">
            @csrf
            <div class="col-md-3">
                <label for="production_date" class="form-label small fw-semibold">Tanggal Produksi</label>
                <input type="date" id="production_date" name="production_date"
                       value="{{ old('production_date') }}"
                       class="form-control" required>
            </div>
            <div class="col-md-2">
                <label for="max_quota" class="form-label small fw-semibold">Kuota Maks (Toples)</label>
                <input type="number" id="max_quota" name="max_quota" min="1"
                       value="{{ old('max_quota', 50) }}"
                       class="form-control" required>
            </div>
            <div class="col-md-4">
                <label for="notes" class="form-label small fw-semibold">Catatan (Opsional)</label>
                <input type="text" id="notes" name="notes" maxlength="255"
                       value="{{ old('notes') }}"
                       placeholder="Contoh: Batch reguler / libur lebaran"
                       class="form-control">
            </div>
            <div class="col-md-3 d-flex align-items-center justify-content-between gap-2">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="is_open" name="is_open" value="1" checked>
                    <label class="form-check-label small" for="is_open">Buka</label>
                </div>
                <button type="submit" class="btn btn-sc px-3">+ Tambah Jadwal</button>
            </div>
        </form>
    </div>

    {{-- Tabel Daftar Kuota Produksi --}}
    <div class="sc-card p-3 p-md-4">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr class="text-muted small">
                        <th>Tanggal Produksi</th>
                        <th>Status</th>
                        <th class="text-center">Kuota Maks</th>
                        <th class="text-center">Terpakai</th>
                        <th class="text-center">Sisa Kuota</th>
                        <th>Catatan</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($schedules as $schedule)
                        @php
                            $used = $schedule->usedQuota();
                            $remaining = $schedule->remainingQuota();
                        @endphp
                        <tr>
                            <td class="fw-semibold">
                                {{ $schedule->production_date->format('d M Y') }}
                            </td>
                            <td>
                                @if ($schedule->is_open)
                                    <span class="badge sc-badge-available">Buka</span>
                                @else
                                    <span class="badge sc-badge-unavailable">Tutup</span>
                                @endif
                            </td>
                            <td class="text-center">{{ $schedule->max_quota }}</td>
                            <td class="text-center">{{ $used }}</td>
                            <td class="text-center">
                                <span class="fw-bold {{ $remaining === 0 ? 'text-danger' : 'sc-title' }}">
                                    {{ $remaining }}
                                </span>
                            </td>
                            <td class="text-muted small">{{ $schedule->notes ?: '-' }}</td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <button type="button" class="btn btn-outline-secondary btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editModal-{{ $schedule->id_schedule }}">
                                        Edit
                                    </button>

                                    <form action="{{ route('schedules.toggle', $schedule) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-outline-primary btn-sm">
                                            {{ $schedule->is_open ? 'Tutup' : 'Buka' }}
                                        </button>
                                    </form>

                                    <form action="{{ route('schedules.destroy', $schedule) }}" method="POST"
                                          onsubmit="return confirm('Hapus jadwal tanggal {{ $schedule->production_date->format('d M Y') }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                        {{-- Modal Edit Jadwal --}}
                        <div class="modal fade" id="editModal-{{ $schedule->id_schedule }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="{{ route('schedules.update', $schedule) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-header">
                                            <h5 class="modal-title sc-title">
                                                Edit Kuota — {{ $schedule->production_date->format('d M Y') }}
                                            </h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label small fw-semibold">Kuota Maksimal (Toples)</label>
                                                <input type="number" name="max_quota" min="1"
                                                       value="{{ $schedule->max_quota }}"
                                                       class="form-control" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label small fw-semibold">Catatan</label>
                                                <input type="text" name="notes" maxlength="255"
                                                       value="{{ $schedule->notes }}"
                                                       class="form-control">
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"
                                                       id="edit_open_{{ $schedule->id_schedule }}"
                                                       name="is_open" value="1"
                                                       {{ $schedule->is_open ? 'checked' : '' }}>
                                                <label class="form-check-label" for="edit_open_{{ $schedule->id_schedule }}">
                                                    Jadwal dibuka untuk pemesanan
                                                </label>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-sc">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                Belum ada jadwal produksi. Silakan tambahkan jadwal baru di atas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection