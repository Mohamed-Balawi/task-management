<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ config('app.name', 'Task Management') }} | @yield('title')</title>
    <meta name="color-scheme" content="light dark" />

    <link rel="preload" href="{{ asset('cms/css/adminlte.css') }}" as="style" />

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css"
        crossorigin="anonymous" media="print" onload="this.media='all'" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/styles/overlayscrollbars.min.css"
        crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
        crossorigin="anonymous" />
    <link rel="stylesheet" href="{{ asset('cms/css/adminlte.css') }}" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />

    <style>
        :root {
            --tm-primary: #3b82f6;
            --tm-primary-dark: #2563eb;
            --tm-sidebar-from: #0f172a;
            --tm-sidebar-to: #1e293b;
            --tm-sidebar-accent: rgba(59, 130, 246, 0.15);
            --tm-sidebar-text: #cbd5e1;
            --tm-sidebar-active: #ffffff;
        }

        body {
            font-family: 'Poppins', 'Source Sans 3', sans-serif;
        }

        .app-header {
            border-bottom: 1px solid rgba(15, 23, 42, 0.08);
            box-shadow: 0 1px 12px rgba(15, 23, 42, 0.06);
        }

        .app-header .navbar-brand-text {
            font-weight: 600;
            color: #0f172a;
            letter-spacing: -0.02em;
        }

        .app-header .nav-link {
            color: #475569;
            border-radius: 8px;
            padding: 0.45rem 0.65rem;
            transition: background 0.2s, color 0.2s;
        }

        .app-header .nav-link:hover {
            background: rgba(59, 130, 246, 0.08);
            color: var(--tm-primary);
        }

        .app-sidebar {
            background: linear-gradient(180deg, var(--tm-sidebar-from) 0%, var(--tm-sidebar-to) 100%) !important;
            border-right: none;
        }

        .sidebar-brand {
            height: auto;
            min-height: 3.25rem;
            font-size: 0.875rem;
            padding: 0.65rem 0.85rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .sidebar-brand .brand-link {
            border-bottom: none;
            padding: 0;
            gap: 0.65rem;
            width: 100%;
        }

        .sidebar-brand .brand-text {
            font-size: 0.8125rem !important;
            font-weight: 500 !important;
            color: #e2e8f0 !important;
            letter-spacing: 0.01em;
            line-height: 1.2;
            white-space: normal;
        }

        .sidebar-brand .brand-text .brand-title {
            display: block;
            font-size: 0.875rem;
            font-weight: 600;
            color: #f8fafc;
        }

        .sidebar-brand .brand-text .brand-subtitle {
            display: block;
            font-size: 0.6875rem;
            font-weight: 400;
            color: #94a3b8;
            margin-top: 0.1rem;
        }

        .sidebar-brand .brand-image {
            opacity: 1 !important;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
            max-height: 28px !important;
            width: 28px;
            flex-shrink: 0;
        }

        .sidebar-menu .nav-header {
            color: #64748b;
            font-size: 0.68rem;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            padding: 1.25rem 1rem 0.5rem;
        }

        .sidebar-menu .nav-link {
            color: var(--tm-sidebar-text);
            border-radius: 10px;
            margin: 0.15rem 0.65rem;
            padding: 0.65rem 0.85rem;
            transition: background 0.2s, color 0.2s, transform 0.15s;
        }

        .sidebar-menu .nav-link:hover {
            background: rgba(255, 255, 255, 0.06);
            color: var(--tm-sidebar-active);
        }

        .sidebar-menu .nav-link.active {
            background: var(--tm-sidebar-accent);
            color: var(--tm-sidebar-active);
            box-shadow: inset 3px 0 0 var(--tm-primary);
        }

        .sidebar-menu .nav-icon {
            width: 1.35rem;
            font-size: 0.95rem;
            opacity: 0.9;
        }

        .sidebar-menu .nav-link.active .nav-icon,
        .sidebar-menu .nav-link:hover .nav-icon {
            color: var(--tm-primary);
        }

        .app-content-header {
            background: transparent;
            padding-top: 1.25rem;
            padding-bottom: 0.5rem;
        }

        .app-content-header h3 {
            font-weight: 600;
            color: #0f172a;
            letter-spacing: -0.02em;
        }

        .app-content-header .breadcrumb {
            margin-bottom: 0;
            font-size: 0.875rem;
        }

        .app-content-header .breadcrumb-item a {
            color: var(--tm-primary);
            text-decoration: none;
        }

        .app-content-header .breadcrumb-item.active {
            color: #64748b;
        }

        .app-main {
            background: #f1f5f9;
        }

        .app-footer {
            background: #ffffff;
            border-top: 1px solid rgba(15, 23, 42, 0.08);
            color: #64748b;
            font-size: 0.875rem;
            padding: 1rem 1.5rem;
        }

        .user-menu .user-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--tm-primary), var(--tm-primary-dark));
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.02em;
        }

        .user-menu .dropdown-menu {
            border: none;
            box-shadow: 0 12px 40px rgba(15, 23, 42, 0.12);
            border-radius: 12px;
            overflow: hidden;
            min-width: 260px;
        }

        .user-menu .user-header {
            background: linear-gradient(135deg, var(--tm-sidebar-from), var(--tm-sidebar-to)) !important;
            padding: 1.5rem 1rem;
        }

        .user-menu .user-header .user-avatar-lg {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.15);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 0.75rem;
        }

        .user-menu .user-header p {
            margin-bottom: 0;
        }

        .user-menu .user-header small {
            opacity: 0.75;
        }

        .user-menu .user-footer {
            background: #f8fafc;
            padding: 0.75rem 1rem;
        }

        .user-menu .user-footer .btn-logout {
            width: 100%;
        }

        .app-content .card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 4px 24px rgba(15, 23, 42, 0.06);
        }

        .app-content .card-header {
            background: #fff;
            border-bottom: 1px solid rgba(15, 23, 42, 0.06);
            border-radius: 14px 14px 0 0 !important;
            padding: 1rem 1.25rem;
        }

        .app-content .card-title {
            font-weight: 600;
            color: #0f172a;
            margin-bottom: 0;
        }

        :root {
            --tm-bg: #09090b;
            --tm-surface: #111113;
            --tm-surface-raised: #17171a;
            --tm-border: rgba(255, 255, 255, 0.09);
            --tm-muted: #8b8b95;
            --tm-text: #f4f4f5;
            --tm-accent: #a3e635;
        }

        html,
        body {
            background: var(--tm-bg) !important;
            color: var(--tm-text);
        }

        body {
            font-family: 'Poppins', sans-serif;
        }

        .app-wrapper,
        .app-main {
            background: var(--tm-bg) !important;
        }

        .app-header {
            background: rgba(9, 9, 11, 0.88) !important;
            border-bottom: 1px solid var(--tm-border);
            box-shadow: none;
            backdrop-filter: blur(16px);
        }

        .app-header .navbar-brand-text,
        .app-header .nav-link,
        .app-header .nav-link:hover,
        .app-header .user-menu .nav-link {
            color: var(--tm-text);
        }

        .app-sidebar {
            background: #0d0d0f !important;
            border-right: 1px solid var(--tm-border);
            box-shadow: none !important;
        }

        .sidebar-brand {
            border-bottom: 1px solid var(--tm-border);
        }

        .sidebar-menu .nav-header {
            color: #66666f;
        }

        .sidebar-menu .nav-link {
            color: #9b9ba5;
        }

        .sidebar-menu .nav-link.active {
            background: rgba(163, 230, 53, 0.1);
            color: #ecfccb;
            box-shadow: inset 3px 0 0 var(--tm-accent);
        }

        .sidebar-menu .nav-link.active .nav-icon,
        .sidebar-menu .nav-link:hover .nav-icon {
            color: var(--tm-accent);
        }

        .app-content-header {
            display: none;
        }

        .app-footer {
            background: var(--tm-bg);
            border-top: 1px solid var(--tm-border);
            color: #686872;
        }

        .user-menu .user-avatar {
            background: #d9f99d;
            color: #1a2e05;
        }

        .user-menu .user-header,
        .user-menu .user-footer {
            background: var(--tm-surface) !important;
            color: var(--tm-text);
        }

        .user-menu .dropdown-menu {
            background: var(--tm-surface);
            border: 1px solid var(--tm-border);
        }

        .text-dark {
            color: var(--tm-text) !important;
        }
    </style>

    @yield('styles')
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    @php
        $authUser = auth()->user();
        $initials = collect(explode(' ', $authUser->name ?? 'User'))
            ->filter()
            ->map(fn($word) => strtoupper(substr($word, 0, 1)))
            ->take(2)
            ->join('');
    @endphp

    <div class="app-wrapper">
        <nav class="app-header navbar navbar-expand bg-body">
            <div class="container-fluid">
                <ul class="navbar-nav align-items-center">
                    <li class="nav-item">
                        <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button"
                            aria-label="Toggle sidebar">
                            <i class="bi bi-list fs-5"></i>
                        </a>
                    </li>
                    <li class="nav-item d-none d-md-block ms-1">
                        <span class="navbar-brand-text">{{ config('app.name', 'Task Management') }}</span>
                    </li>
                </ul>

                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link" href="#" data-lte-toggle="fullscreen" aria-label="Toggle fullscreen">
                            <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
                            <i data-lte-icon="minimize" class="bi bi-fullscreen-exit" style="display: none"></i>
                        </a>
                    </li>

                    <li class="nav-item dropdown user-menu ms-1">
                        <a href="#" class="nav-link dropdown-toggle d-flex align-items-center gap-2"
                            data-bs-toggle="dropdown">
                            <span class="user-avatar">{{ $initials }}</span>
                            <span class="d-none d-md-inline fw-medium text-dark">{{ $authUser->name }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li class="user-header text-center">
                                <span class="user-avatar-lg">{{ $initials }}</span>
                                <p class="fw-semibold">{{ $authUser->name }}</p>
                                <small>{{ $authUser->email }}</small>
                            </li>
                            <li class="user-footer">
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-danger btn-sm btn-logout">
                                        <i class="bi bi-box-arrow-right me-1"></i> Sign out
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </nav>

        <aside class="app-sidebar shadow" data-bs-theme="dark">
            <div class="sidebar-brand">
                <a href="{{ route('parent') }}" class="brand-link">
                    <img src="{{ asset('cms/assets/img/AdminLTELogo.png') }}" alt="Logo"
                        class="brand-image opacity-75 shadow" />
                    <span class="brand-text">
                        <span class="brand-title">Task</span>
                        <span class="brand-subtitle">Management</span>
                    </span>
                </a>
            </div>

            <div class="sidebar-wrapper">
                <nav class="mt-2">
                    <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="navigation"
                        aria-label="Main navigation" data-accordion="false">

                        <li class="nav-item">
                            <a href="{{ route('parent') }}"
                                class="nav-link {{ request()->routeIs('parent') ? 'active' : '' }}">
                                <i class="nav-icon fa-solid fa-gauge-high"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>

                        <li class="nav-header">Tasks</li>
                        <li class="nav-item {{ request()->routeIs('tasks.*') ? 'menu-open' : '' }}">
                            <a href="#" class="nav-link {{ request()->routeIs('tasks.*') ? 'active' : '' }}">
                                <i class="nav-icon fa-solid fa-clipboard-list"></i>
                                <p>
                                    Tasks
                                    <i class="nav-arrow bi bi-chevron-right"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ route('tasks.index') }}"
                                        class="nav-link {{ request()->routeIs('tasks.index', 'tasks.show', 'tasks.edit') ? 'active' : '' }}">
                                        <i class="nav-icon fa-solid fa-list"></i>
                                        <p>Tasks List</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('tasks.create') }}"
                                        class="nav-link {{ request()->routeIs('tasks.create') ? 'active' : '' }}">
                                        <i class="nav-icon fa-solid fa-plus"></i>
                                        <p>Add Task</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('tasks.trashed') }}"
                                        class="nav-link {{ request()->routeIs('tasks.trashed') ? 'active' : '' }}">
                                        <i class="nav-icon fa-solid fa-trash-can"></i>
                                        <p>Deleted Tasks</p>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li class="nav-header">Users</li>
                        <li class="nav-item {{ request()->routeIs('users.*') ? 'menu-open' : '' }}">
                            <a href="#" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                                <i class="nav-icon fa-solid fa-users"></i>
                                <p>
                                    Users
                                    <i class="nav-arrow bi bi-chevron-right"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ route('users.index') }}"
                                        class="nav-link {{ request()->routeIs('users.index', 'users.show', 'users.edit') ? 'active' : '' }}">
                                        <i class="nav-icon fa-solid fa-list"></i>
                                        <p>Users List</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('users.create') }}"
                                        class="nav-link {{ request()->routeIs('users.create') ? 'active' : '' }}">
                                        <i class="nav-icon fa-solid fa-user-plus"></i>
                                        <p>Add User</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </nav>
            </div>
        </aside>

        <main class="app-main">
            <div class="app-content-header">
                <div class="container-fluid">
                    <div class="row align-items-center">
                        <div class="col-sm-6">
                            <h3 class="mb-0">@yield('main-title')</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('parent') }}">Home</a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">@yield('sub-title')</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            @yield('content')
        </main>

        <footer class="app-footer">
            <strong>Copyright &copy; {{ now()->year }} {{ config('app.name', 'Task Management') }}.</strong>
            All rights reserved.
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/browser/overlayscrollbars.browser.es6.min.js"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>
    <script src="{{ asset('cms/js/adminlte.js') }}"></script>
    <script src="https://unpkg.com/axios/dist/axios.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="{{ asset('cms/js/crud.js') }}"></script>

    <script>
        const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);
            const isMobile = window.innerWidth <= 992;

            if (sidebarWrapper && OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined && !isMobile) {
                OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
                    scrollbars: {
                        theme: 'os-theme-light',
                        autoHide: 'leave',
                        clickScroll: true,
                    },
                });
            }

            toastr.options = {
                closeButton: true,
                progressBar: true,
                positionClass: 'toast-top-right',
                timeOut: 4000,
            };

            @if (session('success'))
                toastr.success(@json(session('success')));
            @endif

            @if (session('error'))
                toastr.error(@json(session('error')));
            @endif
        });
    </script>

    @yield('scripts')
</body>

</html>
