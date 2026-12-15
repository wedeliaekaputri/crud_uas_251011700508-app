@extends('layouts.admin')

@section('title', 'Edit Menu')

@section('content')
<div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-body p-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <span class="badge badge-kr-red text-uppercase mb-1" style="font-size: 0.7rem;">Data Menu</span>
            <h2 class="fw-bold mb-0">Edit Menu: {{ $menu->nama_menu }}</h2>
        </div>
        <a href="{{ route('admin.menus.index') }}" class="btn btn-sm btn-outline-secondary px-3">Kembali</a>
    </div>
</div>

@if ($errors->any())
    <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-3">
        <ul class="mb-0 ps-3 small">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body p-4">
        <form action="{{ route('admin.menus.update', $menu->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-4">
                    <label for="kode_menu" class="form-label fw-semibold small">ID / Kode Menu</label>
                    <input type="text"
                           id="kode_menu"
                           name="kode_menu"
                           value="{{ old('kode_menu', $menu->kode_menu) }}"
                           class="form-control @error('kode_menu') is-invalid @enderror"
                           required>
                </div>

                <div class="col-md-4">
                    <label for="nama_menu" class="form-label fw-semibold small">Nama Menu</label>
                    <input type="text"
                           id="nama_menu"
                           name="nama_menu"
                           value="{{ old('nama_menu', $menu->nama_menu) }}"
                           class="form-control @error('nama_menu') is-invalid @enderror"
                           required>
                </div>

                <div class="col-md-4">
                    <label for="kategori" class="form-label fw-semibold small">Kategori</label>
                    @php $selectedKat = old('kategori', $menu->kategori); @endphp
                    <select id="kategori"
                            name="kategori"
                            class="form-select @error('kategori') is-invalid @enderror"
                            required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach (['Street Food', 'Rice Bowl', 'Noodles', 'Main Course', 'Snack & Roll', 'Minuman'] as $kat)
                            <option value="{{ $kat }}" {{ $selectedKat === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label for="harga" class="form-label fw-semibold small">Harga (Rp)</label>
                    <input type="number"
                           id="harga"
                           name="harga"
                           value="{{ old('harga', $menu->harga) }}"
                           min="1000"
                           step="500"
                           class="form-control @error('harga') is-invalid @enderror"
                           required>
                </div>

                <div class="col-md-4">
                    <label for="level_pedas" class="form-label fw-semibold small">Level Pedas</label>
                    @php $selectedPedas = old('level_pedas', $menu->level_pedas); @endphp
                    <select id="level_pedas"
                            name="level_pedas"
                            class="form-select @error('level_pedas') is-invalid @enderror">
                        <option value="">Tanpa Level Pedas</option>
                        <option value="Level 0 (Tidak Pedas)" {{ $selectedPedas === 'Level 0 (Tidak Pedas)' ? 'selected' : '' }}>Level 0 (Tidak Pedas)</option>
                        <option value="Level 1 (Mild)" {{ $selectedPedas === 'Level 1 (Mild)' ? 'selected' : '' }}>Level 1 (Mild)</option>
                        <option value="Level 2 (Medium)" {{ $selectedPedas === 'Level 2 (Medium)' ? 'selected' : '' }}>Level 2 (Medium)</option>
                        <option value="Level 3 (Pedas)" {{ $selectedPedas === 'Level 3 (Pedas)' ? 'selected' : '' }}>Level 3 (Pedas)</option>
                        <option value="Level 4 (Extra Hot)" {{ $selectedPedas === 'Level 4 (Extra Hot)' ? 'selected' : '' }}>Level 4 (Extra Hot)</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label for="gambar" class="form-label fw-semibold small">Ganti Gambar (Opsional)</label>
                    <input type="file"
                           id="gambar"
                           name="gambar"
                           accept=".jpg,.jpeg,.png,.webp,image/*"
                           class="form-control @error('gambar') is-invalid @enderror">
                    <div class="d-flex align-items-center gap-2 mt-2">
                        <img src="{{ asset('images/' . ($menu->gambar ?? 'Bibimbap.jpg')) }}"
                             alt="{{ $menu->nama_menu }}"
                             class="rounded-2 border"
                             style="width: 52px; height: 40px; object-fit: cover;">
                        <span class="small text-muted">{{ $menu->gambar }}</span>
                    </div>
                </div>

                <div class="col-12">
                    <label for="deskripsi" class="form-label fw-semibold small">Deskripsi</label>
                    <textarea id="deskripsi"
                              name="deskripsi"
                              rows="4"
                              class="form-control @error('deskripsi') is-invalid @enderror"
                              required>{{ old('deskripsi', $menu->deskripsi) }}</textarea>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-kr-red px-4">Update Menu</button>
                <a href="{{ route('admin.menus.index') }}" class="btn btn-danger px-4">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const kategoriSelect = document.getElementById('kategori');
    const levelPedasSelect = document.getElementById('level_pedas');
    const gambarInput = document.getElementById('gambar');
    const menuForm = gambarInput ? gambarInput.closest('form') : null;

    function syncLevelPedas() {
        if (!kategoriSelect || !levelPedasSelect) return;
        if (kategoriSelect.value === 'Minuman') {
            levelPedasSelect.value = '';
            levelPedasSelect.disabled = true;
        } else {
            levelPedasSelect.disabled = false;
        }
    }

    if (kategoriSelect) {
        kategoriSelect.addEventListener('change', syncLevelPedas);
        syncLevelPedas();
    }

    async function compressImageIfNeeded(file, maxBytes = 1400000) {
        if (!file || !file.type.startsWith('image/')) return file;
        if (file.size <= maxBytes) return file;

        const dataUrl = await new Promise((resolve, reject) => {
            const reader = new FileReader();
            reader.onload = () => resolve(reader.result);
            reader.onerror = reject;
            reader.readAsDataURL(file);
        });

        const img = await new Promise((resolve, reject) => {
            const image = new Image();
            image.onload = () => resolve(image);
            image.onerror = reject;
            image.src = dataUrl;
        });

        const maxDim = 1600;
        let width = img.width;
        let height = img.height;
        if (width > maxDim || height > maxDim) {
            if (width >= height) {
                height = Math.round((height * maxDim) / width);
                width = maxDim;
            } else {
                width = Math.round((width * maxDim) / height);
                height = maxDim;
            }
        }

        const canvas = document.createElement('canvas');
        canvas.width = width;
        canvas.height = height;
        const ctx = canvas.getContext('2d');
        ctx.drawImage(img, 0, 0, width, height);

        let quality = 0.85;
        let blob = await new Promise(resolve => canvas.toBlob(resolve, 'image/jpeg', quality));

        while (blob && blob.size > maxBytes && quality > 0.45) {
            quality -= 0.1;
            blob = await new Promise(resolve => canvas.toBlob(resolve, 'image/jpeg', quality));
        }

        if (!blob) return file;

        const baseName = file.name.replace(/\.[^/.]+$/, '');
        return new File([blob], `${baseName}.jpg`, {
            type: 'image/jpeg',
            lastModified: Date.now(),
        });
    }

    if (menuForm && gambarInput) {
        let isCompressing = false;

        menuForm.addEventListener('submit', async function (e) {
            if (isCompressing) return;
            const originalFile = gambarInput.files && gambarInput.files[0];
            if (!originalFile || originalFile.size <= 1400000) return;

            e.preventDefault();
            isCompressing = true;

            const submitBtn = menuForm.querySelector('button[type="submit"]');
            const originalText = submitBtn ? submitBtn.textContent : '';
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Menyiapkan foto...';
            }

            try {
                const compressedFile = await compressImageIfNeeded(originalFile);
                const dt = new DataTransfer();
                dt.items.add(compressedFile);
                gambarInput.files = dt.files;
                menuForm.submit();
            } catch (err) {
                isCompressing = false;
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.textContent = originalText;
                }
                menuForm.submit();
            }
        });
    }
</script>
@endpush