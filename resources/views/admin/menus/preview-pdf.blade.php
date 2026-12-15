@extends('layouts.admin')

@section('title', 'Preview Laporan PDF Menu')

@section('content')
<div class="card border-0 shadow-sm rounded-3 mb-3">
    <div class="card-body p-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <span class="badge badge-kr-red text-uppercase mb-1" style="font-size: 0.7rem;">Preview PDF</span>
            <h4 class="fw-bold mb-0">OPPA EATS — Laporan Data Menu Restoran</h4>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.menus.pdf.download') }}" class="btn btn-sm btn-kr-red px-3">Download PDF</a>
            <a href="{{ route('admin.menus.index') }}" class="btn btn-sm btn-outline-secondary px-3">Kembali</a>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body p-2">
        <iframe src="{{ route('admin.menus.pdf.stream') }}"
                style="width: 100%; height: 75vh; border: none; border-radius: 8px;"></iframe>
    </div>
</div>
@endsection