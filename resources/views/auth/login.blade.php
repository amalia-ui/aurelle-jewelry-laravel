@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center align-items-center" style="min-height: 82vh;">
        <div class="col-lg-9 col-xl-8">
            <div class="card border-0 overflow-hidden shadow-lg" style="border-radius: 22px;">
                <div class="row g-0">
                    {{-- Panel Kiri: Editorial Luxury Blush Pink --}}
                    <div class="col-md-5 d-flex flex-column justify-content-between p-4 p-md-5 text-white"
                         style="background: linear-gradient(155deg, #c76f8e 0%, #9b4867 55%, #6e2d46 100%);">
                        <div>
                            <div class="text-uppercase small fw-semibold mb-2" style="letter-spacing: 0.18em; opacity: 0.88;">
                                Luxury Boutique
                            </div>
                            <h1 class="h2 fw-bold mb-3" style="font-family: 'Playfair Display', Georgia, serif;">
                                Aurelle Jewelry
                            </h1>
                            <p class="small mb-0" style="opacity: 0.9; line-height: 1.65;">
                                Sistem Manajemen Inventory untuk memantau koleksi perhiasan, stok minimum, supplier, dan transaksi harian.
                            </p>
                        </div>

                        <div class="mt-4 p-3 rounded-3" style="background: rgba(255, 255, 255, 0.14); backdrop-filter: blur(6px);">
                            <div class="small fw-semibold mb-1">Akun Demo:</div>
                            <div class="small" style="opacity: 0.95;">
                                Email: <code>admin@aurelle.test</code><br>
                                Sandi: <code>admin123</code>
                            </div>
                        </div>
                    </div>

                    {{-- Panel Kanan: Form Login --}}
                    <div class="col-md-7 p-4 p-md-5" style="background-color: #fffaf8;">
                        <div class="mb-4">
                            <h2 class="h4 fw-bold mb-1" style="color: #4a2433;">Masuk ke Workspace</h2>
                            <p class="text-muted small mb-0">Silakan masukkan email dan kata sandi Anda.</p>
                        </div>

                        <x-alert />

                        <form method="POST" action="{{ route('login.process') }}">
                            @csrf

                            <div class="mb-3">
                                <label for="email" class="form-label fw-medium">Email</label>
                                <input id="email"
                                       type="email"
                                       name="email"
                                       class="form-control form-control-lg @error('email') is-invalid @enderror"
                                       value="{{ old('email') }}"
                                       placeholder="admin@aurelle.test"
                                       required
                                       autofocus>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label fw-medium">Kata Sandi</label>
                                <div class="input-group input-group-lg">
                                    <input id="password"
                                           type="password"
                                           name="password"
                                           class="form-control @error('password') is-invalid @enderror"
                                           placeholder="Masukkan kata sandi"
                                           required>
                                    <button class="btn btn-outline-secondary"
                                            type="button"
                                            id="togglePassword"
                                            aria-label="Tampilkan kata sandi">
                                        <i class="bi bi-eye" id="toggleIcon"></i>
                                    </button>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember" @checked(old('remember'))>
                                    <label class="form-check-label small text-muted" for="remember">
                                        Ingat saya
                                    </label>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary btn-lg w-100 fw-semibold">
                                Masuk Sekarang
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('togglePassword')?.addEventListener('click', function () {
        const input = document.getElementById('password');
        const icon = document.getElementById('toggleIcon');
        if (!input || !icon) return;

        const isHidden = input.type === 'password';
        input.type = isHidden ? 'text' : 'password';
        icon.className = isHidden ? 'bi bi-eye-slash' : 'bi bi-eye';
    });
</script>
@endsection
