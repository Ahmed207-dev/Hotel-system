<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') · Hotel</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <script>
        // apply saved theme before paint
        try {
            document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('theme') || 'light');
        } catch (e) {}
    </script>

    <style>
        :root {
            --sidebar-w: 248px;
            --sidebar-w-mini: 76px;
            --page: #f4f5fb;
            --surface: #ffffff;
            --line: #eceef5;
            --muted: #8087a2;
            --primary: #5b5bf0;
            --primary-soft: #eeeeff;
            --bs-body-font-family: 'Inter', system-ui, sans-serif;
            --bs-body-bg: var(--page);
            --bs-primary: #5b5bf0;
            --bs-primary-rgb: 91, 91, 240;
            --bs-link-color: #5b5bf0;
            --bs-link-hover-color: #4343d8;
        }

        [data-bs-theme="dark"] {
            --page: #0f111a;
            --surface: #171a26;
            --line: #252940;
            --muted: #8e94b3;
            --primary: #8b8bff;
            --primary-soft: #232650;
            --bs-body-bg: var(--page);
            --bs-link-color: #8b8bff;
        }

        body {
            font-size: .9rem;
        }

        /* ---------- Sidebar ---------- */
        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 1040;
            width: var(--sidebar-w);
            background: var(--surface);
            border-right: 1px solid var(--line);
            display: flex;
            flex-direction: column;
            transition: width .2s ease, transform .25s ease;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: .7rem;
            height: 68px;
            padding: 0 1.4rem;
            color: var(--bs-body-color);
            text-decoration: none;
            font-weight: 700;
            font-size: 1.1rem;
            white-space: nowrap;
        }

        .brand-mark {
            flex: none;
            display: grid;
            place-items: center;
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: var(--primary);
            color: #fff;
        }

        .nav-area {
            flex: 1;
            padding: .5rem .9rem;
            overflow-y: auto;
        }

        .nav-item-link {
            display: flex;
            align-items: center;
            gap: .8rem;
            height: 44px;
            padding: 0 .9rem;
            margin-bottom: 4px;
            border-radius: 12px;
            white-space: nowrap;
            color: var(--muted);
            text-decoration: none;
            font-weight: 500;
            transition: background .15s, color .15s;
        }

        .nav-item-link i {
            font-size: 1.15rem;
            flex: none;
        }

        .nav-item-link:hover {
            background: var(--primary-soft);
            color: var(--primary);
        }

        .nav-item-link.active {
            background: var(--primary);
            color: #fff;
            box-shadow: 0 6px 14px -6px var(--primary);
        }

        .sidebar-bottom {
            padding: .9rem;
            border-top: 1px solid var(--line);
        }

        /* collapsed (desktop) */
        body.mini .sidebar {
            width: var(--sidebar-w-mini);
        }

        body.mini .main {
            margin-left: var(--sidebar-w-mini);
        }

        body.mini .brand-text,
        body.mini .nav-text {
            display: none;
        }

        body.mini .brand,
        body.mini .nav-item-link {
            justify-content: center;
            padding: 0;
        }

        /* ---------- Main ---------- */
        .main {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
            transition: margin .2s ease;
        }

        .topbar {
            position: sticky;
            top: 0;
            z-index: 1030;
            height: 68px;
            padding: 0 1.75rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            background: color-mix(in srgb, var(--page) 88%, transparent);
            backdrop-filter: blur(10px);
        }

        .icon-btn {
            display: grid;
            place-items: center;
            width: 40px;
            height: 40px;
            border-radius: 12px;
            border: 1px solid var(--line);
            background: var(--surface);
            color: var(--bs-body-color);
            cursor: pointer;
        }

        .icon-btn:hover {
            color: var(--primary);
        }

        .avatar {
            display: grid;
            place-items: center;
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: var(--primary-soft);
            color: var(--primary);
            font-weight: 700;
        }

        .content {
            padding: .5rem 1.75rem 2rem;
        }

        /* ---------- Classes for child views ---------- */
        .page-header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 1.25rem;
        }

        .page-title {
            font-size: 1.6rem;
            font-weight: 700;
            letter-spacing: -.02em;
            margin: 0;
        }

        .page-sub {
            color: var(--muted);
            margin: .15rem 0 0;
        }

        .panel {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 18px;
            overflow: hidden;
        }

        .panel-body {
            padding: 1.4rem;
        }

        .table-modern {
            margin: 0;
            vertical-align: middle;
            --bs-table-bg: transparent;
        }

        .table-modern thead th {
            color: var(--muted);
            font-weight: 500;
            font-size: .82rem;
            padding: 1rem 1.4rem;
            border-bottom: 1px solid var(--line);
            white-space: nowrap;
        }

        .table-modern tbody td {
            padding: 1rem 1.4rem;
            border-color: var(--line);
        }

        .table-modern tbody tr:last-child td {
            border-bottom: 0;
        }

        .table-modern tbody tr:hover {
            background: var(--primary-soft);
        }

        .table-modern img.thumb {
            width: 38px;
            height: 38px;
            object-fit: cover;
            border-radius: 10px;
        }

        .btn {
            border-radius: 11px;
            font-weight: 500;
            padding: .5rem 1rem;
        }

        .btn-sm {
            padding: .3rem .7rem;
            border-radius: 9px;
        }

        .btn-primary {
            --bs-btn-bg: var(--primary);
            --bs-btn-border-color: var(--primary);
            --bs-btn-hover-bg: #4a4ad8;
            --bs-btn-hover-border-color: #4a4ad8;
            --bs-btn-active-bg: #4343d8;
            --bs-btn-active-border-color: #4343d8;
        }

        .form-control,
        .form-select {
            border-radius: 11px;
            padding: .6rem .85rem;
            border-color: var(--line);
            background-color: var(--surface);
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 .2rem rgba(91, 91, 240, .18);
        }

        .badge-soft {
            background: var(--primary-soft);
            color: var(--primary);
            border-radius: 8px;
            font-weight: 500;
        }

        /* guests (login / register): no sidebar */
        body.no-sidebar .main {
            margin-left: 0 !important;
        }

        body.no-sidebar .content {
            max-width: 1100px;
            margin: 0 auto;
        }

        /* ---------- Mobile ---------- */
        .backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(8, 10, 24, .5);
            z-index: 1035;
        }

        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
                width: var(--sidebar-w) !important;
            }

            .sidebar.open {
                transform: none;
            }

            .sidebar.open+.backdrop {
                display: block;
            }

            .main,
            body.mini .main {
                margin-left: 0;
            }

            .topbar,
            .content {
                padding-left: 1rem;
                padding-right: 1rem;
            }

            body.mini .brand-text,
            body.mini .nav-text {
                display: inline;
            }

            body.mini .brand,
            body.mini .nav-item-link {
                justify-content: flex-start;
                padding: 0 .9rem;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            * {
                transition: none !important;
            }
        }
    </style>
