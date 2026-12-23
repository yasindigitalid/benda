<?php
/** @var array $categories */
?>
<?php $active = 'kategori'; require __DIR__ . '/../services/_tabs.php'; ?>
<div class="toolbar">
  <p class="muted">Kategori dipakai sebagai tombol filter di bagian Layanan website.</p>
  <a href="<?= e(admin_url('kategori/tambah')) ?>" class="btn btn-primary ml-auto"><?= icon('plus') ?> Tambah Kategori</a>
</div>
<div class="card card--flush">
  <div class="table-wrap">
    <table class="admin-table">
      <thead><tr><th class="w-16">Urut</th><th>Nama</th><th>Kode</th><th>Layanan</th><th class="text-right">Aksi</th></tr></thead>
      <tbody>
        <?php foreach ($categories as $c): ?>
          <tr>
            <td><?= (int) $c['urutan'] ?></td>
            <td><a class="strong-link" href="<?= e(admin_url('kategori/' . $c['id'] . '/edit')) ?>"><?= e($c['nama']) ?></a></td>
            <td class="muted"><?= e($c['slug']) ?></td>
            <td><a class="link" href="<?= e(admin_url('layanan?kategori=' . $c['id'])) ?>"><?= (int) $c['jumlah'] ?> layanan</a> <span class="small muted">(<?= (int) $c['jumlah_aktif'] ?> tampil)</span></td>
            <td>
              <div class="row-actions">
                <a href="<?= e(admin_url('kategori/' . $c['id'] . '/edit')) ?>" class="btn btn-outline btn-sm"><?= icon('pencil') ?><span class="btn-label">Edit</span></a>
                <form action="<?= e(admin_url('kategori/' . $c['id'] . '/hapus')) ?>" method="post" data-confirm="Hapus kategori &quot;<?= e($c['nama']) ?>&quot;?">
                  <?= csrf_field() ?>
                  <button type="submit" class="btn btn-danger btn-sm" <?= $c['jumlah'] ? 'disabled title="Masih dipakai layanan"' : '' ?>><?= icon('trash') ?><span class="btn-label">Hapus</span></button>
                </form>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$categories): ?><tr><td colspan="5" class="empty">Belum ada kategori.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
