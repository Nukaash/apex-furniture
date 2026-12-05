<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Apex Custom Furniture & Commercial Interiors')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @stack('styles')
</head>
<body class="bg-light">
    @auth
    @php
        $user = Auth::user();
        $role = strtolower($user->role ?? 'client');
        $initials = collect(explode(' ', trim($user->name)))
            ->filter()
            ->take(2)
            ->map(fn ($part) => strtoupper(mb_substr($part, 0, 1)))
            ->implode('') ?: 'AP';
    @endphp

    <div class="d-flex min-vh-100">
        <!-- Dark Charcoal Sidebar -->
        <aside id="apexSidebar" class="offcanvas-lg offcanvas-start bg-dark text-white flex-shrink-0" style="width: 260px;" tabindex="-1">
    <div class="offcanvas-header">
        <span class="fw-bold text-white">APEX INTERIORS</span>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" data-bs-target="#apexSidebar"></button>
    </div>

    <div class="offcanvas-body bg-dark text-white d-flex flex-column p-3 h-100">
        <!-- Brand Logo -->
        <div class="d-none d-lg-flex align-items-center gap-2 pb-3 mb-3">
            <svg width="36" height="36" viewBox="0 0 42 42" fill="none" xmlns="http://w3.org">
                <rect width="42" height="42" rx="8" fill="#2b3035"/>
                <path d="M21 9L32 29H27.2L21 17.5L14.8 29H10L21 9Z" fill="#f59e0b"/>
                <rect x="14" y="25" width="14" height="3" fill="#ffffff"/>
            </svg>
            <div>
                <div class="fw-bold lh-1 text-white">APEX INTERIORS</div>
                <small class="text-white-50" style="font-size: 0.72rem;">Custom Furniture Ltd</small>
            </div>
        </div>

        <!-- 6-Role Navigation (Font Awesome 6 Icons) -->
        <ul class="nav nav-pills flex-column gap-1 mb-auto">
            <li class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link text-white {{ request()->routeIs('dashboard') ? 'active bg-warning text-dark fw-semibold' : '' }}">
                    <i class="fa-solid fa-gauge me-2"></i>Dashboard
                </a>
            </li>

            @if ($role === 'admin')
                <li class="nav-item">
                    <a href="{{ route('categories.index') }}" class="nav-link text-white {{ request()->routeIs('categories.*') ? 'active bg-warning text-dark fw-semibold' : '' }}">
                        <i class="fa-solid fa-tags me-2"></i>Product Categories
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('employees.index') }}" class="nav-link text-white {{ request()->routeIs('employees.*') ? 'active bg-warning text-dark fw-semibold' : '' }}">
                        <i class="fa-solid fa-id-badge me-2"></i>Employees
                    </a>
                </li>
            @endif

            @if (in_array($role, ['admin', 'sales_manager', 'designer', 'craftsman'], true))
                <li class="nav-item">
                    <a href="{{ route('materials.index') }}" class="nav-link text-white">
                        <i class="fa-solid fa-boxes-stacked me-2"></i>Inventory Materials
                    </a>
                </li>
            @endif

            @if (in_array($role, ['admin', 'sales_manager'], true))
                <li class="nav-item">
                    <a href="{{ route('clients.index') }}" class="nav-link text-white">
                        <i class="fa-solid fa-building me-2"></i>Clients
                    </a>
                </li>
            @endif

            @if (in_array($role, ['admin', 'sales_manager', 'designer', 'craftsman', 'client'], true))
                <li class="nav-item">
                    <a href="{{ route('orders.index') }}" class="nav-link text-white">
                        <i class="fa-solid fa-clipboard-list me-2"></i>Custom Orders
                    </a>
                </li>
            @endif

            @if (in_array($role, ['admin', 'sales_manager', 'craftsman'], true))
                <li class="nav-item">
                    <a href="{{ route('schedules.index') }}" class="nav-link text-white">
                        <i class="fa-solid fa-calendar-days me-2"></i>Production Schedule
                    </a>
                </li>
            @endif

            @if (in_array($role, ['admin', 'accountant', 'client'], true))
                <li class="nav-item">
                    <a href="{{ route('invoices.index') }}" class="nav-link text-white">
                        <i class="fa-solid fa-file-invoice-dollar me-2"></i>Invoices
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('payments.index') }}" class="nav-link text-white">
                        <i class="fa-solid fa-money-bill-wave me-2"></i>Payments
                    </a>
                </li>
            @endif

            @if (in_array($role, ['admin', 'sales_manager', 'accountant'], true))
                <li class="nav-item">
                    <a href="{{ route('reports.index') }}" class="nav-link text-white">
                        <i class="fa-solid fa-chart-line me-2"></i>Reports
                    </a>
                </li>
            @endif

            <li class="nav-item">
                <a href="{{ route('profile.edit') }}" class="nav-link text-white {{ request()->routeIs('profile.*') ? 'active bg-warning text-dark fw-semibold' : '' }}">
                    <i class="fa-solid fa-gear me-2"></i>Settings
                </a>
            </li>
        </ul>

        <!-- Sidebar Sign Out Button -->
        <div class="pt-3">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-warning btn-sm w-100 fw-semibold">
                    <i class="fa-solid fa-right-from-bracket me-1"></i>Sign Out
                </button>
            </form>
        </div>
    </div>
</aside>


        <!-- Main Content Wrapper -->
        <div class="flex-grow-1 d-flex flex-column min-w-0">
            <header class="navbar bg-white border-bottom px-3 px-lg-4 sticky-top">
                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-outline-secondary btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#apexSidebar">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <h1 class="h5 mb-0 fw-bold text-dark">@yield('header', 'Operations Dashboard')</h1>
                </div>

                <!-- Top-Right Avatar & Role Dropdown -->
                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center gap-2 text-decoration-none text-dark dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                        @if ($user->avatar)
                            <img src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar" class="rounded-circle object-fit-cover border" width="36" height="36">
                        @else
                            <span class="rounded-circle bg-warning text-dark fw-bold d-inline-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                                {{ $initials }}
                            </span>
                        @endif
                        <div class="d-none sm-block text-start">
                            <div class="small fw-semibold lh-1">{{ $user->name }}</div>
                            <small class="text-muted text-capitalize" style="font-size: 0.72rem;">{{ str_replace('_', ' ', $role) }}</small>
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                        <li>
                            <a class="dropdown-item small" href="{{ route('profile.edit') }}">
                                <i class="bi bi-person-gear me-2"></i>Profile &amp; Settings
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item small text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i>Sign Out
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </header>

            <main class="p-3 p-lg-4 flex-grow-1">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
    @else
        <main class="container py-5">
            @yield('content')
        </main>

<footer class="bg-white border-top px-3 px-lg-4 py-3 mt-auto">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 small text-muted">
        <div>
            &copy; {{ date('Y') }} <strong class="text-dark">Apex Custom Furniture &amp; Commercial Interiors Ltd</strong> · Industrial Area, Kampala
        </div>
        <div>
            Operations &amp; Workshop Management Portal · <span class="text-capitalize text-dark fw-semibold">{{ str_replace('_', ' ', $role) }}</span>
        </div>
    </div>
</footer>
</div>
</div>

    @endauth

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>    @stack('scripts')
</body>
</html>
