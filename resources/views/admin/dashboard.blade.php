@extends('layouts.dashboard')

@section('title', 'Dashboard Admin — Laporin')
@section('page_title', 'Dashboard Admin')

@section('content')
<div class="mb-4 d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2">
    <div>
        <h2 class="h5 fw-bold mb-1">Ringkasan Pengaduan Kampus</h2>
        <p class="text-muted small mb-0">Total seluruh laporan masuk: <strong>{{ $totalComplaints }}</strong> laporan.</p>
    </div>
    @if (\Illuminate\Support\Facades\Route::has('admin.complaints.index'))
        <a href="{{ route('admin.complaints.index') }}" class="btn btn-primary btn-sm px-3">
            <i class="bi bi-clipboard-check me-1"></i> Kelola Laporan
        </a>
    @endif
</div>

<div class="row g-3">
    @php
        $cards = [
            ['label' => 'Menunggu', 'color' => 'bg-warning', 'desc' => 'Menunggu pemeriksaan admin'],
            ['label' => 'Diproses', 'color' => 'bg-primary', 'desc' => 'Sedang ditangani'],
            ['label' => 'Selesai', 'color' => 'bg-success', 'desc' => 'Laporan telah diselesaikan'],
            ['label' => 'Ditolak', 'color' => 'bg-danger', 'desc' => 'Laporan ditolak dengan catatan'],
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
                        <div class="small text-muted mt-1">{{ $card['desc'] }}</div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
