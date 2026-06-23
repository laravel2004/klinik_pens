<div id="sidebar">
    <div class="sidebar-wrapper active">

        {{-- ── HEADER / LOGO ── --}}
        <div class="sidebar-header position-relative">
            <div class="d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <img src="https://upload.wikimedia.org/wikipedia/id/4/44/Logo_PENS.png?_=20130620094409"
                         alt="Logo PENS" style="height:36px;border-radius:8px;background:rgba(255,255,255,.1);padding:3px;">
                    <div class="d-flex flex-column">
                        <span class="logo-name" style="color:#fff;font-weight:700;font-size:.92rem;line-height:1.1">Klinik PENS</span>
                        <span style="color:rgba(255,255,255,.4);font-size:.65rem;letter-spacing:.4px">Medical System</span>
                    </div>
                </div>
                {{-- Mobile close --}}
                <div class="sidebar-toggler x">
                    <a href="#" class="sidebar-hide d-xl-none d-block" style="color:rgba(255,255,255,.5)">
                        <i class="bi bi-x bi-middle fs-5"></i>
                    </a>
                </div>
            </div>
        </div>

        {{-- ── NAV MENU ── --}}
        <div class="sidebar-menu">
            <ul class="menu">
                <li class="sidebar-title">Menu</li>

                <li class="sidebar-item {{ activeState('admin.dashboard') }}">
                    <a href="{{ route('admin.dashboard') }}" class="sidebar-link">
                        <i class="bi bi-grid-fill"></i>
                        <span>Proses Ekstraksi</span>
                    </a>
                </li>

                <li class="sidebar-item {{ activeState('data-ekstraksi.*') }}">
                    <a href="{{ route('data-ekstraksi.index') }}" class="sidebar-link">
                        <i class="bi bi-file-earmark-medical"></i>
                        <span>Riwayat Ekstraksi</span>
                    </a>
                </li>

                <li class="sidebar-item {{ activeState('pasien.*') }}">
                    <a href="{{ route('pasien.index') }}" class="sidebar-link">
                        <i class="bi bi-people-fill"></i>
                        <span>Data Pasien</span>
                    </a>
                </li>

                {{-- Spacer --}}
                <li style="flex:1;min-height:2rem"></li>

                {{-- Logout --}}
                <li class="sidebar-item">
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="sidebar-link w-100">
                            <i class="bi bi-box-arrow-right"></i>
                            <span class="ms-1">Logout</span>
                        </button>
                    </form>
                </li>
            </ul>
        </div>

    </div>
</div>
