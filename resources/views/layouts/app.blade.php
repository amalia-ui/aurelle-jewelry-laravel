<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Aurelle Jewelry') — Inventory System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --aurelle-bg: #fdf5f7;
            --aurelle-ivory: #fffaf8;
            --aurelle-rose: #b45f7d;
            --aurelle-rose-deep: #8f3f5c;
            --aurelle-rose-soft: #f7e4ea;
            --aurelle-plum: #3d2430;
            --aurelle-muted: #7f626e;
            --aurelle-border: #eed7df;
        }

        body {
            background: radial-gradient(circle at top right, #fcebf0 0%, var(--aurelle-bg) 45%, #fff9f7 100%);
            color: var(--aurelle-plum);
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            min-height: 100vh;
        }

        h1, h2, h3, .brand-title {
            font-family: 'Playfair Display', Georgia, serif;
        }

        .navbar-aurelle {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--aurelle-border);
            box-shadow: 0 4px 20px rgba(143, 63, 92, 0.06);
        }

        .brand-title {
            color: var(--aurelle-rose-deep);
            font-weight: 700;
            letter-spacing: 0.05em;
        }

        .nav-link {
            color: var(--aurelle-muted);
            border-radius: 999px;
            padding: 0.45rem 0.95rem !important;
            transition: all 0.2s ease;
        }

        .nav-link:hover {
            color: var(--aurelle-rose-deep);
            background-color: var(--aurelle-rose-soft);
        }

        .nav-link.active {
            color: #fff !important;
            background: linear-gradient(135deg, var(--aurelle-rose), var(--aurelle-rose-deep));
        }

        .card {
            border: 1px solid var(--aurelle-border);
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(143, 63, 92, 0.06);
            background-color: #fff;
        }

        .card-header {
            background-color: #fcf2f5;
            border-bottom: 1px solid var(--aurelle-border);
            border-top-left-radius: 16px !important;
            border-top-right-radius: 16px !important;
            color: var(--aurelle-rose-deep);
            font-weight: 600;
        }

        .table thead th {
            background-color: #fcf2f5;
            color: var(--aurelle-rose-deep);
            font-weight: 600;
            border-bottom-color: var(--aurelle-border);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--aurelle-rose), var(--aurelle-rose-deep));
            border: none;
            box-shadow: 0 4px 12px rgba(180, 95, 125, 0.28);
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, var(--aurelle-rose-deep), #732f48);
        }

        .btn-outline-primary {
            color: var(--aurelle-rose-deep);
            border-color: var(--aurelle-rose);
        }

        .btn-outline-primary:hover {
            background-color: var(--aurelle-rose);
            border-color: var(--aurelle-rose);
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--aurelle-rose);
            box-shadow: 0 0 0 0.2rem rgba(180, 95, 125, 0.18);
        }

        .pagination .page-link {
            color: var(--aurelle-rose-deep);
        }

        .pagination .page-item.active .page-link {
            background-color: var(--aurelle-rose);
            border-color: var(--aurelle-rose);
            color: #fff;
        }
    </style>
</head>
<body>
    @auth
        <nav class="navbar navbar-expand-lg navbar-aurelle mb-4 sticky-top">
            <div class="container">
                <a class="navbar-brand brand-title d-flex align-items-center gap-2" href="{{ route('dashboard') }}">
                    <i class="bi bi-gem"></i> AURELLE JEWELRY
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="mainNav">
                    <div class="navbar-nav mx-auto gap-1">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active fw-semibold' : '' }}"
                           href="{{ route('dashboard') }}">
                            <i class="bi bi-speedometer2 me-1"></i> Dashboard
                        </a>
                        <a class="nav-link {{ request()->routeIs('products.*') ? 'active fw-semibold' : '' }}"
                           href="{{ route('products.index') }}">
                            <i class="bi bi-box-seam me-1"></i> Produk
                        </a>
                        <a class="nav-link {{ request()->routeIs('categories.*') ? 'active fw-semibold' : '' }}"
                           href="{{ route('categories.index') }}">
                            <i class="bi bi-tags me-1"></i> Kategori
                        </a>
                        <a class="nav-link {{ request()->routeIs('suppliers.*') ? 'active fw-semibold' : '' }}"
                           href="{{ route('suppliers.index') }}">
                            <i class="bi bi-truck me-1"></i> Supplier
                        </a>
                        <a class="nav-link {{ request()->routeIs('stock-movements.*') ? 'active fw-semibold' : '' }}"
                           href="{{ route('stock-movements.index') }}">
                            <i class="bi bi-arrow-left-right me-1"></i> Transaksi Stok
                        </a>
                    </div>

                    <div class="d-flex align-items-center gap-3 mt-2 mt-lg-0">
                        <span class="small text-muted">
                            <i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name }}
                        </span>
                        <form method="POST" action="{{ route('logout') }}" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                <i class="bi bi-box-arrow-right me-1"></i> Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>
    @endauth

    <main class="pb-5">
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
