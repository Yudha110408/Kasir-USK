@extends('layouts.app')
@section('title', 'Checkout')

@section('content')
<style>
    body.dark-mode .checkout-container {
        background: #1a1a1a !important;
    }

    body.dark-mode .checkout-card {
        background: #2d2d2d !important;
        border-color: #404040 !important;
    }

    body.dark-mode table {
        background: #2d2d2d !important;
    }

    body.dark-mode .table {
        background: #2d2d2d !important;
        color: #fff !important;
    }

    body.dark-mode table td,
    body.dark-mode table th {
        color: #fff !important;
        border-color: #404040 !important;
        background: #2d2d2d !important;
    }

    body.dark-mode table tr {
        background: #2d2d2d !important;
    }

    body.dark-mode table tr.table-success {
        background: #1e4620 !important;
    }

    body.dark-mode table tr.table-success th {
        background: #1e4620 !important;
        color: #fff !important;
    }

    body.dark-mode .card {
        background: #2d2d2d !important;
        border-color: #404040 !important;
    }

    body.dark-mode .card-body {
        background: #2d2d2d !important;
    }

    body.dark-mode .form-label {
        color: #fff !important;
    }

    body.dark-mode .form-control {
        background: #3a3a3a !important;
        border-color: #404040 !important;
        color: #fff !important;
    }

    body.dark-mode h2,
    body.dark-mode h3,
    body.dark-mode h4,
    body.dark-mode h5,
    body.dark-mode h6,
    body.dark-mode p,
    body.dark-mode label {
        color: #fff !important;
    }

    body.dark-mode .text-muted {
        color: #ccc !important;
    }

    /* Kembali button in dark mode */
    body.dark-mode a[style*="background: #f0f0f0"] {
        background: #3a3a3a !important;
        color: #fff !important;
    }

    body.dark-mode a[style*="background: #f0f0f0"]:hover {
        background: #4a4a4a !important;
    }

    /* Light mode text colors */
    body:not(.dark-mode) h2,
    body:not(.dark-mode) h4 {
        color: #333 !important;
    }

    body:not(.dark-mode) table td,
    body:not(.dark-mode) table th {
        color: #333 !important;
    }

    body:not(.dark-mode) .form-label {
        color: #333 !important;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .row {
            flex-direction: column !important;
        }

        .col-md-8,
        .col-md-4 {
            max-width: 100% !important;
            width: 100% !important;
            margin-bottom: 20px !important;
        }

        h2 {
            font-size: 1.3rem !important;
        }

        h4 {
            font-size: 1.1rem !important;
        }

        table {
            font-size: 0.85rem !important;
        }

        table th,
        table td {
            padding: 10px 8px !important;
        }

        .btn-lg {
            padding: 12px 20px !important;
            font-size: 0.95rem !important;
        }
    }

    @media (max-width: 480px) {
        table th:nth-child(2),
        table td:nth-child(2) {
            display: none !important;
        }
    }
</style>
<div class="checkout-container container py-5">
    <a href="{{ route('kasir.pos.index') }}" style="background: #f0f0f0; color: #333; padding: 10px 20px; border: none; border-radius: 6px; text-decoration: none; font-weight: 600; display: inline-block; margin-bottom: 20px; transition: background 0.3s;" onmouseover="this.style.background='#e0e0e0'" onmouseout="this.style.background='#f0f0f0'">
        <i class="fas fa-arrow-left me-2"></i>Kembali
    </a>
    <h2>Pembayaran</h2>

    <div class="row">
        <div class="col-md-8">
            <h4>Rincian Belanja</h4>
            <table class="table">
                @foreach($cart as $id => $item)
                <tr>
                    <td>{{ $item['name'] }}</td>
                    <td>Rp {{ number_format($item['price']) }} × {{ $item['quantity'] }}</td>
                    <td>Rp {{ number_format($item['price'] * $item['quantity']) }}</td>
                </tr>
                @endforeach
                <tr class="table-success">
                    <th colspan="2">Total Belanja</th>
                    <th>Rp {{ number_format($total) }}</th>
                </tr>
            </table>
        </div>

        <div class="col-md-4">
            <div class="checkout-card card">
                <div class="card-body">
                    <form action="{{ route('kasir.pos.checkout') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Uang Dibayar</label>
                            <input type="text" id="paid_display" class="form-control form-control-lg text-end"
                                   required value="{{ number_format($total, 0, ',', '.') }}"
                                   oninput="formatNumber(this)" autocomplete="off">
                            <input type="hidden" name="paid_amount" id="paid_amount" value="{{ $total }}">
                        </div>
                        <button type="submit" class="btn btn-success btn-lg w-100">
                            BAYAR & CETAK STRUK
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function formatNumber(input) {
    // Remove all non-digit characters
    let value = input.value.replace(/\D/g, '');

    // Format with dots as thousand separator
    let formatted = value.replace(/\B(?=(\d{3})+(?!\d))/g, '.');

    // Update display input
    input.value = formatted;

    // Update hidden input with raw number
    document.getElementById('paid_amount').value = value;
}

// Validate before submit
document.querySelector('form').addEventListener('submit', function(e) {
    const paidAmount = parseInt(document.getElementById('paid_amount').value) || 0;
    const total = {{ $total }};

    if (paidAmount < total) {
        e.preventDefault();
        alert('Uang tidak cukup! Kurang Rp ' + (total - paidAmount).toLocaleString('id-ID'));
    }
});
</script>
@endsection

