<?php /** @var array $kumite */ ?>
<section class="page-head">
  <div class="eyebrow">Kumite &amp; Tameshiwari · 組手 · 試し割り</div>
  <h1>Kumite Progression, Conditioning &amp; Tameshiwari</h1>
  <p class="lede">
    Full-contact knockdown sparring progression, physical conditioning benchmarks, and traditional board breaking.
  </p>
</section>

<div class="card" style="margin-bottom:20px; padding:20px 22px;">
  <h2>Sparring &amp; Conditioning Benchmarks by Grade</h2>
  <p class="small muted">Seniors spar without pads; Juniors wear protective pads. Round counts are a grading guide and remain at the grading panel's discretion.</p>
  <div class="table-wrap" style="overflow-x:auto;">
    <table class="data-table" style="width:100%; border-collapse:collapse;">
      <thead>
        <tr>
          <th style="text-align:left; padding:10px 12px; border-bottom:1px solid var(--border);">Grade</th>
          <th style="text-align:left; padding:10px 12px; border-bottom:1px solid var(--border);">Kumite Guide</th>
          <th style="text-align:left; padding:10px 12px; border-bottom:1px solid var(--border);">Conditioning &amp; Notes</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($kumite['kumite_progression'] as $row): ?>
          <tr>
            <td style="padding:10px 12px; border-bottom:1px solid var(--border); font-weight:600;"><?= e($row['grade']) ?></td>
            <td style="padding:10px 12px; border-bottom:1px solid var(--border); white-space:nowrap;"><span class="pill"><?= e($row['rounds']) ?></span></td>
            <td style="padding:10px 12px; border-bottom:1px solid var(--border);"><?= e($row['notes']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="grid-2" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(300px, 1fr)); gap:16px;">
  <div class="card" style="padding:20px 22px;">
    <h2>Tameshiwari (Board Breaking)</h2>
    <p><?= e($kumite['tameshiwari']['rule']) ?></p>
    <ul>
      <?php foreach ($kumite['tameshiwari']['stations'] as $station): ?>
        <li><strong><?= e($station) ?></strong></li>
      <?php endforeach; ?>
    </ul>
  </div>
  <div class="card" style="padding:20px 22px;">
    <h2>The 100-Man Kumite</h2>
    <p><?= e($kumite['hundred_man']) ?></p>
  </div>
</div>
