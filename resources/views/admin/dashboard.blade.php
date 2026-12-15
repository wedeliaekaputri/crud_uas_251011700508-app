@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
    
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-3" role="alert" style="background-color: #d4edda; color: #155724;">
            <strong>{{ session('success') }}</strong> sebagai {{ ucfirst(auth()->user()->username ?? 'Administrator') }}!
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

  
    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-body p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <span class="badge badge-kr-red text-uppercase mb-2" style="font-size: 0.7rem; letter-spacing: 0.6px;">
                    Sistem Administrasi
                </span>
                <h2 class="fw-bold mb-1">Admin Dashboard</h2>
                <p class="text-secondary small mb-0">
                    Selamat datang kembali, <strong>{{ ucfirst(auth()->user()->username ?? 'Administrator') }}</strong>. Kelola data menu restoran, kategori hidangan, data career, dan data pengguna <strong>OPPA EATS</strong> dari satu tempat.
                </p>
            </div>
            <div class="text-md-end small">
                <div class="text-muted">Status Database</div>
                <div class="fw-bold text-success">Terhubung &amp; Aktif</div>
            </div>
        </div>
    </div>

   
    <div class="row g-3 g-md-4 mb-4">
        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 h-100" style="border-top: 4px solid var(--kr-red) !important;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="small fw-bold text-uppercase text-secondary" style="letter-spacing: 0.4px;">Total Data Menu</span>
                        <span class="badge badge-kr-red rounded-pill">Menu Restoran</span>
                    </div>
                    <div class="display-6 fw-bold text-dark mb-1">{{ $totalMenus ?? 0 }}</div>
                    <p class="small text-secondary mb-3">Total item makanan &amp; minuman Korea di database</p>
                    <a href="{{ route('admin.menus.index') }}" class="small fw-semibold text-decoration-none" style="color: var(--kr-red);">
                        Kelola Data Menu &rarr;
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 h-100" style="border-top: 4px solid #198754 !important;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="small fw-bold text-uppercase text-secondary" style="letter-spacing: 0.4px;">Total Data User</span>
                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill">Akun Terdaftar</span>
                    </div>
                    <div class="display-6 fw-bold text-dark mb-1">{{ $totalUsers ?? 0 }}</div>
                    <p class="small text-secondary mb-3">Total akun pengguna &amp; administrator aktif</p>
                    <a href="{{ route('admin.users.index') }}" class="small fw-semibold text-success text-decoration-none">
                        Kelola Data User &rarr;
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 h-100" style="border-top: 4px solid #d97706 !important;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="small fw-bold text-uppercase text-secondary" style="letter-spacing: 0.4px;">Kategori Menu</span>
                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill">Varian Menu</span>
                    </div>
                    <div class="display-6 fw-bold text-dark mb-1">{{ $totalCategories ?? 0 }}</div>
                    <p class="small text-secondary mb-3">Jumlah kategori menu yang tersedia di katalog</p>
                    <a href="{{ route('admin.menus.index') }}" class="small fw-semibold text-decoration-none" style="color: #b45309;">
                        Lihat Daftar Menu &rarr;
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 h-100" style="border-top: 4px solid #0d6efd !important;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="small fw-bold text-uppercase text-secondary" style="letter-spacing: 0.4px;">Total Data Career</span>
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill">
                            {{ $activeCareers ?? \App\Models\Career::where('is_active', true)->count() }} Aktif
                        </span>
                    </div>
                    <div class="display-6 fw-bold text-dark mb-1">{{ $totalCareers ?? \App\Models\Career::count() }}</div>
                    <p class="small text-secondary mb-3">Total posisi lowongan kerja di halaman career</p>
                    <a href="{{ route('admin.careers.index') }}" class="small fw-semibold text-primary text-decoration-none">
                        Kelola Data Career &rarr;
                    </a>
                </div>
            </div>
        </div>
    </div>


    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-1">Aksi Cepat</h6>
            <p class="small text-secondary mb-3">Pintasan untuk menambah data menu atau career baru, maupun mengekspor laporan PDF.</p>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.menus.create') }}" class="btn btn-sm btn-kr-red px-3">+ Tambah Menu</a>
                <a href="{{ route('admin.menus.index') }}" class="btn btn-sm btn-outline-kr-red px-3">Lihat Data Menu</a>
                <a href="{{ route('admin.careers.create') }}" class="btn btn-sm btn-outline-kr-red px-3">+ Tambah Career</a>
                <a href="{{ route('admin.careers.index') }}" class="btn btn-sm btn-outline-secondary px-3">Lihat Data Career</a>
                <a href="{{ route('admin.menus.pdf') }}" class="btn btn-sm btn-outline-secondary px-3">Export PDF Menu</a>
            </div>
        </div>
    </div>
@endsection
