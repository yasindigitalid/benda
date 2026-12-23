<?php
/**
 * Add / edit service.
 * @var ?array $s @var array $categories @var int $nextOrder
 */
$isEdit = $s !== null;
$action = $isEdit ? admin_url('layanan/' . $s['id'] . '/edit') : admin_url('layanan/tambah');
$hasOld = (bool) errors();
$val = static fn (string $k, mixed $d = '') => $hasOld ? old($k) : e((string) ($s[$k] ?? $d));
$selIcon = $hasOld ? html_entity_decode(old('ikon')) : ($s['ikon'] ?? 'package');
$selCat  = (int) ($hasOld ? html_entity_decode(old('category_id')) : ($s['category_id'] ?? 0));
$aktif   = $hasOld ? old('aktif') === '1' : (bool) ($s['aktif'] ?? 1);
?>
<a href="<?= e(admin_url('layanan')) ?>" class="back-link"><?= icon('chevron-left') ?> Kembali ke daftar</a>

<form action="<?= e($action) ?>" method="post" enctype="multipart/form-data" class="card form-card stack">
  <?= csrf_field() ?>
  <div>
    <label for="judul" class="form-label">Nama Layanan <span class="req">*</span></label>
    <input id="judul" name="judul" class="form-input" required maxlength="255" value="<?= $val('judul') ?>">
    <?= error_for('judul') ?>
  </div>

  <div class="grid-2">
    <div>
      <label for="category_id" class="form-label">Kategori <span class="req">*</span></label>
      <select id="category_id" name="category_id" class="form-input" required>
        <option value="">— Pilih kategori —</option>
        <?php foreach ($categories as $c): ?>
          <option value="<?= (int) $c['id'] ?>" <?= $selCat === (int) $c['id'] ? 'selected' : '' ?>><?= e($c['nama']) ?></option>
        <?php endforeach; ?>
      </select>
      <?= error_for('category_id') ?>
    </div>
    <div>
      <label for="urutan" class="form-label">Urutan Tampil</label>
      <input id="urutan" name="urutan" type="number" class="form-input" value="<?= $val('urutan', (string) $nextOrder) ?>">
      <p class="help">Angka kecil tampil lebih dulu.</p>
    </div>
  </div>

  <div>
    <label for="deskripsi" class="form-label">Deskripsi Singkat</label>
    <textarea id="deskripsi" name="deskripsi" rows="3" class="form-input" maxlength="500" data-counter><?= $val('deskripsi') ?></textarea>
    <p class="help">Satu kalimat yang muncul di kartu layanan. Maks. 500 karakter.</p>
    <?= error_for('deskripsi') ?>
  </div>

  <?= image_input($s['gambar'] ?? null, 'Foto Kartu', 'Lanskap, sekitar 640×460 px, JPG/PNG/WebP maks. 2 MB. Kosong = memakai foto kategori.') ?>

  <fieldset>
    <legend class="form-label">Ikon <span class="req">*</span></legend>
    <div class="icon-picker">
      <?php foreach (icon_choices() as $ic): ?>
        <label class="icon-option" title="<?= e($ic) ?>">
          <input type="radio" name="ikon" value="<?= e($ic) ?>" <?= $selIcon === $ic ? 'checked' : '' ?>>
          <span><?= icon($ic) ?></span>
          <span class="sr-only"><?= e($ic) ?></span>
        </label>
      <?php endforeach; ?>
    </div>
    <?= error_for('ikon') ?>
  </fieldset>

  <label class="check">
    <input type="checkbox" name="aktif" value="1" <?= $aktif ? 'checked' : '' ?>>
    <span>Tampilkan di website</span>
  </label>

  <div class="form-actions">
    <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Simpan Perubahan' : 'Simpan Layanan' ?></button>
    <a href="<?= e(admin_url('layanan')) ?>" class="btn btn-outline">Batal</a>
  </div>
</form>
