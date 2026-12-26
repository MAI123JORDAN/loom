<?php
$pageTitle = $pageTitle ?? 'Dashboard | StoreFlow';
$activePage = $activePage ?? 'overview';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f7f8fc">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <script src="/assets/js/script.js" defer></script>
</head>
<body class="app-body">
    <div class="app-layout">
        <?php require dirname(__DIR__) . '/partials/sidebar.php'; ?>
        <div class="app-main-wrap">
            <?php require dirname(__DIR__) . '/partials/app-topbar.php'; ?>
            <main class="app-main">
                <?php require $viewFile; ?>
            </main>
            <footer class="app-footer">StoreFlow workspace <span>·</span> Demo interface — connect your backend</footer>
        </div>
    </div>
    <div class="sidebar-scrim" data-sidebar-close></div>
    <div class="toast" id="toast" role="status" aria-live="polite"></div>
</body>
</html>
