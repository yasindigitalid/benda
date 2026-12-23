<?php
/** @var array $company */
declare(strict_types=1);

$c = $company['contact'];
?>
<footer class="site-footer" id="footer">
  <div class="container">
    <div class="site-footer__main">
      <div class="site-footer__body">
        <div class="site-footer__grid">
          <div class="site-footer__col site-footer__col--split">
            <div>
            <h2 class="site-footer__title"><?= e(ui('footer.address_title')) ?></h2>
            <address class="site-footer__text"><?= e(full_address($c['address'])) ?></address>
            </div>
            <div>
            <h2 class="site-footer__title"><?= e(ui('footer.contact_title')) ?></h2>
            <ul class="site-footer__text">
              <li><a href="<?= e(wa_link($c['whatsapp_intl'])) ?>" target="_blank" rel="noopener">WA <?= e($c['whatsapp_display']) ?></a></li>
              <li><a class="site-footer__web" href="<?= e($c['website_url']) ?>"><?= e($c['website_display']) ?></a></li>
            </ul>
            </div>
          </div>

          <nav class="site-footer__col" aria-label="Tautan footer">
            <h2 class="site-footer__title"><?= e(ui('footer.menu_title')) ?></h2>
            <ul class="site-footer__links">
              <?php foreach (nav_items() as $id => $label): ?>
                <li><a href="#<?= e($id) ?>"><?= e($label) ?></a></li>
              <?php endforeach; ?>
            </ul>
          </nav>

          <div class="site-footer__col">
            <h2 class="site-footer__title"><?= e(ui('footer.services_title')) ?></h2>
            <ul class="site-footer__links">
              <?php foreach ($company['service_categories'] as $key => $label): ?>
                <li><a href="#layanan" data-filter-link="<?= e($key) ?>"><?= e($label) ?></a></li>
              <?php endforeach; ?>
            </ul>
          </div>
        </div>
      </div>
    </div>

    <div class="site-footer__bottom">
      <p><?= e(ui('footer.copyright')) ?></p>
      <p><?= e(ui('footer.bottom_right')) ?></p>
    </div>
  </div>
</footer>

<?php if (ui_on('footer.float_show')): ?>
<a class="wa-float" <?= link_attrs('') ?> aria-label="Chat WhatsApp <?= e($company['brand']) ?>">
  <?= icon('whatsapp', 'icon wa-float__icon') ?>
  <?php if (ui('footer.float_text') !== ''): ?><span class="wa-float__label"><?= e(ui('footer.float_text')) ?></span><?php endif; ?>
</a>
<?php endif; ?>

<button class="to-top" type="button" aria-label="Kembali ke atas" hidden><?= icon('arrow-up') ?></button>

<script src="<?= asset('assets/js/main.js') ?>" defer></script>
<?= custom_code('footer') ?>
</body>
</html>
