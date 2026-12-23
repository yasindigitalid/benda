<?php
/**
 * Services list with search & category filter.
 * @var array $services @var array $categories @var string $q @var int $cat
 */
?>
<?php $active = 'daftar'; require __DIR__ . '/_tabs.php'; ?>
<div class="toolbar">
  <form method="get" action="<?= e(admin_url('layanan')) ?>" class="filter-form" data-autosubmit>
    <label class="sr-only" for="fq">Cari layanan</label>
    <input id="fq" name="q" type="search" class="form-input" placeholder="Cari layanan…" value="<?= e($q) ?>">
    <label class="sr-only" for="fc">Kategori</label>
    <select id="fc" name="kategori" class="form-input">
      <option value="">Semua kategori</option>
      <?php foreach ($categories as $c): ?><option value="<?= (int) $c['id'] ?>" <?= $cat === (int) $c['id'] ? 'selected' : '' ?>><?= e($c['nama']) ?></option><?php endforeach; ?>
    </select>
    <button class="btn btn-outline" type="submit"><?= icon('search') ?> Cari</button>
  </form>
  <a href="<?= e(admin_url('layanan/tambah')) ?>" class="btn btn-primary ml-auto"><?= icon('plus') ?> Tambah Layanan</a>
</div>

<div class="card card--flush">
  <div class="table-wrap">
    <table class="admin-table">
      <thead><tr><th class="w-16">Urut</th><th>Layanan</th><th>Kategori</th><th>Status</th><th class="text-right">Aksi</th></tr></thead>
      <tbody>
        <?php foreach ($services as $s): ?>
          <tr class="<?= $s['aktif'] ? '' : 'is-muted' ?>">
            <td><?= (int) $s['urutan'] ?></td>
            <td>
              <div class="cell-with-icon">
                <span class="mini-icon"><?= icon($s['ikon']) ?></span>
                <span>
                  <a href="<?= e(admin_url('layanan/' . $s['id'] . '/edit')) ?>" class="strong-link"><?= e($s['judul']) ?></a>
                  <span class="block small muted"><?= e(mb_strimwidth($s['deskripsi'], 0, 90, '…')) ?></span>
                </span>
              </div>
            </td>
            <td class="nowrap"><?= e($s['kategori']) ?></td>
            <td>
              <form action="<?= e(admin_url('layanan/' . $s['id'] . '/status')) ?>" method="post">
                <?= csrf_field() ?>
                <button type="submit" class="status-pill status-toggle <?= $s['aktif'] ? 'status-dibalas' : 'status-off' ?>" title="Klik untuk <?= $s['aktif'] ? 'sembunyikan' : 'tampilkan' ?>">
                  <?= $s['aktif'] ? 'Tampil' : 'Disembunyikan' ?>
                </button>
              </form>
            </td>
            <td>
              <div class="row-actions">
                <a href="<?= e(admin_url('layanan/' . $s['id'] . '/edit')) ?>" class="btn btn-outline btn-sm"><?= icon('pencil') ?><span class="btn-label">Edit</span></a>
                <form action="<?= e(admin_url('layanan/' . $s['id'] . '/hapus')) ?>" method="post" data-confirm="Hapus layanan &quot;<?= e($s['judul']) ?>&quot;?">
                  <?= csrf_field() ?>
                  <button type="submit" class="btn btn-danger btn-sm"><?= icon('trash') ?><span class="btn-label">Hapus</span></button>
                </form>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$services): ?><tr><td colspan="5" class="empty">Tidak ada layanan<?= $q !== '' || $cat ? ' yang cocok dengan filter' : '' ?>.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<p class="small muted mt-4"><?= count($services) ?> layanan. Layanan berstatus “Disembunyikan” tidak tampil di website.</p>
