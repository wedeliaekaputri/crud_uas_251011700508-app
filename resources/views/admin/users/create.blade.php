@extends('layouts.admin')

@section('title', 'Tambah User')

@section('content')
<div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-body p-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <span class="badge badge-kr-red text-uppercase mb-1" style="font-size: 0.7rem;">Data Users</span>
            <h2 class="fw-bold mb-0">Tambah User</h2>
        </div>
        <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-secondary px-3">Kembali</a>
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
        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="name" class="form-label fw-semibold small">Name</label>
                    <input type="text"
                           id="name"
                           name="name"
                           value="{{ old('name') }}"
                           class="form-control @error('name') is-invalid @enderror"
                           placeholder="Contoh: Staff OPPA EATS"
                           required>
                </div>

                <div class="col-md-6">
                    <label for="username" class="form-label fw-semibold small">Username</label>
                    <input type="text"
                           id="username"
                           name="username"
                           value="{{ old('username') }}"
                           class="form-control @error('username') is-invalid @enderror"
                           placeholder="Contoh: staff_oppa"
                           required>
                </div>

                <div class="col-md-6">
                    <label for="email" class="form-label fw-semibold small">Email</label>
                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ old('email') }}"
                           class="form-control @error('email') is-invalid @enderror"
                           placeholder="Contoh: staff@oppaeats.id"
                           required>
                </div>

                <div class="col-md-6">
                    <label for="phone" class="form-label fw-semibold small">Phone</label>
                    <input type="text"
                           id="phone"
                           name="phone"
                           value="{{ old('phone') }}"
                           class="form-control @error('phone') is-invalid @enderror"
                           placeholder="Contoh: 0889676545434">
                </div>

                <div class="col-md-8">
                    <label for="address" class="form-label fw-semibold small">Address</label>
                    <input type="text"
                           id="address"
                           name="address"
                           value="{{ old('address') }}"
                           class="form-control @error('address') is-invalid @enderror"
                           placeholder="Contoh: BSD, Tangerang Selatan">
                </div>

                <div class="col-md-4">
                    <label for="role" class="form-label fw-semibold small">Role</label>
                    <select id="role"
                            name="role"
                            class="form-select @error('role') is-invalid @enderror">
                        <option value="admin" {{ old('role', 'admin') === 'admin' ? 'selected' : '' }}>admin</option>
                        <option value="staff" {{ old('role') === 'staff' ? 'selected' : '' }}>staff</option>
                        <option value="user" {{ old('role') === 'user' ? 'selected' : '' }}>user</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="password" class="form-label fw-semibold small">Password</label>
                    <input type="password"
                           id="password"
                           name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Minimal 6 karakter"
                           required>
                </div>

                <div class="col-md-6">
                    <label for="password_confirmation" class="form-label fw-semibold small">Konfirmasi Password</label>
                    <input type="password"
                           id="password_confirmation"
                           name="password_confirmation"
                           class="form-control"
                           placeholder="Ulangi password"
                           required>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-kr-red px-4">Simpan</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-danger px-4">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
