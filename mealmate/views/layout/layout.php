<?php
$page_title = $page_title ?? APP_NAME;
$user       = current_user();
$flashes    = flash_get();
$party      = array_reduce($flashes, fn($c, $f) => $c || $f['type'] === 'party', false);
$themes     = ['paper' => 'Paper', 'matcha' => 'Matcha', 'ember' => 'Ember', 'midnight' => 'Midnight'];
$route      = trim((string)($_GET['url'] ?? ''), '/');
$route      = explode('/', $route)[0];
$navActive  = [
    ''               => 'browse',
    'recipe'         => 'browse',
    'recipe-random'  => 'browse',
    'planner'        => 'planner',
    'shopping'       => 'shopping',
    'favorites'      => 'favorites',
    'recipe-new'     => 'recipe-new',
    'profile'        => 'profile',
    'login'          => 'login',
    'register'       => 'register',
][$route] ?? (str_starts_with($route, 'admin') ? 'admin' : '');
?>
<!DOCTYPE html>
<html lang="en" data-theme="paper">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<script>
try {
  const savedTheme = localStorage.getItem('mm-theme');
  document.documentElement.dataset.theme =
    ['paper', 'matcha', 'ember', 'midnight'].includes(savedTheme) ? savedTheme : 'paper';
} catch (error) {
  document.documentElement.dataset.theme = 'paper';
}
document.documentElement.classList.add('mo-js');
setTimeout(() => document.documentElement.classList.add('mo-safe'), 2500);
</script>
<title><?= e($page_title) ?> · <?= e(APP_NAME) ?></title>
<link rel="icon" type="image/svg+xml" href="<?= url('uploads/deco_cook.svg') ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300..700&family=DM+Mono&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= url('assets/css/style.css') ?>">
<script type="module" src="<?= url('assets/moments/moments.js') ?>"></script>
<?= $extra_head ?? '' ?>
</head>
<body<?= $party ? ' data-party="1"' : '' ?>>
<a class="skip-link" href="#mainContent">Skip to content</a>
<header class="site-header">
  <div class="wrap nav-wrap">
    <a class="logo" href="<?= url('') ?>">
      <span class="logo-symbol"><span class="mark" data-mark="arc" aria-hidden="true"></span></span>
      <span class="logo-copy"><strong>MealMate</strong></span>
    </a>
    <button class="nav-toggle" id="navToggle" aria-label="Open navigation menu"
            aria-controls="mainNav" aria-expanded="false">
      <?= icon('menu') ?>
    </button>
    <nav class="main-nav" id="mainNav" aria-label="Main navigation">
      <a class="nav-link<?= $navActive === 'browse' ? ' active' : '' ?>"
         href="<?= url('') ?>"<?= $navActive === 'browse' ? ' aria-current="page"' : '' ?>>
        <?= icon('book') ?> Browse
      </a>
      <?php if ($user): ?>
        <a class="nav-link<?= $navActive === 'planner' ? ' active' : '' ?>"
           href="<?= url('planner') ?>"<?= $navActive === 'planner' ? ' aria-current="page"' : '' ?>>
          <?= icon('calendar') ?> Planner
        </a>
        <a class="nav-link<?= $navActive === 'shopping' ? ' active' : '' ?>"
           href="<?= url('shopping') ?>"<?= $navActive === 'shopping' ? ' aria-current="page"' : '' ?>>
          <?= icon('cart') ?> Shopping
        </a>
        <a class="nav-link<?= $navActive === 'favorites' ? ' active' : '' ?>"
           href="<?= url('favorites') ?>"<?= $navActive === 'favorites' ? ' aria-current="page"' : '' ?>>
          <?= icon('heart') ?> Saved
        </a>
        <a class="nav-link<?= $navActive === 'recipe-new' ? ' active' : '' ?>"
           href="<?= url('recipe-new') ?>"<?= $navActive === 'recipe-new' ? ' aria-current="page"' : '' ?>>
          <?= icon('plus') ?> New recipe
        </a>
        <?php if ($user['role'] === 'admin'): ?>
          <a class="nav-link<?= $navActive === 'admin' ? ' active' : '' ?>"
             href="<?= url('admin') ?>"<?= $navActive === 'admin' ? ' aria-current="page"' : '' ?>>
            <?= icon('sparkles') ?> Admin
          </a>
        <?php endif; ?>
      <?php endif; ?>
      <button type="button" class="nav-btn" id="creditsOpen"><?= icon('sparkles') ?> Credits</button>
      <div class="nav-account">
        <?php if ($user): ?>
          <a class="user-pill" href="<?= url('profile') ?>"><?= icon('user') ?><?= e($user['username']) ?></a>
          <form method="post" action="<?= url('logout') ?>" class="inline-form">
            <?= csrf_field() ?>
            <button class="btn btn-ghost" type="submit"><?= icon('logout') ?> Log out</button>
          </form>
        <?php else: ?>
          <a class="btn btn-ghost" href="<?= url('login') ?>">Log in</a>
          <a class="btn btn-primary" href="<?= url('register') ?>">Sign up</a>
        <?php endif; ?>
      </div>
    </nav>
    <div class="nav-tools">
      <div class="theme-control">
        <span class="theme-caption">Theme</span>
        <div class="theme-swatches" role="group" aria-label="Colour theme">
        <?php foreach ($themes as $key => $label): ?>
          <button type="button" class="swatch" data-set-theme="<?= $key ?>"
                  title="<?= $label ?>" aria-label="<?= $label ?> theme"
                  aria-pressed="<?= $key === 'paper' ? 'true' : 'false' ?>">
            <span class="theme-dot" data-dot="<?= $key ?>"></span>
          </button>
        <?php endforeach; ?>
        </div>
      </div>
      <div class="nav-account-desktop">
        <?php if ($user): ?>
          <a class="user-pill" href="<?= url('profile') ?>"><?= icon('user') ?><?= e($user['username']) ?></a>
          <form method="post" action="<?= url('logout') ?>" class="inline-form">
            <?= csrf_field() ?>
            <button class="btn btn-ghost" type="submit"><?= icon('logout') ?> Log out</button>
          </form>
        <?php else: ?>
          <a class="btn btn-ghost" href="<?= url('login') ?>">Log in</a>
          <a class="btn btn-primary" href="<?= url('register') ?>">Sign up</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</header>

