<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $errors = session()->getFlashdata('errors') ?? []; ?>
<div class="auth-box">
    <h1 class="auth-title">Selamat datang</h1>
    <p class="muted">Masuk untuk menjual dan mencari barang di sekitar.</p>

    <form action="<?= base_url('login') ?>" method="post" novalidate>
        <?= csrf_field() ?>
        <div class="field">
            <label for="email">Email</label>
            <input class="input" type="email" id="email" name="email" value="<?= esc(old('email')) ?>" placeholder="lapakku@gmail.com" required>
            <?php if (isset($errors['email'])): ?><small class="err"><?= esc($errors['email']) ?></small><?php endif; ?>
        </div>
        <div class="field">
            <label for="password">Password</label>
            <input class="input" type="password" id="password" name="password" placeholder="••••••••••" required>
            <?php if (isset($errors['password'])): ?><small class="err"><?= esc($errors['password']) ?></small><?php endif; ?>
        </div>
        <button type="submit" class="btn btn-primary btn-block">MASUK</button>
    </form>
    <p class="center muted">Belum punya akun? <a class="link" href="<?= base_url('register') ?>">Buat akun.</a></p>
</div>
<?= $this->endSection() ?>
