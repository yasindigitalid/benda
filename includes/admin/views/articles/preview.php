<?php
/**
 * Admin-only preview: the website's own header, article template and footer.
 * @var array $company @var array $page @var string $section @var string $note @var string $backUrl
 */
require __DIR__ . '/../../../header.php';
?>
<div class="preview-bar" role="note">
  <span><strong>Pratinjau.</strong> <?= e($note) ?></span>
  <a href="<?= e($backUrl) ?>">Kembali ke admin</a>
</div>
<main id="main"><?php require __DIR__ . '/../../../sections/' . $section . '.php'; ?></main>
<?php require __DIR__ . '/../../../footer.php'; ?>
