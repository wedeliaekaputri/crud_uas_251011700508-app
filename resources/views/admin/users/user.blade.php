@extends('layouts.admin')

@section('title', 'Data Users')

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-3" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-3" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-body p-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h2 class="fw-bold mb-1">Data Users</h2>
                <p class="text-secondary small mb-0">Kelola akun pengguna pada sistem <strong>OPPA EATS</strong>.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.users.pdf') }}" target="_blank" class="btn btn-sm btn-outline-kr-red px-3">Export PDF</a>
                <a href="{{ route('admin.users.create') }}" class="btn btn-sm btn-kr-red px-3">+ Tambah User</a>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-4">
            <!-- Kontrol Show Entries & Search -->
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
                <div class="d-flex align-items-center gap-2 small text-secondary">
                    <span>Show</span>
                    <select id="userPageSizeSelect" class="form-select form-select-sm w-auto">
                        <option value="5">5</option>
                        <option value="10" selected>10</option>
                        <option value="25">25</option>
                        <option value="100">All</option>
                    </select>
                    <span>entries</span>
                </div>

                <div class="d-flex align-items-center gap-2 small text-secondary">
                    <label for="userSearchInput" class="mb-0">Search:</label>
                    <input type="search" id="userSearchInput" class="form-control form-control-sm" placeholder="Cari name, email, phone, address, role...">
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="userTable">
                    <thead style="background-color: #fff1f3; color: var(--kr-dark);">
                        <tr>
                            <th class="py-3" style="width: 65px;">No</th>
                            <th class="py-3">Name</th>
                            <th class="py-3">Email</th>
                            <th class="py-3">Phone</th>
                            <th class="py-3">Address</th>
                            <th class="py-3">Role</th>
                            <th class="py-3 text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody id="userTableBody">
                        @forelse ($users as $i => $user)
                            @php
                                $phoneVal = $user->phone ?? '-';
                                $addressVal = $user->address ?? '-';
                                $roleVal = $user->role ?? 'admin';
                            @endphp
                            <tr class="user-row"
                                data-search="{{ strtolower(($i + 1) . ' ' . ($user->name ?? '') . ' ' . ($user->username ?? '') . ' ' . ($user->email ?? '') . ' ' . $phoneVal . ' ' . $addressVal . ' ' . $roleVal) }}">
                                <td class="fw-bold">{{ $i + 1 }}</td>
                                <td class="fw-semibold">{{ $user->name ?? '-' }}</td>
                                <td class="text-secondary">{{ $user->email ?? '-' }}</td>
                                <td class="text-secondary">{{ $phoneVal }}</td>
                                <td class="text-secondary">{{ $addressVal }}</td>
                                <td>
                                    <span class="badge badge-kr-red">{{ $roleVal }}</span>
                                </td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-sm btn-warning text-dark fw-semibold">Edit</a>
                                    <form action="{{ route('admin.users.destroy', $user->id) }}"
                                          method="POST"
                                          class="d-inline delete-user-form"
                                          data-nama="{{ $user->name ?? $user->username }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    Belum ada data user. Klik <strong>+ Tambah User</strong> untuk menambah data.
                                </td>
                            </tr>
                        @endforelse

                        @if ($users->isNotEmpty())
                            <tr id="emptyUserSearchRow" style="display: none;">
                                <td colspan="7" class="text-center py-4 text-muted">
                                    Data user tidak ditemukan untuk kata kunci tersebut.
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            <!-- Info Entries & Pagination -->
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3 small text-secondary">
                <div id="userEntriesInfo">Showing 0 to 0 of 0 entries</div>
                <div class="btn-group btn-group-sm" id="userPaginationControls">
                    <button type="button" class="btn btn-outline-secondary" id="userPrevPageBtn">Previous</button>
                    <button type="button" class="btn btn-outline-secondary" id="userNextPageBtn">Next</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const userSearchInput = document.getElementById('userSearchInput');
    const userPageSizeSelect = document.getElementById('userPageSizeSelect');
    const allUserRows = Array.from(document.querySelectorAll('#userTableBody .user-row'));
    const emptyUserSearchRow = document.getElementById('emptyUserSearchRow');
    const userEntriesInfo = document.getElementById('userEntriesInfo');
    const userPrevPageBtn = document.getElementById('userPrevPageBtn');
    const userNextPageBtn = document.getElementById('userNextPageBtn');

    let userCurrentPage = 1;

    document.querySelectorAll('.delete-user-form').forEach(form => {
        form.addEventListener('submit', function (e) {
            const namaUser = this.dataset.nama || 'user ini';
            if (!confirm(`Yakin ingin menghapus user ${namaUser}?`)) {
                e.preventDefault();
            }
        });
    });

    function renderUserTable() {
        const keyword = userSearchInput.value.trim().toLowerCase();
        const filtered = allUserRows.filter(row => {
            if (!keyword) return true;
            return (row.dataset.search || '').includes(keyword);
        });

        const totalFiltered = filtered.length;
        const totalAll = allUserRows.length;
        const rawSize = userPageSizeSelect.value;
        const pageSize = rawSize === '100' ? Math.max(totalFiltered, 1) : parseInt(rawSize, 10);
        const totalPages = Math.max(1, Math.ceil(totalFiltered / pageSize));

        if (userCurrentPage > totalPages) {
            userCurrentPage = totalPages;
        }

        const startIdx = (userCurrentPage - 1) * pageSize;
        const endIdx = startIdx + pageSize;

        allUserRows.forEach(r => (r.style.display = 'none'));
        filtered.slice(startIdx, endIdx).forEach(r => (r.style.display = ''));

        if (emptyUserSearchRow) {
            emptyUserSearchRow.style.display = (totalFiltered === 0 && totalAll > 0) ? '' : 'none';
        }

        if (totalFiltered === 0) {
            userEntriesInfo.textContent = `Showing 0 to 0 of 0 entries (filtered from ${totalAll} total entries)`;
        } else {
            const showStart = startIdx + 1;
            const showEnd = Math.min(endIdx, totalFiltered);
            userEntriesInfo.textContent = keyword
                ? `Showing ${showStart} to ${showEnd} of ${totalFiltered} entries (filtered from ${totalAll} total entries)`
                : `Showing ${showStart} to ${showEnd} of ${totalFiltered} entries`;
        }

        userPrevPageBtn.disabled = userCurrentPage <= 1 || totalFiltered === 0;
        userNextPageBtn.disabled = userCurrentPage >= totalPages || totalFiltered === 0;
    }

    userSearchInput.addEventListener('input', () => {
        userCurrentPage = 1;
        renderUserTable();
    });

    userPageSizeSelect.addEventListener('change', () => {
        userCurrentPage = 1;
        renderUserTable();
    });

    userPrevPageBtn.addEventListener('click', () => {
        if (userCurrentPage > 1) {
            userCurrentPage--;
            renderUserTable();
        }
    });

    userNextPageBtn.addEventListener('click', () => {
        userCurrentPage++;
        renderUserTable();
    });

    renderUserTable();
</script>
@endpush
