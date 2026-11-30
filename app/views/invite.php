<?php
/** @var array|null $guest */
/** @var string|null $error */
/** @var bool $editing */
$eventName = (string)setting('event_name');
$ogTitle = $guest ? 'Convite para ' . first_name($guest['name']) . ' · ' . $eventName : $eventName;
$ogDesc = $guest
    ? (event_has_date() ? ucfirst(event_date_long()) . (setting('time_start') ? ', ' . event_time_range() : '') . '.' : 'Seu convite está aqui. Confirme sua presença.')
    : 'Convite pessoal. Acesse pelo link exclusivo que você recebeu.';
$hasAnswered = $guest && $guest['status'] !== 'pending';
$showForm = $guest && rsvp_open() && (!$hasAnswered || $editing);
$maxComp = $guest ? (int)$guest['max_companions'] : 0;
$plural = ($guest['treatment'] ?? 'm') === 'p';
$deadline = rsvp_deadline_text();
$pageTitle = $ogTitle;
$pageDesc = $ogDesc;
require __DIR__ . '/_head.php';
?>
<main class="stage">
  <article class="card">
    <div class="card-inner">
      <div class="intro">
      <?php require __DIR__ . '/_brand.php'; ?>
      <?php if ($guest): ?>

      <p class="greeting"><span>Olá,</span> <?= e($plural ? $guest['name'] : first_name($guest['name'])) ?></p>

      <h1 class="headline">
        <span class="h1"><?= e($headline1) ?></span>
        <em class="h2"><?= e($headline2) ?></em>
      </h1>

      <?= brand_divider() ?>
      <?php endif; ?>
      </div>

      <div class="content">
      <?php if (!$guest): ?>
      <section class="restricted">
        <?= brand_divider() ?>
        <span class="seal" aria-hidden="true">
          <svg viewBox="0 0 24 24"><rect x="5" y="10.5" width="14" height="10" rx="2"/><path d="M8 10.5V8a4 4 0 0 1 8 0v2.5"/></svg>
        </span>
        <h1 class="question">Convite pessoal</h1>
        <?php if ($token !== ''): ?>
          <p class="note">Não encontramos este convite.<br>Confira se o link foi aberto por completo, exatamente como você recebeu.</p>
        <?php else: ?>
          <p class="note">Este convite é pessoal e intransferível.</p>
        <?php endif; ?>
        <p class="note">Para ver os detalhes e confirmar sua presença, acesse pelo <strong>link exclusivo</strong> que enviamos para você.</p>
        <p class="note small">Não recebeu o link? Fale com a organização do evento.</p>
      </section>
      <?php else: ?>

      <dl class="details">
        <div class="detail">
          <dt>Data</dt>
          <dd class="big"><?= e(event_date_full()) ?></dd>
        </div>
        <?php if (setting('time_start')): ?>
        <div class="detail">
          <dt>Horário</dt>
          <dd class="big"><?= setting('time_end') ? 'Das ' : 'A partir das ' ?><?= e(event_time_range()) ?></dd>
        </div>
        <?php endif; ?>
        <?php if (setting('address') || setting('venue_name')): ?>
        <div class="detail">
          <dt>Local</dt>
          <dd>
            <?php if (setting('venue_name')): ?><strong class="venue"><?= e(setting('venue_name')) ?></strong><?php endif; ?>
            <span class="address"><?= implode('<br>', array_map('e', preg_split('/\s+·\s+/u', (string)setting('address')))) ?></span>
            <?php if (setting('map_url')): ?>
              <a class="map" href="<?= e(setting('map_url')) ?>" target="_blank" rel="noopener">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a7 7 0 0 0-7 7c0 5.2 7 13 7 13s7-7.8 7-13a7 7 0 0 0-7-7Zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5Z"/></svg>
                Ver no mapa
              </a>
            <?php endif; ?>
          </dd>
        </div>
        <?php endif; ?>
        <?php if (setting('dress_code')): ?>
          <div class="detail">
            <dt>Traje</dt>
            <dd class="big"><?= e(setting('dress_code')) ?></dd>
          </div>
        <?php endif; ?>
      </dl>

      <hr class="rule">

      <section class="rsvp" id="resposta">
        <?php if ($error): ?>
          <p class="alert"><?= e($error) ?></p>
        <?php endif; ?>

        <?php if ($showForm): ?>
          <form method="post" action="" class="rsvp-form" autocomplete="on">
            <p class="question"><?= e($question) ?></p>
            <?php if ($deadline && !$hasAnswered): ?>
              <p class="note small">Confirme até <?= e($deadline) ?>.</p>
            <?php endif; ?>

            <label class="sr-only" for="name">Seu nome completo</label>
            <input class="field" id="name" name="name" type="text" maxlength="190" required
                   placeholder="Seu nome completo"
                   value="<?= e($guest['response_name'] ?: $guest['name']) ?>">

            <?php if ($maxComp > 0): ?>
              <div class="companions" data-companions>
                <label class="label" for="companions">Acompanhantes</label>
                <select class="field" id="companions" name="companions">
                  <option value="0">Irei sem acompanhante</option>
                  <?php for ($i = 1; $i <= $maxComp; $i++): ?>
                    <option value="<?= $i ?>"<?= (int)$guest['companions'] === $i ? ' selected' : '' ?>>
                      Levarei <?= $i ?> acompanhante<?= $i > 1 ? 's' : '' ?>
                    </option>
                  <?php endfor; ?>
                </select>
                <?php $names = $guest['companion_names'] ? explode("\n", $guest['companion_names']) : []; ?>
                <?php for ($i = 0; $i < $maxComp; $i++): ?>
                  <input class="field companion-name" type="text" maxlength="120"
                         name="companion_names[]" data-idx="<?= $i + 1 ?>"
                         placeholder="Nome do acompanhante <?= $maxComp > 1 ? $i + 1 : '' ?>"
                         value="<?= e($names[$i] ?? '') ?>">
                <?php endfor; ?>
              </div>
            <?php endif; ?>

            <?php if (setting('ask_message') === '1'): ?>
              <label class="sr-only" for="message">Recado</label>
              <textarea class="field textarea" id="message" name="message" rows="2" maxlength="1000"
                        placeholder="Deixe um recado (opcional)"><?= e($guest['message'] ?? '') ?></textarea>
            <?php endif; ?>

            <button class="btn btn-solid" type="submit" name="action" value="confirm">Confirmar presença</button>
            <button class="btn btn-outline" type="submit" name="action" value="decline" formnovalidate>Não poderei ir</button>
          </form>

        <?php elseif ($guest['status'] === 'confirmed'): ?>
          <div class="result">
            <span class="seal" aria-hidden="true">
              <svg viewBox="0 0 24 24"><path d="M5 12.5l4.2 4.2L19 7"/></svg>
            </span>
            <p class="question">Presença confirmada</p>
            <p class="note">
              Obrigado, <?= e(first_name($guest['response_name'] ?: $guest['name'])) ?>!
              Esperamos <?= $plural ? 'vocês' : 'você' ?><?= event_has_date() ? ' no dia ' . e(event_date_long()) : ' no evento' ?>.
              <?php if ((int)$guest['companions'] > 0): ?>
                <br><span class="small">Confirmado com <?= (int)$guest['companions'] ?> acompanhante<?= (int)$guest['companions'] > 1 ? 's' : '' ?>.</span>
              <?php endif; ?>
            </p>
            <?php if (google_calendar_link()): ?>
              <a class="btn btn-outline" href="<?= e(google_calendar_link()) ?>" target="_blank" rel="noopener">Salvar na agenda</a>
            <?php endif; ?>
            <?php if ($allowChange && rsvp_open()): ?>
              <a class="change" href="<?= e(self_link($guest['token'], 'editar=1')) ?>#resposta">Alterar resposta</a>
            <?php endif; ?>
          </div>

        <?php elseif ($guest['status'] === 'declined'): ?>
          <div class="result">
            <p class="question">Que pena!</p>
            <p class="note">
              Sentiremos <?= $plural ? 'a falta de vocês' : 'sua falta' ?>, <?= e(first_name($guest['response_name'] ?: $guest['name'])) ?>.
              Obrigado por nos avisar.
            </p>
            <?php if ($allowChange && rsvp_open()): ?>
              <a class="change" href="<?= e(self_link($guest['token'], 'editar=1')) ?>#resposta">Mudou de ideia? Alterar resposta</a>
            <?php endif; ?>
          </div>

        <?php else: ?>
          <p class="question">Confirmações encerradas</p>
          <p class="note">O prazo para confirmar presença terminou. Em caso de dúvida, fale com a organização do evento.</p>
        <?php endif; ?>
      </section>
      <?php endif; ?>
      </div>
    </div>
  </article>
</main>
<script src="<?= e(asset('assets/js/convite.js')) ?>" defer></script>
</body>
</html>
