<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="head-row">
    <div>
        <h1 class="page-title">Iklan saya</h1>
        <p class="muted">Kelola iklan yang sudah kamu pasang.</p>
    </div>
    <a class="btn btn-primary" href="<?= base_url('produk/baru') ?>">+ Tambah iklan</a>
</div>

<?php if ($products): ?>
<div class="card list">
    <?php foreach ($products as $p): ?>
    <div class="list-row">
        <a class="list-thumb" href="<?= base_url('produk/' . $p['id']) ?>">
            <?php if ($p['image']): ?><img src="<?= base_url('uploads/products/' . $p['image']) ?>" alt=""><?php else: ?><div class="noimg">–</div><?php endif; ?>
        </a>
        <div class="list-info">
            <a class="product-title" href="<?= base_url('produk/' . $p['id']) ?>"><?= esc($p['title']) ?></a>
            <div class="price"><?= rupiah($p['price']) ?></div>
            <small class="muted"><?= esc($p['category_name']) ?> · <?= $p['item_condition'] === 'new' ? 'Baru' : 'Bekas' ?> · <?= esc($p['location']) ?> · <?= waktu_lalu($p['created_at']) ?></small>
        </div>
        <div class="list-actions">
            <a class="btn btn-ghost" href="<?= base_url('produk/' . $p['id'] . '/edit') ?>">Edit</a>
            <form action="<?= base_url('produk/' . $p['id'] . '/hapus') ?>" method="post" onsubmit="return confirm('Hapus iklan ini?')">
                <?= csrf_field() ?>
                <button class="btn btn-danger" type="submit">Hapus</button>
            </form>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php else: ?>
    <div class="empty"><p>Kamu belum punya iklan.</p><a class="btn btn-primary" href="<?= base_url('produk/baru') ?>">Pasang iklan pertama</a></div>
<?php endif; ?>
<?= $this->endSection() ?>
