<?php
$logged  = (bool) session()->get('logged_in');
$isAdmin = session()->get('role') === 'admin';
$recent  = session()->get('recent_searches') ?? [];
$unread  = $logged ? jumlah_belum_dibaca() : 0;
$errors  = session()->getFlashdata('errors') ?? [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'LapakKu') ?> · LapakKu</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>
<header class="topbar">
    <div class="container topbar-inner">
        <a class="brand" href="<?= base_url('/') ?>">
            <span class="brand-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8h12l1 12H5L6 8z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/></svg>
            </span>LapakKu
        </a>

        <?php if (empty($hideSearch)): ?>
        <div class="search">
            <form action="<?= base_url('/') ?>" method="get" autocomplete="off">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                <input type="text" name="q" value="<?= esc($q ?? '') ?>" placeholder="Pencarian">
            </form>
            <?php if ($recent): ?>
            <ul class="suggest">
                <?php foreach ($recent as $r): ?>
                    <li><a href="<?= base_url('/') . '?q=' . urlencode($r) ?>"><?= esc($r) ?></a></li>
                <?php endforeach; ?>
            </ul>
            <?php endif; ?>
        </div>
        <?php else: ?>
        <div class="spacer"></div>
        <?php endif; ?>

        <nav class="nav">
            <?php if ($logged): ?>
                <a class="btn btn-primary" href="<?= base_url('produk/baru') ?>">+ Tambah</a>
                <a class="nav-link" href="<?= base_url('inbox') ?>">Inbox<?php if ($unread): ?> <span class="badge"><?= $unread ?></span><?php endif; ?></a>
                <details class="dropdown">
                    <summary class="nav-link">Profile</summary>
                    <div class="menu">
                        <div class="menu-user"><strong><?= esc(session()->get('name')) ?></strong><small><?= esc(session()->get('email')) ?></small></div>
                        <a href="<?= base_url('iklan-saya') ?>">Iklan saya</a>
                        <?php if ($isAdmin): ?>
                            <a href="<?= base_url('admin/kategori') ?>">Kelola kategori</a>
                            <a href="<?= base_url('admin/users') ?>">Kelola pengguna</a>
                        <?php endif; ?>
                        <form action="<?= base_url('logout') ?>" method="post">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn-logout">KELUAR</button>
                        </form>
                    </div>
                </details>
            <?php else: ?>
                <a class="nav-link <?= ($title ?? '') === 'Masuk' ? 'active' : '' ?>" href="<?= base_url('login') ?>">Masuk</a>
                <a class="nav-link <?= ($title ?? '') === 'Buat akun' ? 'active' : '' ?>" href="<?= base_url('register') ?>">Buat akun</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main class="container main">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-error"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <?= $this->renderSection('content') ?>
</main>

<footer class="footer">
    <div class="container footer-inner">
        <strong>LapakKu</strong>
        <span>Good finds, close to home.</span>
    </div>
</footer>
</body>
</html>
