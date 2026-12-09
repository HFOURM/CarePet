<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CarePet Admin')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    @stack('styles')
</head>
<body>
<div class="admin-shell">
    <div id="sidebar-backdrop" class="sidebar-backdrop" aria-hidden="true"></div>

    <aside id="admin-sidebar" class="admin-sidebar" aria-label="Sidebar Admin">
        <div>
            <div class="sidebar-brand-wrap">
                <div>
                    <div class="sidebar-brand">CarePet</div>
                    <div class="sidebar-brand-sub">PANEL ADMIN</div>
                </div>
                <button type="button"
                        id="sidebar-drawer-close"
                        class="sidebar-drawer-close"
                        aria-label="Tutup menu navigasi">
                    &times;
                </button>
            </div>

            <div class="sidebar-group-label">OPERASIONAL</div>
            <nav class="sidebar-nav" aria-label="Navigasi Admin">
                <a href="{{ route('admin.bookings.index') }}"
                   class="sidebar-link {{ request()->routeIs('admin.bookings.index') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                        <line x1="16" y1="2" x2="16" y2="6"></line>
                        <line x1="8" y1="2" x2="8" y2="6"></line>
                        <line x1="3" y1="10" x2="21" y2="10"></line>
                    </svg>
                    <span>Antrean booking</span>
                </a>

                <a href="{{ route('admin.bookings.manual.create') }}"
                   class="sidebar-link {{ request()->routeIs('admin.bookings.manual.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="8" x2="12" y2="16"></line>
                        <line x1="8" y1="12" x2="16" y2="12"></line>
                    </svg>
                    <span>Booking manual</span>
                </a>

                <a href="{{ route('admin.services.quotas') }}"
                   class="sidebar-link {{ request()->routeIs('admin.services.*') || request()->routeIs('admin.slots.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 20h9"></path>
                        <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path>
                    </svg>
                    <span>Layanan &amp; kuota</span>
                </a>
            </nav>
        </div>

        <div class="sidebar-footer">
            <div class="sidebar-info-box">
                Semua kanal booking menggunakan kuota yang sama.
            </div>

            <div class="sidebar-user-box">
                <div class="sidebar-user-role">Resepsionis</div>
                <div class="sidebar-user-name">{{ auth()->user()->name ?? 'Admin CarePet' }}</div>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="sidebar-logout-btn">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                            <polyline points="16 17 21 12 16 7"></polyline>
                            <line x1="21" y1="12" x2="9" y2="12"></line>
                        </svg>
                        <span>Keluar dari akun</span>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <div class="admin-main">
        <div class="mobile-topbar">
            <div class="mobile-topbar-left">
                <button type="button"
                        id="mobile-menu-toggle"
                        class="mobile-menu-btn"
                        aria-label="Buka menu navigasi"
                        aria-controls="admin-sidebar"
                        aria-expanded="false">
                    &#9776;
                </button>
                <div>
                    <div class="mobile-topbar-brand">CarePet</div>
                    <div class="mobile-topbar-sub">PANEL ADMIN</div>
                </div>
            </div>
            <div class="topbar-role-badge" style="background-color: var(--prussian-blue); color: var(--pure-white); border-color: var(--dusk-blue);">Admin</div>
        </div>

        <header class="admin-topbar">
            <div class="breadcrumb-text">
                <span class="breadcrumb-muted">Operasional</span>
                <span class="breadcrumb-muted">/</span>
                <span>@yield('breadcrumb', 'Dashboard')</span>
            </div>
            <div class="topbar-role-badge">Admin</div>
        </header>

        <main class="admin-content">
            <div class="page-header">
                <h1 class="page-title">@yield('page_title')</h1>
                @hasSection('page_desc')
                    <p class="page-desc">@yield('page_desc')</p>
                @endif
            </div>

            @if (session('success'))
                <div class="alert alert-success" role="status">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-error" role="alert">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-error" role="alert">{{ $errors->first() }}</div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

@stack('modals')

<script>
window.CarePetModal = {
    open(id) {
        const el = document.getElementById(id);
        if (!el) return;
        el.classList.add('is-open');
        el.setAttribute('aria-hidden', 'false');
        const focusTarget = el.querySelector('input:not([type="hidden"]), textarea, select');
        if (focusTarget) {
            setTimeout(() => focusTarget.focus(), 40);
        }
    },
    close(id) {
        const el = document.getElementById(id);
        if (!el) return;
        el.classList.remove('is-open');
        el.setAttribute('aria-hidden', 'true');
    },
    closeAll() {
        document.querySelectorAll('.modal-backdrop.is-open').forEach(el => {
            el.classList.remove('is-open');
            el.setAttribute('aria-hidden', 'true');
        });
    }
};

document.addEventListener('click', function (e) {
    if (e.target.classList && e.target.classList.contains('modal-backdrop')) {
        window.CarePetModal.close(e.target.id);
    }
});

document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
        window.CarePetModal.closeAll();
        if (window.CarePetDrawer) {
            window.CarePetDrawer.close();
        }
    }
});

window.CarePetDrawer = (function () {
    const sidebar = document.getElementById('admin-sidebar');
    const backdrop = document.getElementById('sidebar-backdrop');
    const openBtn = document.getElementById('mobile-menu-toggle');
    const closeBtn = document.getElementById('sidebar-drawer-close');

    function open() {
        if (!sidebar || !backdrop) return;
        sidebar.classList.add('is-open');
        backdrop.classList.add('is-open');
        backdrop.setAttribute('aria-hidden', 'false');
        if (openBtn) openBtn.setAttribute('aria-expanded', 'true');
    }

    function close() {
        if (!sidebar || !backdrop) return;
        sidebar.classList.remove('is-open');
        backdrop.classList.remove('is-open');
        backdrop.setAttribute('aria-hidden', 'true');
        if (openBtn) openBtn.setAttribute('aria-expanded', 'false');
    }

    if (openBtn) openBtn.addEventListener('click', open);
    if (closeBtn) closeBtn.addEventListener('click', close);
    if (backdrop) backdrop.addEventListener('click', close);

    return { open, close };
})();
</script>
@stack('scripts')
</body>
</html>
