<div class="auth-box">
  <h1>Welcome back</h1>
  <?php foreach ($errors as $err): ?>
    <div class="flash flash-err"><?= e($err) ?></div>
  <?php endforeach; ?>
  <form method="post">
    <?= csrf_field() ?>
    <label>Username or email
      <input type="text" name="identifier" value="<?= e($identifier) ?>" required autofocus>
    </label>
    <label>Password
      <input type="password" name="password" required>
    </label>
    <button class="btn btn-primary btn-block" type="submit">Log in</button>
  </form>
  <p class="auth-alt">New here? <a href="<?= url('register') ?>">Make an account</a></p>
</div>
