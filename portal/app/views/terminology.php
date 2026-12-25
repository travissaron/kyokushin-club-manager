<?php /** @var array $terms */ ?>
<section class="page-head">
  <div class="eyebrow">Terminology · 用語 · Dojo Japanese</div>
  <h1>Kyokushin Japanese Terminology Glossary</h1>
  <p class="lede">
    Class protocol, commands, training concepts, directions, counting, and knockdown refereeing calls.
  </p>
</section>

<?php
$grouped = [];
foreach ($terms as $t) {
    $cat = $t['cat'] ?? 'General';
    $grouped[$cat][] = $t;
}
?>

<?php foreach ($grouped as $cat => $items): ?>
  <div class="card" style="margin-bottom:18px;">
    <h2><?= e($cat) ?></h2>
    <div class="table-wrap" style="overflow-x:auto;">
      <table class="data-table" style="width:100%; border-collapse:collapse;">
        <thead>
          <tr>
            <th style="text-align:left; padding:8px 12px; border-bottom:1px solid var(--border);">Romaji</th>
            <th style="text-align:left; padding:8px 12px; border-bottom:1px solid var(--border);">Japanese</th>
            <th style="text-align:left; padding:8px 12px; border-bottom:1px solid var(--border);">English</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($items as $t): ?>
            <tr>
              <td style="padding:8px 12px; border-bottom:1px solid var(--border); font-weight:600;"><?= e($t['rom']) ?></td>
              <td style="padding:8px 12px; border-bottom:1px solid var(--border);"><?= e($t['jp']) ?></td>
              <td style="padding:8px 12px; border-bottom:1px solid var(--border);"><?= e($t['en']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
<?php endforeach; ?>
