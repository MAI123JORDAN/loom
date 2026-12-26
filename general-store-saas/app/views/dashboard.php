
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f7f8fc">

    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>

    <!-- Main stylesheet and JavaScript files -->
    <link rel="stylesheet" href="/assets/style.css">
    <script src="/assets/script.js" defer></script>
</head>

<body class="app-body">

    <div class="app-layout">

        <!-- ==========================================
            SIDEBAR
            Contains workspace information and navigation
        =========================================== -->
        <aside class="sidebar" id="app-sidebar">

            <!-- Sidebar brand and close button -->
            <div class="sidebar-top">

                <a class="brand" href="/dashboard.php">
                    <span class="brand-mark">S</span>
                    <span>storeflow<span class="brand-period">.</span></span>
                </a>

                <button
                    class="icon-button sidebar-close"
                    type="button"
                    aria-label="Close sidebar"
                    data-sidebar-close
                >
                    ×
                </button>

            </div>

            <!-- Workspace information -->
            <div class="workspace-switcher">

                <span class="workspace-avatar">GM</span>

                <span class="workspace-meta">
                    <strong>Green Market</strong>
                    <small>Business workspace</small>
                </span>

                <span class="workspace-chevron">⌄</span>

            </div>

            <!-- Main workspace navigation -->
            <div class="sidebar-label">WORKSPACE</div>

            <nav class="sidebar-nav" aria-label="Workspace navigation">

                <a class="sidebar-link active" href="/dashboard.php">
                    <span class="nav-icon">▦</span>
                    Overview
                </a>

                <a class="sidebar-link" href="#products" data-demo-link>
                    <span class="nav-icon">▤</span>
                    Products
                    <span class="nav-count">128</span>
                </a>

                <a class="sidebar-link" href="#inventory" data-demo-link>
                    <span class="nav-icon">◫</span>
                    Inventory
                </a>

                <a class="sidebar-link" href="#sales" data-demo-link>
                    <span class="nav-icon">↗</span>
                    Sales
                </a>

                <a class="sidebar-link" href="#customers" data-demo-link>
                    <span class="nav-icon">♙</span>
                    Customers & debts
                </a>

                <a class="sidebar-link" href="#expenses" data-demo-link>
                    <span class="nav-icon">↘</span>
                    Expenses
                </a>

                <a class="sidebar-link" href="#reports" data-demo-link>
                    <span class="nav-icon">▥</span>
                    Reports
                </a>

            </nav>

            <!-- Preferences navigation -->
            <div class="sidebar-label sidebar-label-lower">
                PREFERENCES
            </div>

            <nav class="sidebar-nav" aria-label="Settings navigation">

                <a class="sidebar-link" href="#settings" data-demo-link>
                    <span class="nav-icon">⚙</span>
                    Settings
                </a>

                <a class="sidebar-link" href="#help" data-demo-link>
                    <span class="nav-icon">?</span>
                    Help & support
                </a>

            </nav>

            <!-- Sidebar bottom section -->
            <div class="sidebar-bottom">

                <!-- Free trial information -->
                <div class="trial-card">

                    <div class="trial-card-top">
                        <span>FREE TRIAL</span>
                        <span class="trial-dot"></span>
                    </div>

                    <strong>24 days left</strong>

                    <div class="trial-progress">
                        <span></span>
                    </div>

                    <a href="#plans" data-demo-link>
                        Explore plans <span>→</span>
                    </a>

                </div>

                <!-- Logged-in user profile -->
                <a class="profile-row" href="#profile" data-demo-link>

                    <span class="profile-avatar">JD</span>

                    <span class="profile-meta">
                        <strong>Jordan D.</strong>
                        <small>Store administrator</small>
                    </span>

                    <span class="profile-more">···</span>

                </a>

                <!-- Sign-out link (currently a demo link) -->
                <a class="sidebar-logout" href="/index.php">
                    <span class="nav-icon">↪</span>
                    Sign out
                    <small>demo link</small>
                </a>

            </div>

        </aside>


        <!-- ==========================================
            MAIN APPLICATION WRAPPER
            Contains the topbar, dashboard and footer
        =========================================== -->
        <div class="app-main-wrap">

            <!-- ==========================================
                TOP NAVIGATION BAR
            =========================================== -->
            <header class="app-topbar">

                <!-- Left side of the topbar -->
                <div class="topbar-left">

                    <!-- Mobile sidebar toggle -->
                    <button
                        class="icon-button sidebar-open"
                        type="button"
                        aria-label="Open navigation"
                        data-sidebar-open
                    >
                        ☰
                    </button>

                    <!-- Current page breadcrumb -->
                    <div class="breadcrumb">
                        <span>Workspace</span>
                        <span class="breadcrumb-separator">/</span>
                        <strong>Overview</strong>
                    </div>

                </div>

                <!-- Right side of the topbar -->
                <div class="topbar-actions">

                    <!-- Search field -->
                    <label class="search-box">

                        <span aria-hidden="true">⌕</span>

                        <input
                            type="search"
                            placeholder="Search anything..."
                            aria-label="Search anything"
                        >

                        <kbd>⌘ K</kbd>

                    </label>

                    <!-- Notifications button -->
                    <button
                        class="icon-button notification-button"
                        type="button"
                        aria-label="Notifications"
                        data-toast="No new notifications in this demo."
                    >
                        ♧<i></i>
                    </button>

                    <!-- Current user information -->
                    <div class="topbar-user">

                        <span class="profile-avatar">JD</span>
                        <span>Jordan</span>
                        <span class="topbar-chevron">⌄</span>

                    </div>

                </div>

            </header>


            <!-- ==========================================
                DASHBOARD MAIN CONTENT
            =========================================== -->
            <main class="app-main">

                <!-- Welcome message and dashboard actions -->
                <section class="dashboard-welcome">

                    <div>

                        <div class="eyebrow">
                            <?= strtoupper(date('l, d F Y')) ?>
                        </div>

                        <h1>
                            Good morning, Jordan <span>✦</span>
                        </h1>

                        <p>
                            Here's what's happening with Green Market today.
                        </p>

                    </div>

                    <!-- Dashboard action buttons -->
                    <div class="welcome-actions">

                        <button
                            class="button button-outline"
                            type="button"
                            data-toast="Date filters will be connected to report queries in the backend."
                        >
                            ⌑ <span>Today</span>⌄
                        </button>

                        <button
                            class="button button-primary"
                            type="button"
                            data-toast="Connect this button to your sales form."
                        >
                            ＋ New sale
                        </button>

                    </div>

                </section>


                <!-- Demo notification banner -->
                <div class="dashboard-notice">

                    <span class="notice-icon">✦</span>

                    <div>
                        <strong>You're exploring the demo workspace.</strong>

                        <p>
                            Figures and transactions on this screen are sample data.
                            Connect your PHP/MySQL backend to display real business records.
                        </p>
                    </div>

                    <button
                        type="button"
                        aria-label="Dismiss notice"
                        data-dismiss-notice
                    >
                        ×
                    </button>

                </div>


                <!-- ==========================================
                    BUSINESS SUMMARY / METRIC CARDS
                =========================================== -->
                <section class="metric-grid" aria-label="Business summary">

                    <!-- Total sales -->
                    <article class="metric-card">

                        <div class="metric-top">
                            <span>Total sales</span>
                            <span class="metric-icon metric-icon-blue">↗</span>
                        </div>

                        <div class="metric-value">₣ 284,500</div>

                        <div class="metric-foot">
                            <span class="trend-up">↑ 12.8%</span>
                            <span>vs. previous period</span>
                        </div>

                        <!-- Sales activity visualization -->
                        <div class="metric-spark spark-blue">
                            <i style="height:36%"></i>
                            <i style="height:52%"></i>
                            <i style="height:41%"></i>
                            <i style="height:68%"></i>
                            <i style="height:58%"></i>
                            <i style="height:86%"></i>
                            <i style="height:72%"></i>
                        </div>

                    </article>


                    <!-- Gross profit -->
                    <article class="metric-card">

                        <div class="metric-top">
                            <span>Gross profit</span>
                            <span class="metric-icon metric-icon-green">◈</span>
                        </div>

                        <div class="metric-value">₣ 78,200</div>

                        <div class="metric-foot">
                            <span class="trend-up">↑ 8.2%</span>
                            <span>vs. previous period</span>
                        </div>

                        <!-- Profit activity visualization -->
                        <div class="metric-spark spark-green">
                            <i style="height:28%"></i>
                            <i style="height:45%"></i>
                            <i style="height:38%"></i>
                            <i style="height:63%"></i>
                            <i style="height:56%"></i>
                            <i style="height:76%"></i>
                            <i style="height:88%"></i>
                        </div>

                    </article>


                    <!-- Products currently in stock -->
                    <article class="metric-card">

                        <div class="metric-top">
                            <span>Products in stock</span>
                            <span class="metric-icon metric-icon-purple">▤</span>
                        </div>

                        <div class="metric-value">
                            128 <small>items</small>
                        </div>

                        <div class="metric-foot">
                            <span class="neutral-tag">3 low-stock alerts</span>
                            <span>across 8 categories</span>
                        </div>

                        <!-- Inventory progress indicator -->
                        <div class="metric-progress">
                            <span style="width:76%"></span>
                        </div>

                    </article>


                    <!-- Outstanding customer debts -->
                    <article class="metric-card">

                        <div class="metric-top">
                            <span>Outstanding debts</span>
                            <span class="metric-icon metric-icon-orange">◷</span>
                        </div>

                        <div class="metric-value">₣ 46,500</div>

                        <div class="metric-foot">
                            <span class="trend-down">8 customers</span>
                            <span>with unpaid balances</span>
                        </div>

                        <!-- Debt visualization -->
                        <div class="debt-mini-bars">
                            <i style="height:55%"></i>
                            <i style="height:84%"></i>
                            <i style="height:43%"></i>
                            <i style="height:68%"></i>
                            <i style="height:35%"></i>
                            <i style="height:75%"></i>
                            <i style="height:50%"></i>
                        </div>

                    </article>

                </section>


                <!-- ==========================================
                    DASHBOARD MAIN GRID
                    Sales chart and quick actions
                =========================================== -->
                <section class="dashboard-main-grid">

                    <!-- Sales overview chart -->
                    <article class="panel sales-panel">

                        <div class="panel-heading">

                            <div>
                                <h2>Sales overview</h2>
                                <p>Track how your store is performing.</p>
                            </div>

                            <!-- Select the sales chart period -->
                            <select
                                class="period-select"
                                aria-label="Sales chart period"
                                data-period-select
                            >
                                <option value="week">This week</option>
                                <option value="month">This month</option>
                                <option value="year">This year</option>
                            </select>

                        </div>

                        <!-- Total sales and percentage comparison -->
                        <div class="chart-summary">

                            <strong id="chart-total">₣ 284,500</strong>

                            <span class="trend-up">
                                ↑ 12.8%
                                <small>vs. previous period</small>
                            </span>

                        </div>

                        <!-- Sales bar chart -->
                        <div
                            class="sales-chart"
                            role="img"
                            aria-label="Sample sales bar chart for the selected period"
                        >

                            <!-- Chart vertical axis -->
                            <div class="chart-axis">
                                <span>300k</span>
                                <span>200k</span>
                                <span>100k</span>
                                <span>0</span>
                            </div>

                            <!-- Chart plotting area -->
                            <div class="chart-plot">

                                <!-- Horizontal grid lines -->
                                <div class="chart-grid-lines">
                                    <i></i>
                                    <i></i>
                                    <i></i>
                                    <i></i>
                                </div>

                                <!-- Sales columns -->
                                <div class="chart-columns" id="chart-columns">

                                    <div class="chart-column">
                                        <i style="height:38%"></i>
                                        <span>Mon</span>
                                    </div>

                                    <div class="chart-column">
                                        <i style="height:61%"></i>
                                        <span>Tue</span>
                                    </div>

                                    <div class="chart-column">
                                        <i style="height:49%"></i>
                                        <span>Wed</span>
                                    </div>

                                    <div class="chart-column">
                                        <i style="height:77%"></i>
                                        <span>Thu</span>
                                    </div>

                                    <div class="chart-column">
                                        <i style="height:65%"></i>
                                        <span>Fri</span>
                                    </div>

                                    <div class="chart-column">
                                        <i style="height:92%"></i>
                                        <span>Sat</span>
                                    </div>

                                    <div class="chart-column">
                                        <i class="today-bar" style="height:72%"></i>
                                        <span>Sun</span>
                                    </div>

                                </div>

                            </div>

                        </div>

                    </article>


                    <!-- Quick action shortcuts -->
                    <article class="panel quick-panel">

                        <div class="panel-heading">

                            <div>
                                <h2>Quick actions</h2>
                                <p>Common tasks for your store.</p>
                            </div>

                            <span class="panel-more">···</span>

                        </div>

                        <div class="quick-actions">

                            <!-- Add a new product -->
                            <button
                                type="button"
                                data-toast="Connect this shortcut to your product creation form."
                            >
                                <span class="quick-icon quick-blue">＋</span>

                                <span>
                                    <strong>Add a product</strong>
                                    <small>Register a new item</small>
                                </span>

                                <b>→</b>
                            </button>

                            <!-- Record new stock -->
                            <button
                                type="button"
                                data-toast="Connect this shortcut to your stock-in form."
                            >
                                <span class="quick-icon quick-green">↓</span>

                                <span>
                                    <strong>Record stock in</strong>
                                    <small>Update product quantities</small>
                                </span>

                                <b>→</b>
                            </button>

                            <!-- Add a business expense -->
                            <button
                                type="button"
                                data-toast="Connect this shortcut to your expense form."
                            >
                                <span class="quick-icon quick-orange">↘</span>

                                <span>
                                    <strong>Add an expense</strong>
                                    <small>Record business spending</small>
                                </span>

                                <b>→</b>
                            </button>

                            <!-- View customer debts -->
                            <button
                                type="button"
                                data-toast="Connect this shortcut to your customer accounts page."
                            >
                                <span class="quick-icon quick-purple">♙</span>

                                <span>
                                    <strong>View customer debts</strong>
                                    <small>Follow up on balances</small>
                                </span>

                                <b>→</b>
                            </button>

                        </div>

                    </article>

                </section>


                <!-- ==========================================
                    DASHBOARD BOTTOM GRID
                    Best-selling products and recent activity
                =========================================== -->
                <section class="dashboard-bottom-grid">

                    <!-- Best-selling products table -->
                    <article class="panel products-panel">

                        <div class="panel-heading">

                            <div>
                                <h2>Best-selling products</h2>
                                <p>Products moving fastest this week.</p>
                            </div>

                            <a href="#products" class="panel-link" data-demo-link>
                                View all →
                            </a>

                        </div>

                        <!-- Table wrapper for horizontal scrolling -->
                        <div class="table-scroll">

                            <table class="data-table">

                                <thead>
                                    <tr>
                                        <th>PRODUCT</th>
                                        <th>UNITS SOLD</th>
                                        <th>REVENUE</th>
                                        <th>STATUS</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <!-- Product 1 -->
                                    <tr>
                                        <td>
                                            <span class="product-cell">

                                                <i class="product-thumb thumb-orange">🥤</i>

                                                <span>
                                                    <strong>Mineral water 1.5L</strong>
                                                    <small>Beverages</small>
                                                </span>

                                            </span>
                                        </td>

                                        <td>86</td>
                                        <td>₣ 43,000</td>

                                        <td>
                                            <span class="status-pill status-good">
                                                In stock
                                            </span>
                                        </td>
                                    </tr>


                                    <!-- Product 2 -->
                                    <tr>
                                        <td>
                                            <span class="product-cell">

                                                <i class="product-thumb thumb-green">🍚</i>

                                                <span>
                                                    <strong>Rice 5kg</strong>
                                                    <small>Groceries</small>
                                                </span>

                                            </span>
                                        </td>

                                        <td>42</td>
                                        <td>₣ 84,000</td>

                                        <td>
                                            <span class="status-pill status-good">
                                                In stock
                                            </span>
                                        </td>
                                    </tr>


                                    <!-- Product 3 -->
                                    <tr>
                                        <td>
                                            <span class="product-cell">

                                                <i class="product-thumb thumb-pink">🧴</i>

                                                <span>
                                                    <strong>Cooking oil 1L</strong>
                                                    <small>Household</small>
                                                </span>

                                            </span>
                                        </td>

                                        <td>38</td>
                                        <td>₣ 38,000</td>

                                        <td>
                                            <span class="status-pill status-low">
                                                Low stock
                                            </span>
                                        </td>
                                    </tr>


                                    <!-- Product 4 -->
                                    <tr>
                                        <td>
                                            <span class="product-cell">

                                                <i class="product-thumb thumb-purple">🥫</i>

                                                <span>
                                                    <strong>Tomato paste</strong>
                                                    <small>Groceries</small>
                                                </span>

                                            </span>
                                        </td>

                                        <td>31</td>
                                        <td>₣ 15,500</td>

                                        <td>
                                            <span class="status-pill status-good">
                                                In stock
                                            </span>
                                        </td>
                                    </tr>

                                </tbody>

                            </table>

                        </div>

                    </article>


                    <!-- Recent workspace activity -->
                    <article class="panel activity-panel">

                        <div class="panel-heading">

                            <div>
                                <h2>Recent activity</h2>
                                <p>Latest updates in your workspace.</p>
                            </div>

                            <button
                                class="panel-more"
                                type="button"
                                aria-label="More activity options"
                                data-toast="Activity options are not connected in this demo."
                            >
                                ···
                            </button>

                        </div>

                        <!-- Activity timeline -->
                        <div class="activity-list">

                            <!-- New sale activity -->
                            <div class="activity-item">

                                <span class="activity-icon activity-sale">↗</span>

                                <div>
                                    <strong>New sale recorded</strong>
                                    <p>Sale #SF-0248 · ₣ 12,500</p>
                                    <small>Today, 10:42 AM</small>
                                </div>

                            </div>


                            <!-- Stock update activity -->
                            <div class="activity-item">

                                <span class="activity-icon activity-stock">↓</span>

                                <div>
                                    <strong>Stock updated</strong>
                                    <p>Mineral water 1.5L · +24 units</p>
                                    <small>Today, 9:18 AM</small>
                                </div>

                            </div>


                            <!-- Customer payment activity -->
                            <div class="activity-item">

                                <span class="activity-icon activity-debt">◷</span>

                                <div>
                                    <strong>Customer payment</strong>
                                    <p>Paul N. · ₣ 5,000 received</p>
                                    <small>Yesterday, 4:36 PM</small>
                                </div>

                            </div>


                            <!-- Expense activity -->
                            <div class="activity-item">

                                <span class="activity-icon activity-expense">↘</span>

                                <div>
                                    <strong>Expense recorded</strong>
                                    <p>Transport · ₣ 2,000</p>
                                    <small>Yesterday, 1:05 PM</small>
                                </div>

                            </div>

                        </div>

                    </article>

                </section>

            </main>


            <!-- ==========================================
                FOOTER
            =========================================== -->
            <footer class="app-footer">
                StoreFlow workspace
                <span>·</span>
                Demo interface — connect your backend
            </footer>

        </div>

    </div>


    <!-- ==========================================
        GLOBAL INTERFACE ELEMENTS
        Sidebar overlay and notification toast
    =========================================== -->

    <!-- Background overlay displayed when the sidebar opens -->
    <div class="sidebar-scrim" data-sidebar-close></div>

    <!-- Toast notification container -->
    <div class="toast" id="toast" role="status" aria-live="polite"></div>

</body>

</html>
