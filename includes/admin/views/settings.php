<?php
/**
 * Pengaturan tabs and website sections — one form each, rendered from SETTINGS_TABS (settings-schema.php).
 * The menu between them is in _settings-nav.php.
 * @var string $tab @var array $values merged company content
 */
$errs   = errors();
$anchor = SETTINGS_TABS[$tab]['anchor'] ?? '';
$old    = flash_get('settings_old');
$hasOld = is_array($old);

$valueOf = static function (string $key) use ($values, $old, $hasOld): mixed {
    if ($hasOld) {
        return $old[$key] ?? '';
    }
    return array_get_path($values, $key, '');
};

/** Rows of a repeat field as a list of [col => value]. */
$rowsOf = static function (string $key) use ($valueOf, $hasOld): array {
    $v = $valueOf($key);
    $cols = SETTINGS_REPEATS[$key];
    if ($hasOld) { // posted shape: [col => [v1, v2]]
        $rows = [];
        foreach ($cols as $col => $_) {
            foreach ((array) ($v[$col] ?? []) as $i => $cell) {
                $rows[$i][$col] = (string) $cell;
            }
        }
        return array_values($rows);
    }
    return array_map(static fn ($r) => isset($cols['_']) ? ['_' => (string) $r] : (array) $r, is_array($v) ? $v : []);
};

$cell = static function (string $key, string $col, array $def, string $value): string {
    [$label, $type] = $def;
    $name = 'f[' . $key . '][' . $col . '][]';
    if ($type === 'icon') {
        $html = '<select name="' . e($name) . '" class="form-input" aria-label="' . e($label) . '" data-icon-select>';
        foreach (icon_choices() as $ic) {
            $html .= '<option value="' . e($ic) . '"' . ($ic === $value ? ' selected' : '') . '>' . e($ic) . '</option>';
        }
        return $html . '</select>';
    }
    if ($type === 'textarea') {
        return '<textarea name="' . e($name) . '" rows="2" class="form-input" aria-label="' . e($label) . '" maxlength="1000">' . e($value) . '</textarea>';
    }
    return '<input name="' . e($name) . '" class="form-input" aria-label="' . e($label) . '" maxlength="1000" value="' . e($value) . '">';
};
?>
<?php if ((SETTINGS_TABS[$tab]['parent'] ?? '') === 'layanan'): $active = 'tampilan'; require __DIR__ . '/services/_tabs.php'; endif; ?>
<?php if ($errs): ?><div class="alert alert-error" role="alert">Periksa kembali isian yang ditandai merah.</div><?php endif; ?>

