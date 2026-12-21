<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $errors = session()->getFlashdata('errors') ?? []; ?>
<div class="auth-box">
    <h1 class="auth-title">Buat akun</h1>
    <p class="muted">Cari sesuatu di sekitar mu.</p>

    <form action="<?= base_url('register') ?>" method="post" novalidate>
        <?= csrf_field() ?>
        <div class="field">
            <label for="name">Nama lengkap</label>
            <input class="input" type="text" id="name" name="name" value="<?= esc(old('name')) ?>" placeholder="Nama lengkap" required>
            <?php if (isset($errors['name'])): ?><small class="err"><?= esc($errors['name']) ?></small><?php endif; ?>
        </div>
        <div class="field">
            <label for="email">Email</label>
            <input class="input" type="email" id="email" name="email" value="<?= esc(old('email')) ?>" placeholder="lapakku@example.com" required>
            <?php if (isset($errors['email'])): ?><small class="err"><?= esc($errors['email']) ?></small><?php endif; ?>
        </div>
        <div class="field">
            <label for="phone">Nomor telepon</label>
            <input class="input" type="tel" id="phone" name="phone" value="<?= esc(old('phone')) ?>" placeholder="+62 812 3456 7890" required>
            <?php if (isset($errors['phone'])): ?><small class="err"><?= esc($errors['phone']) ?></small><?php endif; ?>
        </div>
        <div class="field">
            <label for="password">Password</label>
            <input class="input" type="password" id="password" name="password" placeholder="Minimal 8 karakter" required>
            <?php if (isset($errors['password'])): ?><small class="err"><?= esc($errors['password']) ?></small><?php endif; ?>
        </div>
        <div class="field">
            <label for="password_confirm">Konfirmasi password</label>
            <input class="input" type="password" id="password_confirm" name="password_confirm" placeholder="Ulangi password" required>
            <?php if (isset($errors['password_confirm'])): ?><small class="err"><?= esc($errors['password_confirm']) ?></small><?php endif; ?>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Buat akun</button>
    </form>
    <p class="center muted">Sudah punya akun? <a class="link" href="<?= base_url('login') ?>">MASUK.</a></p>
</div>
<?= $this->endSection() ?>
