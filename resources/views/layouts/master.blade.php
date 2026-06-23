<!DOCTYPE html>
<html lang="id">

<head>
    @include('components.header')
    @yield('meta-tag')
    @stack('styles')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/jquery.dataTables.min.css">
    <script src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        /* ══════════════════════════════════════════
           ROOT & VARIABLES
        ══════════════════════════════════════════ */
        :root {
            --sb-width: 260px;
            --sb-mini: 72px;
            --topbar-h: 60px;
            --sb-transition: .25s cubic-bezier(.4,0,.2,1);
        }

        /* Hide the original page-title block — we show title in topbar */
        #main .page-heading > .page-title { display: none !important; }

        /* ── Default #main margin (Mazer sets this via its own CSS;
              we override here to be sure) ── */
        #main {
            margin-left: var(--sb-width) !important;
            transition: margin-left var(--sb-transition) !important;
        }
        @media (max-width: 1199px) {
            #main { margin-left: 0 !important; }
        }

        /* ══════════════════════════════════════════
           SIDEBAR FULL REDESIGN
        ══════════════════════════════════════════ */
        /* Make wrapper fill full height always */
        #sidebar .sidebar-wrapper {
            position: fixed !important;
            top: 0 !important; left: 0 !important;
            height: 100vh !important;
            width: var(--sb-width) !important;
            background: linear-gradient(180deg, #0d1b38 0%, #142050 50%, #0a1730 100%) !important;
            box-shadow: 3px 0 20px rgba(0,0,0,.22) !important;
            border-right: none !important;
            border-radius: 0 !important;
            display: flex !important;
            flex-direction: column !important;
            overflow: hidden !important;
            transition: width var(--sb-transition) !important;
            z-index: 1050 !important;
        }

        /* Header */
        #sidebar .sidebar-header {
            padding: 1rem 1.1rem .85rem !important;
            border-bottom: 1px solid rgba(255,255,255,.08) !important;
            background: transparent !important;
            flex-shrink: 0 !important;
        }

        /* Menu scrollable */
        #sidebar .sidebar-menu {
            flex: 1 !important;
            overflow-y: auto !important;
            overflow-x: hidden !important;
        }
        #sidebar .sidebar-menu::-webkit-scrollbar { width: 3px; }
        #sidebar .sidebar-menu::-webkit-scrollbar-track { background: transparent; }
        #sidebar .sidebar-menu::-webkit-scrollbar-thumb { background: rgba(255,255,255,.12); border-radius: 2px; }

        #sidebar .sidebar-menu ul.menu {
            padding: .5rem .5rem 1rem !important;
            margin: 0 !important;
        }

        /* Section title */
        #sidebar .sidebar-menu ul .sidebar-title {
            color: rgba(255,255,255,.28) !important;
            font-size: .63rem !important;
            letter-spacing: 1px !important;
            text-transform: uppercase !important;
            font-weight: 700 !important;
            padding: .75rem .75rem .25rem !important;
        }

        /* Nav links */
        #sidebar .sidebar-menu ul li.sidebar-item { list-style: none !important; }

        #sidebar .sidebar-menu ul li.sidebar-item > a.sidebar-link {
            color: rgba(255,255,255,.65) !important;
            border-radius: 10px !important;
            margin: 2px 4px !important;
            padding: .65rem .8rem !important;
            transition: all .18s !important;
            display: flex !important;
            align-items: center !important;
            gap: 11px !important;
            text-decoration: none !important;
            white-space: nowrap !important;
            overflow: hidden !important;
        }
        #sidebar .sidebar-menu ul li.sidebar-item > a.sidebar-link:hover {
            background: rgba(255,255,255,.09) !important;
            color: #fff !important;
        }
        #sidebar .sidebar-menu ul li.sidebar-item.active > a.sidebar-link {
            background: rgba(59,130,246,.22) !important;
            color: #fff !important;
            border: 1px solid rgba(59,130,246,.32) !important;
        }

        /* Nav icons */
        #sidebar .sidebar-menu ul li.sidebar-item > a.sidebar-link > i {
            width: 30px !important; height: 30px !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            border-radius: 8px !important;
            background: rgba(255,255,255,.08) !important;
            font-size: .9rem !important;
            flex-shrink: 0 !important;
            transition: background .18s !important;
        }
        #sidebar .sidebar-menu ul li.sidebar-item.active > a.sidebar-link > i {
            background: rgba(59,130,246,.32) !important;
            color: #93c5fd !important;
        }

        /* Logout button */
        #sidebar .sidebar-item > form > button.sidebar-link {
            color: rgba(255,110,110,.8) !important;
            border-radius: 10px !important;
            margin: 2px 4px !important;
            padding: .65rem .8rem !important;
            background: transparent !important;
            border: none !important;
            width: calc(100% - 8px) !important;
            text-align: left !important;
            display: flex !important;
            align-items: center !important;
            gap: 11px !important;
            transition: all .18s !important;
            white-space: nowrap !important;
            overflow: hidden !important;
        }
        #sidebar .sidebar-item > form > button.sidebar-link:hover {
            background: rgba(220,38,38,.14) !important;
            color: #fca5a5 !important;
        }
        #sidebar .sidebar-item > form > button.sidebar-link > i {
            width: 30px !important; height: 30px !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            border-radius: 8px !important;
            background: rgba(220,38,38,.12) !important;
            font-size: .9rem !important;
            flex-shrink: 0 !important;
        }

        /* Mobile close button */
        #sidebar .sidebar-toggler a {
            color: rgba(255,255,255,.5) !important;
        }

        /* ── DESKTOP MINI/COLLAPSED STATE ── */
        body.sb-mini #sidebar .sidebar-wrapper {
            width: var(--sb-mini) !important;
        }
        /* Hide text labels — target <span> children directly */
        body.sb-mini #sidebar .sidebar-menu ul li.sidebar-item > a.sidebar-link > span,
        body.sb-mini #sidebar .sidebar-menu ul li.sidebar-item > a.sidebar-link > .ms-1,
        body.sb-mini #sidebar .sidebar-item > form > button.sidebar-link > span,
        body.sb-mini #sidebar .sidebar-item > form > button.sidebar-link > .ms-1,
        body.sb-mini #sidebar .sidebar-menu ul .sidebar-title,
        body.sb-mini #sidebar .sidebar-header .d-flex > div:not(:first-child) {
            display: none !important;
        }
        body.sb-mini #sidebar .sidebar-menu ul li.sidebar-item > a.sidebar-link,
        body.sb-mini #sidebar .sidebar-item > form > button.sidebar-link {
            justify-content: center !important;
            padding: .65rem !important;
            margin: 2px 4px !important;
            gap: 0 !important;
        }
        body.sb-mini #sidebar .sidebar-header .d-flex {
            justify-content: center !important;
        }
        body.sb-mini #sidebar .sidebar-toggler {
            display: none !important;
        }
        /* Main shifts when mini */
        body.sb-mini #main {
            margin-left: var(--sb-mini) !important;
        }

        /* ══════════════════════════════════════════
           TOPBAR — Floating Pill Style
        ══════════════════════════════════════════ */
        #main > header {
            position: sticky !important;
            top: 12px !important;
            z-index: 900 !important;
            height: 64px !important;
            background: rgba(255,255,255,.97) !important;
            backdrop-filter: blur(14px) !important;
            -webkit-backdrop-filter: blur(14px) !important;
            border: 1px solid rgba(226,232,240,.85) !important;
            border-radius: 16px !important;
            padding: 0 1.4rem !important;
            display: flex !important;
            align-items: center !important;
            gap: 12px !important;
            margin: 0 1.75rem !important;    /* match page-heading padding */
            box-shadow: 0 6px 20px rgba(0,0,0,.07), 0 1px 4px rgba(0,0,0,.04) !important;
            width: auto !important;
        }

        .sb-toggle-btn {
            width: 40px; height: 40px; flex-shrink: 0;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            background: #f8fafc;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: #475569;
            transition: all .18s;
            text-decoration: none;
            padding: 0;
            line-height: 1;
        }
        .sb-toggle-btn i {
            font-size: 1.1rem;
            line-height: 1;
            display: block;
        }
        .sb-toggle-btn:hover { background: #eff6ff; border-color: #bfdbfe; color: #1d4ed8; }

        .topbar-info { flex: 1; min-width: 0; }
        .topbar-info-title {
            font-size: 1rem; font-weight: 700; color: #0f172a;
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
            line-height: 1.25;
        }
        .topbar-info-sub {
            font-size: .77rem; color: #94a3b8; white-space: nowrap;
            overflow: hidden; text-overflow: ellipsis;
        }

        /* ══════════════════════════════════════════
           CONTENT
        ══════════════════════════════════════════ */
        #main {
            transition: margin-left var(--sb-transition) !important;
        }
        #main .page-heading {
            padding: 1.25rem 1.75rem 2rem !important;
        }
        /* Extra top padding so content clears the floating topbar */
        #main > header + .page-heading {
            padding-top: .75rem !important;
        }

        /* ══════════════════════════════════════════
           MOBILE OVERLAY
        ══════════════════════════════════════════ */
        .sb-overlay {
            display: none;
            position: fixed; inset: 0;
            background: rgba(0,0,0,.5);
            z-index: 1040;
        }
        .sb-overlay.show { display: block; }
    </style>
