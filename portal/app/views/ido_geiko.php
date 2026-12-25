<?php /** @var array $idoGeiko */ ?>
<section class="page-head">
  <div class="eyebrow">Ido-Geiko · 移動稽古 · Moving Basics &amp; Breathing</div>
  <h1>Ido-Geiko, Ibuki/Nogare &amp; Combinations</h1>
  <p class="lede">
    Connecting stationary Kihon into balanced stepping, turning (<em>Mawatte</em>), breathing discipline, and fluid combinations (<em>Renraku</em>).
  </p>
</section>

<div class="grid-2" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(300px, 1fr)); gap:16px;">
  <?php foreach ($idoGeiko as $card): ?>
    <article class="card" style="padding:20px 22px;">
      <h2><?= e($card['title']) ?></h2>
      <p><?= e($card['desc']) ?></p>
    </article>
  <?php endforeach; ?>
</div>
