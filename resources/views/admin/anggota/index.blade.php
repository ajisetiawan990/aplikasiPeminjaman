<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin - Data Anggota | Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }

        .table-header {
            background: linear-gradient(135deg, #667eea, #764ba2);
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .table-card {
            animation: fadeInUp 0.5s ease;
        }
    </style>
</head>
<body class="py-5">
<div class="container" style="max-width: 1100px;">

    {{-- Header --}}
    <div class="card border-0 shadow mb-3 rounded-4">
        <div class="card-body px-4 py-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <h1 class="h4 fw-bold mb-0">
                    <i class="bi bi-people-fill me-2 text-primary"></i>
                    Data Anggota
                </h1>
                <div class="d-flex gap-2 align-items-center flex-wrap">
                    <a href="{{ route('admin.anggota.create') }}"
                       class="btn btn-success d-inline-flex align-items-center gap-2">
                        <i class="bi bi-person-plus-fill"></i> Tambah Anggota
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

    {{-- Navigasi --}}
    <div class="card border-0 shadow-sm mb-4 rounded-4">
        <div class="card-body px-4 py-3 d-flex flex-wrap gap-2">
            <a href="{{ route('admin.book.index') }}"
               class="btn btn-outline-success d-inline-flex align-items-center gap-2">
                <i class="bi bi-book-fill"></i> Lihat Buku
            </a>
            <a href="{{ route('admin.transaction.index') }}"
               class="btn btn-outline-warning d-inline-flex align-items-center gap-2">
                <i class="bi bi-card-list"></i> Lihat Transaksi
            </a>
        </div>
    </div>

    {{-- Tabel / Empty State --}}
    @if(count($users) > 0)
        <div class="card border-0 shadow rounded-4 overflow-hidden table-card">

            {{-- Table Header --}}
            <div class="table-header text-white px-4 py-3">
                <h2 class="h5 mb-0 d-flex align-items-center gap-2">
                    <i class="bi bi-table"></i> Daftar Anggota
                </h2>
            </div>

            {{-- Table --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4 py-3">
                                <i class="bi bi-person me-1 text-muted"></i> Nama
                            </th>
                            <th class="px-4 py-3">
                                <i class="bi bi-envelope me-1 text-muted"></i> Email
                            </th>
                            <th class="px-4 py-3">
                                <i class="bi bi-shield me-1 text-muted"></i> Role
                            </th>
                            <th class="px-4 py-3">
                                <i class="bi bi-gear me-1 text-muted"></i> Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $item)
                        <tr>
                            <td class="px-4 fw-semibold">{{ $item->name }}</td>
                            <td class="px-4 text-muted">{{ $item->email }}</td>
                            <td class="px-4">
                                @php
                                    $role = strtolower($item->role);
                                    $badgeClass = match($role) {
                                        'admin'   => 'bg-danger-subtle text-danger',
                                        'peminjam' => 'bg-warning-subtle text-warning',
                                        default   => 'bg-success-subtle text-success',
                                    };
                                @endphp
                                <span class="badge rounded-pill {{ $badgeClass }} px-3 py-2 fw-semibold text-capitalize">
                                    {{ $item->role }}
                                </span>
                            </td>
                            <td class="px-4">
                                <div class="d-flex gap-2">
                                    <a href="{{ route('admin.anggota.edit', $item->id) }}"
                                       class="btn btn-warning btn-sm d-inline-flex align-items-center
                                              gap-1 fw-semibold text-white">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.anggota.destroy', $item->id) }}"
                                          method="POST" class="m-0"
                                          onsubmit="return confirm('Hapus anggota &quot;{{ $item->name }}&quot;?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="btn btn-danger btn-sm d-inline-flex
                                                       align-items-center gap-1 fw-semibold">
                                            <i class="bi bi-trash3"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>

    @else
        <div class="card border-0 shadow rounded-4 text-center py-5">
            <div class="card-body">
                <i class="bi bi-people fs-1 text-muted"></i>
                <p class="mt-3 text-muted fs-5">Belum ada anggota yang terdaftar.</p>
                <a href="{{ route('admin.anggota.create') }}"
                   class="btn btn-success d-inline-flex align-items-center gap-2 mt-2">
                    <i class="bi bi-person-plus-fill"></i> Tambah Anggota Sekarang
                </a>
            </div>
        </div>
    @endif

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>