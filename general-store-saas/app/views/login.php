<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f7f8fc">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="/assets/style.css">
    <script src="/assets/script.js" defer></script>
</head>
<body class="auth-body">
    <a class="auth-back-link" href="/index.php"><span aria-hidden="true">←</span> Back to home</a>
    <main class="auth-shell">
<section class="auth-card">
    <a class="brand auth-brand" href="/"><span class="brand-mark">S</span><span>storeflow<span class="brand-period">.</span></span></a>
    <div class="auth-heading"><span class="auth-kicker">WELCOME BACK</span><h1>Sign in to your workspace.</h1><p>Pick up where you left off and keep your business moving.</p></div>
    <form class="auth-form" action="/login.php" method="POST">
        <label for="login-email">Email address</label>
        <div class="input-wrap"><span class="input-prefix">✉</span><input id="login-email" type="email" name="email" placeholder="you@business.com" autocomplete="email" required></div>
        <div class="label-row"><label for="login-password">Password</label><a href="#forgot-password" data-toast="Password reset will be implemented in the backend.">Forgot password?</a></div>
        <div class="input-wrap"><span class="input-prefix">⌑</span><input id="login-password" type="password" name="password" placeholder="Enter your password" autocomplete="current-password" required><button class="password-toggle" type="button" data-password-toggle="login-password" aria-label="Show password">Show</button></div>
        <label class="checkbox-row"><input type="checkbox" name="remember"><span>Keep me signed in</span></label>
        <button class="button button-primary button-full button-large" type="submit">Sign in <span>→</span></button>
    </form>
    <p class="auth-switch">New to StoreFlow? <a href="/signup.php">Create an account</a></p>
    <div class="auth-security"><span>◇</span> Your business workspace stays private.</div>
</section>
<div class="auth-side-note"><span class="auth-note-mark">“</span><p>Good decisions start with a clear picture of your business.</p><small>STOREFLOW · BUSINESS MANAGEMENT</small></div>

    </main>
    <div class="auth-bottom-note">© <?= date('Y') ?> StoreFlow. Simple tools for growing businesses.</div>
</body>
</html>