</head>

<body class="{{ Auth::check() ? '' : 'no-sidebar' }}">
    @auth
    <aside class="sidebar" id="sidebar">
        <a class="brand" href="{{ url('/') }}">
            <span class="brand-mark"><i class="bi bi-building"></i></span>
            <span class="brand-text">Hotel</span>
        </a>

        <nav class="nav-area">
            <!-- admin -->
            @if (auth()->user()->role === 'admin')
            <a class="nav-item-link {{ request()->routeIs('admin.managers.*') ? 'active' : '' }}"
                href="{{ route('admin.managers.index') }}" title="Managers">
                <i class="bi bi-person-badge"></i><span class="nav-text">Managers</span>
            </a>
            <a class="nav-item-link {{ request()->routeIs('admin.reception.*') ? 'active' : '' }}"
                href="{{ route('admin.reception.index') }}" title="Reception">
                <i class="bi bi-headset"></i><span class="nav-text">Reception</span>
            </a>
            <a class="nav-item-link {{ request()->routeIs('admin.clients.*') ? 'active' : '' }}"
                href="{{ route('admin.clients.index') }}" title="Clients">
                <i class="bi bi-people"></i><span class="nav-text">Clients</span>
            </a>
            @endif
            <!-- manager -->
            @if (in_array(auth()->user()->role, ['admin', 'manager']))
            <a class="nav-item-link {{ request()->routeIs('manager.clients.*') ? 'active' : '' }}"
                href="{{ route('manager.clients.index') }}" title="Manage Clients">
                <i class="bi bi-person-lines-fill"></i><span class="nav-text">Manage Clients</span>
            </a>
            <a class="nav-item-link {{ request()->routeIs('manager.receptionists.*') ? 'active' : '' }}"
                href="{{ route('manager.receptionists.index') }}" title="manage Receptionists">
                <i class="bi bi-person-lines-fill"></i><span class="nav-text">manage Receptionists</span>
            </a>
            <a class="nav-item-link {{ request()->routeIs('manager.floors.*') ? 'active' : '' }}"
                href="{{ route('manager.floors.index') }}" title="manage floors">
                <i class="bi bi-person-lines-fill"></i><span class="nav-text">manage Floors</span>
            </a>
            <a class="nav-item-link {{ request()->routeIs('manager.rooms.*') ? 'active' : '' }}"
                href="{{ route('manager.rooms.index') }}" title="manage rooms">
                <i class="bi bi-person-lines-fill"></i><span class="nav-text">manage Rooms</span>
            </a>
            @endif
            <!-- User -->

            @if (in_array(auth()->user()->role, ['admin', 'user']))
            <a class="nav-item-link {{ request()->routeIs(['client.index','client.show','client.store']) ? 'active' : '' }}"
                href="{{ route('client.index') }}" title="Make Reservations">
                <i class="bi bi-person-lines-fill"></i><span class="nav-text">Make Reservations</span>
            </a>
              <a class="nav-item-link {{ request()->routeIs(['client.my-reservations']) ? 'active' : '' }}"
                href="{{ route('client.my-reservations') }}" title="My Reservations">
                <i class="bi bi-person-lines-fill"></i><span class="nav-text">My Reservations</span>
            </a>
            @endif
            <!-- Receptionist -->
           @if (in_array(auth()->user()->role, ['admin','reception']))
             <a class="nav-item-link {{ request()->routeIs('reception.pending.*') ? 'active' : '' }}"
                href="{{ route('reception.pending.index') }}" title="Manage Clients">
                <i class="bi bi-person-lines-fill"></i><span class="nav-text">Manage Clients</span>
            </a>
                    <a class="nav-item-link {{ request()->routeIs('reception.Approved.*') ? 'active' : '' }}"
                href="{{ route('reception.Approved.index') }}" title="My Approved Clients">
                <i class="bi bi-person-lines-fill"></i><span class="nav-text">My Approved Clients</span>
            </a>
              </a>
                    <a class="nav-item-link {{ request()->routeIs('reception.reservations.*') ? 'active' : '' }}"
                href="{{ route('reception.reservations.index') }}" title="Clients Reservations">
                <i class="bi bi-person-lines-fill"></i><span class="nav-text">My Clients Reservations</span>
            </a>
            @endif
        </nav>
        @auth
        <div class="sidebar-bottom">
            <a class="nav-item-link mb-0" href="{{ route('logout') }}" title="Log out"
                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="bi bi-box-arrow-right"></i><span class="nav-text">Log out</span>
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
        </div>
        @endauth
    </aside>
    <div class="backdrop" id="backdrop"></div>
    @endauth

    <div class="main">
        <header class="topbar">
            @auth
            <button class="icon-btn" id="menuBtn" type="button" aria-label="Toggle menu">
                <i class="bi bi-list fs-5"></i>
            </button>
            @else
            <a class="brand p-0" href="{{ url('/') }}">
                <span class="brand-mark"><i class="bi bi-building"></i></span>
                <span class="brand-text">Hotel</span>
            </a>
            @endauth

            <div class="ms-auto d-flex align-items-center gap-2">
                <button class="icon-btn" id="themeBtn" type="button" aria-label="Toggle dark mode">
                    <i class="bi bi-moon-stars" id="themeIcon"></i>
                </button>
                @auth
                <div class="d-flex align-items-center gap-2 ms-2">
                    <span class="avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                    <span class="d-none d-sm-inline fw-semibold">{{ Auth::user()->name }}</span>
                </div>
                @endauth
            </div>
        </header>

        <main class="content">
            @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const sidebar = document.getElementById('sidebar'); // null for guests
        const isMobile = () => window.matchMedia('(max-width: 991.98px)').matches;

        try {
            if (localStorage.getItem('mini') === '1') document.body.classList.add('mini');
        } catch (e) {}

        document.getElementById('menuBtn')?.addEventListener('click', () => {
            if (isMobile()) {
                sidebar.classList.add('open');
                return;
            }
            const mini = document.body.classList.toggle('mini');
            try {
                localStorage.setItem('mini', mini ? '1' : '0');
            } catch (e) {}
        });
        document.getElementById('backdrop')?.addEventListener('click', () => sidebar.classList.remove('open'));

        const root = document.documentElement;
        const icon = document.getElementById('themeIcon');
        const syncIcon = () => icon.className = root.getAttribute('data-bs-theme') === 'dark' ? 'bi bi-sun' : 'bi bi-moon-stars';
        syncIcon();
        document.getElementById('themeBtn').addEventListener('click', () => {
            const next = root.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
            root.setAttribute('data-bs-theme', next);
            try {
                localStorage.setItem('theme', next);
            } catch (e) {}
            syncIcon();
        });
    </script>
    @stack('scripts')
</body>

</html>