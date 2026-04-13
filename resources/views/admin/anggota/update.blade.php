<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Edit Anggota | Perpustakaan</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 15px;
        }
        
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }
        
        .card-header {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border-radius: 15px 15px 0 0 !important;
        }
        
        .form-control, .form-select {
            border-radius: 10px;
        }
        
        .btn {
            border-radius: 10px;
        }
        
        .password-section {
            border-top: 1px solid #dee2e6;
            padding-top: 25px;
            margin-top: 25px;
        }
    </style>
</head>
<body>
    <div class="container">
        
        <!-- Header -->
        <div class="card mb-4">
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <h1 class="h3 mb-0 fw-bold d-flex align-items-center gap-2">
                        <i class="bi bi-pencil-square"></i> Edit Anggota
                    </h1>
                    
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.anggota.index') }}" class="btn btn-outline-light">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                        
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-box-arrow-right"></i> Log Out
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Card -->
        <div class="card">
            <div class="card-header py-3">
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-person-gear"></i> Edit Data Anggota
                </h5>
            </div>
            
            <div class="card-body p-4">
                <form method="POST" action="{{ route('admin.anggota.update', $user->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" 
                                       name="name" 
                                       class="form-control" 
                                       value="{{ old('name', $user->name) }}" 
                                       placeholder="Masukkan nama lengkap" 
                                       required>
                                @error('name')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                                <input type="email" 
                                       name="email" 
                                       class="form-control" 
                                       value="{{ old('email', $user->email) }}" 
                                       placeholder="contoh@email.com" 
                                       required>
                                @error('email')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-4">
                                <label class="form-label fw-semibold">Role <span class="text-danger">*</span></label>
                                <select name="role" class="form-select" required>
                                    <option value="peminjam" {{ old('role', $user->role) == 'peminjam' ? 'selected' : '' }}>
                                        📖 Peminjam
                                    </option>
                                    <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>
                                        👑 Admin
                                    </option>
                                </select>
                                @error('role')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Ganti Password Section -->
                    <div class="password-section">
                        <h5 class="mb-3 text-dark">
                            <i class="bi bi-key"></i> Ganti Password (Opsional)
                        </h5>
                        
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="change_password" name="change_password" value="1">
                            <label class="form-check-label fw-medium" for="change_password">
                                Centang jika ingin mengganti password
                            </label>
                        </div>

                        <div id="password_fields" style="display: none;">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Password Baru</label>
                                        <input type="password" 
                                               name="password" 
                                               class="form-control" 
                                               placeholder="Minimal 8 karakter">
                                        <small class="text-muted">Minimal 8 karakter</small>
                                        @error('password')
                                            <span class="text-danger small">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Konfirmasi Password Baru</label>
                                        <input type="password" 
                                               name="password_confirmation" 
                                               class="form-control" 
                                               placeholder="Masukkan ulang password">
                                        @error('password_confirmation')
                                            <span class="text-danger small">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="d-flex flex-column flex-sm-row gap-2 mt-4 pt-3 border-top">
                        <button type="submit" class="btn btn-warning flex-fill fw-semibold">
                            <i class="bi bi-floppy-fill"></i> Update Anggota
                        </button>
                        <a href="{{ route('admin.anggota.index') }}" class="btn btn-secondary flex-fill fw-semibold">
                            <i class="bi bi-x-lg"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Toggle password fields
        const checkbox = document.getElementById('change_password');
        const passwordFields = document.getElementById('password_fields');
        
        if (checkbox) {
            checkbox.addEventListener('change', function() {
                if (this.checked) {
                    passwordFields.style.display = 'block';
                } else {
                    passwordFields.style.display = 'none';
                    // Clear fields
                    document.querySelectorAll('#password_fields input').forEach(input => {
                        input.value = '';
                    });
                }
            });
        }
    </script>
</body>
</html>