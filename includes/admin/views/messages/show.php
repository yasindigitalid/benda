<?php
/**
 * Inquiry detail + quick reply via WhatsApp/email, status change, delete.
 * @var array $m @var array $company
 */
$wa    = wa_intl((string) $m['phone']);
$reply = 'Halo ' . $m['name'] . ', terima kasih telah menghubungi ' . $company['name'] . '. ';
?>
<a href="<?= e(admin_url('pesan')) ?>" class="back-link"><?= icon('chevron-left') ?> Kembali ke daftar</a>

<div class="detail-grid">
  <article class="card">
    <div class="meta-row">
      <span class="status-pill status-<?= e($m['status']) ?>"><?= e(MESSAGE_STATUS[$m['status']]) ?></span>
      <time class="muted small ml-auto" datetime="<?= e($m['created_at']) ?>"><?= e(fmt_date($m['created_at'])) ?></time>
    </div>
    <h2 class="card__title">Pesan dari <?= e($m['name']) ?></h2>
    <div class="message-body"><?= e($m['message']) ?></div>
  </article>

  <aside class="stack">
    <div class="card stack-sm">
      <h2 class="card__title">Pengirim</h2>
      <p><span class="muted">Nama:</span> <strong><?= e($m['name']) ?></strong></p>
      <p><span class="muted">Telepon:</span> <?= e($m['phone']) ?></p>
      <?php if ($m['email']): ?><p class="break"><span class="muted">Email:</span> <?= e($m['email']) ?></p><?php endif; ?>
      <p class="small muted">IP: <?= e($m['ip_address'] ?: '-') ?></p>
      <div class="stack-sm pt-2">
        <?php if ($wa !== ''): ?>
          <a class="btn btn-wa btn-block" target="_blank" rel="noopener" href="<?= e(wa_link($wa, $reply)) ?>"><?= icon('whatsapp') ?> Balas via WhatsApp</a>
        <?php endif; ?>
        <?php if ($m['email']): ?>
          <a class="btn btn-outline btn-block" href="mailto:<?= e($m['email']) ?>?subject=<?= rawurlencode('Balasan dari ' . $company['brand']) ?>&amp;body=<?= rawurlencode($reply) ?>"><?= icon('mail') ?> Balas via Email</a>
        <?php endif; ?>
      </div>
    </div>

    <form action="<?= e(admin_url('pesan/' . $m['id'] . '/status')) ?>" method="post" class="card stack-sm">
      <?= csrf_field() ?>
      <label for="status" class="form-label">Ubah Status</label>
      <select id="status" name="status" class="form-input">
        <?php foreach (MESSAGE_STATUS as $k => $v): ?><option value="<?= e($k) ?>" <?= $m['status'] === $k ? 'selected' : '' ?>><?= e($v) ?></option><?php endforeach; ?>
      </select>
      <button type="submit" class="btn btn-navy btn-block">Simpan Status</button>
    </form>

    <form action="<?= e(admin_url('pesan/' . $m['id'] . '/hapus')) ?>" method="post" data-confirm="Hapus pesan ini secara permanen? Tindakan ini tidak bisa dibatalkan.">
      <?= csrf_field() ?>
      <button type="submit" class="btn btn-danger btn-block"><?= icon('trash') ?> Hapus Pesan</button>
    </form>
  </aside>
</div>
