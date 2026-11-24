<?php
$adminLinks = [
    'admin'            => ['Dashboard', 'sparkles'],
    'admin-users'      => ['Users', 'users'],
    'admin-categories' => ['Categories', 'tag'],
    'admin-recipes'    => ['Recipes', 'book'],
    'admin-comments'   => ['Comments', 'chat'],
];
$adminRoute = explode('/', trim((string)($_GET['url'] ?? ''), '/'))[0];
?>
<nav class="admin-nav">
  <?php foreach ($adminLinks as $r => [$label, $ic]): ?>
    <a class="<?= $adminRoute === $r ? 'active' : '' ?>"
       href="<?= url($r) ?>"><?= icon($ic) ?> <?= $label ?></a>
  <?php endforeach; ?>
</nav>
