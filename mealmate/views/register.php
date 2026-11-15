<div class="auth-box">
  <h1>Join MealMate</h1>
  <?php foreach ($errors as $err): ?>
    <div class="flash flash-err"><?= e($err) ?></div>
  <?php endforeach; ?>
  <form method="post">
    <?= csrf_field() ?>
    <label>Username
      <input type="text" name="username" value="<?= e($username) ?>"
             pattern="[A-Za-z0-9_]{3,40}" required autofocus>
    </label>
    <label>Email
      <input type="email" name="email" value="<?= e($email) ?>" required>
    </label>
    <label>Password <small>(min. 8 characters)</small>
      <input type="password" name="password" minlength="8" required>
    </label>
    <label>Confirm password
      <input type="password" name="confirm" minlength="8" required>
    </label>
    <button class="btn btn-primary btn-block" type="submit">Sign up</button>
  </form>
  <p class="auth-alt">Already have an account? <a href="<?= url('login') ?>">Log in</a></p>
</div>
