<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h1 class="page-title">Inbox</h1>
<div class="inbox">
    <div class="inbox-list">
        <?php if (! $conversations): ?>
            <p class="muted pad">Belum ada percakapan. Buka iklan lalu klik "Chat penjual".</p>
        <?php endif; ?>
        <?php foreach ($conversations as $c): ?>
            <a class="conv <?= $active && (int) $active['id'] === (int) $c['id'] ? 'on' : '' ?>" href="<?= base_url('inbox/' . $c['id']) ?>">
                <div class="conv-text">
                    <strong><?= esc($c['other_name']) ?></strong>
                    <small class="muted"><?= esc($c['product_title']) ?></small>
                    <span class="last"><?= esc($c['last_body'] ?? 'Belum ada pesan') ?></span>
                </div>
                <?php if ((int) $c['unread'] > 0): ?><span class="badge"><?= (int) $c['unread'] ?></span><?php endif; ?>
            </a>
        <?php endforeach; ?>
    </div>

    <div class="chat">
        <?php if ($active): ?>
            <div class="chat-product">
                <?php if ($active['product']['image']): ?>
                    <img src="<?= base_url('uploads/products/' . $active['product']['image']) ?>" alt="">
                <?php endif; ?>
                <div>
                    <strong><?= esc($active['product']['title']) ?></strong>
                    <div class="price"><?= rupiah($active['product']['price']) ?></div>
                </div>
                <a class="btn btn-ghost" href="<?= base_url('produk/' . $active['product']['id']) ?>">Lihat iklan</a>
            </div>
            <h2 class="chat-name"><?= esc($active['other_name']) ?></h2>

            <div class="bubbles" id="bubbles">
                <?php foreach ($messages as $m): ?>
                    <div class="bubble <?= (int) $m['sender_id'] === $uid ? 'me' : 'them' ?>">
                        <?= nl2br(esc($m['body'])) ?>
                        <small><?= date('H:i', strtotime($m['created_at'])) ?></small>
                    </div>
                <?php endforeach; ?>
                <?php if (! $messages): ?><p class="muted center">Mulai percakapan dengan menyapa.</p><?php endif; ?>
            </div>

            <form class="chat-form" action="<?= base_url('inbox/' . $active['id'] . '/kirim') ?>" method="post">
                <?= csrf_field() ?>
                <input class="input" type="text" name="body" maxlength="1000" placeholder="Tulis pesan…" autocomplete="off" required autofocus>
                <button type="submit" class="btn btn-primary">Kirim</button>
            </form>
            <script>var b = document.getElementById('bubbles'); b.scrollTop = b.scrollHeight;</script>
        <?php else: ?>
            <div class="empty"><p>Pilih percakapan di sebelah kiri.</p></div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
