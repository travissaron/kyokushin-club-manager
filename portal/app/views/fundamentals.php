<?php /** @var array $dojoKun */ ?>
<section class="page-head">
  <div class="eyebrow">Dojo Kun · 道場訓 · Philosophy &amp; Etiquette</div>
  <h1>Dojo Kun, Spirit of Osu &amp; Dojo Etiquette</h1>
  <p class="lede">
    Kyokushin ("Ultimate Truth") is built on respect, perseverance (<em>Osu</em>), and continuous self-improvement inside and outside the dojo.
  </p>
</section>

<div class="card" style="margin-bottom:20px;">
  <h2>The Kyokushin Dojo Kun (Oath)</h2>
  <ol style="line-height:1.7;">
    <?php foreach ($dojoKun['dojo_kun'] as $line): ?>
      <li style="margin-bottom:10px;">
        <strong><?= e($line['en']) ?></strong><br>
        <span class="small muted"><em><?= e($line['jp']) ?></em></span>
      </li>
    <?php endforeach; ?>
  </ol>
</div>

<div class="grid-2" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(300px, 1fr)); gap:16px;">
  <div class="card">
    <h2>Dojo Etiquette</h2>
    <ul style="line-height:1.65;">
      <?php foreach ($dojoKun['etiquette'] as $rule): ?>
        <li style="margin-bottom:6px;"><?= e($rule) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
  <div class="card">
    <div style="display:flex; align-items:center; gap:14px; margin-bottom:10px;">
      <img src="<?= e(asset('img/sosai-tribute.jpg')) ?>?v=<?= APP_VERSION ?>" alt="Sumi-e tribute portrait — Sosai Masutatsu Oyama" width="76" height="76" style="border-radius:10px; border:1px solid var(--border); object-fit:cover; flex-shrink:0;" loading="lazy">
      <h2 style="margin:0;"><?= e($dojoKun['founder']['name']) ?></h2>
    </div>
    <p><?= e($dojoKun['founder']['summary']) ?></p>
    <blockquote style="margin:12px 0 0; padding:10px 14px; border-left:3px solid var(--accent); background:var(--bg-alt, #f7f9f8);">
      "<?= e($dojoKun['founder']['quote']) ?>"
    </blockquote>
  </div>
</div>