<main class="wrap page-main" id="mainContent" tabindex="-1">
  <?php foreach ($flashes as $f): ?>
    <div class="flash flash-<?= e($f['type']) ?>"><?= e($f['msg']) ?></div>
  <?php endforeach; ?>

  <?php require $viewFile; ?>
</main>

<footer class="site-footer">
  <div class="wrap">
    <div class="closing-cta">
      <h2>Find tonight's dinner.</h2>
      <a class="btn btn-primary btn-xl" href="<?= url('') ?>">Browse recipes <?= icon('arrow-right') ?></a>
    </div>
    <div class="footer-cols">
      <div class="footer-brand-col">
        <a class="logo" href="<?= url('') ?>">
          <span class="logo-symbol"><span class="mark" data-mark="arc" aria-hidden="true"></span></span>
          <span class="logo-copy"><strong>MealMate</strong></span>
        </a>
        <p class="footer-lede">Recipes, meal plans and one shopping list for the whole week.</p>
      </div>
      <div class="footer-col">
        <h4>Cook</h4>
        <ul>
          <li><a href="<?= url('') ?>">Browse recipes</a></li>
          <li><a href="<?= url('planner') ?>">Meal planner</a></li>
          <li><a href="<?= url('shopping') ?>">Shopping list</a></li>
          <li><a href="<?= url('favorites') ?>">Saved recipes</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Account</h4>
        <ul>
          <?php if ($user): ?>
            <li><a href="<?= url('profile') ?>">Your profile</a></li>
            <li><a href="<?= url('recipe-new') ?>">Add a recipe</a></li>
          <?php else: ?>
            <li><a href="<?= url('login') ?>">Log in</a></li>
            <li><a href="<?= url('register') ?>">Sign up</a></li>
          <?php endif; ?>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Elsewhere</h4>
        <ul>
          <li><a href="https://github.com/w0wzahh/mealmate" target="_blank" rel="noopener">GitHub</a></li>
          <li><a href="https://www.w0wzahh.link" target="_blank" rel="noopener">Portfolio</a></li>
          <li><a href="#" id="creditsFoot" data-credits>Credits</a></li>
        </ul>
      </div>
    </div>
    <div class="footer-legal">
      <span><?= e(APP_NAME) ?> · built with PHP &amp; MySQL</span>
      <span>Emre Karaaslan · w0wzahh</span>
    </div>
  </div>
