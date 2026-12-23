<?php
/** @var array $admin */
$hasOld = (bool) errors();
?>
<div class="grid-2 max-w-5xl">
  <form action="<?= e(admin_url('akun/profil')) ?>" method="post" class="card stack">
    <?= csrf_field() ?>
    <h2 class="card__title">Profil</h2>
    <div>
      <label class="form-label" for="username">Username</label>
      <input id="username" class="form-input" value="<?= e($admin['username']) ?>" disabled>
    </div>
    <div>
      <label class="form-label" for="nama">Nama <span class="req">*</span></label>
      <input id="nama" name="nama" class="form-input" required maxlength="100" autocomplete="name" value="<?= $hasOld ? old('nama', $admin['nama']) : e($admin['nama']) ?>">
      <?= error_for('nama') ?>
    </div>
    <div>
      <label class="form-label" for="email">Email <span class="req">*</span></label>
      <input id="email" name="email" type="email" class="form-input" required maxlength="120" autocomplete="email" value="<?= $hasOld ? old('email', $admin['email']) : e($admin['email']) ?>">
      <?= error_for('email') ?>
    </div>
    <p class="small muted">Login terakhir: <?= e(fmt_date($admin['last_login_at'])) ?></p>
    <div><button type="submit" class="btn btn-primary">Simpan Profil</button></div>
  </form>

  <form id="password" action="<?= e(admin_url('akun/password')) ?>" method="post" class="card stack">
    <?= csrf_field() ?>
    <h2 class="card__title">Ganti Password</h2>
    <div>
      <label class="form-label" for="password_lama">Password Lama <span class="req">*</span></label>
      <input id="password_lama" name="password_lama" type="password" class="form-input" required autocomplete="current-password">
      <?= error_for('password_lama') ?>
    </div>
    <div>
      <label class="form-label" for="password_baru">Password Baru <span class="req">*</span></label>
      <input id="password_baru" name="password_baru" type="password" class="form-input" required minlength="8" autocomplete="new-password" aria-describedby="pw-help">
      <p id="pw-help" class="help">Minimal 8 karakter, kombinasi huruf dan angka.</p>
      <?= error_for('password_baru') ?>
    </div>
    <div>
      <label class="form-label" for="password_konfirmasi">Ulangi Password Baru <span class="req">*</span></label>
      <input id="password_konfirmasi" name="password_konfirmasi" type="password" class="form-input" required minlength="8" autocomplete="new-password">
      <?= error_for('password_konfirmasi') ?>
    </div>
    <div><button type="submit" class="btn btn-navy">Ganti Password</button></div>
  </form>
</div>
