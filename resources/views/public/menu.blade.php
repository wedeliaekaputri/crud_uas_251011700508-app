@extends('layouts.app')

@section('title', 'Menu — OPPA EATS')

@push('styles')
<style>
    .menu-order-box {
        background-color: #fff8f9;
        border: 1px dashed rgba(200, 16, 46, 0.35);
        border-radius: 12px;
        padding: 0.75rem;
    }

    .qty-btn {
        width: 30px;
        height: 30px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        line-height: 1;
    }

    .qty-value {
        min-width: 28px;
        text-align: center;
        font-weight: 700;
        font-size: 0.9rem;
    }

    .order-drawer-bar {
        background-color: #ffffff;
        border-top: 3px solid var(--kr-red);
        box-shadow: 0 -6px 24px rgba(30, 27, 24, 0.12);
    }
</style>
@endpush

@section('content')
<div class="container py-5">
    
    <div class="row align-items-end justify-content-between g-3 mb-4">
        <div class="col-lg-7">
            <h1 class="fw-bold section-title-accent mb-2">Menu Restoran Korea</h1>
            <p class="text-secondary mb-0">
                Pilih jumlah porsi dengan tombol <strong>+</strong> / <strong>-</strong>, tambahkan catatan request khusus (misalnya ekstra saus, tanpa daun bawang, atau pisah kuah), lalu klik <strong>Pesan Sekarang</strong>.
            </p>
        </div>

        <div class="col-lg-4">
            <form action="{{ route('menu') }}" method="GET">
                <label for="kategori" class="form-label small fw-semibold text-muted mb-1">Filter Kategori</label>
                <select name="kategori" id="kategori" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat }}" {{ ($selectedCategory ?? '') === $cat ? 'selected' : '' }}>
                            {{ $cat }}
                        </option>
                    @endforeach
                </select>
            </form>
        </div>
    </div>

    <!-- Daftar Menu -->
    <div class="row g-4">
        @forelse ($menus as $item)
            <div class="col-sm-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                    <img src="{{ asset('images/' . ($item->gambar ?? 'Bibimbap.jpg')) }}"
                         class="card-img-top"
                         style="height: 210px; object-fit: cover;"
                         alt="{{ $item->nama_menu }}">

                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge badge-kr-red">{{ $item->kategori }}</span>
                            <span class="small text-muted">{{ $item->level_pedas ?? 'Tanpa Level Pedas' }}</span>
                        </div>

                        <div class="small text-muted mb-1">Kode: <strong>{{ $item->kode_menu }}</strong></div>
                        <h5 class="card-title fw-bold mb-1">{{ $item->nama_menu }}</h5>
                        <p class="fw-bold mb-2" style="color: var(--kr-red);">
                            Rp {{ number_format($item->harga, 0, ',', '.') }}
                        </p>
                        <p class="card-text text-secondary small mb-3">
                            {{ \Illuminate\Support\Str::limit($item->deskripsi, 95) }}
                        </p>

                        <!-- Kontrol Pesanan: Tombol - / +, Input Request, dan Pesan Sekarang -->
                        <div class="menu-order-box mt-auto">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="small fw-semibold text-dark">Jumlah Porsi</span>
                                <div class="d-inline-flex align-items-center gap-1">
                                    <button type="button"
                                            class="btn btn-sm btn-outline-kr-red qty-btn btn-minus"
                                            data-id="{{ $item->id }}"
                                            aria-label="Kurangi porsi {{ $item->nama_menu }}">-</button>
                                    <span class="qty-value" id="qty-{{ $item->id }}">1</span>
                                    <button type="button"
                                            class="btn btn-sm btn-outline-kr-red qty-btn btn-plus"
                                            data-id="{{ $item->id }}"
                                            aria-label="Tambah porsi {{ $item->nama_menu }}">+</button>
                                </div>
                            </div>

                            <div class="mb-2">
                                <input type="text"
                                       class="form-control form-control-sm request-input"
                                       id="req-{{ $item->id }}"
                                       placeholder="Request (cth: level pedas dikurangin, pisah saus)...">
                            </div>

                            <div class="d-grid gap-2">
                                <button type="button"
                                        class="btn btn-sm btn-kr-red btn-pesan-sekarang"
                                        data-id="{{ $item->id }}"
                                        data-kode="{{ $item->kode_menu }}"
                                        data-nama="{{ $item->nama_menu }}"
                                        data-harga="{{ $item->harga }}">
                                    Pesan Sekarang
                                </button>
                                <a href="{{ route('menu.detail', $item->id) }}" class="btn btn-sm btn-light border text-secondary">
                                    Detail Menu
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-light border text-center">
                    Belum ada data menu untuk kategori ini.
                </div>
            </div>
        @endforelse
    </div>