<form action="<?= e(admin_url('pengaturan')) ?>" method="post" enctype="multipart/form-data" class="max-w-4xl stack" data-dirty-check>
  <?= csrf_field() ?>
  <input type="hidden" name="tab" value="<?= e($tab) ?>">

  <section class="card stack">
    <?php if (!empty(SETTINGS_TABS[$tab]['notice'])): ?><p class="notice"><?= e(SETTINGS_TABS[$tab]['notice']) ?></p><?php endif; ?>
    <?php foreach (SETTINGS_TABS[$tab]['fields'] as $key => $def):
        [$label, $type, $required, $help] = $def;
        $id  = 'f-' . preg_replace('/[^a-z0-9]+/', '-', $key);
        $req = $required ? ' <span class="req">*</span>' : '';
        $err = $errs[$key] ?? null; ?>

      <?php if ($type === 'heading'): ?>
        <div class="form-heading">
          <h2 class="card__title"><?= e($label) ?></h2>
          <?php if ($help): ?><p class="help"><?= e($help) ?></p><?php endif; ?>
        </div>

      <?php elseif ($type === 'toggle'): ?>
        <div>
          <input type="hidden" name="f[<?= e($key) ?>]" value="0">
          <label class="switch">
            <input type="checkbox" name="f[<?= e($key) ?>]" value="1" <?= (string) $valueOf($key) === '1' ? 'checked' : '' ?>>
            <span class="switch__track" aria-hidden="true"></span>
            <span><?= e($label) ?></span>
          </label>
          <?php if ($help): ?><p class="help"><?= e($help) ?></p><?php endif; ?>
          <?php if ($err): ?><p class="form-error"><?= e($err) ?></p><?php endif; ?>
        </div>

      <?php elseif ($type === 'repeat'): $cols = SETTINGS_REPEATS[$key]; $rows = $rowsOf($key); ?>
        <fieldset class="repeat" data-repeat>
          <legend class="form-label"><?= e($label) ?><?= $req ?></legend>
          <?php if ($help): ?><p class="help"><?= e($help) ?></p><?php endif; ?>
          <div class="repeat__head" aria-hidden="true">
            <?php foreach ($cols as [$cl]): ?><span><?= e($cl) ?></span><?php endforeach; ?><span></span>
          </div>
          <div class="repeat__rows" data-repeat-rows>
            <?php foreach ($rows as $row): ?>
              <div class="repeat__row cols-<?= count($cols) ?>" data-repeat-row>
                <?php foreach ($cols as $col => $def): ?><?= $cell($key, $col, $def, (string) ($row[$col] ?? '')) ?><?php endforeach; ?>
                <button type="button" class="icon-btn icon-btn--danger" data-repeat-remove aria-label="Hapus baris"><?= icon('trash') ?></button>
              </div>
            <?php endforeach; ?>
          </div>
          <template data-repeat-template>
            <div class="repeat__row cols-<?= count($cols) ?>" data-repeat-row>
              <?php foreach ($cols as $col => $def): ?><?= $cell($key, $col, $def, $def[1] === 'icon' ? 'check' : '') ?><?php endforeach; ?>
              <button type="button" class="icon-btn icon-btn--danger" data-repeat-remove aria-label="Hapus baris"><?= icon('trash') ?></button>
            </div>
          </template>
          <button type="button" class="btn btn-outline btn-sm" data-repeat-add><?= icon('plus') ?> Tambah baris</button>
          <?php if ($err): ?><p class="form-error"><?= e($err) ?></p><?php endif; ?>
        </fieldset>

      <?php elseif ($type === 'image'):
        $current = (string) array_get_path($values, $key, '');
        $stored  = setting_stored($key); ?>
        <div>
          <label for="<?= e($id) ?>" class="form-label"><?= e($label) ?><?= $req ?></label>
          <div class="image-field">
            <div class="image-field__preview" data-image-preview>
              <?php if ($current !== '' && is_file(__DIR__ . '/../../../' . $current)): ?>
                <img src="<?= e(site_url($current)) ?>" alt="Pratinjau <?= e($label) ?>">
              <?php else: ?>
                <?= icon('image') ?>
              <?php endif; ?>
            </div>
            <div class="stack-sm grow">
              <input id="<?= e($id) ?>" type="file" name="img_<?= md5($key) ?>" accept="image/png,image/jpeg,image/webp" class="form-input" data-image-input>
              <?php if ($help): ?><p class="help"><?= e($help) ?></p><?php endif; ?>
              <?php if ($stored): ?>
                <label class="check small"><input type="checkbox" name="remove[<?= e($key) ?>]" value="1"> <span>Hapus gambar ini dan kembali ke bawaan</span></label>
              <?php else: ?>
                <p class="small muted">Saat ini memakai gambar bawaan website.</p>
              <?php endif; ?>
            </div>
          </div>
          <?php if ($err): ?><p class="form-error"><?= e($err) ?></p><?php endif; ?>
        </div>

      <?php else: $v = (string) $valueOf($key); ?>
        <div>
          <label for="<?= e($id) ?>" class="form-label"><?= e($label) ?><?= $req ?></label>
          <?php if ($type === 'textarea'): ?>
            <textarea id="<?= e($id) ?>" name="f[<?= e($key) ?>]" rows="<?= $key === 'about' ? 6 : 3 ?>" class="form-input<?= $err ? ' is-invalid' : '' ?>" maxlength="2000" <?= $required ? 'required' : '' ?> data-counter><?= e($v) ?></textarea>
          <?php elseif ($type === 'code'): ?>
            <textarea id="<?= e($id) ?>" name="f[<?= e($key) ?>]" rows="9" class="form-input form-input--code<?= $err ? ' is-invalid' : '' ?>" maxlength="20000" spellcheck="false" autocapitalize="off" autocomplete="off" wrap="off"><?= e($v) ?></textarea>
          <?php elseif ($type === 'select'): ?>
            <select id="<?= e($id) ?>" name="f[<?= e($key) ?>]" class="form-input">
              <?php foreach ($def[4] as $ov => $ol): ?><option value="<?= e($ov) ?>" <?= (string) $ov === $v ? 'selected' : '' ?>><?= e($ol) ?></option><?php endforeach; ?>
            </select>
          <?php else: ?>
            <input id="<?= e($id) ?>" name="f[<?= e($key) ?>]" type="<?= in_array($type, ['url', 'date', 'number'], true) ? $type : 'text' ?>" <?= $type === 'number' ? 'min="' . $def[4][0] . '" max="' . $def[4][1] . '" inputmode="numeric"' : '' ?> class="form-input<?= $err ? ' is-invalid' : '' ?>" maxlength="255" <?= $required ? 'required' : '' ?> value="<?= e($v) ?>" <?= str_starts_with($key, 'seo.') ? 'data-counter' : '' ?>>
          <?php endif; ?>
          <?php if ($help): ?><p class="help"><?= e($help) ?></p><?php endif; ?>
          <?php if ($err): ?><p class="form-error"><?= e($err) ?></p><?php endif; ?>
        </div>
      <?php endif; ?>
    <?php endforeach; ?>
  </section>

  <div class="form-actions sticky-actions">
    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    <a href="<?= e(site_url() . '/' . ($anchor !== '' ? '#' . $anchor : '')) ?>" target="_blank" rel="noopener" class="btn btn-outline"><?= icon('external') ?> Lihat Website</a>
  </div>
</form>
