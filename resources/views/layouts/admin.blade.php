<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin - @yield('title', 'Plutonium Cosplay')</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

    <style>
        :root {
            --primary: #8a2be2;
            --secondary: #4b0082;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            overflow-x: hidden;
        }

        /* ===== SIDEBAR ===== */
        #sidebar {
            width: 250px;
            background: linear-gradient(180deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            z-index: 1000;
            overflow-y: auto;
            transition: all 0.3s;
        }

        .sidebar-header {
            padding: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar-header h3 {
            color: white;
            margin: 0;
            font-size: 1.3rem;
        }

        .components {
            padding: 20px 0;
        }

        .components li {
            list-style: none;
        }

        .components li a {
            padding: 12px 20px;
            display: block;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            border-left: 4px solid transparent;
            transition: all 0.3s;
        }

        .components li a:hover,
        .components li a.active {
            color: white;
            background: rgba(255,255,255,0.1);
            border-left: 4px solid #ffd700;
        }

        .components li a i {
            width: 25px;
        }

        /* ===== MAIN CONTENT ===== */
        #main-content {
            margin-left: 250px;
            min-height: 100vh;
            transition: all 0.3s;
            background-color: #f8f9fa;
        }

        /* ===== NAVBAR ===== */
        .navbar-top {
            background: white;
            border-bottom: 1px solid #dee2e6;
            padding: 15px 20px;
            position: sticky;
            top: 0;
            z-index: 999;
        }

        .btn-toggle {
            background: var(--primary);
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 5px;
        }

        /* ===== CONTENT AREA ===== */
        .content-wrapper {
            padding: 20px;
        }

        /* ===== CARD STYLES ===== */
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            margin-bottom: 20px;
        }

        .card-header {
            background: white;
            border-bottom: 1px solid #e3e6f0;
            padding: 15px 20px;
            font-weight: 600;
        }

        .card-body {
            padding: 20px;
        }

        /* ===== BUTTONS ===== */
        .btn-purple {
            background: linear-gradient(to right, var(--primary), var(--secondary));
            color: white;
            border: none;
        }

        .btn-purple:hover {
            background: linear-gradient(to right, var(--secondary), var(--primary));
            color: white;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            #sidebar {
                margin-left: -250px;
            }

            #sidebar.active {
                margin-left: 0;
            }

            #main-content {
                margin-left: 0;
            }

            #main-content.expanded {
                margin-left: 0;
            }
        }

        /* ===== UTILITIES ===== */
        .sidebar-footer {
            padding: 15px 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
            position: absolute;
            bottom: 0;
            width: 100%;
            background: rgba(0,0,0,0.1);
        }

        .page-header {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 25px;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1);
        }

        /* Fix untuk form elements */
        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.25rem rgba(138, 43, 226, 0.25);
        }

        /* Table styling */
        .table th {
            background-color: #f8f9fa;
            border-top: none;
            font-weight: 600;
        }

        /* Badge styling */
        .badge-published {
            background-color: #28a745;
            color: white;
        }

        .badge-draft {
            background-color: #ffc107;
            color: #212529;
        }
    </style>

    @stack('styles')
</head>
<body>
    <!-- Sidebar -->
    <nav id="sidebar">
        <div class="sidebar-header">
            <h3>
                <i class="bi bi-stars"></i> Plutonium Admin
            </h3>
            <small class="text-white-50">Dashboard Panel</small>
        </div>

        <ul class="components">
            <li>
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            </li>

            @if(auth()->user()->isAdmin())
            <li>
                <a href="{{ route('admin.categories.index') }}" class="{{ request()->is('admin/categories*') ? 'active' : '' }}">
                    <i class="bi bi-tags"></i> Kategori
                </a>
            </li>
            @endif

            <li>
                <a href="{{ route('admin.posts.index') }}" class="{{ request()->is('admin/posts*') ? 'active' : '' }}">
                    <i class="bi bi-file-text"></i> Artikel
                </a>
            </li>

            <li class="mt-4">
                <a href="{{ route('home') }}" target="_blank">
                    <i class="bi bi-eye"></i> Lihat Website
                </a>
            </li>

            <li>
                <form method="POST" action="{{ route('logout') }}" class="px-3 pt-2">
                    @csrf
                    <button type="submit" class="btn btn-outline-light w-100">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </li>
        </ul>

        <div class="sidebar-footer">
            <small class="text-light opacity-75 d-block">
                <strong>{{ auth()->user()->name }}</strong><br>
                <span class="badge bg-warning">{{ ucfirst(auth()->user()->role) }}</span>
            </small>
        </div>
    </nav>

    <!-- Main Content -->
    <div id="main-content">
        <!-- Top Navbar -->
        <nav class="navbar-top">
            <div class="container-fluid px-0">
                <button type="button" id="sidebarToggle" class="btn btn-toggle">
                    <i class="bi bi-list"></i>
                </button>

                <div class="ms-auto">
                    <span class="navbar-text">
                        <i class="bi bi-calendar me-2"></i> {{ now()->format('d F Y') }}
                    </span>
                </div>
            </div>
        </nav>

        <!-- Content Wrapper -->
        <div class="content-wrapper">
            <!-- Notifications -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-4">
                    <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show mb-4">
                    <i class="bi bi-exclamation-triangle me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Page Header -->
            <div class="page-header">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="mb-1">@yield('page-title', 'Dashboard')</h2>
                        <p class="text-muted mb-0">@yield('page-subtitle', '')</p>
                    </div>
                    <div class="page-actions">
                        @yield('page-actions')
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            @yield('content')
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

    <script>
        // Sidebar Toggle
        $(document).ready(function() {
            $('#sidebarToggle').on('click', function() {
                $('#sidebar').toggleClass('active');
                $('#main-content').toggleClass('expanded');

                // Change icon
                const icon = $(this).find('i');
                if (icon.hasClass('bi-list')) {
                    icon.removeClass('bi-list').addClass('bi-x');
                } else {
                    icon.removeClass('bi-x').addClass('bi-list');
                }
            });

            // Auto-dismiss alerts
            setTimeout(function() {
                $('.alert').alert('close');
            }, 5000);
        });

        // Confirm delete function
        window.confirmDelete = function(formId, message = 'Apakah Anda yakin ingin menghapus?') {
            event.preventDefault();

            // Simple native confirm
            if (confirm(message)) {
                document.getElementById(formId).submit();
            }
        };

        // Simple image preview
        window.previewImage = function(input, previewId = 'imagePreview') {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    var previewElement = document.getElementById(previewId);
                    if (previewElement) {
                        previewElement.innerHTML =
                            '<img src="' + e.target.result + '" class="img-fluid rounded mt-2" style="max-height: 200px;">';
                    }
                }
                reader.readAsDataURL(input.files[0]);
            }
        };
    </script>

    @stack('scripts')
</body>
</html>
