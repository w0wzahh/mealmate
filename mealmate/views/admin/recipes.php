<?php require dirname(__DIR__) . '/admin/_nav.php'; ?>

<h1><?= icon('book') ?> Recipes</h1>

<form method="get" action="<?= url('admin-recipes') ?>" class="filters">
  <input type="search" name="q" value="<?= e($q) ?>" placeholder="Search title or author…">
  <button class="btn" type="submit"><?= icon('search') ?> Search</button>
</form>

<div class="table-scroll"><table class="table">
  <tr><th>#</th><th>Title</th><th>Author</th><th>Category</th>
      <th>Rating</th><th>Comments</th><th>Posted</th><th></th></tr>
  <?php foreach ($recipes as $r): ?>
    <tr>
      <td><?= (int)$r['id'] ?></td>
      <td><a href="<?= url('recipe/' . (int)$r['id']) ?>"><?= e($r['title']) ?></a></td>
      <td><?= e($r['username']) ?></td>
      <td><?= e($r['category']) ?></td>
      <td><?= $r['avg_rating'] !== null ? number_format((float)$r['avg_rating'], 1) . ' ★' : 'n/a' ?></td>
      <td><?= (int)$r['comments'] ?></td>
      <td><?= date('j M Y', strtotime($r['created_at'])) ?></td>
      <td>
        <a class="btn btn-ghost" href="<?= url('recipe-edit/' . (int)$r['id']) ?>"><?= icon('pencil') ?> edit</a>
        <form method="post" action="<?= url('recipe-delete') ?>" class="inline-form"
              onsubmit="return confirm('Delete this recipe?')">
          <?= csrf_field() ?>
          <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
          <button class="link-danger" type="submit"><?= icon('trash') ?> delete</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
</table>
</div>
