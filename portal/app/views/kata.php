<?php /** @var array $katas */ ?>
<section class="page-head">
  <div class="eyebrow">Kata &amp; Bunkai · 型 · 分解</div>
  <h1>Kyokushin Kata &amp; Bunkai Library</h1>
  <p class="lede">
    Formal pre-arranged forms progressing from <em>Taikyoku</em> and <em>Sokugi</em> through the <em>Pinan</em> series, <em>Sanchin</em>, <em>Gekisai</em>, <em>Saiha</em>, <em>Tensho</em>, and senior Dan forms.
  </p>
</section>

<div class="card">
  <div class="table-wrap" style="overflow-x:auto;">
    <table class="data-table" style="width:100%; border-collapse:collapse;">
      <thead>
        <tr>
          <th style="text-align:left; padding:10px 12px; border-bottom:1px solid var(--border);">Kata</th>
          <th style="text-align:left; padding:10px 12px; border-bottom:1px solid var(--border);">Meaning</th>
          <th style="text-align:left; padding:10px 12px; border-bottom:1px solid var(--border); white-space:nowrap;">Grade</th>
          <th style="text-align:left; padding:10px 12px; border-bottom:1px solid var(--border);">Key Focus &amp; Bunkai</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($katas as $kata): ?>
          <tr>
            <td style="padding:10px 12px; border-bottom:1px solid var(--border); font-weight:600;"><?= e($kata['name']) ?></td>
            <td style="padding:10px 12px; border-bottom:1px solid var(--border);"><em><?= e($kata['meaning']) ?></em></td>
            <td style="padding:10px 12px; border-bottom:1px solid var(--border); white-space:nowrap;"><span class="pill"><?= e($kata['grade']) ?></span></td>
            <td style="padding:10px 12px; border-bottom:1px solid var(--border);"><?= e($kata['focus']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
