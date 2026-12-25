<?php /** @var array $adaptiveDescs */ ?>
<?php $meta = $adaptiveDescs['meta'] ?? []; $pathways = $adaptiveDescs['pathways'] ?? []; ?>
<section class="page-head">
  <div class="eyebrow">Adaptive Kyokushin · 押忍 · Inclusive Training</div>
  <h1><?= e($meta['title'] ?? 'Adaptive & Inclusive Kyokushin Karate Guidelines') ?></h1>
  <p class="lede"><?= e($meta['note'] ?? '') ?></p>
</section>

<div class="stack" style="display:grid; gap:16px;">
  <?php foreach ($pathways as $p): ?>
    <article class="card">
      <h2><?= e($p['title']) ?></h2>
      <p class="muted"><?= e($p['summary']) ?></p>
      <div class="grid-2" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(260px, 1fr)); gap:12px; margin-top:12px;">
        <div>
          <strong>Kihon &amp; Stances</strong>
          <p class="small"><?= e($p['kihon']) ?></p>
        </div>
        <div>
          <strong>Kata &amp; Breathing</strong>
          <p class="small"><?= e($p['kata']) ?></p>
        </div>
        <div>
          <strong>Geri-Waza Substitutions</strong>
          <p class="small"><?= e($p['geri_substitution']) ?></p>
        </div>
        <div>
          <strong>Kumite &amp; Tameshiwari</strong>
          <p class="small"><?= e($p['kumite_tameshiwari']) ?></p>
        </div>
      </div>
    </article>
  <?php endforeach; ?>
</div>
