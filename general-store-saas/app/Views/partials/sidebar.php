<aside class="sidebar" id="app-sidebar">
    <div class="sidebar-top">
        <a class="brand" href="/dashboard.php">
            <span class="brand-mark">S</span><span>storeflow<span class="brand-period">.</span></span>
        </a>
        <button class="icon-button sidebar-close" type="button" aria-label="Close sidebar" data-sidebar-close>×</button>
    </div>
    <div class="workspace-switcher">
        <span class="workspace-avatar">GM</span>
        <span class="workspace-meta"><strong>Green Market</strong><small>Business workspace</small></span>
        <span class="workspace-chevron">⌄</span>
    </div>
    <div class="sidebar-label">WORKSPACE</div>
    <nav class="sidebar-nav" aria-label="Workspace navigation">
        <a class="sidebar-link <?= $activePage === 'overview' ? 'active' : '' ?>" href="/dashboard.php"><span class="nav-icon">▦</span>Overview</a>
        <a class="sidebar-link" href="#products" data-demo-link><span class="nav-icon">▤</span>Products <span class="nav-count">128</span></a>
        <a class="sidebar-link" href="#inventory" data-demo-link><span class="nav-icon">◫</span>Inventory</a>
        <a class="sidebar-link" href="#sales" data-demo-link><span class="nav-icon">↗</span>Sales</a>
        <a class="sidebar-link" href="#customers" data-demo-link><span class="nav-icon">♙</span>Customers & debts</a>
        <a class="sidebar-link" href="#expenses" data-demo-link><span class="nav-icon">↘</span>Expenses</a>
        <a class="sidebar-link" href="#reports" data-demo-link><span class="nav-icon">▥</span>Reports</a>
    </nav>
    <div class="sidebar-label sidebar-label-lower">PREFERENCES</div>
    <nav class="sidebar-nav" aria-label="Settings navigation">
        <a class="sidebar-link" href="#settings" data-demo-link><span class="nav-icon">⚙</span>Settings</a>
        <a class="sidebar-link" href="#help" data-demo-link><span class="nav-icon">?</span>Help & support</a>
    </nav>
    <div class="sidebar-bottom">
        <div class="trial-card">
            <div class="trial-card-top"><span>FREE TRIAL</span><span class="trial-dot"></span></div>
            <strong>24 days left</strong>
            <div class="trial-progress"><span></span></div>
            <a href="#plans" data-demo-link>Explore plans <span>→</span></a>
        </div>
        <a class="profile-row" href="#profile" data-demo-link>
            <span class="profile-avatar">JD</span>
            <span class="profile-meta"><strong>Jordan D.</strong><small>Store administrator</small></span>
            <span class="profile-more">···</span>
        </a>
        <a class="sidebar-logout" href="/login.php"><span class="nav-icon">↪</span>Sign out <small>demo link</small></a>
    </div>
</aside>
