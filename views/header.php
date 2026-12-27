<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judul) ?> | SakuAman</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header>
    <strong>SakuAman</strong>
    <nav>
        <?php foreach (['index.php' => 'Daftar', 'tambah.php' => 'Tambah', 'ringkasan.php' => 'Ringkasan'] as $url => $nama): ?>
            <a href="<?= $url ?>" <?= basename($_SERVER['SCRIPT_NAME']) === $url ? 'aria-current="page"' : '' ?>><?= $nama ?></a>
        <?php endforeach; ?>
    </nav>
</header>
<main>
    <h1><?= e($judul) ?></h1>
