<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin - Edit Buku | Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }

        .form-card-header {
            background: linear-gradient(135deg, #ffc107, #fd7e14);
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
<div class="container" style="max-width: 820px;">

    {{-- Header --}}
    <div class="card border-0 shadow mb-3 rounded-4">
        <div class="card-body px-4 py-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <h1 class="h4 fw-bold mb-0">
                    <i class="bi bi-pencil-square me-2 text-warning"></i>
                    Edit Buku
                </h1>
                <div class="d-flex gap-2 align-items-center">
                    <a href="{{ route('admin.book.index') }}"
                       class="btn btn-primary d-inline-flex align-items-center gap-2">
                        <i class="bi bi-arrow-left"></i> Kembali ke Daftar Buku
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
                <i class="bi bi-pencil-fill"></i> Edit Data Buku
            </h2>
        </div>

        {{-- Card Body --}}
        <div class="card-body p-4">
            <form action="{{ route('admin.book.update', $data->id) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Baris 1: Judul & Penulis --}}
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Judul Buku <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="title" class="form-control"
                               value="{{ old('title', $data->title) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Penulis <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="author" class="form-control"
                               value="{{ old('author', $data->author) }}" required>
                    </div>
                </div>

                {{-- Baris 2: Penerbit & Tahun Terbit --}}
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Penerbit</label>
                        <input type="text" name="publisher" class="form-control"
                               value="{{ old('publisher', $data->publisher) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tahun Terbit</label>
                        <input type="text" name="publication_year" class="form-control"
                               value="{{ old('publication_year', $data->publication_year) }}">
                    </div>
                </div>

                {{-- Baris 3: ISBN & Stok --}}
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">ISBN</label>
                        <input type="text" name="isbn" class="form-control"
                               value="{{ old('isbn', $data->isbn) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Stok Buku <span class="text-danger">*</span>
                        </label>
                        <input type="number" name="stock" class="form-control"
                               value="{{ old('stock', $data->stock) }}" required min="0">
                    </div>
                </div>

                {{-- Deskripsi --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">Deskripsi Buku</label>
                    <textarea name="description" class="form-control" rows="4"
                              placeholder="Masukkan deskripsi buku...">{{ old('description', $data->description) }}</textarea>
                </div>

                {{-- Tombol Aksi --}}
                <div class="d-flex flex-column flex-sm-row gap-2">
                    <button type="submit"
                            class="btn btn-warning flex-fill d-inline-flex
                                   align-items-center justify-content-center gap-2 py-2 fw-semibold text-white">
                        <i class="bi bi-floppy-fill"></i> Update Buku
                    </button>
                    <a href="{{ route('admin.book.index') }}"
                       class="btn btn-secondary flex-fill d-inline-flex
                              align-items-center justify-content-center gap-2 py-2 fw-semibold">
                        <i class="bi bi-x-circle"></i> Batal
                    </a>
                </div>

            </form>
        </div>
    </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>