</head>

<body>
<div id="app">
    @include('components.sidebar')
    <div class="sb-overlay" id="sb-overlay"></div>

    <div id="main">
        {{-- ── TOPBAR ── --}}
        <header class="topbar">
            {{-- Desktop: sidebar collapse toggle --}}
            <button class="sb-toggle-btn d-none d-xl-flex" id="sb-toggle-desktop" aria-label="Toggle sidebar">
                <i class="bi bi-layout-sidebar fs-5" id="sb-toggle-icon"></i>
            </button>

            {{-- Mobile: open sidebar --}}
            <a href="#" class="sb-toggle-btn d-flex d-xl-none" id="sb-toggle-mobile" aria-label="Buka menu">
                <i class="bi bi-list fs-5"></i>
            </a>

            <div class="topbar-info">
                <div class="topbar-info-title">@yield('title')</div>
                @hasSection('subtitle')
                    <div class="topbar-info-sub">@yield('subtitle')</div>
                @endif
            </div>
        </header>

        <div class="page-heading">
            @yield('content')
        </div>

        @include('components.footer')
    </div>
</div>

@include('components.scripts')
@stack('scripts')

<script>
(function () {
    var KEY     = 'sb_mini';
    var body    = document.body;
    var sidebar = document.getElementById('sidebar');
    var overlay = document.getElementById('sb-overlay');
    var deskBtn = document.getElementById('sb-toggle-desktop');
    var mobBtn  = document.getElementById('sb-toggle-mobile');
    var icon    = document.getElementById('sb-toggle-icon');

    /* ---------- helpers ---------- */
    function setIcon(mini) {
        if (!icon) return;
        icon.className = mini
            ? 'bi bi-layout-sidebar-reverse fs-5'
            : 'bi bi-layout-sidebar fs-5';
    }

    function applyMini(mini) {
        body.classList.toggle('sb-mini', mini);
        setIcon(mini);
    }

    /* ---------- restore ---------- */
    applyMini(localStorage.getItem(KEY) === '1');

    /* ---------- desktop toggle ---------- */
    if (deskBtn) {
        deskBtn.addEventListener('click', function () {
            var mini = body.classList.toggle('sb-mini');
            localStorage.setItem(KEY, mini ? '1' : '0');
            setIcon(mini);
        });
    }

    /* ---------- mobile open ---------- */
    if (mobBtn) {
        mobBtn.addEventListener('click', function (e) {
            e.preventDefault();
            sidebar.querySelector('.sidebar-wrapper').classList.add('active');
            overlay.classList.add('show');
        });
    }

    /* ---------- close mobile ---------- */
    function closeMobile() {
        var wrapper = sidebar.querySelector('.sidebar-wrapper');
        if (wrapper) wrapper.classList.remove('active');
        overlay.classList.remove('show');
    }
    if (overlay) overlay.addEventListener('click', closeMobile);

    var hideBtn = sidebar ? sidebar.querySelector('.sidebar-hide') : null;
    if (hideBtn) hideBtn.addEventListener('click', function (e) {
        e.preventDefault(); closeMobile();
    });
})();
</script>
</body>
</html>
