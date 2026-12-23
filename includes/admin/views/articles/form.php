<?php
/** @var ?array $a */
$isEdit    = $a !== null;
$hasOld    = (bool) errors();
$val       = static fn (string $k, string $d = ''): string => $hasOld ? old($k) : e((string) ($a[$k] ?? $d));
$isi       = article_html_for_view($hasOld ? html_entity_decode(old('isi'), ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8') : (string) ($a['isi'] ?? ''));
$published = $isEdit && $a['status'] === 'terbit';
$date      = $hasOld ? old('published_at') : fmt_date($a['published_at'] ?? date('Y-m-d H:i:s'), 'Y-m-d\TH:i');
$count     = static fn (string $for, int $max): string => '<span class="char-count" data-count-for="' . $for . '" data-max="' . $max . '"></span>';

// Toolbar button; alignment icons are four lines of different length.
$btn = static fn (string $attrs, string $title, string $text): string =>
    '<button type="button" ' . $attrs . ' title="' . e($title) . '" aria-label="' . e($title) . '">' . $text . '</button>';
$lines = static function (array $rows): string {
    $path = '';
    foreach ($rows as $i => [$x1, $x2]) {
        $path .= 'M' . $x1 . ' ' . (4 + $i * 4) . 'H' . $x2;
    }
    return '<svg class="icon" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="' . $path . '"/></svg>';
};
?>
<form action="<?= e(admin_url($isEdit ? 'artikel/' . $a['id'] . '/edit' : 'artikel/tulis')) ?>" method="post" enctype="multipart/form-data" class="article-form" data-dirty-check data-no-enter>
  <?= csrf_field() ?>
  <?php if ($hasOld): ?><div class="alert alert-error article-form__alert" role="alert">Periksa kembali isian yang ditandai merah.</div><?php endif; ?>

  <div class="article-form__main">
    <section class="card stack">
      <div>
        <label for="judul" class="form-label form-label--count">Judul Artikel * <?= $count('judul', 200) ?></label>
        <input id="judul" name="judul" class="form-input form-input--title" required minlength="3" maxlength="200" data-slug-source value="<?= $val('judul') ?>" placeholder="Contoh: Tips Memilih Pemasok Alat Tulis Kantor">
        <?= error_for('judul') ?>
      </div>
      <div>
        <label for="slug" class="form-label">Slug URL *</label>
        <div class="slug-field"><span>/artikel/</span><input id="slug" name="slug" class="form-input" maxlength="220" data-slug-target value="<?= $val('slug') ?>"></div>
        <?= error_for('slug') ?>
      </div>
      <div>
        <label for="ringkasan" class="form-label form-label--count">Ringkasan * <?= $count('ringkasan', 300) ?></label>
        <textarea id="ringkasan" name="ringkasan" rows="3" class="form-input" maxlength="300" placeholder="1–2 kalimat yang merangkum isi artikel."><?= $val('ringkasan') ?></textarea>
        <?= error_for('ringkasan') ?>
      </div>
      <div>
        <label for="isi" class="form-label" id="isi-label">Konten *</label>
        <div class="editor" data-editor data-upload-url="<?= e(admin_url('artikel/gambar')) ?>" data-media-base="<?= e(site_url('uploads/')) ?>">
          <div class="editor__bar" role="toolbar" aria-label="Format tulisan" hidden>
            <?= $btn('data-block="p"', 'Paragraf', '¶') ?>
            <?= $btn('data-block="h2"', 'Subjudul besar (H2)', 'H2') ?>
            <?= $btn('data-block="h3"', 'Subjudul kecil (H3)', 'H3') ?>
            <span class="editor__sep"></span>
            <?= $btn('data-cmd="bold"', 'Tebal (Ctrl+B)', '<strong>B</strong>') ?>
            <?= $btn('data-cmd="italic"', 'Miring (Ctrl+I)', '<em>I</em>') ?>
            <?= $btn('data-cmd="underline"', 'Garis bawah (Ctrl+U)', '<u>U</u>') ?>
            <span class="editor__sep"></span>
            <?= $btn('data-cmd="insertUnorderedList"', 'Daftar poin', '• List') ?>
            <?= $btn('data-cmd="insertOrderedList"', 'Daftar nomor', '1. List') ?>
            <?= $btn('data-block="blockquote"', 'Kutipan', '❝') ?>
            <span class="editor__sep"></span>
            <?= $btn('data-align="left" aria-pressed="false"', 'Rata kiri', $lines([[3, 17], [3, 12], [3, 17], [3, 12]])) ?>
            <?= $btn('data-align="center" aria-pressed="false"', 'Rata tengah', $lines([[3, 17], [6, 14], [3, 17], [6, 14]])) ?>
            <?= $btn('data-align="right" aria-pressed="false"', 'Rata kanan', $lines([[3, 17], [8, 17], [3, 17], [8, 17]])) ?>
            <?= $btn('data-align="justify" aria-pressed="false"', 'Rata kiri-kanan', $lines([[3, 17], [3, 17], [3, 17], [3, 17]])) ?>
            <span class="editor__sep"></span>
            <?= $btn('data-action="link"', 'Sisipkan link', '🔗 Link') ?>
            <?= $btn('data-cmd="unlink"', 'Hapus link', '<s>Link</s>') ?>
            <?= $btn('data-action="image"', 'Sisipkan gambar', icon('image') . ' Gambar') ?>
            <?= $btn('data-action="table"', 'Sisipkan tabel', '▦ Tabel') ?>
            <?= $btn('data-cmd="removeFormat"', 'Hapus format', '✕ Format') ?>
            <span class="editor__sep"></span>
            <?= $btn('data-action="html" aria-pressed="false"', 'Mode HTML', '&lt;/&gt; HTML') ?>
            <input type="file" accept="image/jpeg,image/png,image/webp" hidden data-editor-file>
          </div>
          <textarea id="isi" name="isi" rows="18" class="form-input editor__source" spellcheck="false"><?= e($isi) ?></textarea>
        </div>
        <p class="help editor-status" data-editor-status role="status"></p>
        <?= error_for('isi') ?>
        <p class="help">Bisa menempel tulisan dari Word atau Google Docs. Isi deskripsi di setiap gambar agar mudah dipahami.</p>
      </div>
    </section>

    <section class="card stack">
      <h2 class="card__title">SEO</h2>
      <div>
        <label for="meta_title" class="form-label form-label--count">Meta Title <?= $count('meta_title', 70) ?></label>
        <input id="meta_title" name="meta_title" class="form-input" maxlength="70" value="<?= $val('meta_title') ?>" placeholder="Kosongkan = judul artikel">
        <?= error_for('meta_title') ?>
      </div>
      <div>
        <label for="meta_description" class="form-label form-label--count">Meta Description <?= $count('meta_description', 170) ?></label>
        <textarea id="meta_description" name="meta_description" rows="2" class="form-input" maxlength="170" placeholder="Kosongkan = ringkasan"><?= $val('meta_description') ?></textarea>
        <?= error_for('meta_description') ?>
      </div>
      <div class="serp" data-serp data-site="<?= e($company['brand'] ?? 'Benda') ?>">
        <p class="small muted">Contoh tampilan di Google</p>
        <p class="serp__url"><?= e(site_url('artikel/')) ?><span data-serp-slug></span></p>
        <p class="serp__title" data-serp-title></p>
        <p class="serp__desc" data-serp-desc></p>
      </div>
    </section>
  </div>

  <div class="article-form__side">
    <section class="card stack">
      <h2 class="card__title">Publikasi</h2>
      <?php if ($isEdit): ?>
        <p class="small"><?= article_status_pill($a) ?> <span class="muted"><?= (int) $a['waktu_baca'] ?> menit baca</span></p>
      <?php endif; ?>
      <div>
        <label for="published_at" class="form-label">Tanggal Terbit</label>
        <input id="published_at" name="published_at" type="datetime-local" class="form-input" value="<?= $hasOld ? $date : e($date) ?>">
        <p class="help">Isi tanggal mendatang untuk menjadwalkan terbit.</p>
        <?= error_for('published_at') ?>
      </div>
      <div class="stack-sm">
        <button type="submit" name="aksi" value="terbit" class="btn btn-primary btn-block"><?= $published ? 'Perbarui Artikel' : 'Terbitkan' ?></button>
        <button type="submit" name="aksi" value="draft" class="btn btn-outline btn-block">Simpan sebagai Draft</button>
        <?php if ($isEdit): ?><a href="<?= e(admin_url('artikel/' . $a['id'])) ?>" target="_blank" class="btn btn-outline btn-block"><?= icon('eye') ?> Lihat Tampilan</a><?php endif; ?>
      </div>
      <p class="help">Artikel hanya tersimpan di admin. Status “Terbit” belum menampilkannya di website.</p>
    </section>

    <section class="card">
      <h2 class="card__title">Gambar Sampul</h2>
      <?= image_input($a['gambar'] ?? null, 'Pilih gambar', 'Rasio 16:9 disarankan (mis. 1200×675). JPG/PNG/WebP, maks. 2 MB.') ?>
    </section>

    <a href="<?= e(admin_url('artikel')) ?>" class="btn btn-outline btn-block"><?= icon('chevron-left') ?> Kembali ke daftar artikel</a>
  </div>
</form>
