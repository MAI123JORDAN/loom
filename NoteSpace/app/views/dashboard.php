<?php

// This page is private. Check authentication before displaying any content.
require_once __DIR__ . '/../core/session.php';
requireLogin();
?>

<h2>Welcome, <?= htmlspecialchars($_SESSION['user_name'], ENT_QUOTES, 'UTF-8') ?></h2>
<p>You are signed in. Notes features will be added in a later phase.</p>

<form method="post" action="/?page=logout">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(getCsrfToken(), ENT_QUOTES, 'UTF-8') ?>">
    <button type="submit">Sign out</button>
</form>
