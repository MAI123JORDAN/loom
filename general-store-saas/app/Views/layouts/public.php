<?php
$pageTitle = $pageTitle ?? 'StoreFlow';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f7f8fc">
    <meta name="description" content="StoreFlow helps small and growing businesses manage stock, sales, cash and customers.">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <script src="/assets/js/script.js" defer></script>
</head>
<body class="public-body">
    <?php require dirname(__DIR__) . '/partials/public-nav.php'; ?>
    <main>
        <?php require $viewFile; ?>
    </main>
    <?php require dirname(__DIR__) . '/partials/public-footer.php'; ?>
</body>
</html>
