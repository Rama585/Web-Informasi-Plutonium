<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Plutonium Cosplay Palu')</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #8a2be2;
            --secondary: #4b0082;
            --accent: #ff6b6b;
        }

        body {
            font-family: 'Poppins', sans-serif;
            padding-top: 56px;
            background-color: #f8f9fa;
        }

        .navbar {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
        }

        .navbar-brand i {
            color: #ffd700;
        }

        .nav-link {
            font-weight: 500;
            color: rgba(255,255,255,0.9) !important;
            transition: color 0.3s;
        }

        .nav-link:hover {
            color: #ffd700 !important;
        }

        .hero-section {
            background: linear-gradient(rgba(138, 43, 226, 0.9), rgba(75, 0, 130, 0.9)),
                        url('https://images.unsplash.com/photo-1531259683007-016a7b628fc3?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 100px 0;
            margin-bottom: 50px;
            border-radius: 0 0 20px 20px;
        }

        .card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.15);
        }

        .card-img-top {
            height: 200px;
            object-fit: cover;
        }

        .category-badge {
            background: linear-gradient(to right, var(--primary), var(--secondary));
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.8rem;
            text-decoration: none;
            display: inline-block;
            margin-bottom: 10px;
        }

        .category-badge:hover {
            opacity: 0.9;
            color: white;
        }

        .footer {
            background: #2c3e50;
            color: white;
            padding: 50px 0;
            margin-top: 80px;
        }

        .badge-published {
            background-color: #28a745;
        }

        .badge-draft {
            background-color: #ffc107;
        }

        /* Admin Styles */
        .admin-sidebar {
            min-height: calc(100vh - 56px);
            background: #f8f9fa;
            border-right: 1px solid #dee2e6;
            padding: 20px 0;
        }

        .sidebar-link {
            padding: 12px 20px;
            color: #495057;
            text-decoration: none;
            display: block;
            border-radius: 8px;
            margin: 5px 10px;
            transition: all 0.3s;
        }

        .sidebar-link:hover {
            background: var(--primary);
            color: white;
        }

        .sidebar-link.active {
            background: linear-gradient(to right, var(--primary), var(--secondary));
            color: white;
        }

        .sidebar-link i {
            width: 20px;
            margin-right: 10px;
        }

        .admin-content {
            padding: 30px;
            background: white;
            min-height: calc(100vh - 56px);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-section {
                padding: 60px 0;
            }

            .admin-sidebar {
                min-height: auto;
                border-right: none;
                border-bottom: 1px solid #dee2e6;
            }
        }

        .btn-purple {
            background: linear-gradient(to right, var(--primary), var(--secondary));
            color: white;
            border: none;
        }

        .btn-purple:hover {
            background: linear-gradient(to right, var(--secondary), var(--primary));
            color: white;
        }

        .pagination .page-link {
            color: var(--primary);
        }

        .pagination .page-item.active .page-link {
            background-color: var(--primary);
            border-color: var(--primary);
        }
    </style>

    @stack('styles')
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i img src="data:image/jpeg;base64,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"></i> Plutonium Cosplay
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ route('home') }}">
                            <i class="bi bi-house-door"></i> Beranda
                        </a>
                    </li>

                    <!-- Categories Dropdown -->
                    @php
                        $categories = \App\Models\Category::withCount(['posts' => function($q) {
                            $q->where('status', 'published');
                        }])->get();
                    @endphp

                    @if($categories->count() > 0)
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-grid"></i> Kategori
                        </a>
                        <ul class="dropdown-menu">
                            @foreach($categories as $category)
                                @if($category->posts_count > 0)
                                <li>
                                    <a class="dropdown-item" href="{{ route('category', $category->slug) }}">
                                        {{ $category->name }}
                                        <span class="badge bg-primary float-end">{{ $category->posts_count }}</span>
                                    </a>
                                </li>
                                @endif
                            @endforeach
                        </ul>
                    </li>
                    @endif

                    <!-- Search Form -->
                    <li class="nav-item">
                        <form class="d-flex" action="{{ route('search') }}" method="GET">
                            <div class="input-group">
                                <input type="text" class="form-control form-control-sm"
                                       placeholder="Cari artikel..." name="q" value="{{ request('q') }}">
                                <button class="btn btn-outline-light btn-sm" type="submit">
                                    <i class="bi bi-search"></i>
                                </button>
                            </div>
                        </form>
                    </li>

                    <!-- Auth Links -->
                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle"></i> {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                                    <i class="bi bi-speedometer2"></i> Dashboard
                                </a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            <i class="bi bi-box-arrow-right"></i> Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">
                                <i class="bi bi-box-arrow-in-right"></i> Login
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5><i class="bi bi-stars"></i> Plutonium Cosplay</h5>
                    <p>Komunitas cosplay terbesar di Palu. Berbagi passion, kreativitas, dan kebahagiaan melalui seni cosplay.</p>
                </div>
                <div class="col-md-4">
                    <h5>Kontak Kami</h5>
                    <p><i class="bi bi-geo-alt"></i> Jl. Cosplay No. 123, Palu, Sulawesi Tengah</p>
                    <p><i class="bi bi-envelope"></i> info@plutonium-cosplay.com</p>
                    <p><i class="bi bi-instagram"></i> @plutoniumcosplaypalu</p>
                </div>
                <div class="col-md-4">
                    <h5>Link Cepat</h5>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('home') }}" class="text-light text-decoration-none">Beranda</a></li>
                        @foreach($categories->take(5) as $category)
                            <li><a href="{{ route('category', $category->slug) }}" class="text-light text-decoration-none">
                                {{ $category->name }}
                            </a></li>
                        @endforeach
                        @guest
                            <li><a href="{{ route('login') }}" class="text-light text-decoration-none">Admin Login</a></li>
                        @endguest
                    </ul>
                </div>
            </div>
            <hr class="bg-light">
            <div class="text-center">
                <p>&copy; {{ date('Y') }} Plutonium Cosplay Palu. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- SweetAlert2 (optional) -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // Auto-dismiss alerts
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(function() {
                var alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
                alerts.forEach(function(alert) {
                    var bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                });
            }, 5000);
        });

        // Confirm before delete
        function confirmDelete(formId, message = 'Apakah Anda yakin ingin menghapus?') {
            event.preventDefault();
            Swal.fire({
                title: 'Konfirmasi',
                text: message,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(formId).submit();
                }
            });
        }
    </script>

    @stack('scripts')
</body>
</html>
