<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin - Dashboard | Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 15px;
        }
        
        .main-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }
        
        .card-header {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border-radius: 15px 15px 0 0 !important;
        }
        
        .stat-card {
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .menu-card {
            transition: all 0.3s ease;
        }
        
        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.2);
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card main-card mb-4">
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <h1 class="h3 mb-0 fw-bold d-flex align-items-center gap-3">
                        <i class="bi bi-speedometer2"></i> Dashboard Admin
                    </h1>
                    
                    <div class="d-flex align-items-center gap-3">
                        <span class="badge bg-light text-dark fs-6 px-3 py-2">
                            👑 Halo, Admin
                        </span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="card main-card h-100">
                    <div class="card-header py-3">
                        <h5 class="mb-0 fw-semibold">
                            <i class="bi bi-graph-up"></i> Statistik Perpustakaan
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">

                            <div class="col-md-4">
                                <div class="stat-card card border-0 shadow-sm text-center h-100">
                                    <div class="card-body">
                                        <div class="text-primary mb-2">
                                            <i class="bi bi-book fs-1"></i>
                                        </div>
                                        <div class="stat-number text-dark">
                                            {{ $totalBooks ?? 0 }}
                                        </div>
                                        <p class="text-muted mb-0">Total Buku</p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="stat-card card border-0 shadow-sm text-center h-100">
                                    <div class="card-body">
                                        <div class="text-success mb-2">
                                            <i class="bi bi-people fs-1"></i>
                                        </div>
                                        <div class="stat-number text-dark">
                                            {{ $totalBorrowers ?? 0 }}
                                        </div>
                                        <p class="text-muted mb-0">Total Peminjam</p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="stat-card card border-0 shadow-sm text-center h-100">
                                    <div class="card-body">
                                        <div class="text-warning mb-2">
                                            <i class="bi bi-bookmark-check fs-1"></i>
                                        </div>
                                        <div class="stat-number text-dark">
                                            {{ $totalBorrowedBooks ?? 0 }}
                                        </div>
                                        <p class="text-muted mb-0">Buku Dipinjam</p>
                                    </div>
                                </div>
                            </div>
                            
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card main-card h-100">
                    <div class="card-header py-3">
                        <h5 class="mb-0 fw-semibold">
                            <i class="bi bi-grid-3x3-gap"></i> Menu Navigasi
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-3">
                            
                            <a href="{{ route('admin.anggota.index') }}" class="menu-card card border-0 shadow-sm text-decoration-none">
                                <div class="card-body d-flex align-items-center gap-3">
                                    <div class="flex-shrink-0">
                                        <div class="bg-info bg-opacity-10 text-info rounded-3 p-3">
                                            <i class="bi bi-people fs-3"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h5 class="mb-1 text-dark">Lihat Anggota</h5>
                                        <p class="text-muted small mb-0">Kelola data anggota perpustakaan</p>
                                    </div>
                                    <i class="bi bi-arrow-right text-muted fs-4"></i>
                                </div>
                            </a>

                            <a href="{{ route('admin.book.index') }}" class="menu-card card border-0 shadow-sm text-decoration-none">
                                <div class="card-body d-flex align-items-center gap-3">
                                    <div class="flex-shrink-0">
                                        <div class="bg-success bg-opacity-10 text-success rounded-3 p-3">
                                            <i class="bi bi-book fs-3"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h5 class="mb-1 text-dark">Lihat Buku</h5>
                                        <p class="text-muted small mb-0">Kelola koleksi buku perpustakaan</p>
                                    </div>
                                    <i class="bi bi-arrow-right text-muted fs-4"></i>
                                </div>
                            </a>

                            <!-- Menu Transaksi -->
                            <a href="{{ route('admin.transaction.index') }}" class="menu-card card border-0 shadow-sm text-decoration-none">
                                <div class="card-body d-flex align-items-center gap-3">
                                    <div class="flex-shrink-0">
                                        <div class="bg-warning bg-opacity-10 text-warning rounded-3 p-3">
                                            <i class="bi bi-clipboard-data fs-3"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h5 class="mb-1 text-dark">Lihat Transaksi</h5>
                                        <p class="text-muted small mb-0">Kelola peminjaman dan pengembalian</p>
                                    </div>
                                    <i class="bi bi-arrow-right text-muted fs-4"></i>
                                </div>
                            </a>

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>