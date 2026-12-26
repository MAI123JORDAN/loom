
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f7f8fc">

    <meta
        name="description"
        content="StoreFlow helps small and growing businesses manage stock, sales, cash and customers."
    >

    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>

    <!-- Main stylesheet and JavaScript files -->
    <link rel="stylesheet" href="/assets/style.css">
    <script src="/assets/script.js" defer></script>
</head>

<body class="public-body">

    <!-- ==========================================
         PUBLIC NAVIGATION BAR
         Contains the brand, navigation links and authentication buttons
    =========================================== -->
    <header class="public-nav-wrap">

        <nav class="public-nav container" aria-label="Main navigation">

            <!-- Brand logo -->
            <a class="brand" href="/index.php" aria-label="StoreFlow home">
                <span class="brand-mark">S</span>
                <span>storeflow<span class="brand-period">.</span></span>
            </a>

            <!-- Mobile navigation toggle button -->
            <button
                class="icon-button mobile-nav-toggle"
                type="button"
                aria-label="Open navigation"
                aria-expanded="false"
                data-mobile-nav-toggle
            >
                <span></span>
                <span></span>
                <span></span>
            </button>

            <!-- Main navigation links -->
            <div class="public-nav-links" data-mobile-nav>

                <a href="/index.php#features">Features</a>

                <a href="/index.php#how-it-works">
                    How it works
                </a>

                <a href="/index.php#business-types">
                    Who it's for
                </a>

                <!-- Authentication buttons displayed in mobile navigation -->
                <div class="nav-mobile-actions">

                    <a
                        class="button button-ghost button-small"
                        href="/login.php"
                    >
                        Sign in
                    </a>

                    <a
                        class="button button-primary button-small"
                        href="/signup.php"
                    >
                        Start free trial <span aria-hidden="true">→</span>
                    </a>

                </div>

            </div>

            <!-- Authentication buttons displayed in desktop navigation -->
            <div class="public-nav-actions">

                <a
                    class="button button-ghost button-small"
                    href="/login.php"
                >
                    Sign in
                </a>

                <a
                    class="button button-primary button-small"
                    href="/signup.php"
                >
                    Start free trial <span aria-hidden="true">→</span>
                </a>

            </div>

        </nav>

    </header>


    <!-- ==========================================
         MAIN PUBLIC PAGE CONTENT
    =========================================== -->
    <main>

        <!-- ==========================================
             HERO SECTION
             Introduces StoreFlow and its main benefits
        =========================================== -->
        <section class="hero-section">

            <div class="container hero-grid">

                <!-- Hero text and call-to-action buttons -->
                <div class="hero-copy">

                    <div class="eyebrow">
                        <span class="eyebrow-dot"></span>
                        BUSINESS MANAGEMENT, MADE CLEAR
                    </div>

                    <h1>
                        Run your store.<br>
                        <span>Know your numbers.</span>
                    </h1>

                    <p class="hero-description">
                        Keep your products, sales, expenses and customer accounts
                        in one simple place. Spend less time checking notebooks
                        and more time growing your business.
                    </p>

                    <!-- Main hero action buttons -->
                    <div class="hero-actions">

                        <a
                            class="button button-primary button-large"
                            href="/signup.php"
                        >
                            Start your 30-day free trial
                            <span aria-hidden="true">→</span>
                        </a>

                        <a
                            class="button button-text button-large"
                            href="#how-it-works"
                        >
                            See how it works
                            <span aria-hidden="true">↓</span>
                        </a>

                    </div>

                    <!-- Social proof / target audience information -->
                    <div class="hero-proof">

                        <div class="proof-avatars">
                            <span>AM</span>
                            <span>MK</span>
                            <span>JD</span>
                        </div>

                        <p>
                            <strong>Made for everyday business.</strong><br>
                            <span>From neighbourhood shops to growing stores.</span>
                        </p>

                    </div>

                </div>


                <!-- Hero dashboard illustration -->
                <div
                    class="hero-visual"
                    aria-label="Illustration of the StoreFlow dashboard"
                >

                    <!-- Decorative visual elements -->
                    <div class="visual-orbit orbit-one"></div>
                    <div class="visual-orbit orbit-two"></div>

                    <!-- Floating weekly sales information -->
                    <div class="floating-note note-sales">

                        <span class="note-icon note-icon-green">↗</span>

                        <span>
                            <small>Sales this week</small>
                            <strong>+18.6%</strong>
                        </span>

                    </div>


                    <!-- Dashboard preview card -->
                    <div class="dashboard-preview">

                        <!-- Dashboard preview header -->
                        <div class="preview-top">

                            <span class="preview-brand">
                                <i>S</i>
                                storeflow
                            </span>

                            <span class="preview-dots">•••</span>

                        </div>

                        <!-- Dashboard greeting and date range -->
                        <div class="preview-heading">

                            <div>
                                <small>BUSINESS OVERVIEW PREVIEW</small>
                                <strong>Good morning, Jordan 👋</strong>
                            </div>

                            <span class="preview-range">
                                This week⌄
                            </span>

                        </div>


                        <!-- Dashboard summary statistics -->
                        <div class="preview-stats">

                            <!-- Total sales -->
                            <div>
                                <small>Total sales</small>
                                <strong>₣ 284,500</strong>
                                <span class="positive">↗ 12.8%</span>
                            </div>

                            <!-- Gross profit -->
                            <div>
                                <small>Gross profit</small>
                                <strong>₣ 78,200</strong>
                                <span class="positive">↗ 8.2%</span>
                            </div>

                        </div>


                        <!-- Sales chart heading -->
                        <div class="preview-chart-head">

                            <strong>Sales overview</strong>
                            <small>Last 7 days</small>

                        </div>


                        <!-- Sales chart illustration -->
                        <div class="preview-chart" aria-hidden="true">

                            <!-- Vertical chart labels -->
                            <div class="chart-y">
                                <span>300k</span>
                                <span>200k</span>
                                <span>100k</span>
                                <span>0</span>
                            </div>

                            <!-- Sales chart bars -->
                            <div class="chart-bars">

                                <i style="height:37%"></i>
                                <i style="height:58%"></i>
                                <i style="height:47%"></i>
                                <i style="height:76%"></i>
                                <i style="height:63%"></i>
                                <i style="height:92%"></i>
                                <i class="bar-today" style="height:72%"></i>

                            </div>

                        </div>


                        <!-- Chart day labels -->
                        <div class="preview-days">

                            <span>Mon</span>
                            <span>Tue</span>
                            <span>Wed</span>
                            <span>Thu</span>
                            <span>Fri</span>
                            <span>Sat</span>
                            <span>Sun</span>

                        </div>

                    </div>


                    <!-- Floating stock information -->
                    <div class="floating-note note-stock">

                        <span class="note-icon note-icon-orange">▤</span>

                        <span>
                            <small>Stock to watch</small>
                            <strong>3 products low</strong>
                        </span>

                    </div>

                    <!-- Decorative stamp -->
                    <div class="visual-stamp">
                        YOUR BUSINESS,<br>
                        IN FOCUS.
                    </div>

                </div>

            </div>


            <!-- Summary of the main platform capabilities -->
            <div class="container hero-bottom-line">

                <span>ONE WORKSPACE FOR YOUR BUSINESS</span>

                <div>
                    <i></i> STOCK
                    <i></i> SALES
                    <i></i> CASH
                    <i></i> REPORTS
                </div>

            </div>

        </section>


        <!-- ==========================================
             FEATURES SECTION
             Highlights the main StoreFlow features
        =========================================== -->
        <section class="section section-soft" id="features">

            <div class="container">

                <!-- Features section introduction -->
                <div class="section-heading centered-heading">

                    <div class="eyebrow">
                        EVERYDAY TOOLS, ONE PLACE
                    </div>

                    <h2>
                        Know what's happening<br>
                        inside your business.
                    </h2>

                    <p>
                        StoreFlow brings the important parts of running a store
                        together, so you can make decisions with a clearer picture.
                    </p>

                </div>


                <!-- Feature cards container -->
                <div class="feature-grid">

                    <!-- Feature 1: Inventory management -->
                    <article class="feature-card feature-card-tall">

                        <div class="feature-icon feature-blue">▤</div>

                        <span class="feature-number">
                            01 / INVENTORY
                        </span>

                        <h3>Stay on top of your stock.</h3>

                        <p>
                            Know what came in, what went out and what needs
                            restocking. Keep a clear history of every stock movement.
                        </p>

                        <!-- Sample inventory list -->
                        <div class="mini-stock-list">

                            <!-- Product 1 -->
                            <div>

                                <span class="mini-product-icon">🥫</span>

                                <span>
                                    <b>Tomato paste</b>
                                    <small>Grocery</small>
                                </span>

                                <strong>42 units</strong>

                            </div>

                            <!-- Product 2 -->
                            <div>

                                <span class="mini-product-icon">🧃</span>

                                <span>
                                    <b>Fruit drink</b>
                                    <small>Beverages</small>
                                </span>

                                <strong class="low-stock">4 units</strong>

                            </div>

                            <!-- Product 3 -->
                            <div>

                                <span class="mini-product-icon">🍚</span>

                                <span>
                                    <b>Rice 5kg</b>
                                    <small>Grains</small>
                                </span>

                                <strong>18 bags</strong>

                            </div>

                        </div>

                    </article>


                    <!-- Feature 2: Sales management -->
                    <article class="feature-card">

                        <div class="feature-icon feature-green">↗</div>

                        <span class="feature-number">
                            02 / SALES
                        </span>

                        <h3>Make every sale count.</h3>

                        <p>
                            Record transactions, issue receipts and see what
                            your customers buy most often.
                        </p>

                        <!-- Sample sales illustration -->
                        <div class="feature-illustration sales-illustration">

                            <span>Today's sales</span>

                            <strong>₣ 86,400</strong>

                            <small>
                                ↑ 9.4% compared to yesterday
                            </small>

                            <!-- Small sales chart -->
                            <div class="tiny-bars">

                                <i style="height:30%"></i>
                                <i style="height:47%"></i>
                                <i style="height:38%"></i>
                                <i style="height:68%"></i>
                                <i style="height:56%"></i>
                                <i style="height:85%"></i>
                                <i style="height:72%"></i>

                            </div>

                        </div>

                    </article>


                    <!-- Feature 3: Customer account management -->
                    <article class="feature-card">

                        <div class="feature-icon feature-orange">◷</div>

                        <span class="feature-number">
                            03 / CUSTOMER ACCOUNTS
                        </span>

                        <h3>Keep track of what is owed.</h3>

                        <p>
                            Record customer credit, partial payments and
                            outstanding balances without losing the history.
                        </p>

                        <!-- Sample customer debt information -->
                        <div class="debt-illustration">

                            <!-- Customer 1 -->
                            <div>

                                <span class="debt-avatar">PN</span>

                                <span>
                                    <b>Paul N.</b>
                                    <small>Last payment · Today</small>
                                </span>

                                <strong>₣ 12,500</strong>

                            </div>

                            <!-- Customer 2 -->
                            <div>

                                <span class="debt-avatar debt-avatar-two">MF</span>

                                <span>
                                    <b>Marie F.</b>
                                    <small>Last payment · 2 days ago</small>
                                </span>

                                <strong>₣ 8,000</strong>

                            </div>

                        </div>

                    </article>


                    <!-- Feature 4: Business reports -->
                    <article class="feature-card feature-wide">

                        <!-- Report feature description -->
                        <div>

                            <div class="feature-icon feature-purple">▥</div>

                            <span class="feature-number">
                                04 / BUSINESS REPORTS
                            </span>

                            <h3>See more than just your sales.</h3>

                            <p>
                                Review revenue, estimated profit, expenses,
                                stock value and best-selling products over time.
                            </p>

                        </div>


                        <!-- Sample monthly report illustration -->
                        <div class="report-illustration">

                            <div class="report-chip">
                                MONTHLY SUMMARY
                                <span>↗</span>
                            </div>

                            <div class="report-amount">
                                ₣ 1,245,000
                            </div>

                            <small>Sales recorded this month</small>

                            <!-- Report chart visualization -->
                            <div class="report-line">

                                <i></i>
                                <i></i>
                                <i></i>
                                <i></i>
                                <i></i>
                                <i></i>
                                <i></i>
                                <i></i>
                                <i></i>
                                <i></i>
                                <i></i>
                                <i></i>

                            </div>

                            <!-- Chart legend -->
                            <div class="report-legend">

                                <span>
                                    <i></i>
                                    Sales
                                </span>

                                <span>
                                    <i></i>
                                    Expenses
                                </span>

                            </div>

                        </div>

                    </article>

                </div>

            </div>

        </section>


        <!-- ==========================================
             HOW IT WORKS SECTION
             Explains the steps involved in using StoreFlow
        =========================================== -->
        <section class="section" id="how-it-works">

            <div class="container process-grid">

                <!-- Process section introduction -->
                <div class="process-copy">

                    <div class="eyebrow">
                        GETTING STARTED IS SIMPLE
                    </div>

                    <h2>
                        Set up once.<br>
                        <span>Manage every day.</span>
                    </h2>

                    <p>
                        Start with the kind of business you run. StoreFlow gives
                        you a starting catalogue that you can adjust to match
                        your actual products.
                    </p>

                    <a
                        class="button button-primary"
                        href="/signup.php"
                    >
                        Create your workspace <span>→</span>
                    </a>

                </div>


                <!-- Steps explaining how to get started -->
                <div class="process-steps">

                    <!-- Step 1: Create workspace -->
                    <article class="process-step">

                        <span class="step-number">01</span>

                        <div>
                            <h3>Create your business workspace</h3>
                            <p>
                                Add your business name, contact information
                                and preferred settings.
                            </p>
                        </div>

                        <span class="step-symbol">⌂</span>

                    </article>


                    <!-- Step 2: Choose business category -->
                    <article class="process-step">

                        <span class="step-number">02</span>

                        <div>
                            <h3>Choose a business category</h3>
                            <p>
                                Start with suggested product categories and
                                a catalogue you can customize.
                            </p>
                        </div>

                        <span class="step-symbol">▤</span>

                    </article>


                    <!-- Step 3: Record transactions -->
                    <article class="process-step">

                        <span class="step-number">03</span>

                        <div>
                            <h3>Record your first transactions</h3>
                            <p>
                                Add stock, register sales and keep customer
                                balances up to date.
                            </p>
                        </div>

                        <span class="step-symbol">↗</span>

                    </article>


                    <!-- Step 4: Review business performance -->
                    <article class="process-step">

                        <span class="step-number">04</span>

                        <div>
                            <h3>Understand your business better</h3>
                            <p>
                                Use clear summaries and reports to see how
                                your store is doing.
                            </p>
                        </div>

                        <span class="step-symbol">▥</span>

                    </article>

                </div>

            </div>

        </section>


        <!-- ==========================================
             BUSINESS CATEGORIES SECTION
             Shows the different types of businesses
             StoreFlow is designed to support
        =========================================== -->
        <section class="section section-soft" id="business-types">

            <div class="container">

                <!-- Business categories introduction -->
                <div class="section-heading">

                    <div class="eyebrow">
                        BUILT TO BE FLEXIBLE
                    </div>

                    <h2>
                        Different stores.<br>
                        One simple workflow.
                    </h2>

                    <p>
                        Start with a business template, then add, remove or
                        edit products to match the way you work.
                    </p>

                </div>


                <!-- Available business categories -->
                <div class="category-grid">

                    <!-- General stores -->
                    <article class="category-card">

                        <span>🛒</span>

                        <strong>General stores</strong>

                        <small>
                            Everyday essentials and mixed products
                        </small>

                    </article>


                    <!-- Depots and beverage stores -->
                    <article class="category-card">

                        <span>🥤</span>

                        <strong>Depots & beverage stores</strong>

                        <small>
                            Drinks, crates, bottles and returns
                        </small>

                    </article>


                    <!-- Mini-markets -->
                    <article class="category-card">

                        <span>🧺</span>

                        <strong>Mini-markets</strong>

                        <small>
                            Organized aisles and varied stock
                        </small>

                    </article>


                    <!-- Clothing shops -->
                    <article class="category-card">

                        <span>👕</span>

                        <strong>Clothing shops</strong>

                        <small>
                            Sizes, styles and product variations
                        </small>

                    </article>


                    <!-- Electronics shops -->
                    <article class="category-card">

                        <span>💻</span>

                        <strong>Electronics shops</strong>

                        <small>
                            Devices, accessories and serial details
                        </small>

                    </article>


                    <!-- Other business categories -->
                    <article class="category-card">

                        <span>＋</span>

                        <strong>Other businesses</strong>

                        <small>
                            Build a catalogue that fits your store
                        </small>

                    </article>

                </div>

            </div>

        </section>


        <!-- ==========================================
            FREE TRIAL CALL-TO-ACTION SECTION
            Encourages visitors to create an account
        =========================================== -->
        <section class="trial-section">

            <div class="container trial-banner">

                <!-- Trial information -->
                <div>

                    <div class="eyebrow eyebrow-light">
                        YOUR FIRST MONTH IS ON US
                    </div>

                    <h2>Get to know your numbers.</h2>

                    <p>
                        Try the StoreFlow experience for 30 days. Set up your
                        store, explore the tools and see what better records
                        can do for your daily work.
                    </p>

                </div>

                <!-- Free trial registration button -->
                <a
                    class="button button-white button-large"
                    href="/signup.php"
                >
                    Start your free trial <span>→</span>
                </a>

                <!-- Decorative 30-day trial element -->
                <div class="trial-decoration">
                    30<span>DAYS</span>
                </div>

            </div>

        </section>

    </main>


    <!-- ==========================================
        PUBLIC PAGE FOOTER
        Contains the brand, tagline and copyright
    =========================================== -->
    <footer class="public-footer">

        <div class="container footer-content">

            <!-- Footer brand logo -->
            <a class="brand brand-light" href="/">

                <span class="brand-mark">S</span>
                <span>storeflow<span class="brand-period">.</span></span>

            </a>

            <!-- Footer tagline -->
            <p>
                Less guesswork. Better-managed businesses.
            </p>

            <!-- Dynamic copyright year -->
            <span class="footer-copy">
                © <?= date('Y') ?> StoreFlow
            </span>

        </div>

    </footer>

</body>

</html>
