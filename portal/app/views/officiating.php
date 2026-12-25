<?php /** @var array $resources */ ?>
<section class="page-head">
  <div class="eyebrow">Knockdown Rules &amp; Coaching · 審判 · 指導</div>
  <h1>Knockdown Refereeing &amp; Coaching</h1>
  <p class="lede">
    Core full-contact Kyokushin tournament calls and the instructor/coaching progression from Senior Kyu to Yudansha.
  </p>
</section>

<div class="card" style="margin-bottom:20px;">
  <h2>Tournament Scoring &amp; Penalties</h2>
  <div class="table-wrap" style="overflow-x:auto;">
    <table class="data-table" style="width:100%; border-collapse:collapse;">
      <thead>
        <tr>
          <th style="text-align:left; padding:10px 12px; border-bottom:1px solid var(--border); white-space:nowrap;">Call</th>
          <th style="text-align:left; padding:10px 12px; border-bottom:1px solid var(--border);">Criteria</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($resources['scoring'] as $row): ?>
          <tr>
            <td style="padding:10px 12px; border-bottom:1px solid var(--border); font-weight:600; white-space:nowrap;"><?= e($row['call']) ?></td>
            <td style="padding:10px 12px; border-bottom:1px solid var(--border);"><?= e($row['desc']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="card">
  <h2>Coaching &amp; Leadership Pathway</h2>
  <p><?= e($resources['coaching']) ?></p>
</div>
