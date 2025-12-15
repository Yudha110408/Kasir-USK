@extends('layouts.app')
@section('title', 'Kelola User')

@push('styles')
<style>
    body.dark-mode [data-bg='main'] { background: #1a1a1a !important; }
    body.dark-mode [data-bg='card'] { background: #2d2d2d !important; }
    body.dark-mode [data-text='primary'] { color: #fff !important; }
    body.dark-mode [data-text='secondary'] { color: #ccc !important; }
    body.dark-mode .table { color: #fff !important; }
    body.dark-mode .table thead { background-color: #1e3a8a !important; color: #fff !important; }

    /* Light mode text colors - only when dark mode is NOT active */
    body:not(.dark-mode) [data-text='primary'] { color: #333 !important; }
    body:not(.dark-mode) [data-text='secondary'] { color: #666 !important; }
    body.dark-mode .table { color: #e0e0e0 !important; }
    body.dark-mode .table thead { background-color: #1e3a8a !important; color: #e0e0e0 !important; }
    body.dark-mode .table tbody tr { border-bottom-color: #404040 !important; }
    body.dark-mode .table-striped tbody tr:nth-of-type(odd) { background-color: #2d2d2d !important; }

    .page-header {
        background: white;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        margin-bottom: 25px;
        border: 1px solid #e9ecef;
    }

    .users-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        border: 1px solid #e9ecef;
        overflow: hidden;
    }

    .btn-add {
        background: #007bff;
        border: none;
        padding: 12px 24px;
        border-radius: 6px;
        font-weight: 600;
        color: white;
        transition: all 0.2s ease;
    }

    .btn-add:hover {
        background: #0056b3;
        color: white;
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

        .btn-add {
            width: 100% !important;
            text-align: center !important;
        }

        table {
            font-size: 0.85rem !important;
        }

        table th,
        table td {
            padding: 10px 8px !important;
        }

        table th:nth-child(2),
        table td:nth-child(2) {
            display: none !important;
        }

        table td:last-child {
            display: flex !important;
            flex-direction: column !important;
            gap: 5px !important;
        }

        table td:last-child a,
        table td:last-child form button {
            width: 100% !important;
            font-size: 0.8rem !important;
            padding: 6px 10px !important;
        }
    }
</style>
@endpush

@section('content')
<div data-bg="main" class="container-fluid px-4 py-4" style="background: #f5f5f5; min-height: 100vh;">
    <div data-bg="card" class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary mb-3">
                    <i class="fas fa-arrow-left me-2"></i>Kembali
                </a>
                <h2 data-text="primary" class="mb-2 fw-bold" style="color: #2d3748;">
                    <i class="fas fa-users me-2" style="color: #007bff;"></i>Kelola User
                </h2>
                <p data-text="secondary" class="text-muted mb-0">Manajemen user & kasir</p>
            </div>
            <a href="{{ route('admin.users.create') }}" class="btn-add">
                <i class="fas fa-plus-circle me-2"></i>Tambah User
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div data-bg="card" class="card users-card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead class="table-primary">
                        <tr>
                            <th style="width: 60px;">No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th style="width: 120px;">Role</th>
                            <th style="width: 200px;" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $i => $user)
                        <tr>
                            <td class="fw-bold">{{ $i + 1 }}</td>
                            <td class="fw-semibold">{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                <span class="badge bg-{{ $user->role == 'admin' ? 'primary' : 'success' }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus user ini?')">
                                        <i class="fas fa-trash me-1"></i>Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                <i class="fas fa-users fa-3x mb-3"></i>
                                <p class="mb-0">Belum ada user</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
