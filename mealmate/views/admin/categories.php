<?php require dirname(__DIR__) . '/admin/_nav.php'; ?>

<h1><?= icon('tag') ?> Categories</h1>

<form method="post" class="add-cat">
  <?= csrf_field() ?>
  <input type="hidden" name="action" value="add">
  <input type="text" name="name" placeholder="New category name" maxlength="60" required>
  <button class="btn btn-primary" type="submit"><?= icon('plus') ?> Add</button>
</form>

<div class="table-scroll"><table class="table">
  <tr><th>#</th><th>Name</th><th>Recipes</th><th></th></tr>
  <?php foreach ($categories as $c): ?>
    <tr>
      <td><?= (int)$c['id'] ?></td>
      <td>
        <form method="post" class="inline-form">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="rename">
          <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
          <input type="text" name="name" value="<?= e($c['name']) ?>" maxlength="60" required>
          <button class="btn btn-ghost" type="submit">save</button>
        </form>
      </td>
      <td><?= (int)$c['recipe_count'] ?></td>
      <td>
        <?php if ((int)$c['recipe_count'] === 0): ?>
          <form method="post" class="inline-form"
                onsubmit="return confirm('Delete this category?')">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
            <button class="link-danger" type="submit"><?= icon('trash') ?> delete</button>
          </form>
        <?php else: ?>
          <span class="muted">in use</span>
        <?php endif; ?>
      </td>
    </tr>
  <?php endforeach; ?>
</table>
</div>
