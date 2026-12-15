@extends('layouts.app')

@section('title', $menu->nama_menu . ' — Detail Menu')

@section('content')
<div class="container py-5">
    <a href="{{ route('menu') }}" class="btn btn-outline-kr-red btn-sm mb-4">&larr; Kembali ke Daftar Menu</a>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
        <div class="row g-0">
            <div class="col-md-6">
                <img src="{{ asset('images/' . ($menu->gambar ?? 'Bibimbap.jpg')) }}" class="img-fluid w-100 h-100" style="min-height: 340px; max-height: 460px; object-fit: cover;" alt="{{ $menu->nama_menu }}">
            </div>
            <div class="col-md-6 p-4 p-lg-5 d-flex flex-column justify-content-center">
                <div class="d-flex flex-wrap gap-2 mb-2">
                    <span class="badge badge-kr-red px-3 py-2">{{ $menu->kategori }}</span>
                    <span class="badge bg-light text-dark border px-3 py-2">ID: {{ $menu->kode_menu }}</span>
                </div>

                <h1 class="fw-bold mb-2">{{ $menu->nama_menu }}</h1>
                <div class="fs-3 fw-bold mb-3" style="color: var(--kr-red);">
                    Rp {{ number_format($menu->harga, 0, ',', '.') }}
                </div>

                <div class="mb-3">
                    <span class="fw-semibold small text-muted d-block">Level Pedas</span>
                    <span class="fw-semibold">{{ $menu->level_pedas ?? 'Tidak berlaku (Minuman / Non-Pedas)' }}</span>
                </div>

                <div class="mb-4">
                    <span class="fw-semibold small text-muted d-block mb-1">Deskripsi</span>
                    <p class="text-secondary mb-0">{{ $menu->deskripsi }}</p>
                </div>

                <div class="d-flex gap-2">
                    <a href="{{ route('menu') }}" class="btn btn-kr-red px-4">Jelajahi Menu Lain</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection