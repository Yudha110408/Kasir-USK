@extends('layouts.app')
@section('title', 'Laporan Penjualan')

@push('styles')
<style>
    body.dark-mode [data-bg='main'] { background: #1a1a1a !important; }
    body.dark-mode [data-bg='card'] { background: #2d2d2d !important; }
    body.dark-mode [data-text='primary'] { color: #fff !important; }
    body.dark-mode [data-text='secondary'] { color: #ccc !important; }
    body.dark-mode .table { color: #000 !important; }
    body.dark-mode .table thead { background-color: #1e3a8a !important; color: #fff !important; }

    /* Light mode text colors - only when dark mode is NOT active */
    body:not(.dark-mode) [data-text='primary'] { color: #333 !important; }
    body:not(.dark-mode) [data-text='secondary'] { color: #666 !important; }
    body.dark-mode [data-border='card'] { border-color: #404040 !important; }
    body.dark-mode .table { color: #000 !important; }
    body.dark-mode .table thead { background-color: #1e3a8a !important; color: #fff !important; }
    body.dark-mode .table tbody tr { border-bottom-color: #404040 !important; }
    body.dark-mode .table-striped tbody tr:nth-of-type(odd) { background-color: #2d2d2d !important; }
    body.dark-mode .form-control { background-color: #3d3d3d !important; color: #e0e0e0 !important; border-color: #505050 !important; }
    body.dark-mode .form-control::placeholder { color: #8d8d8d !important; }
    body.dark-mode .stats-card { background: #1e3a8a !important; border-color: #2d5eca !important; }
    body.dark-mode .btn-outline-secondary { color: #e0e0e0 !important; border-color: #505050 !important; }
    body.dark-mode .btn-outline-secondary:hover { background-color: #3d3d3d !important; color: #e0e0e0 !important; }

    /* Table dark mode */
    body.dark-mode table tbody tr {
        background: #2d2d2d !important;
        border-color: #404040 !important;
    }

    body.dark-mode table tbody td {
        color: #000 !important;
        border-color: #404040 !important;
    }

    body.dark-mode table tbody tr:hover {
        background: #383838 !important;
    }

    body.dark-mode table tbody tr.table-primary {
        background: #1e3a8a !important;
    }

    body.dark-mode .table-primary {
        background: #1e3a8a !important;
    }

    body.dark-mode .text-success {
        color: #28a745 !important;
    }

    body.dark-mode .text-muted {
        color: #ccc !important;
    }

    body.dark-mode .table-card {
        background: #2d2d2d !important;
        border-color: #404040 !important;
    }

    body.dark-mode .table thead.table-primary th {
        background: #1e3a8a !important;
        color: #fff !important;
        border-color: #2d5eca !important;
    }

    /* Ensure all text in table is visible in light mode */
    body:not(.dark-mode) table tbody td {
        color: #000 !important;
    }

    body:not(.dark-mode) table tbody td strong {
        color: #000 !important;
    }

    body:not(.dark-mode) table tbody td small {
        color: #333 !important;
    }

    /* Ensure all text in table is visible in dark mode */
    body.dark-mode table tbody td strong {
        color: #000 !important;
    }

    body.dark-mode table tbody td small {
        color: #333 !important;
    }

    body.dark-mode .btn-outline-primary {
        color: #007bff !important;
        border-color: #0056b3 !important;
    }

    body.dark-mode .btn-outline-primary:hover {
        background: #0056b3 !important;
        color: #fff !important;
    }

    body.dark-mode i {
        color: inherit !important;
    }

    .filter-card {
        background: white;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        margin-bottom: 25px;
        border: 1px solid #e9ecef;
    }

    .stats-card {
        background: #007bff;
        color: white;
        border-radius: 12px;
        padding: 25px;
        margin-bottom: 25px;
        box-shadow: 0 2px 8px rgba(0, 123, 255, 0.2);
    }

    .table-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        border: 1px solid #e9ecef;
        overflow: hidden;
    }

    .btn-export {
        padding: 10px 20px;
        border-radius: 6px;
        font-weight: 600;
        transition: all 0.2s ease;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .page-header > div {
            flex-direction: column !important;
            gap: 10px !important;
        }

        .page-header h2 {
            font-size: 1.3rem !important;
        }

        .page-header a {
            width: 100% !important;
            text-align: center !important;
        }

        /* Filter form */
        .filter-card .row {
            flex-direction: column !important;
        }

        .filter-card .col-md-3,
        .filter-card .col-md-4 {
            width: 100% !important;
            max-width: 100% !important;
            margin-bottom: 15px !important;
        }

        .btn-export {
            width: 100% !important;
        }

        /* Summary card */
        .stats-card h2 {
            font-size: 1.5rem !important;
        }

        /* Table */
        table {
            font-size: 0.85rem !important;
        }

        table th,
        table td {
            padding: 10px 8px !important;
        }

        table th:nth-child(3),
        table td:nth-child(3),
        table th:nth-child(4),
        table td:nth-child(4) {
            display: none !important;
        }
    }
</style>
@endpush

@section('content')
<div data-bg="main" class="container-fluid px-4 py-4" style="background: #f5f5f5; min-height: 100vh;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary mb-3">
                <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
            <h2 data-text="primary" class="fw-bold mb-2" style="color: #2d3748;">
                <i class="fas fa-chart-bar me-2" style="color: #007bff;"></i>Laporan Penjualan
            </h2>
            <p data-text="secondary" class="text-muted mb-0">Laporan transaksi dan penjualan</p>
        </div>
    </div>

    <!-- Filter -->
    <div data-bg="card" class="filter-card">
        <h5 data-text="primary" class="fw-bold mb-3">Filter Laporan</h5>
        <form method="GET" action="{{ route('admin.reports.index') }}" class="row g-3">
            <div class="col-md-4">
                <label data-text="primary" class="form-label fw-semibold">Tanggal Mulai</label>
                <input type="date" name="start_date" class="form-control" value="{{ $startDate }}">
            </div>
            <div class="col-md-4">
                <label data-text="primary" class="form-label fw-semibold">Tanggal Akhir</label>
                <input type="date" name="end_date" class="form-control" value="{{ $endDate }}">
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary me-2">
                    <i class="fas fa-search me-2"></i>Tampilkan
                </button>
                <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-redo me-2"></i>Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Total Penjualan -->
    <div class="stats-card">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h6 class="mb-2 opacity-75">Total Penjualan</h6>
                <h2 class="mb-0 fw-bold">Rp {{ number_format($totalSales) }}</h2>
                <small class="opacity-75">{{ $transactions->count() }} transaksi</small>
            </div>
            <div>
                <i class="fas fa-money-bill-wave fa-4x opacity-25"></i>
            </div>
        </div>
    </div>

    <!-- Export Buttons -->
    <div class="mb-3">
        <form method="GET" action="{{ route('admin.reports.pdf') }}" class="d-inline">
            @if($startDate)
                <input type="hidden" name="start_date" value="{{ $startDate }}">
            @endif
            @if($endDate)
                <input type="hidden" name="end_date" value="{{ $endDate }}">
            @endif
            <!-- <button type="submit" class="btn btn-danger btn-export me-2">
                <i class="fas fa-file-pdf me-2"></i>Export PDF
            </button> -->
        </form>

        <form method="GET" action="{{ route('admin.reports.excel') }}" class="d-inline">
            @if($startDate)
                <input type="hidden" name="start_date" value="{{ $startDate }}">
            @endif
            @if($endDate)
                <input type="hidden" name="end_date" value="{{ $endDate }}">
            @endif
            <!-- <button type="submit" class="btn btn-success btn-export">
                <i class="fas fa-file-excel me-2"></i>Export Excel
            </button> -->
        </form>
    </div>

    <!-- Tabel Transaksi -->
    <div data-bg="card" class="table-card">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>No. Transaksi</th>
                        <th>Kasir</th>
                        <th>Items</th>
                        <th>Total</th>
                        <!-- <th>Aksi</th> -->
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $i => $trx)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ \Carbon\Carbon::parse($trx->transaction_date)->format('d/m/Y H:i') }}</td>
                        <td><strong>#{{ str_pad($trx->id, 6, '0', STR_PAD_LEFT) }}</strong></td>
                        <td>{{ $trx->user->name }}</td>
                        <td>{{ $trx->items->count() }} item</td>
                        <td class="fw-bold text-success">Rp {{ number_format($trx->total_amount) }}</td>
                        <td>
                            <!-- <a href="{{ route('admin.transactions.receipt', $trx) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-receipt"></i> Struk
                            </a> -->
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            <i class="fas fa-inbox fa-3x mb-3"></i>
                            <p class="mb-0">Tidak ada data transaksi</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
