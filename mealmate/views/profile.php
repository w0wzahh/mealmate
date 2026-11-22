<section class="profile-hero">
  <div class="profile-avatar"><?= e(mb_strtoupper(mb_substr($user['username'], 0, 1))) ?></div>
  <div class="profile-meta">
    <h1>
      <?= e($user['username']) ?>
      <span class="role-badge<?= $user['role'] === 'admin' ? ' admin' : '' ?>">
        <?= icon($user['role'] === 'admin' ? 'sparkles' : 'user') ?> <?= e($user['role']) ?>
      </span>
    </h1>
    <p class="muted"><?= e($user['email']) ?> · joined
      <?= $joined ? date('F Y', strtotime((string)$joined)) : 'recently' ?></p>
    <div class="profile-links">
      <a class="btn btn-primary" href="<?= url('recipe-new') ?>"><?= icon('plus') ?> New recipe</a>
      <a class="btn" href="<?= url('favorites') ?>"><?= icon('heart') ?> Saved</a>
      <a class="btn" href="<?= url('planner') ?>"><?= icon('calendar') ?> Planner</a>
    </div>
  </div>
</section>

<div class="stat-cards">
  <div class="stat-card"><?= icon('book') ?><b data-count="<?= count($recipes) ?>">0</b><span>recipes published</span></div>
  <div class="stat-card"><?= icon('star') ?><b><?= $stats['avg_received'] !== null ? number_format((float)$stats['avg_received'], 1) : 'n/a' ?></b><span>avg rating received</span></div>
  <div class="stat-card"><?= icon('heart-solid') ?><b data-count="<?= $stats['fav_received'] ?>">0</b><span>times favourited</span></div>
  <div class="stat-card"><?= icon('heart') ?><b data-count="<?= $stats['fav_saved'] ?>">0</b><span>favourites saved</span></div>
  <div class="stat-card"><?= icon('chat') ?><b data-count="<?= $stats['comments'] ?>">0</b><span>comments written</span></div>
  <div class="stat-card"><?= icon('calendar') ?><b data-count="<?= $stats['planned'] ?>">0</b><span>meals planned</span></div>
  <div class="stat-card"><?= icon('fire') ?><b data-count="<?= $stats['cooked'] ?>">0</b><span>recipes cooked</span></div>
</div>

<?php if ($fav_recent): ?>
  <div class="section-head">
    <h2><?= icon('heart-solid') ?> Recently saved</h2>
    <a class="btn btn-ghost" href="<?= url('favorites') ?>">View all <?= icon('arrow-right') ?></a>
  </div>
  <div class="grid cards">
    <?php foreach ($fav_recent as $r) echo recipe_card($r); ?>
  </div>
<?php endif; ?>

<div class="section-head">
  <h2><?= icon('book') ?> My recipes (<?= count($recipes) ?>)</h2>
</div>

<?php if (!$recipes): ?>
  <div class="empty">
    <img class="empty-img" src="<?= url('uploads/deco_plate.svg') ?>" alt="">
    <p>You haven't shared any recipes yet.</p>
    <a class="btn btn-primary" href="<?= url('recipe-new') ?>"><?= icon('plus') ?> Post your first recipe</a>
  </div>
<?php else: ?>
  <div class="grid cards">
    <?php foreach ($recipes as $r) echo recipe_card($r); ?>
  </div>
<?php endif; ?>
