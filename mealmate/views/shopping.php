<?php $weekIso = $week['week_iso']; ?>
<div class="planner-head">
  <h1><?= icon('cart') ?> Shopping list</h1>
  <div class="week-nav">
    <a class="btn" href="<?= url('shopping?week=' . $week['prev']) ?>"><?= icon('arrow-left') ?> Prev</a>
    <strong><?= $week['days'][0]->format('j M') ?> to <?= $week['days'][6]->format('j M Y') ?></strong>
    <a class="btn" href="<?= url('shopping?week=' . $week['next']) ?>">Next <?= icon('arrow-right') ?></a>
    <a class="btn" href="<?= url('planner?week=' . $weekIso) ?>"><?= icon('calendar') ?> Planner</a>
    <?php if ($items || $custom_items): ?>
      <button class="btn" type="button" id="copyList"><?= icon('copy') ?> Copy list</button>
    <?php endif; ?>
  </div>
</div>

<?php if (!$items && !$custom_items): ?>
  <div class="empty">
    <img class="empty-img" src="<?= url('uploads/deco_cart.svg') ?>" alt="">
    <p>No meals planned this week. Plan some and the list fills itself in.</p>
    <a class="btn btn-primary" href="<?= url('planner?week=' . $weekIso) ?>">
      <?= icon('calendar') ?> Plan this week
    </a>
  </div>
<?php else: ?>
  <p class="muted"><?= $meal_count ?> meal<?= $meal_count === 1 ? '' : 's' ?> planned ·
     <?= count($items) + count($custom_items) ?> item<?= count($items) + count($custom_items) === 1 ? '' : 's' ?> to buy.
     Tick them off as you go.</p>
  <ul class="shopping-list" data-week="<?= $weekIso ?>" data-csrf="<?= csrf_token() ?>">
    <?php foreach ($items as $it):
      $key = $it['name'] . '|' . ($it['unit'] ?? ''); ?>
      <li>
        <label class="check">
          <input type="checkbox" data-key="<?= e($key) ?>"<?= isset($checked[$key]) ? ' checked' : '' ?>>
          <span class="check-body">
            <b>
              <?= $it['total_qty'] !== null
                  ? rtrim(rtrim(number_format((float)$it['total_qty'], 2, '.', ''), '0'), '.')
                  : '' ?>
              <?= e($it['unit'] ?? '') ?>
            </b>
            <?= e($it['name']) ?>
            <small class="muted">for <?= e($it['used_in']) ?></small>
          </span>
        </label>
      </li>
    <?php endforeach; ?>
    <?php foreach ($custom_items as $ci):
      $key = 'custom:' . (int)$ci['id']; ?>
      <li>
        <label class="check">
          <input type="checkbox" data-key="<?= e($key) ?>"<?= $ci['checked'] ? ' checked' : '' ?>>
          <span class="check-body">
            <b><?= icon('pencil') ?></b>
            <?= e($ci['name']) ?>
            <small class="muted">your item</small>
          </span>
        </label>
        <form method="post" class="inline-form item-del">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="del_item">
          <input type="hidden" name="item_id" value="<?= (int)$ci['id'] ?>">
          <input type="hidden" name="week" value="<?= $weekIso ?>">
          <button class="link-danger" type="submit" title="Remove item"><?= icon('x-mark') ?></button>
        </form>
      </li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>

<form method="post" class="shop-add">
  <?= csrf_field() ?>
  <input type="hidden" name="action" value="add_item">
  <input type="hidden" name="week" value="<?= $weekIso ?>">
  <input type="text" name="name" maxlength="120" required
         placeholder="Anything else? e.g. washing-up liquid, snacks…">
  <button class="btn btn-primary" type="submit"><?= icon('plus') ?> Add</button>
</form>
