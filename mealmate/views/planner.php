<?php
$optionsHtml = '<option value="">Pick a recipe…</option>';
foreach ($recipe_options as $ro) {
    $optionsHtml .= '<option value="' . (int)$ro['id'] . '">'
                  . e($ro['title']) . ' (' . e($ro['category']) . ')</option>';
}
$weekIso = $week['week_iso'];
?>
<div class="planner-head">
  <h1><?= icon('calendar') ?> Meal planner</h1>
  <div class="week-nav">
    <a class="btn" href="<?= url('planner?week=' . $week['prev']) ?>"><?= icon('arrow-left') ?> Prev</a>
    <strong><?= $week['days'][0]->format('j M') ?> to <?= $week['days'][6]->format('j M Y') ?></strong>
    <a class="btn" href="<?= url('planner?week=' . $week['next']) ?>">Next <?= icon('arrow-right') ?></a>
    <?php if (!$week['is_current']): ?>
      <a class="btn btn-ghost" href="<?= url('planner') ?>">This week</a>
    <?php endif; ?>
    <form method="post" class="inline-form">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="copy_prev">
      <input type="hidden" name="week" value="<?= $weekIso ?>">
      <button class="btn" type="submit" title="Copy last week's meals here">
        <?= icon('copy') ?> Copy last week
      </button>
    </form>
    <form method="post" class="inline-form"
          onsubmit="return confirm('Clear every meal planned for this week?')">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="clear">
      <input type="hidden" name="week" value="<?= $weekIso ?>">
      <button class="btn btn-ghost" type="submit"><?= icon('trash') ?> Clear</button>
    </form>
    <a class="btn btn-primary" href="<?= url('shopping?week=' . $weekIso) ?>">
      <?= icon('cart') ?> Shopping list
    </a>
  </div>
</div>

<div class="planner-grid">
  <?php foreach ($week['days'] as $d):
    $iso    = $d->format('Y-m-d');
    $isToday = $iso === date('Y-m-d'); ?>
    <div class="day<?= $isToday ? ' today' : '' ?>">
      <h3><?= $d->format('D') ?><small><?= $d->format('j M') ?></small></h3>
      <?php foreach ($slots as $slot => $label):
        $p = $week['plans'][$iso][$slot] ?? null; ?>
        <div class="slot">
          <span class="slot-label"><?= $label ?></span>
          <?php if ($p): ?>
            <div class="planned">
              <a href="<?= url('recipe/' . (int)$p['recipe_id']) ?>"><?= e($p['title']) ?></a>
              <form method="post" class="inline-form">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="remove">
                <input type="hidden" name="plan_id" value="<?= (int)$p['id'] ?>">
                <input type="hidden" name="week" value="<?= $weekIso ?>">
                <button class="link-danger" type="submit" title="Remove"><?= icon('x-mark') ?></button>
              </form>
            </div>
          <?php else: ?>
            <form method="post" class="slot-add">
              <?= csrf_field() ?>
              <input type="hidden" name="action" value="add">
              <input type="hidden" name="plan_date" value="<?= $iso ?>">
              <input type="hidden" name="slot" value="<?= $slot ?>">
              <input type="hidden" name="week" value="<?= $weekIso ?>">
              <select name="recipe_id" required><?= $optionsHtml ?></select>
              <button class="btn btn-ghost" type="submit" title="Add meal"><?= icon('plus') ?></button>
            </form>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endforeach; ?>
</div>