</div>


<div class="modal fade" id="orderSummaryModal" tabindex="-1" aria-labelledby="orderSummaryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold" id="orderSummaryModalLabel">Detail Pesanan OPPA EATS</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body" id="orderSummaryBody">
                <p class="text-muted small mb-0">Belum ada item dipilih.</p>
            </div>
            <div class="modal-footer border-top">
                <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Tambah Menu Lain</button>
                <button type="button" class="btn btn-kr-red btn-sm" id="btnConfirmOrder">Konfirmasi Pesanan</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const cart = {};

        function formatRupiah(num) {
            return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
        }

        document.querySelectorAll('.btn-minus').forEach((btn) => {
            btn.addEventListener('click', () => {
                const id = btn.dataset.id;
                const qtyEl = document.getElementById('qty-' + id);
                let current = parseInt(qtyEl.textContent, 10) || 1;
                if (current > 1) {
                    current -= 1;
                    qtyEl.textContent = current;
                }
            });
        });

        document.querySelectorAll('.btn-plus').forEach((btn) => {
            btn.addEventListener('click', () => {
                const id = btn.dataset.id;
                const qtyEl = document.getElementById('qty-' + id);
                let current = parseInt(qtyEl.textContent, 10) || 1;
                current += 1;
                qtyEl.textContent = current;
            });
        });

        function renderCartModal() {
            const bodyEl = document.getElementById('orderSummaryBody');
            const items = Object.values(cart);

            if (items.length === 0) {
                bodyEl.innerHTML = '<p class="text-muted small mb-0">Belum ada item yang ditambahkan.</p>';
                return;
            }

            let grandTotal = 0;
            let html = '<div class="list-group list-group-flush">';

            items.forEach((item) => {
                const subtotal = item.qty * item.harga;
                grandTotal += subtotal;
                html += `
                    <div class="list-group-item px-0 py-2">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="fw-bold">${item.nama} <span class="badge badge-kr-red ms-1">${item.kode}</span></div>
                                <div class="small text-muted">${item.qty} x ${formatRupiah(item.harga)}</div>
                                ${item.request ? `<div class="small mt-1" style="color: var(--kr-red);">Request: "${item.request}"</div>` : ''}
                            </div>
                            <div class="fw-bold text-end">${formatRupiah(subtotal)}</div>
                        </div>
                    </div>
                `;
            });

            html += `
                </div>
                <div class="d-flex justify-content-between align-items-center pt-3 mt-2 border-top">
                    <span class="fw-bold">Total Estimasi</span>
                    <span class="fs-5 fw-bold" style="color: var(--kr-red);">${formatRupiah(grandTotal)}</span>
                </div>
            `;

            bodyEl.innerHTML = html;
        }

        document.querySelectorAll('.btn-pesan-sekarang').forEach((btn) => {
            btn.addEventListener('click', () => {
                const id = btn.dataset.id;
                const kode = btn.dataset.kode;
                const nama = btn.dataset.nama;
                const harga = parseInt(btn.dataset.harga, 10) || 0;
                const qty = parseInt(document.getElementById('qty-' + id).textContent, 10) || 1;
                const requestText = document.getElementById('req-' + id).value.trim();

                cart[id] = {
                    id,
                    kode,
                    nama,
                    harga,
                    qty,
                    request: requestText
                };

                renderCartModal();
                const modalEl = document.getElementById('orderSummaryModal');
                const modalInstance = bootstrap.Modal.getOrCreateInstance(modalEl);
                modalInstance.show();
            });
        });

        document.getElementById('btnConfirmOrder').addEventListener('click', () => {
            const bodyEl = document.getElementById('orderSummaryBody');
            if (Object.keys(cart).length === 0) return;

            bodyEl.innerHTML = `
                <div class="alert alert-success mb-0">
                    <strong>Pesanan dicatat!</strong> Terima kasih sudah memesan di <strong>OPPA EATS</strong>. Silakan tunjukkan ringkasan ini ke kasir atau lanjutkan ke layanan pesan antar favoritmu.
                </div>
            `;

            Object.keys(cart).forEach((k) => delete cart[k]);
        });
    })();
</script>
@endpush