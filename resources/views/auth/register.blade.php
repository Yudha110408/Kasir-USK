@extends('layouts.app')

@push('styles')
<style>
    body.dark-mode .register-container { background: #1a1a1a !important; }
    body.dark-mode .register-card { background: #2d2d2d !important; border-color: #404040 !important; }
    body.dark-mode .form-input { background: #3a3a3a !important; border-color: #404040 !important; color: #e0e0e0 !important; }
    body.dark-mode .form-input::placeholder { color: #999 !important; }
    body.dark-mode .form-label { color: #e0e0e0 !important; }
    body.dark-mode .input-icon-style { color: #999 !important; }
    body.dark-mode .login-link-text { color: #e0e0e0 !important; }
</style>
@endpush

@section('content')
<div class="register-container" style="min-height: 80vh; display: flex; align-items: center; justify-content: center; background: #f8f9fa;">
    <div class="row justify-content-center w-100">
        <div class="col-md-5">
            <div class="register-card" style="background: white; border-radius: 12px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1); overflow: hidden; border: 1px solid #e9ecef; width: 100%; max-width: 420px; margin: 0 auto;">
                <div style="background: #007bff; padding: 30px; text-align: center; color: white;">
                    <i class="fas fa-user-plus fa-2x mb-2"></i>
                    <h2 style="font-weight: 700; font-size: 1.8rem; margin-bottom: 8px;">Daftar Akun</h2>
                    <p class="mb-0" style="opacity: 0.75;">Saturn Mart POS System</p>
                </div>

                <div style="padding: 30px;">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label" style="font-weight: 600;">Nama Lengkap</label>
                            <div style="position: relative;">
                                <i class="fas fa-user input-icon-style" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #adb5bd; z-index: 10;"></i>
                                <input id="name" type="text"
                                       class="form-control form-input @error('name') is-invalid @enderror"
                                       style="border: 1px solid #dee2e6; border-radius: 6px; padding: 12px 15px 12px 45px; font-size: 1rem; transition: all 0.2s ease; background: white; color: #333;"
                                       name="name" value="{{ old('name') }}"
                                       placeholder="Masukkan nama lengkap"
                                       required autocomplete="name" autofocus
                                       onfocus="this.style.borderColor='#007bff'; this.style.boxShadow='0 0 0 0.2rem rgba(0, 123, 255, 0.15)';"
                                       onblur="this.style.borderColor='#dee2e6'; this.style.boxShadow='none';">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label" style="font-weight: 600;">Email</label>
                            <div style="position: relative;">
                                <i class="fas fa-envelope input-icon-style" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #adb5bd; z-index: 10;"></i>
                                <input id="email" type="email"
                                       class="form-control form-input @error('email') is-invalid @enderror"
                                       style="border: 1px solid #dee2e6; border-radius: 6px; padding: 12px 15px 12px 45px; font-size: 1rem; transition: all 0.2s ease; background: white; color: #333;"
                                       name="email" value="{{ old('email') }}"
                                       placeholder="Masukkan email"
                                       required autocomplete="email"
                                       onfocus="this.style.borderColor='#007bff'; this.style.boxShadow='0 0 0 0.2rem rgba(0, 123, 255, 0.15)';"
                                       onblur="this.style.borderColor='#dee2e6'; this.style.boxShadow='none';">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label" style="font-weight: 600;">Password</label>
                            <div style="position: relative;">
                                <i class="fas fa-lock input-icon-style" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #adb5bd; z-index: 10;"></i>
                                <input id="password" type="password"
                                       class="form-control form-input @error('password') is-invalid @enderror"
                                       style="border: 1px solid #dee2e6; border-radius: 6px; padding: 12px 15px 12px 45px; font-size: 1rem; transition: all 0.2s ease; background: white; color: #333;"
                                       name="password"
                                       placeholder="Masukkan password"
                                       required autocomplete="new-password"
                                       onfocus="this.style.borderColor='#007bff'; this.style.boxShadow='0 0 0 0.2rem rgba(0, 123, 255, 0.15)';"
                                       onblur="this.style.borderColor='#dee2e6'; this.style.boxShadow='none';">
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="password-confirm" class="form-label" style="font-weight: 600;">Konfirmasi Password</label>
                            <div style="position: relative;">
                                <i class="fas fa-lock input-icon-style" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #adb5bd; z-index: 10;"></i>
                                <input id="password-confirm" type="password"
                                       class="form-control form-input"
                                       style="border: 1px solid #dee2e6; border-radius: 6px; padding: 12px 15px 12px 45px; font-size: 1rem; transition: all 0.2s ease; background: white; color: #333;"
                                       name="password_confirmation"
                                       placeholder="Ulangi password"
                                       required autocomplete="new-password"
                                       onfocus="this.style.borderColor='#007bff'; this.style.boxShadow='0 0 0 0.2rem rgba(0, 123, 255, 0.15)';"
                                       onblur="this.style.borderColor='#dee2e6'; this.style.boxShadow='none';">
                            </div>
                        </div>

                        <button type="submit" class="btn w-100 text-white"
                                style="background: #007bff; border: none; padding: 12px; border-radius: 6px; font-weight: 600; font-size: 1rem; transition: all 0.2s ease;"
                                onmouseover="this.style.background='#0056b3';"
                                onmouseout="this.style.background='#007bff';">
                            <i class="fas fa-user-plus me-2"></i>DAFTAR
                        </button>

                        <div class="login-link-text" style="text-align: center; margin-top: 20px;">
                            Sudah punya akun? <a href="{{ route('login') }}" style="color: #007bff; font-weight: 600; text-decoration: none;" onmouseover="this.style.textDecoration='underline';" onmouseout="this.style.textDecoration='none';">Login di sini</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
