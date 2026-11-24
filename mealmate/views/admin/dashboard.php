<?php require dirname(__DIR__) . '/admin/_nav.php'; ?>

<h1><?= icon('sparkles') ?> Admin dashboard</h1>

<div class="stat-cards">
  <div class="stat-card"><?= icon('users') ?><b data-count="<?= $counts['users'] ?>">0</b><span>users</span></div>
  <div class="stat-card"><?= icon('book') ?><b data-count="<?= $counts['recipes'] ?>">0</b><span>recipes</span></div>
  <div class="stat-card"><?= icon('chat') ?><b data-count="<?= $counts['comments'] ?>">0</b><span>comments</span></div>
  <div class="stat-card"><?= icon('star') ?><b data-count="<?= $counts['ratings'] ?>">0</b><span>ratings</span></div>
  <div class="stat-card"><?= icon('heart-solid') ?><b data-count="<?= $counts['favorites'] ?>">0</b><span>favourites</span></div>
  <div class="stat-card"><?= icon('calendar') ?><b data-count="<?= $counts['meal_plans'] ?>">0</b><span>planned meals</span></div>
</div>

<div class="admin-cols">
  <section>
    <h2><?= icon('users') ?> Newest users</h2>
    <div class="table-scroll"><table class="table">
      <tr><th>User</th><th>Email</th><th>Role</th><th>Joined</th></tr>
      <?php foreach ($users as $u): ?>
        <tr>
          <td><?= e($u['username']) ?></td>
          <td><?= e($u['email']) ?></td>
          <td><?= e($u['role']) ?></td>
          <td><?= date('j M Y', strtotime($u['created_at'])) ?></td>
        </tr>
      <?php endforeach; ?>
    </table>
    </div>
  </section>
  <section>
    <h2><?= icon('book') ?> Newest recipes</h2>
    <div class="table-scroll"><table class="table">
      <tr><th>Recipe</th><th>Author</th><th>Posted</th></tr>
      <?php foreach ($recipes as $r): ?>
        <tr>
          <td><a href="<?= url('recipe/' . (int)$r['id']) ?>"><?= e($r['title']) ?></a></td>
          <td><?= e($r['username']) ?></td>
          <td><?= date('j M Y', strtotime($r['created_at'])) ?></td>
        </tr>
      <?php endforeach; ?>
    </table>
    </div>
  </section>
</div>
