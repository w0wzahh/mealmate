<?php require dirname(__DIR__) . '/admin/_nav.php'; ?>

<h1><?= icon('users') ?> Users</h1>
<div class="table-scroll"><table class="table">
  <tr><th>#</th><th>Username</th><th>Email</th><th>Role</th><th>Recipes</th>
      <th>Joined</th><th></th></tr>
  <?php foreach ($users as $u): ?>
    <tr>
      <td><?= (int)$u['id'] ?></td>
      <td><?= e($u['username']) ?></td>
      <td><?= e($u['email']) ?></td>
      <td>
        <?php if ((int)$u['id'] === (int)$me['id']): ?>
          <?= e($u['role']) ?> (you)
        <?php else: ?>
          <form method="post" class="inline-form">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="role">
            <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
            <select name="role" onchange="this.form.submit()">
              <option value="user"  <?= $u['role'] === 'user' ? 'selected' : '' ?>>user</option>
              <option value="admin" <?= $u['role'] === 'admin' ? 'selected' : '' ?>>admin</option>
            </select>
          </form>
        <?php endif; ?>
      </td>
      <td><?= (int)$u['recipe_count'] ?></td>
      <td><?= date('j M Y', strtotime($u['created_at'])) ?></td>
      <td>
        <?php if ((int)$u['id'] !== (int)$me['id']): ?>
          <form method="post" class="inline-form"
                onsubmit="return confirm('Delete user <?= e($u['username']) ?> and all their content?')">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
            <button class="link-danger" type="submit"><?= icon('trash') ?> delete</button>
          </form>
        <?php endif; ?>
      </td>
    </tr>
  <?php endforeach; ?>
</table>
</div>
