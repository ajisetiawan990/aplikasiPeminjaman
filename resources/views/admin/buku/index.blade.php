<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin - Daftar Buku | Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }

        .book-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            animation: fadeInUp 0.5s ease backwards;
        }

        .book-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.2) !important;
        }

        .card-cover {
            background: linear-gradient(135deg, #667eea, #764ba2);
            height: 160px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 60px;
        }

        .book-title {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to   { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="py-5">
<div class="container-xl">

    {{-- Header --}}
    <div class="card border-0 shadow mb-3 rounded-4">
        <div class="card-body px-4 py-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <h1 class="h4 fw-bold mb-0">
                    <i class="bi bi-book-fill me-2 text-primary"></i>
                    Daftar Buku — Admin
                </h1>
                <div class="d-flex gap-2 align-items-center">
                    <a href="{{ route('admin.book.create') }}"
                       class="btn btn-success d-inline-flex align-items-center gap-2">
                        <i class="bi bi-plus-circle-fill"></i> Tambah Buku
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-danger d-inline-flex align-items-center gap-2">
                            <i class="bi bi-box-arrow-right"></i> Log Out
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Navigasi --}}
    <div class="card border-0 shadow-sm mb-4 rounded-4">
        <div class="card-body px-4 py-3 d-flex flex-wrap gap-2">
            <a href="{{ route('admin.anggota.index') }}"
               class="btn btn-outline-info d-inline-flex align-items-center gap-2">
                <i class="bi bi-people-fill"></i> Lihat Anggota
            </a>
            <a href="{{ route('admin.transaction.index') }}"
               class="btn btn-outline-warning d-inline-flex align-items-center gap-2">
                <i class="bi bi-card-list"></i> Lihat Transaksi
            </a>
        </div>
    </div>

    {{-- Grid Buku --}}
    <div class="row g-4">
        @forelse($data as $item)
            @php
                $stockClass = $item->stock > 0 ? ($item->stock <= 2 ? 'text-warning' : 'text-success') : 'text-danger';
                $stockText  = $item->stock > 0 ? $item->stock : 'Habis';
            @endphp

            <div class="col-12 col-sm-6 col-lg-4 col-xl-3"
                 style="animation-delay: {{ $loop->index * 0.05 }}s">
                <div class="card border-0 shadow h-100 book-card rounded-4 overflow-hidden">

                    {{-- Cover --}}
                    <div class="card-cover text-white">
                        <i class="bi bi-book-half" style="font-size:60px; opacity:.8;"></i>
                    </div>

                    <div class="card-body d-flex flex-column p-4">
                        {{-- Judul --}}
                        <h5 class="fw-bold book-title mb-1" title="{{ $item->title }}">
                            {{ $item->title }}
                        </h5>

                        {{-- Penulis --}}
                        <p class="text-muted small mb-3">
                            <i class="bi bi-pencil me-1"></i>{{ $item->author }}
                        </p>

                        {{-- Stok --}}
                        <div class="d-flex justify-content-between align-items-center
                                    bg-light rounded-3 px-3 py-2 mb-3 mt-auto">
                            <span class="text-muted small fw-semibold">
                                <i class="bi bi-box-seam me-1"></i>Stok Tersedia
                            </span>
                            <span class="fw-bold fs-5 {{ $stockClass }}">
                                {{ $stockText }}
                            </span>
                        </div>

                        {{-- Aksi --}}
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.book.edit', $item->id) }}"
                               class="btn btn-warning flex-fill d-inline-flex align-items-center
                                      justify-content-center gap-1 fw-semibold text-white">
                                <i class="bi bi-pencil-square"></i> Edit
                            </a>

                            <form action="{{ route('admin.book.destroy', $item->id) }}"
                                  method="POST" class="flex-fill m-0"
                                  onsubmit="return confirm('Hapus buku &quot;{{ $item->title }}&quot;?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="btn btn-danger w-100 d-inline-flex align-items-center
                                               justify-content-center gap-1 fw-semibold">
                                    <i class="bi bi-trash3"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </div>

                </div>
            </div>

        @empty
            <div class="col-12">
                <div class="card border-0 shadow rounded-4 text-center py-5">
                    <div class="card-body">
                        <i class="bi bi-inbox fs-1 text-muted"></i>
                        <p class="mt-3 text-muted fs-5">Belum ada buku yang tersedia.</p>
                        <a href="{{ route('admin.book.create') }}"
                           class="btn btn-success d-inline-flex align-items-center gap-2 mt-2">
                            <i class="bi bi-plus-circle-fill"></i> Tambah Buku Sekarang
                        </a>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>