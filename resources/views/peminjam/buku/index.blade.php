<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Daftar Buku - Perpustakaan</title>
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

        .book-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 6px 20px rgba(0,0,0,0.12);
            transition: all 0.3s ease;
            height: 100%;
        }

        .book-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.18);
        }

        .card-cover {
            background: linear-gradient(135deg, #667eea, #764ba2);
            height: 160px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4rem;
            color: rgba(255,255,255,0.85);
        }

        .stock-badge {
            font-size: 0.95rem;
            padding: 6px 12px;
        }
    </style>
</head>
<body>
    <div class="main-container">
        <div class="header-card p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <h1 class="h3 mb-0 fw-bold">
                    <i class="bi bi-book me-3"></i>
                    Daftar Buku
                </h1>
                
                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ route('peminjam.dashboard') }}" class="btn btn-success">
                        <i class="bi bi-house-door"></i> Dashboard
                    </a>
                    
                    <a href="{{ route('peminjam.transaction.index') }}" class="btn btn-primary">
                        <i class="bi bi-clock-history"></i> Riwayat Peminjaman
                    </a>
                    
                    <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                        @csrf
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-box-arrow-right"></i> Log Out
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="row g-4">
            @forelse($data as $item)
                @php
                    $isBorrowed = in_array($item->id, $borrowings ?? []);
                    $stockClass = $item->stock > 0 
                        ? ($item->stock <= 2 ? 'bg-warning text-dark' : 'bg-success text-white') 
                        : 'bg-danger text-white';
                    $stockText = $item->stock > 0 ? $item->stock . ' Tersedia' : 'Stok Habis';
                @endphp
                
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="book-card h-100">
                        <div class="card-cover">
                            <i class="bi bi-book"></i>
                        </div>
                        
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold mb-3" style="min-height: 52px;">
                                {{ $item->title }}
                            </h5>
                            
                            <div class="mb-4">
                                <span class="badge stock-badge {{ $stockClass }}">
                                    📦 {{ $stockText }}
                                </span>
                            </div>

                            <div class="mt-auto">
                                @if($isBorrowed)
                                    <form action="{{ route('peminjam.transaction.update', $item->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="btn btn-warning w-100">
                                            <i class="bi bi-arrow-return-left"></i> Kembalikan
                                        </button>
                                    </form>
                                @elseif($item->stock > 0)
                                    <form action="{{ route('peminjam.transaction.store') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="book_id" value="{{ $item->id }}">
                                        <button type="submit" class="btn btn-success w-100">
                                            <i class="bi bi-plus-circle"></i> Pinjam
                                        </button>
                                    </form>
                                @else
                                    <button class="btn btn-secondary w-100" disabled>
                                        <i class="bi bi-x-circle"></i> Stok Habis
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="bg-white rounded-4 shadow p-5 text-center">
                        <i class="bi bi-book display-1 text-muted mb-4" style="opacity: 0.2;"></i>
                        <h4 class="text-muted">Belum ada buku tersedia</h4>
                        <p class="text-secondary">Data buku akan ditampilkan di sini.</p>
                    </div>
                </div>
            @endforelse
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>