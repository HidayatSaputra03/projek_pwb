<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h1 class="page-title">Kelola kategori</h1>
<p class="muted">Halaman khusus admin.</p>

<div class="card pad">
    <h2><?= $edit ? 'Edit kategori' : 'Tambah kategori' ?></h2>
    <form class="inline-form" method="post" action="<?= $edit ? base_url('admin/kategori/' . $edit['id'] . '/update') : base_url('admin/kategori/simpan') ?>">
        <?= csrf_field() ?>
        <input class="input" type="text" name="name" value="<?= esc(old('name', $edit['name'] ?? '')) ?>" placeholder="Nama kategori" maxlength="50" required>
        <button class="btn btn-primary" type="submit"><?= $edit ? 'Simpan' : 'Tambah' ?></button>
        <?php if ($edit): ?><a class="btn btn-ghost" href="<?= base_url('admin/kategori') ?>">Batal</a><?php endif; ?>
    </form>
</div>

<div class="card table-wrap">
    <table class="table">
        <thead><tr><th>#</th><th>Nama</th><th>Slug</th><th class="right">Aksi</th></tr></thead>
        <tbody>
        <?php foreach ($categories as $c): ?>
            <tr>
                <td><?= $c['id'] ?></td>
                <td><?= esc($c['name']) ?></td>
                <td><?= esc($c['slug']) ?></td>
                <td class="right actions">
                    <a class="btn btn-ghost" href="<?= base_url('admin/kategori/' . $c['id'] . '/edit') ?>">Edit</a>
                    <form method="post" action="<?= base_url('admin/kategori/' . $c['id'] . '/hapus') ?>" onsubmit="return confirm('Hapus kategori ini?')">
                        <?= csrf_field() ?>
                        <button class="btn btn-danger" type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (! $categories): ?><tr><td colspan="4" class="muted">Belum ada kategori.</td></tr><?php endif; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
