<?php
/**
 * Inquiries from the website contact form.
 * @var array $messages @var string $status @var string $q @var int $page @var int $pages @var int $total @var array $counts
 */
$qs = static fn (array $extra = []): string => http_build_query(array_filter(['status' => $status, 'q' => $q] + $extra, static fn ($v) => $v !== '' && $v !== null));
$all = array_sum($counts);
?>
<nav class="admin-tabs mb-6" aria-label="Filter status">
  <a href="<?= e(admin_url('pesan' . ($q !== '' ? '?q=' . rawurlencode($q) : ''))) ?>" class="admin-tab <?= $status === '' ? 'is-active' : '' ?>">Semua <span class="tab-count"><?= (int) $all ?></span></a>
  <?php foreach (MESSAGE_STATUS as $k => $v): ?>
    <a href="<?= e(admin_url('pesan?' . http_build_query(array_filter(['status' => $k, 'q' => $q])))) ?>" class="admin-tab <?= $status === $k ? 'is-active' : '' ?>"><?= e($v) ?> <span class="tab-count"><?= (int) ($counts[$k] ?? 0) ?></span></a>
  <?php endforeach; ?>
</nav>

<div class="toolbar">
  <form method="get" action="<?= e(admin_url('pesan')) ?>" class="filter-form">
    <?php if ($status): ?><input type="hidden" name="status" value="<?= e($status) ?>"><?php endif; ?>
    <label class="sr-only" for="mq">Cari pesan</label>
    <input id="mq" name="q" type="search" class="form-input" placeholder="Cari nama, telepon, isi pesan…" value="<?= e($q) ?>">
    <button class="btn btn-outline" type="submit"><?= icon('search') ?> Cari</button>
  </form>
  <a href="<?= e(admin_url('pesan/export' . ($qs() ? '?' . $qs() : ''))) ?>" class="btn btn-outline ml-auto"><?= icon('download') ?> Export CSV</a>
</div>

<div class="card card--flush">
  <div class="table-wrap">
    <table class="admin-table">
      <thead><tr><th>Pengirim</th><th>Kontak</th><th>Pesan</th><th>Status</th><th>Tanggal</th><th></th></tr></thead>
      <tbody>
        <?php foreach ($messages as $m): ?>
          <tr class="<?= $m['status'] === 'baru' ? 'is-unread' : '' ?>">
            <td class="strong"><?= e($m['name']) ?></td>
            <td class="nowrap"><?= e($m['phone']) ?><span class="block small muted"><?= e($m['email']) ?></span></td>
            <td class="muted"><?= e(mb_strimwidth($m['message'], 0, 80, '…')) ?></td>
            <td><span class="status-pill status-<?= e($m['status']) ?>"><?= e(MESSAGE_STATUS[$m['status']]) ?></span></td>
            <td class="nowrap"><?= e(fmt_date($m['created_at'])) ?></td>
            <td class="text-right"><a href="<?= e(admin_url('pesan/' . $m['id'])) ?>" class="btn btn-outline btn-sm">Buka</a></td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$messages): ?><tr><td colspan="6" class="empty">Tidak ada pesan.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php if ($pages > 1): ?>
  <nav class="pagination" aria-label="Halaman">
    <?php for ($i = 1; $i <= $pages; $i++): ?>
      <a href="<?= e(admin_url('pesan?' . $qs(['page' => $i]))) ?>" class="page-btn <?= $i === $page ? 'is-active' : '' ?>" <?= $i === $page ? 'aria-current="page"' : '' ?>><?= $i ?></a>
    <?php endfor; ?>
  </nav>
<?php endif; ?>
<p class="small muted mt-4"><?= (int) $total ?> pesan ditemukan.</p>
