<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Sistem Karcis Parkir') ?> | ParkirKita</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
</head>
<body>
<header class="site-header">
    <a class="brand" href="<?= site_url('/') ?>">
        <span class="brand-mark">P</span>
        <span>ParkirKita<small>Manajemen karcis parkir</small></span>
    </a>
    <nav class="site-nav" aria-label="Navigasi utama">
        <a href="<?= site_url('/') ?>">Beranda</a>
        <?php if (session('isLoggedIn')): ?>
            <a href="<?= site_url('karcis') ?>">Karcis</a>
            <a href="<?= site_url('laporan') ?>">Laporan</a>
            <span class="nav-user"><?= esc(session('nama')) ?> · <?= esc(ucfirst((string) session('role'))) ?></span>
            <form action="<?= site_url('logout') ?>" method="post">
                <?= csrf_field() ?>
                <button class="button button-outline button-small" type="submit">Keluar</button>
            </form>
        <?php else: ?>
            <a href="<?= site_url('tentang') ?>">Tentang</a>
            <a href="<?= site_url('login') ?>">Masuk</a>
            <a class="button button-small" href="<?= site_url('register') ?>">Daftar petugas</a>
        <?php endif; ?>
    </nav>
</header>

<main class="page-shell">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success" role="status"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-error" role="alert"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('errors')): ?>
        <div class="alert alert-error" role="alert">
            <strong>Mohon periksa kembali data berikut:</strong>
            <ul>
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    <?= $this->renderSection('content') ?>
</main>

<footer class="site-footer">
    <span>ParkirKita · Sistem pencatatan karcis parkir</span>
    <a href="<?= site_url('tentang') ?>">Tentang aplikasi</a>
</footer>
</body>
</html>
