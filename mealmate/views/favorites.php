<h1><?= icon('heart-solid') ?> Saved recipes</h1>

<?php if (!$recipes): ?>
  <div class="empty">
    <img class="empty-img" src="<?= url('uploads/deco_plate.svg') ?>" alt="">
    <p>Nothing saved yet. Hit Save on any recipe and it'll show up here.</p>
    <a class="btn btn-primary" href="<?= url('') ?>"><?= icon('book') ?> Browse recipes</a>
  </div>
<?php else: ?>
  <div class="grid cards">
    <?php foreach ($recipes as $r) echo recipe_card($r); ?>
  </div>
<?php endif; ?>
