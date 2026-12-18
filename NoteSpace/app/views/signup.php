<h2>Create an account</h2>

<?php foreach ($errors as $error): ?>
    <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
<?php endforeach; ?>

<form method="post" action="/?page=register">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(getCsrfToken(), ENT_QUOTES, 'UTF-8') ?>">

    <label for="name">Name</label>
    <input id="name" name="name" type="text" maxlength="100" required value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>">

    <label for="email">Email</label>
    <input id="email" name="email" type="email" required value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>">

    <label for="password">Password (at least 8 characters)</label>
    <input id="password" name="password" type="password" minlength="8" required>

    <button type="submit">Create account</button>
</form>
