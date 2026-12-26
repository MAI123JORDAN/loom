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
<section class="auth-card auth-card-signup">
    <a class="brand auth-brand" href="/"><span class="brand-mark">S</span><span>storeflow<span class="brand-period">.</span></span></a>
    <div class="auth-heading"><span class="auth-kicker">START WITH A CLEARER VIEW</span><h1>Create your account.</h1><p>Set up your business workspace and explore StoreFlow free for 30 days.</p></div>
    <form class="auth-form" action="/signup.php" method="POST">
        <div class="form-two-columns"><div><label for="signup-first-name">First name</label><div class="input-wrap"><input id="signup-first-name" type="text" name="first_name" placeholder="Jordan" autocomplete="given-name" required></div></div><div><label for="signup-last-name">Last name</label><div class="input-wrap"><input id="signup-last-name" type="text" name="last_name" placeholder="Doe" autocomplete="family-name" required></div></div></div>
        <label for="signup-email">Email address</label><div class="input-wrap"><span class="input-prefix">✉</span><input id="signup-email" type="email" name="email" placeholder="you@business.com" autocomplete="email" required></div>
        <label for="business-name">Business name</label><div class="input-wrap"><span class="input-prefix">⌂</span><input id="business-name" type="text" name="business_name" placeholder="e.g. Green Market" required></div>
        <label for="business-type">Business category</label><div class="input-wrap select-wrap"><span class="input-prefix">▤</span><select id="business-type" name="business_type" required><option value="" selected disabled>Select your business type</option><option>General store</option><option>Mini-market</option><option>Depot / Beverage store</option><option>Clothing store</option><option>Electronics store</option><option>Other</option></select></div>
        <label for="signup-password">Create password</label><div class="input-wrap"><span class="input-prefix">⌑</span><input id="signup-password" type="password" name="password" placeholder="At least 8 characters" minlength="8" autocomplete="new-password" required><button class="password-toggle" type="button" data-password-toggle="signup-password" aria-label="Show password">Show</button></div>
        <label class="checkbox-row terms-row"><input type="checkbox" name="terms" required><span>I agree to the <a href="#terms" data-toast="Add your terms and privacy pages when the project is ready.">terms of service</a> and <a href="#privacy" data-toast="Add your privacy policy when the project is ready.">privacy policy</a>.</span></label>
        <button class="button button-primary button-full button-large" type="submit">Create my workspace <span>→</span></button>
    </form>
    <p class="auth-switch">Already have an account? <a href="/login.php">Sign in</a></p>
    <div class="trial-included"><span>✓</span><div><strong>30-day free trial included</strong><small>No payment details required for this demo.</small></div></div>
</section>

    </main>
    <div class="auth-bottom-note">© <?= date('Y') ?> StoreFlow. Simple tools for growing businesses.</div>
</body>
</html>
