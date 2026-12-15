@extends('layouts.admin')

@section('title', 'Data Menu')

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-3" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-body p-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h2 class="fw-bold mb-1">Data Menu</h2>
                <p class="text-secondary small mb-0">Kelola data menu restoran <strong>OPPA EATS</strong>.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.menus.pdf') }}" target="_blank" class="btn btn-sm btn-outline-kr-red px-3">Export PDF</a>
                <a href="{{ route('admin.menus.create') }}" class="btn btn-sm btn-kr-red px-3">+ Tambah Menu</a>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-4">
           
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
                <div class="d-flex align-items-center gap-2 small text-secondary">
                    <span>Show</span>
                    <select id="pageSizeSelect" class="form-select form-select-sm w-auto">
                        <option value="5">5</option>
                        <option value="10" selected>10</option>
                        <option value="25">25</option>
                        <option value="100">All</option>
                    </select>
                    <span>entries</span>
                </div>

                <div class="d-flex align-items-center gap-2 small text-secondary">
                    <label for="menuSearchInput" class="mb-0">Search:</label>
                    <input type="search" id="menuSearchInput" class="form-control form-control-sm" placeholder="Cari menu, kategori, kode...">
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="menuTable">
                    <thead style="background-color: #fff1f3; color: var(--kr-dark);">
                        <tr>
                            <th class="py-3">Kode</th>
                            <th class="py-3">Gambar</th>
                            <th class="py-3">Nama Menu</th>
                            <th class="py-3">Kategori</th>
                            <th class="py-3">Harga</th>
                            <th class="py-3">Level Pedas</th>
                            <th class="py-3" style="min-width: 190px;">Deskripsi</th>
                            <th class="py-3 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="menuTableBody">
                        @forelse ($menus as $menu)
                            <tr class="menu-row"
                                data-search="{{ strtolower($menu->kode_menu . ' ' . $menu->nama_menu . ' ' . $menu->kategori . ' ' . $menu->harga . ' ' . ($menu->level_pedas ?? 'Tanpa Level Pedas') . ' ' . $menu->deskripsi) }}">
                                <td class="fw-bold">{{ $menu->kode_menu }}</td>
                                <td>
                                    <img src="{{ asset('images/' . ($menu->gambar ?? 'Bibimbap.jpg')) }}"
                                         alt="{{ $menu->nama_menu }}"
                                         class="rounded-2 border"
                                         style="width: 60px; height: 44px; object-fit: cover;">
                                </td>
                                <td class="fw-semibold">{{ $menu->nama_menu }}</td>
                                <td><span class="badge badge-kr-red">{{ $menu->kategori }}</span></td>
                                <td class="fw-semibold" style="color: var(--kr-red);">
                                    Rp {{ number_format($menu->harga, 0, ',', '.') }}
                                </td>
                                <td class="small text-secondary">{{ $menu->level_pedas ?? 'Tanpa Level Pedas' }}</td>
                                <td class="small text-secondary">{{ \Illuminate\Support\Str::limit($menu->deskripsi, 60) }}</td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('admin.menus.show', $menu->id) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                                    <a href="{{ route('admin.menus.edit', $menu->id) }}" class="btn btn-sm btn-warning text-dark fw-semibold">Edit</a>
                                    <form action="{{ route('admin.menus.destroy', $menu->id) }}"
                                          method="POST"
                                          class="d-inline delete-menu-form"
                                          data-nama="{{ $menu->nama_menu }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    Belum ada data menu. Klik <strong>+ Tambah Menu</strong> untuk menambah data.
                                </td>
                            </tr>
                        @endforelse

                        @if ($menus->isNotEmpty())
                            <tr id="emptySearchRow" style="display: none;">
                                <td colspan="8" class="text-center py-4 text-muted">
                                    Data menu tidak ditemukan untuk kata kunci tersebut.
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

           
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3 small text-secondary">
                <div id="entriesInfo">Showing 0 to 0 of 0 entries</div>
                <div class="btn-group btn-group-sm" id="paginationControls">
                    <button type="button" class="btn btn-outline-secondary" id="prevPageBtn">Previous</button>
                    <button type="button" class="btn btn-outline-secondary" id="nextPageBtn">Next</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const searchInput = document.getElementById('menuSearchInput');
    const pageSizeSelect = document.getElementById('pageSizeSelect');
    const allRows = Array.from(document.querySelectorAll('#menuTableBody .menu-row'));
    const emptySearchRow = document.getElementById('emptySearchRow');
    const entriesInfo = document.getElementById('entriesInfo');
    const prevPageBtn = document.getElementById('prevPageBtn');
    const nextPageBtn = document.getElementById('nextPageBtn');

    let currentPage = 1;

    document.querySelectorAll('.delete-menu-form').forEach(form => {
        form.addEventListener('submit', function (e) {
            const namaMenu = this.dataset.nama || 'menu ini';
            if (!confirm(`Yakin ingin menghapus menu ${namaMenu}?`)) {
                e.preventDefault();
            }
        });
    });

    function renderTable() {
        const keyword = searchInput.value.trim().toLowerCase();
        const filtered = allRows.filter(row => {
            if (!keyword) return true;
            return (row.dataset.search || '').includes(keyword);
        });

        const totalFiltered = filtered.length;
        const totalAll = allRows.length;
        const rawSize = pageSizeSelect.value;
        const pageSize = rawSize === '100' ? Math.max(totalFiltered, 1) : parseInt(rawSize, 10);
        const totalPages = Math.max(1, Math.ceil(totalFiltered / pageSize));

        if (currentPage > totalPages) {
            currentPage = totalPages;
        }

        const startIdx = (currentPage - 1) * pageSize;
        const endIdx = startIdx + pageSize;

        allRows.forEach(r => (r.style.display = 'none'));
        filtered.slice(startIdx, endIdx).forEach(r => (r.style.display = ''));

        if (emptySearchRow) {
            emptySearchRow.style.display = (totalFiltered === 0 && totalAll > 0) ? '' : 'none';
        }

        if (totalFiltered === 0) {
            entriesInfo.textContent = `Showing 0 to 0 of 0 entries (filtered from ${totalAll} total entries)`;
        } else {
            const showStart = startIdx + 1;
            const showEnd = Math.min(endIdx, totalFiltered);
            entriesInfo.textContent = keyword
                ? `Showing ${showStart} to ${showEnd} of ${totalFiltered} entries (filtered from ${totalAll} total entries)`
                : `Showing ${showStart} to ${showEnd} of ${totalFiltered} entries`;
        }

        prevPageBtn.disabled = currentPage <= 1 || totalFiltered === 0;
        nextPageBtn.disabled = currentPage >= totalPages || totalFiltered === 0;
    }

    searchInput.addEventListener('input', () => {
        currentPage = 1;
        renderTable();
    });

    pageSizeSelect.addEventListener('change', () => {
        currentPage = 1;
        renderTable();
    });

    prevPageBtn.addEventListener('click', () => {
        if (currentPage > 1) {
            currentPage--;
            renderTable();
        }
    });

    nextPageBtn.addEventListener('click', () => {
        currentPage++;
        renderTable();
    });

    renderTable();
</script>
@endpush