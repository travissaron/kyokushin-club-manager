<?php /** @var array $kihon */ ?>
<section class="page-head">
  <div class="eyebrow">Kihon · 基本 · Fundamental Techniques</div>
  <h1>Kihon — Stances, Weapons, Strikes, Blocks &amp; Kicks</h1>
  <p class="lede">
    Core Kyokushin stationary basics organized by category and minimum belt level. Mastery comes from repetition, crisp posture, and <em>Kime</em> (focus).
  </p>
</section>

<?php foreach ($kihon as $section): ?>
  <div class="card" style="margin-bottom:20px;">
    <h2><?= e($section['title']) ?></h2>
    <div class="table-wrap" style="overflow-x:auto;">
      <table class="data-table" style="width:100%; border-collapse:collapse;">
        <thead>
          <tr>
            <th style="text-align:left; padding:10px 12px; border-bottom:1px solid var(--border);">Technique / Weapon</th>
            <th style="text-align:left; padding:10px 12px; border-bottom:1px solid var(--border);">Description</th>
            <th style="text-align:left; padding:10px 12px; border-bottom:1px solid var(--border); white-space:nowrap;">Introduced</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($section['items'] as $item): ?>
            <tr>
              <td style="padding:10px 12px; border-bottom:1px solid var(--border); font-weight:600;"><?= e($item['name']) ?></td>
              <td style="padding:10px 12px; border-bottom:1px solid var(--border);"><?= e($item['en']) ?></td>
              <td style="padding:10px 12px; border-bottom:1px solid var(--border); white-space:nowrap;"><span class="pill"><?= e($item['grade']) ?></span></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
<?php endforeach; ?>
