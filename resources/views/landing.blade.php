@extends('layouts.app')

@section('title', 'Laporin — Sistem Pengaduan Fasilitas Kampus')

@section('content')
<section class="py-5 py-lg-5">
    <div class="container py-4">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="badge bg-accent-brand rounded-pill px-3 py-2 mb-3 fw-semibold">
                    Sistem Pengaduan Fasilitas Kampus
                </span>
                <h1 class="display-4 fw-bold mb-3">
                    <span class="text-primary-brand">Laporin</span>
                </h1>
                <p class="lead fw-medium mb-3">
                    Laporkan Masalah, Wujudkan Kampus Lebih Baik.
                </p>
                <p class="text-muted mb-4">
                    Platform sederhana bagi mahasiswa untuk melaporkan kerusakan fasilitas kampus,
                    memantau perkembangan penanganan secara transparan, dan membantu admin menindaklanjuti
                    setiap laporan dengan lebih terstruktur.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    @auth
                        <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('mahasiswa.dashboard') }}" class="btn btn-primary btn-lg px-4">
                            Buka Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary btn-lg px-4">
                            Login
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-outline-primary btn-lg px-4">
                            Daftar Mahasiswa
                        </a>
                    @endauth
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        <h2 class="h6 fw-bold text-uppercase text-muted mb-3">Alur Pelaporan</h2>
                        <div class="d-flex align-items-start gap-3 mb-3">
                            <span class="badge bg-primary rounded-pill px-2 py-1">1</span>
                            <div>
                                <div class="fw-semibold">Buat Laporan</div>
                                <div class="small text-muted">Isi judul, kategori, lokasi, deskripsi, dan foto opsional.</div>
                            </div>
                        </div>
                        <div class="d-flex align-items-start gap-3 mb-3">
                            <span class="badge bg-warning text-dark rounded-pill px-2 py-1">2</span>
                            <div>
                                <div class="fw-semibold">Diperiksa Admin</div>
                                <div class="small text-muted">Status berubah menjadi Diproses atau Ditolak dengan catatan.</div>
                            </div>
                        </div>
                        <div class="d-flex align-items-start gap-3">
                            <span class="badge bg-success rounded-pill px-2 py-1">3</span>
                            <div>
                                <div class="fw-semibold">Pantau Hingga Selesai</div>
                                <div class="small text-muted">Cek status terbaru dan catatan penanganan kapan saja.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
