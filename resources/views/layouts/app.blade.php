<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'AIMS') }} - Inventory Management</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Custom Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body>
    <div x-data="{ 
        sidebarOpen: false, 
        inventoryOpen: @js(request()->routeIs('items.*') || request()->routeIs('categories.*') || request()->routeIs('reports.*')),
        get isMobile() {
            return window.innerWidth < 992;
        }
    }" class="d-flex min-vh-100" @resize.window="sidebarOpen = false">
        <!-- Sidebar -->
        <aside 
            class="sidebar position-fixed top-0 start-0 h-100 d-none d-lg-flex flex-column"
            style="z-index: 1050;"
        >
            <div class="d-flex flex-column h-100 p-4">
                <!-- Logo -->
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h1 class="h4 mb-0 text-thin" style="font-weight: 300; letter-spacing: -0.02em;">{{ config('app.name', 'AIMS') }}</h1>
                </div>

                <!-- Navigation -->
                <nav class="flex-grow-1 d-flex flex-column" style="gap: 0.25rem;">
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="bi bi-house-door" style="font-size: 1.1rem;"></i>
                        <span>Dashboard</span>
                    </a>

                    @if(auth()->user()->hasRole('Super Admin'))
                    <!-- Inventory Collapsible -->
                    <div>
                        <button @click="inventoryOpen = !inventoryOpen" class="nav-link w-100 d-flex align-items-center justify-content-between" style="border: none; background: none; text-align: left;">
                            <div class="d-flex align-items-center" style="gap: 0.75rem;">
                                <i class="bi bi-box-seam" style="font-size: 1.1rem;"></i>
                                <span>Inventory</span>
                            </div>
                            <i :class="inventoryOpen ? 'bi bi-chevron-up' : 'bi bi-chevron-down'" style="font-size: 0.75rem; transition: transform 0.2s;"></i>
                        </button>
                        <div x-show="inventoryOpen" x-collapse class="ms-4 ps-2" style="border-left: 1px solid var(--border-color);">
                            <a href="{{ route('items.index') }}" class="nav-link {{ request()->routeIs('items.*') ? 'active' : '' }}" style="font-size: 0.875rem; padding: 0.5rem 0.75rem;">
                                <i class="bi bi-list-ul" style="font-size: 0.9rem;"></i>
                                <span>Items</span>
                            </a>
                            <a href="{{ route('categories.index') }}" class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" style="font-size: 0.875rem; padding: 0.5rem 0.75rem;">
                                <i class="bi bi-tags" style="font-size: 0.9rem;"></i>
                                <span>Categories</span>
                            </a>
                            <a href="{{ route('reports.index') }}" class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" style="font-size: 0.875rem; padding: 0.5rem 0.75rem;">
                                <i class="bi bi-graph-up" style="font-size: 0.9rem;"></i>
                                <span>Reports</span>
                            </a>
                        </div>
                    </div>

                    <a href="{{ route('settings.index') }}" class="nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                        <i class="bi bi-gear" style="font-size: 1.1rem;"></i>
                        <span>Settings</span>
                    </a>
                    @endif
                </nav>
            </div>
        </aside>

        <!-- Mobile Sidebar -->
        <aside 
            x-show="sidebarOpen"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="-translate-x-full"
            x-transition:enter-end="translate-x-0"
            x-transition:leave="transition ease-in duration-300"
            x-transition:leave-start="translate-x-0"
            x-transition:leave-end="-translate-x-full"
            class="sidebar position-fixed top-0 start-0 h-100 d-flex d-lg-none flex-column"
            style="z-index: 1050;"
            x-cloak
        >
            <div class="d-flex flex-column h-100 p-4">
                <!-- Logo -->
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h1 class="h4 mb-0 text-thin" style="font-weight: 300; letter-spacing: -0.02em;">{{ config('app.name', 'AIMS') }}</h1>
                    <button @click="sidebarOpen = false" class="btn btn-link p-0 text-decoration-none" style="color: var(--text-secondary);">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>

                <!-- Navigation (same as desktop) -->
                <nav class="flex-grow-1 d-flex flex-column" style="gap: 0.25rem;">
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="bi bi-house-door" style="font-size: 1.1rem;"></i>
                        <span>Dashboard</span>
                    </a>

                    @if(auth()->user()->hasRole('Super Admin'))
                    <div>
                        <button @click="inventoryOpen = !inventoryOpen" class="nav-link w-100 d-flex align-items-center justify-content-between" style="border: none; background: none; text-align: left;">
                            <div class="d-flex align-items-center" style="gap: 0.75rem;">
                                <i class="bi bi-box-seam" style="font-size: 1.1rem;"></i>
                                <span>Inventory</span>
                            </div>
                            <i :class="inventoryOpen ? 'bi bi-chevron-up' : 'bi bi-chevron-down'" style="font-size: 0.75rem;"></i>
                        </button>
                        <div x-show="inventoryOpen" x-collapse class="ms-4 ps-2" style="border-left: 1px solid var(--border-color);">
                            <a href="{{ route('items.index') }}" class="nav-link {{ request()->routeIs('items.*') ? 'active' : '' }}" style="font-size: 0.875rem; padding: 0.5rem 0.75rem;">
                                <i class="bi bi-list-ul" style="font-size: 0.9rem;"></i>
                                <span>Items</span>
                            </a>
                            <a href="{{ route('categories.index') }}" class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" style="font-size: 0.875rem; padding: 0.5rem 0.75rem;">
                                <i class="bi bi-tags" style="font-size: 0.9rem;"></i>
                                <span>Categories</span>
                            </a>
                            <a href="{{ route('reports.index') }}" class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" style="font-size: 0.875rem; padding: 0.5rem 0.75rem;">
                                <i class="bi bi-graph-up" style="font-size: 0.9rem;"></i>
                                <span>Reports</span>
                            </a>
                        </div>
                    </div>

                    <a href="{{ route('settings.index') }}" class="nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                        <i class="bi bi-gear" style="font-size: 1.1rem;"></i>
                        <span>Settings</span>
                    </a>
                    @endif
                </nav>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-grow-1 d-flex flex-column" style="margin-left: var(--sidebar-width);">
            <!-- Top Header Bar -->
            <header class="border-bottom bg-white" style="border-color: var(--border-color) !important; z-index: 1040;">
                <div class="d-flex align-items-center justify-content-between px-4 py-3">
                    <!-- Mobile Menu Button -->
                    <button @click="sidebarOpen = true" class="btn btn-link d-lg-none p-0 text-decoration-none me-3" style="color: var(--text-secondary);">
                        <i class="bi bi-list" style="font-size: 1.5rem;"></i>
                    </button>

                    <!-- Breadcrumb placeholder -->
                    <div class="flex-grow-1">
                        <!-- Breadcrumb will be included in individual pages -->
                    </div>

                    <!-- User Actions -->
                    <div class="d-flex align-items-center" style="gap: 1rem;">
                        <button class="btn btn-link p-0 text-decoration-none position-relative" style="color: var(--text-secondary);">
                            <i class="bi bi-bell" style="font-size: 1.25rem;"></i>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem;">12</span>
                        </button>
                        <div class="dropdown">
                            <button class="btn btn-link p-0 text-decoration-none d-flex align-items-center" style="color: var(--text-secondary); border: none;" type="button" data-bs-toggle="dropdown">
                                <div class="rounded-circle d-flex align-items-center justify-content-center text-white me-2" style="width: 32px; height: 32px; background-color: var(--active-color); font-size: 0.75rem;">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                                </div>
                                <div class="d-none d-md-block text-start">
                                    <div class="small fw-normal" style="color: var(--text-primary);">{{ Auth::user()->name }}</div>
                                    <div class="small" style="color: var(--text-secondary); font-size: 0.7rem;">Fleet Manager</div>
                                </div>
                                <i class="bi bi-three-dots-vertical ms-2"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profile</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item">Log Out</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-grow-1 p-4 fade-in" style="background-color: var(--main-bg);">
                <!-- Flash Messages -->
                @if (session('success'))
                    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)" class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                        <i class="bi bi-check-circle me-2"></i>
                        {{ session('success') }}
                        <button type="button" class="btn-close" @click="show = false"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)" class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                        <i class="bi bi-exclamation-circle me-2"></i>
                        {{ session('error') }}
                        <button type="button" class="btn-close" @click="show = false"></button>
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>

    <!-- Mobile Sidebar Overlay -->
    <div x-show="sidebarOpen" @click="sidebarOpen = false" class="d-lg-none position-fixed top-0 start-0 w-100 h-100" style="background-color: rgba(0,0,0,0.5); z-index: 1039;" x-transition x-cloak></div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


    <x-confetti />
    @livewireScripts

    <style>
        /* Responsive sidebar */
        @media (max-width: 991.98px) {
            .flex-grow-1[style*="margin-left"] {
                margin-left: 0 !important;
            }
        }
        
        /* Fix for Alpine.js x-collapse */
        [x-collapse] {
            overflow: hidden;
        }
        
        [x-cloak] {
            display: none !important;
        }
    </style>
</body>
</html>