</footer>

<dialog class="modal" id="creditsModal" aria-labelledby="creditsTitle">
  <div class="modal-card">
    <button class="modal-close" id="creditsClose" type="button" aria-label="Close credits"><?= icon('x-mark') ?></button>
    <span class="credits-ring">
      <img class="credits-avatar" src="<?= url('uploads/deco_cook.svg') ?>" alt="">
    </span>
    <h2 id="creditsTitle">Emre Karaaslan</h2>
    <p class="credits-sub">MealMate · a uni project in PHP &amp; MySQL</p>
    <p class="credits-by"><b>w0wzahh</b></p>
    <div class="credits-links">
      <a class="credits-link" href="https://github.com/w0wzahh" target="_blank" rel="noopener">
        <span class="credits-link-ic"><?= icon('github') ?></span>
        <span class="credits-link-text"><b>GitHub</b><small>github.com/w0wzahh</small></span>
        <?= icon('arrow-right') ?>
      </a>
      <a class="credits-link" href="https://www.w0wzahh.link" target="_blank" rel="noopener">
        <span class="credits-link-ic"><?= icon('globe') ?></span>
        <span class="credits-link-text"><b>Portfolio</b><small>w0wzahh.link</small></span>
        <?= icon('arrow-right') ?>
      </a>
    </div>
    <p class="credits-foot">Recipes, meal plans &amp; shopping lists. No frameworks, just PHP.</p>
  </div>
</dialog>
<nav class="tabbar" aria-label="Mobile navigation">
  <?php if ($user): ?>
    <a class="tab<?= $navActive === 'browse' ? ' active' : '' ?>" href="<?= url('') ?>"
       <?= $navActive === 'browse' ? 'aria-current="page"' : '' ?>>
      <?= icon('book') ?><span>Browse</span>
    </a>
    <a class="tab<?= $navActive === 'planner' ? ' active' : '' ?>" href="<?= url('planner') ?>"
       <?= $navActive === 'planner' ? 'aria-current="page"' : '' ?>>
      <?= icon('calendar') ?><span>Planner</span>
    </a>
    <a class="tab-fab" href="<?= url('recipe-new') ?>" aria-label="New recipe" title="New recipe">
      <?= icon('plus') ?>
    </a>
    <a class="tab<?= $navActive === 'favorites' ? ' active' : '' ?>" href="<?= url('favorites') ?>"
       <?= $navActive === 'favorites' ? 'aria-current="page"' : '' ?>>
      <?= icon('heart') ?><span>Saved</span>
    </a>
    <a class="tab<?= $navActive === 'profile' ? ' active' : '' ?>" href="<?= url('profile') ?>"
       <?= $navActive === 'profile' ? 'aria-current="page"' : '' ?>>
      <?= icon('user') ?><span>Profile</span>
    </a>
  <?php else: ?>
    <a class="tab<?= $navActive === 'browse' ? ' active' : '' ?>" href="<?= url('') ?>"
       <?= $navActive === 'browse' ? 'aria-current="page"' : '' ?>>
      <?= icon('book') ?><span>Browse</span>
    </a>
    <a class="tab<?= $navActive === 'login' ? ' active' : '' ?>" href="<?= url('login') ?>"
       <?= $navActive === 'login' ? 'aria-current="page"' : '' ?>>
      <?= icon('user') ?><span>Log in</span>
    </a>
    <a class="tab<?= $navActive === 'register' ? ' active' : '' ?>" href="<?= url('register') ?>"
       <?= $navActive === 'register' ? 'aria-current="page"' : '' ?>>
      <?= icon('sparkles') ?><span>Sign up</span>
    </a>
  <?php endif; ?>
</nav>
<button class="to-top" id="toTop" aria-label="Back to top" title="Back to top"><?= icon('up') ?></button>
<script>window.MM_BASE = <?= json_encode(BASE_URL) ?>;</script>
<script src="<?= url('assets/js/app.js') ?>"></script>
</body>
</html>
