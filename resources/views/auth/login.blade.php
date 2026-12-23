@extends('layouts.app')

@section('title', 'Login — Laporin')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-sm-10 col-md-7 col-lg-5">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <h1 class="h4 fw-bold text-primary-brand mb-1">Masuk ke Laporin</h1>
                        <p class="text-muted small mb-0">Laporkan Masalah, Wujudkan Kampus Lebih Baik.</p>
                    </div>

                    <form method="POST" action="{{ route('login.store') }}" novalidate>
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label fw-medium">Email</label>
                            <input
                                type="email"
                                class="form-control @error('email') is-invalid @enderror"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="nama@kampus.ac.id"
                                required
                                autofocus
                            >
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label fw-medium">Password</label>
                            <input
                                type="password"
                                class="form-control @error('password') is-invalid @enderror"
                                id="password"
                                name="password"
                                placeholder="Masukkan password"
                                required
                            >
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2 fw-medium">
                            Login
                        </button>
                    </form>

                    <div class="text-center mt-4 small text-muted">
                        Belum punya akun mahasiswa?
                        <a href="{{ route('register') }}" class="text-decoration-none fw-medium text-primary-brand">Daftar sekarang</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
