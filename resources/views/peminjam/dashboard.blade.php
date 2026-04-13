<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 15px;
        }

        .main-container {
            max-width: 1400px;
            margin: 0 auto;
        }

        .header-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .dashboard-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            overflow: hidden;
        }

        .card-header-custom {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
        }

        .stat-item {
            transition: all 0.3s ease;
        }

        .stat-item:hover {
            transform: translateX(8px);
        }

        .menu-item {
            transition: all 0.3s ease;
            text-decoration: none;
            color: inherit;
        }

        .menu-item:hover {
            background-color: #f8f9fa;
            border-left: 4px solid #667eea;
        }
    </style>
</head>
<body>
    <div class="main-container">
        <div class="header-card p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <h1 class="h3 mb-0 fw-bold">
                    <i class="bi bi-speedometer2 me-3"></i>
                    Dashboard Perpustakaan
                </h1>
                
                <div class="d-flex align-items-center gap-3">
                    <span class="fw-semibold text-primary">
                        👋 Halo, {{ auth()->user()->name ?? 'User' }}
                    </span>
                    <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                        @csrf
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="dashboard-card">
                    <div class="card-header-custom p-4">
                        <h2 class="h5 mb-0 fw-semibold">
                            <i class="bi bi-graph-up"></i> Statistik Perpustakaan
                        </h2>
                    </div>
                    <div class="p-4">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="stat-item bg-light rounded-3 p-4 text-center h-100">
                                    <div class="mb-3">
                                        <i class="bi bi-book display-5 text-primary"></i>
                                    </div>
                                    <div class="stat-number fs-1 fw-bold text-dark">
                                        {{ $totalBooks ?? 0 }}
                                    </div>
                                    <div class="text-muted">Total Buku</div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="stat-item bg-light rounded-3 p-4 text-center h-100">
                                    <div class="mb-3">
                                        <i class="bi bi-journal-bookmark display-5 text-warning"></i>
                                    </div>
                                    <div class="stat-number fs-1 fw-bold text-dark">
                                        {{ $totalBorrowed ?? 0 }}
                                    </div>
                                    <div class="text-muted">Buku Dipinjam</div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="stat-item bg-light rounded-3 p-4 text-center h-100">
                                    <div class="mb-3">
                                        <i class="bi bi-clock-history display-5 text-danger"></i>
                                    </div>
                                    <div class="stat-number fs-1 fw-bold text-dark">
                                        {{ $totalNotReturned ?? 0 }}
                                    </div>
                                    <div class="text-muted">Belum Dikembalikan</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="dashboard-card h-100">
                    <div class="card-header-custom p-4">
                        <h2 class="h5 mb-0 fw-semibold">
                            <i class="bi bi-list-ul"></i> Menu Navigasi
                        </h2>
                    </div>

                    <div class="p-4">
                        <div class="d-flex flex-column gap-3">
                            <a href="{{ route('peminjam.book') }}" class="menu-item d-flex align-items-center gap-3 p-4 rounded-3 border">
                                <div class="flex-shrink-0">
                                    <i class="bi bi-book fs-1 text-primary"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h5 class="mb-1 fw-semibold">Daftar Buku</h5>
                                    <p class="mb-0 text-muted small">Lihat dan pinjam koleksi buku yang tersedia</p>
                                </div>
                                <i class="bi bi-chevron-right text-primary"></i>
                            </a>

                            <a href="{{ route('peminjam.transaction.index') }}" class="menu-item d-flex align-items-center gap-3 p-4 rounded-3 border">
                                <div class="flex-shrink-0">
                                    <i class="bi bi-clock-history fs-1 text-primary"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h5 class="mb-1 fw-semibold">Riwayat Peminjaman</h5>
                                    <p class="mb-0 text-muted small">Lihat histori peminjaman buku Anda</p>
                                </div>
                                <i class="bi bi-chevron-right text-primary"></i>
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