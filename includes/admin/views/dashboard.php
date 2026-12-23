<?php
/**
 * Dashboard — stat cards, shortcuts, latest messages.
 * @var array $stats @var array $messages @var ?string $lastEdit
 */
$cards = [
    ['Layanan Tampil', $stats['aktif'] . ' / ' . $stats['layanan'], 'package', 'layanan'],
    ['Artikel', $stats['artikel'], 'newspaper', 'artikel'],
    ['Pesan Baru', $stats['baru'], 'mail', 'pesan?status=baru'],
    ['Pesan Bulan Ini', $stats['bulan_ini'], 'send', 'pesan'],
];
$quick = [
    ['plus', 'Tambah Layanan', 'layanan/tambah'],
    ['home', 'Ubah Beranda', 'banner'],
    ['newspaper', 'Tulis Artikel', 'artikel/tulis'],
    ['whatsapp', 'Ubah Kontak / WA', 'kontak'],
    ['search', 'Ubah SEO', 'pengaturan?tab=seo'],
];
?>
<div class="toolbar">
  <?php foreach ($quick as [$ic, $lbl, $lnk]): ?>
    <a href="<?= e(admin_url($lnk)) ?>" class="btn btn-outline"><?= icon($ic) ?> <?= e($lbl) ?></a>
  <?php endforeach; ?>
  <span class="toolbar__note">Terakhir diubah: <?= e(fmt_date($lastEdit)) ?></span>
</div>

<div class="stat-grid">
  <?php foreach ($cards as [$label, $val, $ic, $link]): ?>
    <a href="<?= e(admin_url($link)) ?>" class="stat-card">
      <span class="stat-card__icon"><?= icon($ic) ?></span>
      <span><span class="stat-card__label"><?= e($label) ?></span><strong class="stat-card__value"><?= e((string) $val) ?></strong></span>
    </a>
  <?php endforeach; ?>
</div>

<section class="card card--flush mt-8">
  <div class="card__head">
    <h2>Pesan Terbaru</h2>
    <a href="<?= e(admin_url('pesan')) ?>" class="link">Lihat semua</a>
  </div>
  <div class="table-wrap">
    <table class="admin-table">
      <thead><tr><th>Pengirim</th><th>Telepon</th><th>Cuplikan Pesan</th><th>Status</th><th>Tanggal</th></tr></thead>
      <tbody>
        <?php foreach ($messages as $m): ?>
          <tr class="<?= $m['status'] === 'baru' ? 'is-unread' : '' ?>">
            <td><a href="<?= e(admin_url('pesan/' . $m['id'])) ?>" class="strong-link"><?= e($m['name']) ?></a></td>
            <td class="nowrap"><?= e($m['phone']) ?></td>
            <td class="muted"><?= e(mb_strimwidth($m['message'], 0, 70, '…')) ?></td>
            <td><span class="status-pill status-<?= e($m['status']) ?>"><?= e(MESSAGE_STATUS[$m['status']]) ?></span></td>
            <td class="nowrap"><?= e(fmt_date($m['created_at'])) ?></td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$messages): ?><tr><td colspan="5" class="empty">Belum ada pesan dari form kontak.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</section>
