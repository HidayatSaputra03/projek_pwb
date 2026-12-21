<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h1 class="page-title">Kelola pengguna</h1>
<p class="muted">Halaman khusus admin.</p>

<div class="card table-wrap">
    <table class="table">
        <thead><tr><th>#</th><th>Nama</th><th>Email</th><th>Telepon</th><th>Role</th><th>Iklan</th><th>Bergabung</th><th class="right">Aksi</th></tr></thead>
        <tbody>
        <?php foreach ($users as $u): ?>
            <tr>
                <td><?= $u['id'] ?></td>
                <td><?= esc($u['name']) ?></td>
                <td><?= esc($u['email']) ?></td>
                <td><?= esc($u['phone']) ?></td>
                <td><span class="tag-soft"><?= esc($u['role']) ?></span></td>
                <td><?= (int) $u['total_iklan'] ?></td>
                <td><?= date('d M Y', strtotime($u['created_at'])) ?></td>
                <td class="right">
                    <?php if ((int) $u['id'] !== (int) session()->get('user_id')): ?>
                    <form method="post" action="<?= base_url('admin/users/' . $u['id'] . '/hapus') ?>" onsubmit="return confirm('Hapus pengguna ini beserta semua iklannya?')">
                        <?= csrf_field() ?>
                        <button class="btn btn-danger" type="submit">Hapus</button>
                    </form>
                    <?php else: ?><small class="muted">(Anda)</small><?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
