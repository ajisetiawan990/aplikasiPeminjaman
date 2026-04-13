<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Daftar Peminjaman | Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 15px;
        }

        .main-container {
            max-width: 1300px;
            margin: 0 auto;
        }

        .header-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .nav-menu {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .table-wrapper {
            background: white;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            overflow: hidden;
        }

        .table th {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            font-weight: 600;
        }

        .status-badge {
            font-size: 0.875rem;
            padding: 6px 14px;
            border-radius: 50px;
        }
    </style>
</head>
<body>
    <div class="main-container">
        <div class="header-card p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <h1 class="h3 mb-0 fw-bold">
                    <i class="bi bi-clipboard-check me-3"></i>
                    Daftar Peminjaman
                </h1>
                
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-box-arrow-right"></i> Log Out
                    </button>
                </form>
            </div>
        </div>

        <div class="nav-menu p-3 mb-4">
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.book.index') }}" class="btn btn-outline-primary">
                    <i class="bi bi-book me-2"></i> Lihat Buku
                </a>
                <a href="{{ route('admin.anggota.index') }}" class="btn btn-outline-info">
                    <i class="bi bi-people me-2"></i> Lihat Anggota
                </a>
            </div>
        </div>

        @if(count($data) > 0)
            <div class="table-wrapper">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Peminjam</th>
                                <th>Buku</th>
                                <th>Status</th>
                                <th>Tanggal Pinjam</th>
                                <th>Tanggal Kembali</th>
                                <th class="text-center" style="width: 180px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($data as $item)
                            <tr>
                                <td>
                                    <div>
                                        <strong>{{ $item->user->name }}</strong>
                                    </div>
                                    <small class="text-muted">{{ $item->user->email }}</small>
                                </td>
                                <td class="fw-medium">{{ $item->book->title }}</td>
                                <td>
                                    @php
                                        $badgeClass = match(strtolower($item->status ?? '')) {
                                            'pending'      => 'bg-warning text-dark',
                                            'dipinjam'     => 'bg-info text-white',
                                            'dikembalikan' => 'bg-success text-white',
                                            default        => 'bg-secondary text-white'
                                        };
                                    @endphp
                                    <span class="status-badge badge {{ $badgeClass }}">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </td>
                                <td>{{ \Carbon\Carbon::parse($item->borrowed_date)->format('d/m/Y') }}</td>
                                <td>
                                    @if($item->status == 'dikembalikan' && $item->return_date)
                                        {{ \Carbon\Carbon::parse($item->return_date)->format('d/m/Y') }}
                                    @elseif($item->status == 'dipinjam')
                                        <span class="text-warning">⏳ Belum Dikembalikan</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2 flex-wrap">
                                        @if($item->status == 'pending')
                                            <form action="{{ route('admin.transaction.update', $item->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="btn btn-success btn-sm"
                                                        onclick="return confirm('Setujui peminjaman ini?')">
                                                    <i class="bi bi-check-lg"></i> Setujui
                                                </button>
                                            </form>
                                        @endif

                                        <form action="{{ route('admin.transaction.destroy', $item->id) }}" method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                                <i class="bi bi-trash"></i> Hapus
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
            <div class="bg-white rounded-4 shadow p-5 text-center">
                <i class="bi bi-inbox display-1 text-muted mb-3" style="opacity: 0.25;"></i>
                <h4 class="text-muted">Belum ada data peminjaman</h4>
                <p class="text-secondary mb-0">Data akan muncul setelah ada transaksi peminjaman.</p>
            </div>
        @endif

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>