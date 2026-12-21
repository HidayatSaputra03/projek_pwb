<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
$errors  = session()->getFlashdata('errors') ?? [];
$edit    = $product !== null;
$action  = $edit ? base_url('produk/' . $product['id'] . '/update') : base_url('produk/simpan');
$nilai   = static fn (string $f, $default = '') => old($f, $edit ? ($product[$f] ?? $default) : $default);
$kondisi = $nilai('item_condition');
?>
<nav class="breadcrumb">
    <a href="<?= base_url('/') ?>">Marketplace</a> <span>›</span> <strong><?= $edit ? 'Edit iklan' : 'Post an Ad' ?></strong>
</nav>
<h1 class="page-title"><?= $edit ? 'Edit iklan' : 'Post an Ad' ?></h1>
<p class="muted">Tambahkan beberapa detail agar pembeli di sekitar mudah menemukan barangmu.</p>

<form action="<?= $action ?>" method="post" enctype="multipart/form-data" novalidate>
    <?= csrf_field() ?>
    <div class="two-col">
        <div>
            <div class="card pad">
                <h2>Foto produk</h2>
                <p class="muted small">Format JPG atau PNG, maksimal 2 MB.<?= $edit ? ' Kosongkan jika tidak ingin mengganti foto.' : '' ?></p>
                <label class="upload" for="image">
                    <?php if ($edit && $product['image']): ?>
                        <img id="preview" src="<?= base_url('uploads/products/' . $product['image']) ?>" alt="">
                    <?php else: ?>
                        <img id="preview" alt="" hidden>
                    <?php endif; ?>
                    <span id="upload-text"><strong class="link">Klik untuk upload</strong> foto produk</span>
                </label>
                <input type="file" id="image" name="image" accept="image/png,image/jpeg" hidden>
                <?php if (isset($errors['image'])): ?><small class="err"><?= esc($errors['image']) ?></small><?php endif; ?>
            </div>

            <div class="card pad">
                <h2>Detail barang</h2>
                <div class="field">
                    <label for="title">Nama produk</label>
                    <input class="input" type="text" id="title" name="title" value="<?= esc($nilai('title')) ?>" placeholder="mis. iPhone 13 · 128 GB">
                    <?php if (isset($errors['title'])): ?><small class="err"><?= esc($errors['title']) ?></small><?php endif; ?>
                </div>
                <div class="row2">
                    <div class="field">
                        <label for="category_id">Kategori</label>
                        <select class="input" id="category_id" name="category_id">
                            <option value="">Pilih kategori</option>
                            <?php foreach ($categories as $c): ?>
                                <option value="<?= $c['id'] ?>" <?= (string) $nilai('category_id') === (string) $c['id'] ? 'selected' : '' ?>><?= esc($c['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (isset($errors['category_id'])): ?><small class="err"><?= esc($errors['category_id']) ?></small><?php endif; ?>
                    </div>
                    <div class="field">
                        <label for="price">Harga</label>
                        <div class="input-prefix"><span>Rp</span><input type="number" min="1" id="price" name="price" value="<?= esc($nilai('price')) ?>" placeholder="0"></div>
                        <?php if (isset($errors['price'])): ?><small class="err"><?= esc($errors['price']) ?></small><?php endif; ?>
                    </div>
                </div>
                <div class="row2">
                    <div class="field">
                        <label>Kondisi barang</label>
                        <div class="radios">
                            <label class="radio"><input type="radio" name="item_condition" value="new" <?= $kondisi === 'new' ? 'checked' : '' ?>> Baru</label>
                            <label class="radio"><input type="radio" name="item_condition" value="used" <?= $kondisi === 'used' ? 'checked' : '' ?>> Bekas</label>
                        </div>
                        <?php if (isset($errors['item_condition'])): ?><small class="err"><?= esc($errors['item_condition']) ?></small><?php endif; ?>
                    </div>
                    <div class="field">
                        <label for="location">Lokasi</label>
                        <input class="input" list="kota" id="location" name="location" value="<?= esc($nilai('location')) ?>" placeholder="mis. Semarang">
                        <datalist id="kota">
                            <?php foreach (['Semarang', 'Jakarta Selatan', 'Jakarta Barat', 'Jakarta Pusat', 'Tangerang', 'Depok', 'Bekasi', 'Bogor', 'Bandung', 'Yogyakarta', 'Solo', 'Surabaya', 'Medan', 'Makassar', 'Denpasar'] as $k): ?>
                                <option value="<?= $k ?>">
                            <?php endforeach; ?>
                        </datalist>
                        <?php if (isset($errors['location'])): ?><small class="err"><?= esc($errors['location']) ?></small><?php endif; ?>
                    </div>
                </div>
                <div class="field">
                    <label for="description">Deskripsi produk</label>
                    <textarea class="input" id="description" name="description" rows="5" placeholder="Jelaskan kondisi barang dan kelengkapannya."><?= esc($nilai('description')) ?></textarea>
                    <?php if (isset($errors['description'])): ?><small class="err"><?= esc($errors['description']) ?></small><?php endif; ?>
                </div>
            </div>
            <div class="right">
                <a class="btn btn-ghost" href="<?= base_url($edit ? 'produk/' . $product['id'] : '/') ?>">Batal</a>
                <button type="submit" class="btn btn-primary">+ <?= $edit ? 'Simpan perubahan' : 'Publish Ad' ?></button>
            </div>
        </div>

        <aside class="card pad tips">
            <h2>💡 Tips iklan yang bagus</h2>
            <p><strong>✓ Pakai foto yang jelas</strong><br><small class="muted">Foto dengan cahaya baik dan dari beberapa sisi.</small></p>
            <p><strong>✓ Jujur soal kondisi</strong><br><small class="muted">Sebutkan lecet, kerusakan, atau kelengkapan yang kurang.</small></p>
            <p><strong>✓ Tentukan harga wajar</strong><br><small class="muted">Cek barang serupa untuk tahu harga pasaran.</small></p>
        </aside>
    </div>
</form>
<script>
document.getElementById('image').addEventListener('change', function () {
    var f = this.files[0]; if (!f) return;
    var img = document.getElementById('preview');
    img.src = URL.createObjectURL(f); img.hidden = false;
    document.getElementById('upload-text').textContent = f.name;
});
</script>
<?= $this->endSection() ?>
