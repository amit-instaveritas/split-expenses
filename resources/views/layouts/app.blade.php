<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Ventura Finance')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e9ecef 100%);
            color: #2c3e50;
        }

        /* Navbar Styling */
        .navbar {
            background: linear-gradient(135deg, #0066ff 0%, #003d99 100%) !important;
            box-shadow: 0 2px 12px rgba(0, 102, 255, 0.15);
            border-bottom: 1px solid rgba(0, 102, 255, 0.1);
            padding: 1rem 0;
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 700;
            color: #fff !important;
            letter-spacing: -0.5px;
        }

        .navbar-brand .brand-icon {
            display: inline-block;
            width: 32px;
            height: 32px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            margin-right: 8px;
            text-align: center;
            line-height: 32px;
        }

        .nav-link {
            font-weight: 600;
            margin: 0 12px;
            padding: 0.5rem 0 !important;
            transition: all 0.3s ease;
            position: relative;
            font-size: 0.95rem;
        }

        .nav-link:hover {
            opacity: 0.9;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            right: 0;
            height: 3px;
            background: #fff;
            opacity: 0;
            transition: opacity 0.3s ease;
            border-radius: 2px;
        }

        .nav-link.active::after,
        .nav-link:hover::after {
            opacity: 1;
        }

        .nav-link.active {
            font-weight: 700;
        }

        /* Navbar Toggler Styling */
        .navbar-toggler {
            border: none;
            padding: 0.25rem 0.75rem;
        }

        .navbar-toggler:focus {
            box-shadow: 0 0 0 0.25rem rgba(255, 255, 255, 0.25);
            outline: none;
        }

        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255, 255, 255, 0.95%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2.5' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }

        /* Responsive Navbar */
        @media (max-width: 991.98px) {
            .navbar {
                padding: 0.75rem 0;
            }

            .navbar-brand {
                font-size: 1.3rem;
            }

            .nav-link {
                margin: 8px 0;
                padding: 0.5rem 0 !important;
            }

            .navbar-collapse {
                margin-top: 1rem;
                padding-top: 1rem;
                border-top: 1px solid rgba(255, 255, 255, 0.1);
            }

            .navbar-nav {
                flex-direction: column;
            }

            .nav-item {
                margin: 4px 0;
            }

            .nav-link::after {
                display: none;
            }

            .nav-link.active {
                background: rgba(255, 255, 255, 0.1);
                border-radius: 6px;
                padding: 0.5rem 0.75rem !important;
            }
        }

        @media (max-width: 575.98px) {
            .navbar-brand {
                font-size: 1.1rem;
            }

            .navbar-brand .brand-icon {
                width: 28px;
                height: 28px;
                line-height: 28px;
                margin-right: 6px;
            }

            .nav-link {
                font-size: 0.9rem;
                margin: 6px 0;
            }

            .dropdown-menu {
                position: static;
                float: none;
                width: 100%;
                margin: 0;
                padding: 0.5rem 0;
                border: none;
                box-shadow: none;
                background-color: rgba(0, 0, 0, 0.1);
                margin-top: 0.5rem;
            }

            .dropdown-item {
                color: #fff;
                padding: 0.75rem 1.5rem;
            }

            .dropdown-item:hover {
                background-color: rgba(255, 255, 255, 0.1);
                color: #fff;
            }
        }

        .dropdown-menu {
            border: 1px solid #e0e6f2;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
            border-radius: 8px;
            margin-top: 8px;
            padding: 8px 0;
            min-width: 200px;
        }

        .dropdown-item {
            padding: 10px 16px;
            transition: all 0.2s ease;
            color: #2c3e50;
            font-weight: 500;
        }

        .dropdown-item:hover {
            background-color: #f0f4ff;
            color: #0066ff;
        }

        .dropdown-item.active,
        .dropdown-item:active {
            background-color: #f0f4ff;
            color: #0066ff;
        }

        /* Main Container */
        .main-container {
            min-height: 100vh;
            padding-top: 2rem;
            padding-bottom: 2rem;
        }

        /* Alert Styling */
        .alert {
            border: none;
            border-left: 4px solid;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .alert-success {
            background-color: #f0fdf4;
            border-left-color: #10b981;
            color: #065f46;
        }

        .alert-danger {
            background-color: #fef2f2;
            border-left-color: #ef4444;
            color: #7f1d1d;
        }

        .alert-info {
            background-color: #f0f9ff;
            border-left-color: #0066ff;
            color: #003d99;
        }

        /* Button Styling */
        .btn-primary {
            background: linear-gradient(135deg, #0066ff 0%, #003d99 100%);
            border: none;
            font-weight: 600;
            padding: 10px 20px;
            border-radius: 8px;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0, 102, 255, 0.2);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 102, 255, 0.3);
            color: #fff;
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .btn-secondary {
            background-color: #e9ecef;
            border: none;
            color: #2c3e50;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            background-color: #dee2e6;
            color: #2c3e50;
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 0.875rem;
        }

        /* Card Styling */
        .card {
            border: 1px solid #e0e6f2;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
            transition: all 0.3s ease;
            background: #fff;
        }

        .card:hover {
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.08);
            transform: translateY(-2px);
        }

        .card-header {
            background: linear-gradient(135deg, rgba(0, 102, 255, 0.08) 0%, rgba(0, 61, 153, 0.08) 100%);
            border-bottom: 1px solid #e0e6f2;
            border-radius: 12px 12px 0 0 !important;
            padding: 1.25rem;
            font-weight: 700;
            color: #003d99;
        }

        .card-body {
            padding: 1.5rem;
        }

        /* Nav Tabs */
        .nav-tabs {
            border-bottom: 2px solid #e0e6f2;
            gap: 1.5rem;
        }

        .nav-tabs .nav-link {
            border: none;
            color: #8b92a0;
            font-weight: 600;
            padding: 0.75rem 0.5rem;
            position: relative;
            border-bottom: 3px solid transparent;
            margin-bottom: -2px;
            transition: all 0.3s ease;
        }

        .nav-tabs .nav-link:hover {
            border-bottom-color: #0066ff;
            color: #0066ff;
        }

        .nav-tabs .nav-link.active {
            border-bottom-color: #0066ff;
            color: #0066ff;
            background: none;
            font-weight: 700;
        }

        .tab-content {
            background: #fff;
            border: 1px solid #e0e6f2;
            border-top: none;
            border-radius: 0 0 12px 12px;
            padding: 2rem;
            margin-top: -2px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
        }

        .tab-pane {
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        /* List Group */
        .list-group-item {
            border: 1px solid #e0e6f2;
            border-radius: 8px;
            margin-bottom: 8px;
            padding: 1rem;
            transition: all 0.3s ease;
        }

        .list-group-item:hover {
            background-color: #f8faff;
            border-color: #0066ff;
        }

        .list-group-item:last-child {
            margin-bottom: 0;
        }

        /* Badge Styling */
        .badge {
            padding: 6px 12px;
            font-size: 0.75rem;
            font-weight: 700;
            border-radius: 6px;
        }

        .badge.bg-primary {
            background-color: #0066ff !important;
            color: #fff !important;
        }

        .badge.bg-success {
            background-color: #10b981 !important;
            color: #fff !important;
        }

        .badge.bg-warning {
            background-color: #f59e0b !important;
            color: #fff !important;
        }

        .badge.bg-danger {
            background-color: #ef4444 !important;
            color: #fff !important;
        }

        .badge.bg-secondary {
            background-color: #6c757d !important;
            color: #fff !important;
        }

        .badge.bg-info {
            background-color: #0ea5e9 !important;
            color: #fff !important;
        }

        .badge.bg-light {
            background-color: #f8f9fa !important;
            color: #2c3e50 !important;
        }

        /* Modal Styling */
        .modal-content {
            border: 1px solid #e0e6f2;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.12);
        }

        .modal-header {
            border-bottom: 1px solid #e0e6f2;
            padding: 1.5rem;
            background: linear-gradient(135deg, rgba(0, 102, 255, 0.06) 0%, rgba(0, 61, 153, 0.06) 100%);
        }

        .modal-header .modal-title {
            font-weight: 700;
            color: #003d99;
        }

        .modal-body {
            padding: 1.5rem;
        }

        .modal-footer {
            border-top: 1px solid #e0e6f2;
            padding: 1.5rem;
            background: #f8f9fa;
        }

        /* Form Control Styling */
        .form-label {
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
        }

        .form-control,
        .form-select {
            border: 1px solid #e0e6f2;
            border-radius: 8px;
            padding: 0.75rem 1rem;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            background-color: #fff;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #0066ff;
            box-shadow: 0 0 0 3px rgba(0, 102, 255, 0.1);
            background-color: #fff;
        }

        .form-check-input {
            width: 20px;
            height: 20px;
            border: 2px solid #e0e6f2;
            border-radius: 4px;
            transition: all 0.3s ease;
        }

        .form-check-input:checked {
            background-color: #0066ff;
            border-color: #0066ff;
        }

        .form-check-label {
            margin-left: 0.5rem;
            font-weight: 500;
            color: #2c3e50;
        }

        /* Text Utilities */
        .text-muted {
            color: #6c757d !important;
        }

        .fw-bold {
            font-weight: 700;
        }

        /* Loading State */
        .spinner-border {
            border-color: rgba(0, 102, 255, 0.2);
            border-right-color: #0066ff;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('dashboard') }}">
                <span class="brand-icon">💙</span>
                Ventura Finance
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                            <i class="fas fa-home me-2"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('groups.*') ? 'active' : '' }}" href="{{ route('groups.index') }}">
                            <i class="fas fa-users me-2"></i>Groups
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle me-2"></i>{{ auth()->user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                            <li>
                                <a class="dropdown-item {{ request()->routeIs('profile.*') ? 'active' : '' }}"
                                   href="{{ route('profile.show') }}">
                                    <i class="fas fa-cog me-2"></i>Profile Settings
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="dropdown-item" style="border:none;background:none;cursor:pointer;">
                                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="main-container">
        <div class="container-fluid">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('info'))
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <i class="fas fa-info-circle me-2"></i>
                    {{ session('info') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
