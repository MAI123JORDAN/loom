<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></title>
</head>
<body>
<header>
    <h1>NoteSpace</h1>
</header>
<main>
    <?php require $contentView; ?>
</main>
</body>
</html>
