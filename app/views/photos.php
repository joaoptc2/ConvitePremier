<?php
/** @var array $guest */
/** @var bool $isAdminPreview */
$eventName = (string)setting('event_name');
$plural = ($guest['treatment'] ?? 'm') === 'p';
$photoCount = photos_count();
$reviews = review_links();
$hasReview = $reviews !== [];
$seconds = max(0, (int)setting('photos_seconds'));
$alreadyUnlocked = !empty($guest['photos_unlocked_at']);
$wait = $alreadyUnlocked ? 0 : $seconds;
$tokenParam = rawurlencode($guest['token']);
$api = base_path() . '/fotos.php?c=' . $tokenParam;
$ogTitle = 'Fotos para ' . first_name($guest['name']) . ' · ' . $eventName;
$pageTitle = $ogTitle;
$pageDesc = 'As fotos do evento estão disponíveis.';
require __DIR__ . '/_head.php';
?>
<main class="stage stage-col">
  <article class="card">
    <div class="card-inner">
      <div class="intro">
      <?php require __DIR__ . '/_brand.php'; ?>

      <p class="greeting"><span>Olá,</span> <?= e($plural ? $guest['name'] : first_name($guest['name'])) ?></p>
      <h1 class="photos-title"><?= e(setting('photos_title')) ?></h1>

      <?= brand_divider() ?>
      </div>

      <div class="content">

      <?php if ($photoCount === 0): ?>
        <section class="rsvp">
          <p class="note">Estamos preparando as fotos com muito carinho. Volte em breve por este mesmo link.</p>
        </section>
      <?php else: ?>
        <section class="gate" id="gate"
                 data-api="<?= e($api) ?>"
                 data-seconds="<?= (int)$wait ?>">
          <?php if (!$alreadyUnlocked): ?>
            <p class="note gate-message"><?= nl2br(e(photos_message_text('photos_message', $guest))) ?></p>
          <?php endif; ?>

          <ol class="steps">
            <?php if ($hasReview): ?>
              <li class="step">
                <span class="step-num">1</span>
                <div class="step-body">
                  <strong><?= count($reviews) > 1 ? 'Avalie as clínicas no Google' : 'Avalie no Google' ?></strong>
                  <?php foreach ($reviews as $r): ?>
                    <a class="btn btn-review" href="<?= e($api . '&acao=avaliar&r=' . $r['n']) ?>" target="_blank" rel="noopener" data-review>
                      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.8l2.8 5.9 6.4.8-4.7 4.4 1.2 6.3L12 17.1l-5.7 3.1 1.2-6.3-4.7-4.4 6.4-.8L12 2.8Z"/></svg>
                      <span><?= count($reviews) > 1 ? e($r['label']) : 'Avaliar no Google' ?></span>
                    </a>
                  <?php endforeach; ?>
                </div>
              </li>
            <?php endif; ?>
            <li class="step">
              <span class="step-num"><?= $hasReview ? '2' : '1' ?></span>
              <div class="step-body">
                <strong data-gate-label><?= $wait > 0 ? 'Suas fotos serão liberadas em' : 'Suas fotos estão liberadas' ?></strong>
                <div class="countdown" data-countdown<?= $wait > 0 ? '' : ' hidden' ?>>
                  <svg viewBox="0 0 100 100" aria-hidden="true">
                    <circle class="track" cx="50" cy="50" r="44"/>
                    <circle class="bar" cx="50" cy="50" r="44" pathLength="100"/>
                  </svg>
                  <span class="countdown-num"><b data-count><?= (int)$wait ?></b><small>seg</small></span>
                </div>
                <button type="button" class="btn btn-solid" data-unlock<?= $wait > 0 ? ' hidden' : '' ?>>Ver minhas fotos</button>
                <p class="alert" data-gate-error hidden></p>
              </div>
            </li>
          </ol>
        </section>
      <?php endif; ?>
      </div>
    </div>
  </article>

  <?php if ($photoCount > 0): ?>
  <section class="card gallery-card" id="galeria" hidden>
    <div class="card-inner">
      <div class="gallery-head">
        <h2 class="question">Fotos do evento</h2>
        <p class="note small"><span data-gallery-count></span> fotos. Toque em uma foto para ampliar e baixar.</p>
        <?php if ($hasReview && empty($guest['review_clicked_at'])): ?>
          <p class="note small">Ainda não avaliou?
            <?php foreach ($reviews as $i => $r): ?><?= $i ? ' · ' : ' ' ?><a class="change" href="<?= e($api . '&acao=avaliar&r=' . $r['n']) ?>" target="_blank" rel="noopener" data-review><?= e(count($reviews) > 1 ? $r['label'] : 'Avaliar no Google') ?></a><?php endforeach; ?>
          </p>
        <?php endif; ?>
      </div>
      <div class="gallery" data-gallery></div>
    </div>
  </section>

  <div class="lightbox" data-lightbox hidden role="dialog" aria-modal="true" aria-label="Foto ampliada">
    <button type="button" class="lb-btn lb-close" data-lb-close aria-label="Fechar">&times;</button>
    <button type="button" class="lb-btn lb-prev" data-lb-prev aria-label="Foto anterior">&#8249;</button>
    <img data-lb-img alt="">
    <button type="button" class="lb-btn lb-next" data-lb-next aria-label="Próxima foto">&#8250;</button>
    <div class="lb-bar">
      <span data-lb-pos></span>
      <a class="lb-download" data-lb-download href="#" download>Baixar foto</a>
    </div>
  </div>
  <?php endif; ?>
</main>
<script src="<?= e(asset('assets/js/fotos.js')) ?>" defer></script>
</body>
</html>
