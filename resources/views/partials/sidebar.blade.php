<aside class="sidebar">

    {{-- LOGO --}}
    <div class="sidebar-logo">
        <img src="/images/logo-icon.svg" class="logo-icon" alt="">
        <div>
            <div class="logo-main">AMANAH CORP</div>
            <div class="logo-sub">PrimeTalent</div>
        </div>
    </div>

    {{-- DASHBOARD (SINGLE) --}}
    <a href="{{ route('dashboard') }}"
       class="sidebar-link dashboard {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <span class="icon">🏠</span>
        <span>Dashboard</span>
    </a>

    {{-- MAIN MENU --}}
    <nav class="sidebar-menu">

        <a href="{{ route('talent') }}"
           class="sidebar-link {{ request()->routeIs('talent') ? 'active' : '' }}">
            <span class="icon">👥</span>
            <span>Talent</span>
        </a>

        <a href="{{ route('product') }}"
           class="sidebar-link {{ request()->routeIs('product') ? 'active' : '' }}">
            <span class="icon">📦</span>
            <span>Product</span>
        </a>

        <a href="{{ route('performance') }}"
           class="sidebar-link {{ request()->routeIs('performance') ? 'active' : '' }}">
            <span class="icon">📈</span>
            <span>Performance</span>
        </a>

        <a href="{{ route('setting') }}"
           class="sidebar-link {{ request()->routeIs('setting') ? 'active' : '' }}">
            <span class="icon">⚙️</span>
            <span>Setting</span>
        </a>

    </nav>

    {{-- ACCOUNT --}}
    <div class="sidebar-section">
        <div class="sidebar-section-title">ACCOUNT PAGES</div>

        <a href="#" class="sidebar-link">
            <span class="icon">👤</span>
            <span>Profile</span>
        </a>

        <a href="#" class="sidebar-link">
            <span class="icon">🔓</span>
            <span>Logout</span>
        </a>
    </div>

    {{-- HELP BOX --}}
    <div class="sidebar-help">
        <div class="help-icon">❓</div>
        <div class="help-title">Need help?</div>
        <div class="help-text">Please check our docs</div>
        <a href="#" class="help-btn">DOCUMENTATION</a>
    </div>

</aside>