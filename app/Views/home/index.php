<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
$buatUrl = static function (array $ubah) use ($q, $kategori, $lokasi) {
    $param = array_filter(array_merge(['q' => $q, 'kategori' => $kategori, 'lokasi' => $lokasi], $ubah), static fn ($v) => $v !== '' && $v !== null);
    return base_url('/') . ($param ? '?' . http_build_query($param) : '');
};
?>
<section class="hero">
    <div>
        <span class="hero-tag">◉ Lokasi terdekat</span>
        <h1>Temukan barang di sekitar anda</h1>
        <p>Jual beli di sekitar anda</p>
        <form method="get" action="<?= base_url('/') ?>" class="loc-form">
            <?php if ($q !== ''): ?><input type="hidden" name="q" value="<?= esc($q) ?>"><?php endif; ?>
            <?php if ($kategori !== ''): ?><input type="hidden" name="kategori" value="<?= esc($kategori) ?>"><?php endif; ?>
            <select name="lokasi" onchange="this.form.submit()">
                <option value="">Semua lokasi</option>
                <?php foreach ($locations as $l): ?>
                    <option value="<?= esc($l) ?>" <?= $lokasi === $l ? 'selected' : '' ?>><?= esc($l) ?></option>
                <?php endforeach; ?>
            </select>
            <noscript><button class="btn btn-ghost">Terapkan</button></noscript>
        </form>
    </div>
    <svg class="hero-art" viewBox="0 0 420 220" fill="none" aria-hidden="true">
        <circle cx="260" cy="110" r="95" fill="#d4ecdc"/>
        <path d="M20 190h380" stroke="#15915a" stroke-width="2" opacity=".5"/>
        <rect x="120" y="85" width="140" height="105" fill="#fff" stroke="#12291f" stroke-width="3"/>
        <path d="M110 85l12-38h116l12 38z" fill="#15915a" stroke="#12291f" stroke-width="3"/>
        <rect x="136" y="110" width="52" height="40" stroke="#12291f" stroke-width="3" fill="#fff"/>
        <rect x="208" y="115" width="34" height="75" stroke="#12291f" stroke-width="3" fill="#fff"/>
        <rect x="270" y="150" width="46" height="40" fill="#f8d9a8" stroke="#12291f" stroke-width="3"/>
        <rect x="320" y="140" width="40" height="50" fill="#f8d9a8" stroke="#12291f" stroke-width="3"/>
        <path d="M330 30c-18 0-30 13-30 29 0 22 30 50 30 50s30-28 30-50c0-16-12-29-30-29z" fill="#15915a" stroke="#12291f" stroke-width="3"/>
        <circle cx="330" cy="58" r="9" fill="#fff" stroke="#12291f" stroke-width="3"/>
    </svg>
</section>

<section>
    <h2 class="section-title">Berada</h2>
    <p class="muted">Temuan di sekitar anda.<?= $q !== '' ? ' Hasil untuk "<strong>' . esc($q) . '</strong>".' : '' ?></p>

    <div class="chips">
        <a class="chip <?= $kategori === '' ? 'active' : '' ?>" href="<?= $buatUrl(['kategori' => '']) ?>">Semua</a>
        <?php foreach ($categories as $c): ?>
            <a class="chip <?= $kategori === $c['slug'] ? 'active' : '' ?>" href="<?= $buatUrl(['kategori' => $c['slug']]) ?>"><?= esc($c['name']) ?></a>
        <?php endforeach; ?>
    </div>

    <?php if ($products): ?>
    <div class="grid">
        <?php foreach ($products as $p): ?>
        <a class="card product" href="<?= base_url('produk/' . $p['id']) ?>">
            <div class="thumb">
                <?php if ($p['image']): ?>
                    <img src="<?= base_url('uploads/products/' . $p['image']) ?>" alt="<?= esc($p['title']) ?>" loading="lazy">
                <?php else: ?><div class="noimg">Tanpa foto</div><?php endif; ?>
                <span class="tag"><?= $p['item_condition'] === 'new' ? 'Baru' : 'Bekas' ?></span>
            </div>
            <div class="product-body">
                <div class="product-title"><?= esc($p['title']) ?></div>
                <div class="price"><?= rupiah($p['price']) ?></div>
                <div class="meta"><span>◉ <?= esc($p['location']) ?></span><span><?= waktu_lalu($p['created_at']) ?></span></div>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
    <div class="pager"><?= $pager->links() ?></div>
    <?php else: ?>
        <div class="empty">
            <p>Belum ada iklan yang cocok.</p>
            <?php if (session()->get('logged_in')): ?>
                <a class="btn btn-primary" href="<?= base_url('produk/baru') ?>">Pasang iklan pertama</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</section>
<?= $this->endSection() ?>
