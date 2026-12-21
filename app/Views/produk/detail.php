<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $logged = (bool) session()->get('logged_in'); $isAdmin = session()->get('role') === 'admin'; ?>
<nav class="breadcrumb">
    <a href="<?= base_url('/') ?>">Marketplace</a> <span>›</span>
    <a href="<?= base_url('/') ?>"><?= esc($product['category_name']) ?></a> <span>›</span>
    <strong><?= esc($product['title']) ?></strong>
</nav>

<div class="detail">
    <div>
        <div class="detail-photo">
            <?php if ($product['image']): ?>
                <img src="<?= base_url('uploads/products/' . $product['image']) ?>" alt="<?= esc($product['title']) ?>">
            <?php else: ?><div class="noimg big">Tanpa foto</div><?php endif; ?>
        </div>
        <div class="card pad">
            <h2>Tentang barang ini</h2>
            <p class="desc"><?= nl2br(esc($product['description'])) ?></p>
        </div>
    </div>

    <aside>
        <div class="card pad">
            <div class="tags">
                <span class="tag-soft"><?= $product['item_condition'] === 'new' ? 'Baru' : 'Bekas' ?></span>
                <span class="muted"><?= esc($product['category_name']) ?></span>
            </div>
            <h1 class="detail-title"><?= esc($product['title']) ?></h1>
            <div class="price big"><?= rupiah($product['price']) ?></div>
            <hr>
            <div class="info">◉ <?= esc($product['location']) ?></div>
            <div class="info muted">◷ Diposting <?= waktu_lalu($product['created_at']) ?></div>
        </div>

        <div class="card pad">
            <h2>Kenali penjual</h2>
            <div class="seller">
                <span class="avatar"><?= esc(inisial($product['seller_name'])) ?></span>
                <div><strong><?= esc($product['seller_name']) ?></strong><br><small class="muted">Anggota sejak <?= date('Y', strtotime($product['seller_since'])) ?></small></div>
            </div>

            <?php if ($isOwner): ?>
                <a class="btn btn-primary btn-block" href="<?= base_url('produk/' . $product['id'] . '/edit') ?>">Edit iklan</a>
                <form action="<?= base_url('produk/' . $product['id'] . '/hapus') ?>" method="post" onsubmit="return confirm('Hapus iklan ini?')">
                    <?= csrf_field() ?>
                    <button class="btn btn-danger btn-block" type="submit">Hapus iklan</button>
                </form>
            <?php else: ?>
                <?php if ($logged): ?>
                    <form action="<?= base_url('chat/mulai/' . $product['id']) ?>" method="post">
                        <?= csrf_field() ?>
                        <button class="btn btn-primary btn-block" type="submit">Chat penjual</button>
                    </form>
                    <a class="btn btn-ghost btn-block" target="_blank" rel="noopener" href="<?= esc(link_wa($product['seller_phone'])) ?>">Hubungi penjual</a>
                <?php else: ?>
                    <a class="btn btn-primary btn-block" href="<?= base_url('login') ?>">Login untuk chat penjual</a>
                <?php endif; ?>
                <?php if ($isAdmin): ?>
                    <form action="<?= base_url('produk/' . $product['id'] . '/hapus') ?>" method="post" onsubmit="return confirm('Hapus iklan ini (admin)?')">
                        <?= csrf_field() ?>
                        <button class="btn btn-danger btn-block" type="submit">Hapus iklan (admin)</button>
                    </form>
                <?php endif; ?>
            <?php endif; ?>
        </div>

        <div class="notice">🛡 Saat bertemu penjual, pilih tempat umum.</div>
    </aside>
</div>
<?= $this->endSection() ?>
