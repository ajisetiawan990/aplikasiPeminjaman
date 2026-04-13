<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin - Tambah Anggota | Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }

        .form-card-header {
            background: linear-gradient(135deg, #667eea, #764ba2);
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.15);
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .form-card {
            animation: fadeInUp 0.5s ease;
        }
    </style>
</head>
<body class="py-5">
<div class="container" style="max-width: 720px;">

    {{-- Header --}}
    <div class="card border-0 shadow mb-3 rounded-4">
        <div class="card-body px-4 py-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <h1 class="h4 fw-bold mb-0">
                    <i class="bi bi-person-plus-fill me-2 text-primary"></i>
                    Tambah Anggota
                </h1>
                <div class="d-flex gap-2 align-items-center">
                    <a href="{{ route('admin.anggota.index') }}"
                       class="btn btn-primary d-inline-flex align-items-center gap-2">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                        @csrf
                        <button type="submit"
                                class="btn btn-danger d-inline-flex align-items-center gap-2">
                            <i class="bi bi-box-arrow-right"></i> Log Out
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Form Card --}}
    <div class="card border-0 shadow rounded-4 overflow-hidden form-card">

        {{-- Card Header --}}
        <div class="form-card-header text-white px-4 py-3">
            <h2 class="h5 mb-0 d-flex align-items-center gap-2">
                <i class="bi bi-person-badge-fill"></i> Form Registrasi Anggota Baru
            </h2>
        </div>

        {{-- Card Body --}}
        <div class="card-body p-4">
            <form method="POST" action="{{ route('admin.anggota.store') }}">
                @csrf

                {{-- Nama Lengkap --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Nama Lengkap <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name') }}"
                           placeholder="Masukkan nama lengkap" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Email --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Email <span class="text-danger">*</span>
                    </label>
                    <input type="email" name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email') }}"
                           placeholder="contoh@email.com" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Password <span class="text-danger">*</span>
                    </label>
                    <input type="password" name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Minimal 8 karakter" required>
                    <div class="form-text">
                        <i class="bi bi-info-circle me-1"></i>
                        Password harus terdiri dari minimal 8 karakter.
                    </div>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Konfirmasi Password --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Konfirmasi Password <span class="text-danger">*</span>
                    </label>
                    <input type="password" name="password_confirmation"
                           class="form-control @error('password_confirmation') is-invalid @enderror"
                           placeholder="Masukkan ulang password" required>
                    @error('password_confirmation')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Role --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Role <span class="text-danger">*</span>
                    </label>
                    <select name="role"
                            class="form-select @error('role') is-invalid @enderror"
                            required>
                        <option value="peminjam" {{ old('role') == 'peminjam' ? 'selected' : '' }}>
                            Peminjam
                        </option>
                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>
                            Admin
                        </option>
                    </select>
                    @error('role')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tombol Aksi --}}
                <div class="d-flex flex-column flex-sm-row gap-2">
                    <button type="submit"
                            class="btn btn-success flex-fill d-inline-flex
                                   align-items-center justify-content-center gap-2 py-2 fw-semibold">
                        <i class="bi bi-floppy-fill"></i> Simpan Anggota
                    </button>
                    <button type="reset"
                            class="btn btn-secondary flex-fill d-inline-flex
                                   align-items-center justify-content-center gap-2 py-2 fw-semibold">
                        <i class="bi bi-arrow-clockwise"></i> Reset Form
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>