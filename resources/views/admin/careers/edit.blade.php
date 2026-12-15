@extends('layouts.admin')

@section('title', 'Edit Career')

@section('content')
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h2 class="fw-bold mb-1">Edit Career</h2>
            <p class="text-muted small mb-0">Perbarui data lowongan: <strong>{{ $career->posisi }}</strong>.</p>
        </div>
        <a href="{{ route('admin.careers.index') }}" class="btn btn-outline-secondary">
            Kembali
        </a>
    </div>
</div>

@if ($errors->any())
    <div class="alert alert-danger">
        <div class="fw-semibold mb-1">Periksa kembali inputan kamu:</div>
        <ul class="mb-0 small">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form action="{{ route('admin.careers.update', $career) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-3">
                    <label for="nomor" class="form-label fw-semibold">No. Urut <span class="text-danger">*</span></label>
                    <input type="text"
                           id="nomor"
                           name="nomor"
                           value="{{ old('nomor', $career->nomor) }}"
                           class="form-control @error('nomor') is-invalid @enderror"
                           required>
                    @error('nomor')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="divisi" class="form-label fw-semibold">Divisi <span class="text-danger">*</span></label>
                    <input type="text"
                           id="divisi"
                           name="divisi"
                           list="divisiOptions"
                           value="{{ old('divisi', $career->divisi) }}"
                           class="form-control @error('divisi') is-invalid @enderror"
                           required>
                    <datalist id="divisiOptions">
                        <option value="KITCHEN">
                        <option value="OUTLET">
                        <option value="CREATIVE">
                        <option value="OPERATIONAL">
                    </datalist>
                    @error('divisi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-5">
                    <label for="posisi" class="form-label fw-semibold">Posisi <span class="text-danger">*</span></label>
                    <input type="text"
                           id="posisi"
                           name="posisi"
                           value="{{ old('posisi', $career->posisi) }}"
                           class="form-control @error('posisi') is-invalid @enderror"
                           required>
                    @error('posisi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="deskripsi" class="form-label fw-semibold">Deskripsi <span class="text-danger">*</span></label>
                    <textarea id="deskripsi"
                              name="deskripsi"
                              rows="3"
                              class="form-control @error('deskripsi') is-invalid @enderror"
                              required>{{ old('deskripsi', $career->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="poin_1" class="form-label fw-semibold">Poin 1</label>
                    <input type="text"
                           id="poin_1"
                           name="poin_1"
                           value="{{ old('poin_1', $career->poin_1) }}"
                           class="form-control @error('poin_1') is-invalid @enderror">
                    @error('poin_1')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="poin_2" class="form-label fw-semibold">Poin 2</label>
                    <input type="text"
                           id="poin_2"
                           name="poin_2"
                           value="{{ old('poin_2', $career->poin_2) }}"
                           class="form-control @error('poin_2') is-invalid @enderror">
                    @error('poin_2')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="poin_3" class="form-label fw-semibold">Poin 3</label>
                    <input type="text"
                           id="poin_3"
                           name="poin_3"
                           value="{{ old('poin_3', $career->poin_3) }}"
                           class="form-control @error('poin_3') is-invalid @enderror">
                    @error('poin_3')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <div class="form-check form-switch mt-1">
                        <input class="form-check-input"
                               type="checkbox"
                               role="switch"
                               id="is_active"
                               name="is_active"
                               value="1"
                               {{ old('is_active', $career->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="is_active">
                            Tampilkan lowongan di halaman publik (/career)
                        </label>
                    </div>
                </div>
            </div>

            <hr class="my-4">

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('admin.careers.index') }}" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-kr-red">Update Career</button>
            </div>
        </form>
    </div>
</div>
@endsection
