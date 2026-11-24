<?php require dirname(__DIR__) . '/admin/_nav.php'; ?>

<h1><?= icon('chat') ?> Comments <small class="muted">(latest 100)</small></h1>

<div class="table-scroll"><table class="table">
  <tr><th>#</th><th>User</th><th>Recipe</th><th>Comment</th><th>Posted</th><th></th></tr>
  <?php foreach ($comments as $c): ?>
    <tr>
      <td><?= (int)$c['id'] ?></td>
      <td><?= e($c['username']) ?></td>
      <td><a href="<?= url('recipe/' . (int)$c['recipe_id']) ?>"><?= e($c['title']) ?></a></td>
      <td class="cell-body"><?= e(mb_strimwidth($c['body'], 0, 120, '…')) ?></td>
      <td><?= date('j M Y, H:i', strtotime($c['created_at'])) ?></td>
      <td>
        <form method="post" class="inline-form"
              onsubmit="return confirm('Delete this comment?')">
          <?= csrf_field() ?>
          <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
          <button class="link-danger" type="submit"><?= icon('trash') ?> delete</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$comments): ?>
    <tr><td colspan="6" class="muted">No comments yet.</td></tr>
  <?php endif; ?>
</table>
</div>
