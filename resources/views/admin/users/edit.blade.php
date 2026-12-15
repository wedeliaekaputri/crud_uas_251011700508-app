@extends('layouts.admin')

@section('title', 'Edit User')

@section('content')
<div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-body p-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <span class="badge badge-kr-red text-uppercase mb-1" style="font-size: 0.7rem;">Data Users</span>
            <h2 class="fw-bold mb-0">Edit User: {{ $user->name }}</h2>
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
        <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="name" class="form-label fw-semibold small">Name</label>
                    <input type="text"
                           id="name"
                           name="name"
                           value="{{ old('name', $user->name) }}"
                           class="form-control @error('name') is-invalid @enderror"
                           required>
                </div>

                <div class="col-md-6">
                    <label for="username" class="form-label fw-semibold small">Username</label>
                    <input type="text"
                           id="username"
                           name="username"
                           value="{{ old('username', $user->username) }}"
                           class="form-control @error('username') is-invalid @enderror"
                           required>
                </div>

                <div class="col-md-6">
                    <label for="email" class="form-label fw-semibold small">Email</label>
                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ old('email', $user->email) }}"
                           class="form-control @error('email') is-invalid @enderror"
                           required>
                </div>

                <div class="col-md-6">
                    <label for="phone" class="form-label fw-semibold small">Phone</label>
                    <input type="text"
                           id="phone"
                           name="phone"
                           value="{{ old('phone', $user->phone) }}"
                           class="form-control @error('phone') is-invalid @enderror"
                           placeholder="Contoh: 0889676545434">
                </div>

                <div class="col-md-8">
                    <label for="address" class="form-label fw-semibold small">Address</label>
                    <input type="text"
                           id="address"
                           name="address"
                           value="{{ old('address', $user->address) }}"
                           class="form-control @error('address') is-invalid @enderror"
                           placeholder="Contoh: BSD, Tangerang Selatan">
                </div>

                <div class="col-md-4">
                    <label for="role" class="form-label fw-semibold small">Role</label>
                    @php $currentRole = old('role', $user->role ?? 'admin'); @endphp
                    <select id="role"
                            name="role"
                            class="form-select @error('role') is-invalid @enderror">
                        <option value="admin" {{ $currentRole === 'admin' ? 'selected' : '' }}>admin</option>
                        <option value="staff" {{ $currentRole === 'staff' ? 'selected' : '' }}>staff</option>
                        <option value="user" {{ $currentRole === 'user' ? 'selected' : '' }}>user</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="password" class="form-label fw-semibold small">Password Baru (Opsional)</label>
                    <input type="password"
                           id="password"
                           name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Kosongkan jika tidak ingin mengganti">
                </div>

                <div class="col-md-6">
                    <label for="password_confirmation" class="form-label fw-semibold small">Konfirmasi Password Baru</label>
                    <input type="password"
                           id="password_confirmation"
                           name="password_confirmation"
                           class="form-control"
                           placeholder="Ulangi password baru">
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-kr-red px-4">Update User</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-danger px-4">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
