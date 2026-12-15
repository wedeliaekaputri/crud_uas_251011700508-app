@extends('layouts.admin')

@section('title', 'Data Career')

@section('content')
<div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-body p-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h2 class="fw-bold mb-1">Data Career</h2>
            <p class="text-secondary small mb-0">Kelola data lowongan career pada sistem <strong>OPPA EATS</strong>.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('career') }}" target="_blank" rel="noopener" class="btn btn-outline-secondary">
                Lihat Career
            </a>
            <a href="{{ route('admin.careers.create') }}" class="btn btn-kr-red">
                + Tambah Career
            </a>
        </div>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-3" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body p-4">
        <form action="{{ route('admin.careers.index') }}" method="GET" class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div class="d-flex align-items-center gap-2 small text-secondary">
                <span>Show</span>
                <select name="per_page"
                        class="form-select form-select-sm"
                        style="width: auto;"
                        onchange="this.form.submit()">
                    @foreach ([10, 25, 50] as $size)
                        <option value="{{ $size }}" {{ (int) request('per_page', 10) === $size ? 'selected' : '' }}>
                            {{ $size }}
                        </option>
                    @endforeach
                </select>
                <span>entries</span>
            </div>

            <div class="d-flex align-items-center gap-2" style="min-width: 260px;">
                <label for="careerSearch" class="small text-secondary mb-0">Search:</label>
                <input id="careerSearch"
                       type="text"
                       name="search"
                       value="{{ request('search') }}"
                       class="form-control form-control-sm"
                       placeholder="Cari posisi, divisi...">
                @if (request()->filled('search') || request()->filled('per_page'))
                    <a href="{{ route('admin.careers.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 70px;">No</th>
                        <th style="width: 120px;">Divisi</th>
                        <th>Posisi</th>
                        <th>Deskripsi &amp; Poin</th>
                        <th style="width: 100px;">Status</th>
                        <th style="width: 155px;" class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($careers as $career)
                        <tr>
                            <td class="fw-bold">{{ $career->nomor }}</td>
                            <td>
                                <span class="badge badge-kr-red text-uppercase">{{ $career->divisi }}</span>
                            </td>
                            <td class="fw-semibold">{{ $career->posisi }}</td>
                            <td class="small text-secondary" style="max-width: 380px;">
                                <div class="mb-1">{{ \Illuminate\Support\Str::limit($career->deskripsi, 100) }}</div>
                                @php
                                    $poinList = array_filter([$career->poin_1, $career->poin_2, $career->poin_3]);
                                @endphp
                                @if (!empty($poinList))
                                    <div class="text-secondary" style="font-size: 0.78rem;">
                                        {{ implode(' • ', $poinList) }}
                                    </div>
                                @endif
                            </td>
                            <td>
                                @if ($career->is_active)
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-secondary">Nonaktif</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.careers.edit', $career) }}" class="btn btn-sm btn-warning">
                                    Edit
                                </a>
                                <form action="{{ route('admin.careers.destroy', $career) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus posisi {{ $career->posisi }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-secondary py-4">
                                Belum ada data lowongan career.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($careers->hasPages())
            <div class="mt-3">
                {{ $careers->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
