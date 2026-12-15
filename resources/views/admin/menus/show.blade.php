@extends('layouts.admin')

@section('title', 'Detail Menu — ' . $menu->nama_menu)

@section('content')
<div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-body p-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <span class="badge badge-kr-red text-uppercase mb-1" style="font-size: 0.7rem;">Detail Menu</span>
            <h2 class="fw-bold mb-0">{{ $menu->nama_menu }}</h2>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.menus.edit', $menu->id) }}" class="btn btn-sm btn-outline-kr-red px-3">Edit</a>
            <a href="{{ route('admin.menus.index') }}" class="btn btn-sm btn-outline-secondary px-3">Kembali</a>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body p-4">
        <div class="row g-4 align-items-center">
            <div class="col-md-4">
                <img src="{{ asset('images/' . ($menu->gambar ?? 'Bibimbap.jpg')) }}"
                     alt="{{ $menu->nama_menu }}"
                     class="img-fluid rounded-3 border w-100"
                     style="max-height: 260px; object-fit: cover;">
            </div>
            <div class="col-md-8">
                <table class="table table-borderless mb-0">
                    <tbody>
                        <tr>
                            <th class="text-secondary ps-0" style="width: 160px;">ID / Kode Menu</th>
                            <td class="fw-bold">{{ $menu->kode_menu }}</td>
                        </tr>
                        <tr>
                            <th class="text-secondary ps-0">Nama Menu</th>
                            <td class="fw-semibold">{{ $menu->nama_menu }}</td>
                        </tr>
                        <tr>
                            <th class="text-secondary ps-0">Kategori</th>
                            <td><span class="badge badge-kr-red">{{ $menu->kategori }}</span></td>
                        </tr>
                        <tr>
                            <th class="text-secondary ps-0">Harga</th>
                            <td class="fw-bold fs-5" style="color: var(--kr-red);">
                                Rp {{ number_format($menu->harga, 0, ',', '.') }}
                            </td>
                        </tr>
                        <tr>
                            <th class="text-secondary ps-0">Level Pedas</th>
                            <td>{{ $menu->level_pedas ?? 'Tanpa Level Pedas' }}</td>
                        </tr>
                        <tr>
                            <th class="text-secondary ps-0">Deskripsi</th>
                            <td class="text-secondary">{{ $menu->deskripsi }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection