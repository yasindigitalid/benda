<?php
/** @var ?array $c */
$isEdit = $c !== null;
$action = $isEdit ? admin_url('kategori/' . $c['id'] . '/edit') : admin_url('kategori/tambah');
$hasOld = (bool) errors();
$val = static fn (string $k, string $d = '') => $hasOld ? old($k) : e((string) ($c[$k] ?? $d));
?>
<a href="<?= e(admin_url('kategori')) ?>" class="back-link"><?= icon('chevron-left') ?> Kembali ke daftar</a>

<form action="<?= e($action) ?>" method="post" enctype="multipart/form-data" class="card form-card stack">
  <?= csrf_field() ?>
  <div>
    <label for="nama" class="form-label">Nama Kategori <span class="req">*</span></label>
    <input id="nama" name="nama" class="form-input" required maxlength="100" data-slug-source value="<?= $val('nama') ?>">
    <?= error_for('nama') ?>
  </div>
  <div>
    <label for="slug" class="form-label">Kode</label>
    <input id="slug" name="slug" class="form-input" maxlength="60" pattern="[a-z0-9\-]*" data-slug-target value="<?= $val('slug') ?>">
    <p class="help">Huruf kecil, angka, dan tanda hubung. Dibuat otomatis dari nama bila dikosongkan.</p>
    <?= error_for('slug') ?>
  </div>
  <div>
    <label for="urutan" class="form-label">Urutan Tampil</label>
    <input id="urutan" name="urutan" type="number" class="form-input input-sm" value="<?= $val('urutan', '0') ?>">
  </div>
  <?= image_input($c['gambar'] ?? null, 'Foto Kategori', 'Dipakai kartu layanan yang tidak punya foto sendiri. Lanskap, sekitar 640×460 px, maks. 2 MB. Kosong = foto bawaan.') ?>
  <div class="form-actions">
    <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Simpan Perubahan' : 'Simpan Kategori' ?></button>
    <a href="<?= e(admin_url('kategori')) ?>" class="btn btn-outline">Batal</a>
  </div>
</form>
