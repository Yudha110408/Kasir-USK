@extends('layouts.app')

@section('title', 'Dashboard Kasir')

@section('content')
<style>
    /* Dark Mode */
    body.dark-mode [data-section='dashboard'] { background: #1a1a1a !important; }
    body.dark-mode [data-section='dashboard'] h2 { color: #fff !important; }
    body.dark-mode [data-section='dashboard'] p { color: #ccc !important; }
    body.dark-mode [data-section='card'] { background: #2d2d2d !important; border-color: #404040 !important; }
    body.dark-mode [data-section='card'] h3 { color: #fff !important; }
    body.dark-mode [data-section='card'] p { color: #ccc !important; }
    body.dark-mode [data-section='stats'] { background: #2d2d2d !important; }
    body.dark-mode [data-section='stats'] h1 { color: #fff !important; }

    /* Light Mode */
    body:not(.dark-mode) [data-section='dashboard'] h2 { color: #333 !important; }
    body:not(.dark-mode) [data-section='dashboard'] p { color: #666 !important; }
    body:not(.dark-mode) [data-section='card'] h3 { color: #333 !important; }
    body:not(.dark-mode) [data-section='card'] p { color: #666 !important; }

    /* Responsive */
    @media (max-width: 768px) {
        div[style*="grid-template-columns: repeat"] {
            grid-template-columns: 1fr !important;
        }

        div[style*="display: flex"][style*="gap: 20px"] {
            flex-direction: column !important;
        }

        h2 { font-size: 1.5rem !important; }
    }
</style>

<div data-section="dashboard" style="background: #f5f5f5; min-height: 100vh; padding: 30px 20px;">
    <div style="max-width: 1200px; margin: 0 auto;">

        <!-- Welcome Section -->
        <div style="margin-bottom: 40px;">
            <h2 style="color: #333; font-size: 2rem; font-weight: 700; margin-bottom: 10px;">
                <i class="fas fa-home" style="margin-right: 12px; color: #007bff;"></i>Dashboard Kasir
            </h2>
            <p style="color: #666; font-size: 0.95rem; margin-bottom: 0;">
                <i class="fas fa-user-circle" style="margin-right: 6px;"></i>Selamat datang, <strong>{{ auth()->user()->name }}</strong>
            </p>
            <p style="color: #999; font-size: 0.85rem; margin-bottom: 0;">
                <i class="fas fa-calendar" style="margin-right: 6px;"></i>{{ now()->format('l, d F Y • H:i') }} WIB
            </p>
        </div>

        <!-- Main Button -->
        <div style="margin-bottom: 40px;">
            <a href="{{ route('kasir.pos.index') }}" style="background: #28a745; color: white; padding: 18px 40px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 1.1rem; display: inline-block; box-shadow: 0 2px 8px rgba(40, 167, 69, 0.3); transition: all 0.3s ease;"
               onmouseover="this.style.background='#218838'; this.style.boxShadow='0 4px 12px rgba(40, 167, 69, 0.5)';"
               onmouseout="this.style.background='#28a745'; this.style.boxShadow='0 2px 8px rgba(40, 167, 69, 0.3)';">
                <i class="fas fa-shopping-cart" style="margin-right: 10px;"></i>Mulai Transaksi
            </a>
        </div>

        <!-- Quick Stats -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 40px;">

            <!-- Stat Card 1 -->
            <div data-section="stats" style="background: white; border-radius: 8px; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); border-left: 4px solid #007bff;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                    <div>
                        <p style="color: #666; font-size: 0.9rem; margin-bottom: 8px; font-weight: 500;">Status Sistem</p>
                        <h1 style="color: #007bff; font-weight: 700; font-size: 1.8rem; margin-bottom: 4px;">Aktif</h1>
                        <small style="color: #999; font-size: 0.85rem;">Siap melayani</small>
                    </div>
                    <div style="background: #e3f2fd; border-radius: 8px; padding: 12px 16px;">
                        <i class="fas fa-check-circle" style="color: #007bff; font-size: 1.5rem;"></i>
                    </div>
                </div>
            </div>

            <!-- Stat Card 2 -->
            <div data-section="stats" style="background: white; border-radius: 8px; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); border-left: 4px solid #28a745;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                    <div>
                        <p style="color: #666; font-size: 0.9rem; margin-bottom: 8px; font-weight: 500;">Produk Tersedia</p>
                        <h1 style="color: #28a745; font-weight: 700; font-size: 1.8rem; margin-bottom: 4px;">Ready</h1>
                        <small style="color: #999; font-size: 0.85rem;">Semua stok tersedia</small>
                    </div>
                    <div style="background: #e8f5e9; border-radius: 8px; padding: 12px 16px;">
                        <i class="fas fa-box" style="color: #28a745; font-size: 1.5rem;"></i>
                    </div>
                </div>
            </div>

            <!-- Stat Card 3 -->
            <div data-section="stats" style="background: white; border-radius: 8px; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); border-left: 4px solid #dc3545;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                    <div>
                        <p style="color: #666; font-size: 0.9rem; margin-bottom: 8px; font-weight: 500;">Performa</p>
                        <h1 style="color: #dc3545; font-weight: 700; font-size: 1.8rem; margin-bottom: 4px;">Optimal</h1>
                        <small style="color: #999; font-size: 0.85rem;">Sistem berjalan normal</small>
                    </div>
                    <div style="background: #ffebee; border-radius: 8px; padding: 12px 16px;">
                        <i class="fas fa-lightning-bolt" style="color: #dc3545; font-size: 1.5rem;"></i>
                    </div>
                </div>
            </div>

        </div>

      

        </div>

    </div>
</div>

@endsection
