<header class="brand">
  <?= brand_lockup() ?>
  <?php if (setting('tagline')): ?>
    <p class="tagline"><?= e(setting('tagline')) ?></p>
  <?php endif; ?>
</header>
