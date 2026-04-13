<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Peminjaman - Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 15px;
        }

        .main-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .header-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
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
                    <i class="bi bi-clock-history me-3"></i>
                    Riwayat Peminjaman
                </h1>
                
                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ route('peminjam.dashboard') }}" class="btn btn-success">
                        <i class="bi bi-house-door"></i> Dashboard
                    </a>
                    <a href="{{ url()->previous() }}" class="btn btn-primary">
                        <i class="bi bi-arrow-left"></i> Kembali ke Daftar Buku
                    </a>
                </div>
            </div>
        </div>

        @if(count($data) > 0)
            <div class="table-wrapper">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Buku</th>
                                <th>Status</th>
                                <th>Tanggal Pinjam</th>
                                <th>Tanggal Kembali</th>
                                <th class="text-center" style="width: 120px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($data as $item)
                            <tr>
                                <td class="fw-medium">{{ $item->book->title }}</td>
                                <td>
                                    @php
                                        $badgeClass = match(strtolower($item->status ?? '')) {
                                            'dipinjam'     => 'bg-warning text-dark',
                                            'dikembalikan' => 'bg-success text-white',
                                            'pending'      => 'bg-info text-white',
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
                                        <span class="text-warning fw-medium">⏳ Belum Dikembalikan</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <form action="{{ route('peminjam.transaction.destroy', $item->id) }}" 
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus riwayat peminjaman ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <div class="bg-white rounded-4 shadow p-5 text-center">
                <i class="bi bi-clock-history display-1 text-muted mb-4" style="opacity: 0.2;"></i>
                <h4 class="text-muted mb-3">Belum ada riwayat peminjaman</h4>
                <p class="text-secondary mb-4">Anda belum memiliki riwayat peminjaman buku.</p>
                
                <div class="d-flex gap-2 justify-content-center flex-wrap">
                    <a href="{{ route('peminjam.dashboard') }}" class="btn btn-success">
                        <i class="bi bi-house-door"></i> Kembali ke Dashboard
                    </a>
                    <a href="{{ url()->previous() }}" class="btn btn-primary">
                        <i class="bi bi-arrow-left"></i> Kembali ke Daftar Buku
                    </a>
                </div>
            </div>
        @endif

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        @if(session('success'))
            alert('{{ session('success') }}');
        @endif
        
        @if(session('error'))
            alert('{{ session('error') }}');
        @endif
    </script>
</body>
</html>