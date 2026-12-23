<?php
/**
 * @var array $company
 * @var array $form  errors, old, success
 */
if (!ui_on('contact.show')) {
    return;
}
$c      = $company['contact'];
$errors = $form['errors'];
$old    = $form['old'];
$mapSrc = 'https://www.google.com/maps?q=' . rawurlencode($c['map_query']) . '&output=embed';

$field = static function (string $name) use ($errors): string {
    return isset($errors[$name]) ? ' aria-invalid="true" aria-describedby="err-' . $name . '"' : '';
};
?>
<section class="section" id="kontak" aria-labelledby="kontak-title">
  <div class="container-wide">
    <div class="contact">
      <div class="contact__info" data-reveal>
        <?php if (ui_on('contact.map_show')): ?>
        <div class="map">
          <iframe src="<?= e($mapSrc) ?>" title="Peta lokasi <?= e($company['name']) ?>" width="600" height="420" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
        </div>
        <?php endif; ?>
        <div class="contact__overlay">
          <?php if (ui('contact.tag') !== ''): ?><p class="tag tag--accent"><?= e(ui('contact.tag')) ?></p><?php endif; ?>
          <ul class="contact-list">
            <li class="contact-item">
              <span class="contact-item__icon"><?= icon('map-pin') ?></span>
              <div>
                <h3 class="contact-item__label">Kantor</h3>
                <address class="contact-item__value"><?= e(full_address($c['address'])) ?></address>
              </div>
            </li>
            <li class="contact-item">
              <span class="contact-item__icon"><?= icon('whatsapp') ?></span>
              <div>
                <h3 class="contact-item__label">Hubungi Kami</h3>
                <p class="contact-item__value">WhatsApp: <a href="<?= e(wa_link($c['whatsapp_intl'])) ?>" target="_blank" rel="noopener"><?= e($c['whatsapp_display']) ?></a><br><span class="contact-item__web">Web: <a href="<?= e($c['website_url']) ?>"><?= e($c['website_display']) ?></a></span></p>
              </div>
            </li>
          </ul>
        </div>
      </div>

      <form class="contact-form" action="contact.php" method="post" novalidate data-reveal>
        <h2 class="contact-form__title" id="kontak-title"><?= e(ui('contact.title')) ?></h2>
        <?php if (ui('contact.lead') !== ''): ?><p class="contact-form__lead"><?= e(ui('contact.lead')) ?></p><?php endif; ?>

        <?php if ($form['success']): ?>
          <p class="alert alert--success" role="status"><?= e($form['success']) ?></p>
        <?php endif; ?>
        <?php if (isset($errors['form'])): ?>
          <p class="alert alert--error" role="alert"><?= e($errors['form']) ?></p>
        <?php endif; ?>

        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <div class="hp" aria-hidden="true">
          <label for="company_site">Jangan diisi</label>
          <input id="company_site" type="text" name="company_site" tabindex="-1" autocomplete="off">
        </div>

        <div class="form-grid">
          <div class="form-field form-field--full">
            <label for="name">Nama lengkap <span aria-hidden="true">*</span></label>
            <input id="name" name="name" type="text" required maxlength="100" autocomplete="name" value="<?= e($old['name'] ?? '') ?>"<?= $field('name') ?>>
            <?php if (isset($errors['name'])): ?><p class="form-error" id="err-name"><?= e($errors['name']) ?></p><?php endif; ?>
          </div>
          <div class="form-field">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" maxlength="150" autocomplete="email" inputmode="email" value="<?= e($old['email'] ?? '') ?>"<?= $field('email') ?>>
            <?php if (isset($errors['email'])): ?><p class="form-error" id="err-email"><?= e($errors['email']) ?></p><?php endif; ?>
          </div>
          <div class="form-field">
            <label for="phone">No. telepon / WhatsApp <span aria-hidden="true">*</span></label>
            <input id="phone" name="phone" type="tel" required maxlength="20" autocomplete="tel" inputmode="tel" value="<?= e($old['phone'] ?? '') ?>"<?= $field('phone') ?>>
            <?php if (isset($errors['phone'])): ?><p class="form-error" id="err-phone"><?= e($errors['phone']) ?></p><?php endif; ?>
          </div>
          <div class="form-field form-field--full">
            <label for="message">Pesan <span aria-hidden="true">*</span></label>
            <textarea id="message" name="message" rows="5" required maxlength="2000"<?= $field('message') ?>><?= e($old['message'] ?? '') ?></textarea>
            <?php if (isset($errors['message'])): ?><p class="form-error" id="err-message"><?= e($errors['message']) ?></p><?php endif; ?>
          </div>
        </div>

        <button class="btn-pill btn-pill--accent btn-pill--block" type="submit"><?= icon('send') ?> <?= e(ui('contact.btn_text')) ?></button>
        <?php if (ui('contact.note') !== ''): ?><p class="contact-form__note"><?= e(ui('contact.note')) ?></p><?php endif; ?>
      </form>
    </div>
  </div>
</section>
