<?php
$pageTitle = $pageTitle ?? 'Account | StoreFlow';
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
<body class="auth-body">
    <a class="auth-back-link" href="/">
        <span aria-hidden="true">←</span> Back to home
    </a>
    <main class="auth-shell">
        <?php require $viewFile; ?>
    </main>
    <div class="auth-bottom-note">© <?= date('Y') ?> StoreFlow. Simple tools for growing businesses.</div>
</body>
</html>
