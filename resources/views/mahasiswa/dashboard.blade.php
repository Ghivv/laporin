@extends('layouts.dashboard')

@section('title', 'Dashboard Mahasiswa — Laporin')
@section('page_title', 'Dashboard Mahasiswa')

@section('content')
<div class="mb-4 d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2">
    <div>
        <h2 class="h5 fw-bold mb-1">Halo, {{ auth()->user()->name }}</h2>
        <p class="text-muted small mb-0">Ringkasan laporan fasilitas kampus yang pernah kamu kirimkan.</p>
    </div>
    @if (\Illuminate\Support\Facades\Route::has('mahasiswa.complaints.create'))
        <a href="{{ route('mahasiswa.complaints.create') }}" class="btn btn-primary btn-sm px-3">
            <i class="bi bi-plus-lg me-1"></i> Buat Laporan Baru
        </a>
    @endif
</div>

<div class="row g-3 mb-4">
    @php
        $cards = [
            ['label' => 'Menunggu', 'color' => 'bg-warning', 'text' => 'text-warning'],
            ['label' => 'Diproses', 'color' => 'bg-primary', 'text' => 'text-primary'],
            ['label' => 'Selesai', 'color' => 'bg-success', 'text' => 'text-success'],
            ['label' => 'Ditolak', 'color' => 'bg-danger', 'text' => 'text-danger'],
        ];
    @endphp

    @foreach ($cards as $card)
        <div class="col-6 col-xl-3">
            <div class="card stat-card h-100">
                <div class="card-body d-flex align-items-stretch gap-3">
                    <div class="stat-accent-bar {{ $card['color'] }}"></div>
                    <div>
                        <div class="small text-muted fw-medium">{{ $card['label'] }}</div>
                        <div class="fs-2 fw-bold lh-sm mt-1">{{ $statusCounts[$card['label']] ?? 0 }}</div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="card border-0 shadow-sm rounded-3">
    <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
        <h3 class="h6 fw-bold mb-0">5 Laporan Terbaru</h3>
        @if (\Illuminate\Support\Facades\Route::has('mahasiswa.complaints.index'))
            <a href="{{ route('mahasiswa.complaints.index') }}" class="small text-decoration-none fw-medium">
                Lihat Semua
            </a>
        @endif
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Lokasi</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    @if (\Illuminate\Support\Facades\Route::has('mahasiswa.complaints.show'))
                        <th class="text-end">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse ($latestComplaints as $complaint)
                    <tr>
                        <td class="fw-medium">{{ $complaint->title }}</td>
                        <td>{{ $complaint->category->name }}</td>
                        <td>{{ $complaint->location }}</td>
                        <td>
                            <span class="badge {{ $complaint->statusBadgeClass() }}">
                                {{ $complaint->status }}
                            </span>
                        </td>
                        <td class="text-muted small">{{ $complaint->created_at->format('d/m/Y') }}</td>
                        @if (\Illuminate\Support\Facades\Route::has('mahasiswa.complaints.show'))
                            <td class="text-end">
                                <a href="{{ route('mahasiswa.complaints.show', $complaint) }}" class="btn btn-outline-primary btn-sm">
                                    Detail
                                </a>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ \Illuminate\Support\Facades\Route::has('mahasiswa.complaints.show') ? 6 : 5 }}" class="text-center text-muted py-4">
                            Belum ada laporan yang dibuat.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
