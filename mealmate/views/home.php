<section class="home-hero" data-enter>
  <div class="hero-copy">
    <p class="eyebrow"><span class="eyebrow-mark"></span> For home cooks</p>
    <h1 class="mo-lt__type" data-moment="liquid-type" data-moment-opts='{"strength":0.9,"radius":0.35}'>Recipes and meal plans for weeknights</h1>
    <p class="hero-intro">Save the dishes you love, lay out next week in a few taps, and the shopping list writes itself.</p>
    <form class="hero-search" method="get" action="<?= url('') ?>" role="search">
      <label class="sr-only" for="homeSearch">Search recipes and ingredients</label>
      <?= icon('search') ?>
      <input id="homeSearch" type="search" name="q" value="<?= e($q) ?>"
             placeholder="Try &quot;pasta&quot; or &quot;chicken&quot;…">
      <button class="btn btn-primary" type="submit">Search <?= icon('arrow-right') ?></button>
    </form>
    <div class="hero-quickline">
      <a href="<?= url('recipe-random') ?>"><?= icon('shuffle') ?> Surprise me</a>
      <span><?= $totalCount ?> recipes in the kitchen so far</span>
    </div>
  </div>
  <div class="hero-art" role="img" aria-label="MealMate's recipe list and a note about this week's plan">
    <div class="ly-piece ly-main d-win" aria-hidden="true">
      <div class="d-win-bar"><span class="d-win-dots"><i></i><i></i><i></i></span><span>MealMate · Browse</span></div>
      <div class="d-win-body">
        <div class="d-side">
          <span class="is-on"><i></i>Browse</span><span><i></i>Planner</span><span><i></i>Shopping</span><span><i></i>Saved</span>
          <span class="d-side-label">Categories</span>
          <?php foreach (array_slice($categories, 0, 3) as $c): ?>
            <span><i></i><?= e($c['name']) ?></span>
          <?php endforeach; ?>
        </div>
        <div class="d-main">
          <div class="d-main-head"><h4>All recipes</h4><span class="d-btn">New recipe</span></div>
          <div class="d-tabs"><span class="is-on">Everything</span><span>Top rated</span><span>Quick</span></div>
          <div class="d-rows">
            <?php foreach (array_slice($picks ?: $recipes, 0, 6) as $i => $r):
              $thumb = recipe_image_url($r['image_path']);
              $chip  = $r['avg_rating'] !== null ? '★ ' . number_format((float)$r['avg_rating'], 1) : 'New';
              $cls   = $i === 1 ? 'd-chip d-chip--low' : ($r['avg_rating'] !== null && (float)$r['avg_rating'] >= 4.5 ? 'd-chip d-chip--hot' : 'd-chip'); ?>
              <div class="d-row">
                <?php if ($thumb): ?>
                  <img class="d-thumb" src="<?= e($thumb) ?>" alt="">
                <?php else: ?>
                  <span class="d-thumb" style="background:<?= ['var(--pastel-rose)', 'var(--pastel-mint)', 'var(--pastel-sky)', 'var(--pastel-sand)', 'var(--pastel-lilac)', 'var(--pastel-mint)'][$i % 6] ?>"></span>
                <?php endif; ?>
                <div><b><?= e($r['title']) ?></b><small><?= e($r['category']) ?> · by <?= e($r['author']) ?></small></div>
                <span class="d-num"><?= total_minutes($r) ?>m</span>
                <span class="<?= $cls ?>"><?= $chip ?></span>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
    <div class="ly-piece ly-note" aria-hidden="true">
      <h5>This week's plan <span class="d-chip d-chip--hot">11 meals</span></h5>
      <div class="d-note-line"><i>✓</i><span><b>Carbonara</b> on Tuesday</span></div>
      <div class="d-note-line"><i>✓</i><span><b>57 items</b> on the list</span></div>
      <div class="d-note-line"><i class="warn">!</i><span>Saturday still <b>empty</b></span></div>
    </div>
  </div>
</section>

<section class="browse-surface" aria-label="Browse recipes">
<div class="category-heading">
  <div>
    <p class="eyebrow">Categories</p>
    <h2>What are you in the mood for?</h2>
  </div>
  <span class="category-note">Or keep scrolling, everything is below.</span>
</div>
<div class="category-chips">
    <a class="category-chip<?= $category === 0 ? ' selected' : '' ?>" href="<?= url('') ?>">
      <span class="category-chip-mark"><?= icon('sparkles') ?></span> Everything
    </a>
    <?php foreach ($categories as $c): ?>
      <a class="category-chip<?= $category === (int)$c['id'] ? ' selected' : '' ?>"
         href="<?= url('?category=' . (int)$c['id']) ?>">
        <span class="category-chip-mark"><?= icon('tag') ?></span>
        <?= e($c['name']) ?><small><?= (int)$c['recipe_count'] ?></small>
      </a>
    <?php endforeach; ?>
  </div>
<div class="recipe-discovery">
  <div class="section-heading">
    <div>
      <p class="eyebrow">All recipes</p>
      <h2>Browse everything</h2>
    </div>
    <p class="result-count"><?= $totalCount ?> recipe<?= $totalCount === 1 ? '' : 's' ?></p>
  </div>
  <form class="filters filters-discover" method="get" action="<?= url('') ?>">
    <input type="hidden" name="q" value="<?= e($q) ?>">
    <label class="filter-field">
      <span>Category</span>
      <select name="category">
        <option value="0">All categories</option>
        <?php foreach ($categories as $c): ?>
          <option value="<?= (int)$c['id'] ?>" <?= $category === (int)$c['id'] ? 'selected' : '' ?>>
            <?= e($c['name']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </label>
    <label class="filter-field">
      <span>Difficulty</span>
      <select name="difficulty">
        <option value="">Any level</option>
        <?php foreach (['easy' => 'Easy', 'medium' => 'Medium', 'hard' => 'Hard'] as $v => $l): ?>
          <option value="<?= $v ?>" <?= $difficulty === $v ? 'selected' : '' ?>><?= $l ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <label class="filter-field">
      <span>Sort by</span>
      <select name="sort">
        <?php foreach (['newest' => 'Recently added', 'oldest' => 'Oldest first',
                        'rating' => 'Top rated', 'popular' => 'Most viewed',
                        'quickest' => 'Quickest'] as $v => $l): ?>
          <option value="<?= $v ?>" <?= $sort === $v ? 'selected' : '' ?>><?= $l ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <button class="btn btn-primary" type="submit"><?= icon('list') ?> Filter</button>
    <?php if ($q !== '' || $category > 0 || $difficulty !== '' || $sort !== 'newest'): ?>
      <a class="filter-reset" href="<?= url('') ?>">Clear filters</a>
    <?php endif; ?>
  </form>
</div>

<?php if (!$recipes): ?>
  <div class="empty">
    <img class="empty-img" src="<?= url('uploads/deco_plate.svg') ?>" alt="">
    <p>Nothing found. Try a different word or clear the filters.</p>
    <?php if (current_user()): ?>
      <a class="btn btn-primary" href="<?= url('recipe-new') ?>"><?= icon('plus') ?> Add a recipe</a>
    <?php endif; ?>
  </div>
<?php else: ?>
  <div class="grid cards">
    <?php foreach ($recipes as $r) echo recipe_card($r); ?>
  </div>
<?php endif; ?>

<?php if ($totalPages > 1):
  $qs = $_GET; unset($qs['url']); ?>
  <nav class="pagination">
    <?php for ($i = 1; $i <= $totalPages; $i++):
      $qs['page'] = $i; ?>
      <a class="<?= $i === $page ? 'active' : '' ?>"
         href="<?= url('?' . http_build_query($qs)) ?>"><?= $i ?></a>
    <?php endfor; ?>
  </nav>
<?php endif; ?>
</section>

<?php if ($picks): ?>
<section class="picks">
  <div class="section-heading">
    <div>
      <p class="eyebrow">Top rated</p>
      <h2>Community favourites</h2>
    </div>
    <span class="section-aside">Rated by people who cooked them</span>
  </div>
  <div class="grid cards">
    <?php foreach ($picks as $r) echo recipe_card($r); ?>
  </div>
</section>
<?php endif; ?>

<section class="dark-band" data-moment="iris-opens" data-moment-opts='{"from":"base"}'>
  <div class="wrap">
    <p class="eyebrow"><span class="eyebrow-mark"></span> The planner</p>
    <h2>The week, laid out.</h2>
    <p class="band-lead">Seven days, three slots, one shopping list at the end. Drop a recipe into any meal and the list updates itself.</p>
    <div class="band-week" aria-hidden="true">
      <div class="band-day"><span class="band-day-label">Mon</span><span class="band-slot">Carbonara</span><span class="band-slot is-empty">+</span><span class="band-slot">Tomato soup</span></div>
      <div class="band-day"><span class="band-day-label">Tue</span><span class="band-slot is-empty">+</span><span class="band-slot is-hot">Goulash</span><span class="band-slot is-empty">+</span></div>
      <div class="band-day"><span class="band-day-label">Wed</span><span class="band-slot">Pancakes</span><span class="band-slot">Caesar salad</span><span class="band-slot">Stir fry</span></div>
      <div class="band-day"><span class="band-day-label">Thu</span><span class="band-slot is-empty">+</span><span class="band-slot">Lentil curry</span><span class="band-slot is-empty">+</span></div>
      <div class="band-day"><span class="band-day-label">Fri</span><span class="band-slot">Shakshuka</span><span class="band-slot is-empty">+</span><span class="band-slot">Pizza night</span></div>
      <div class="band-day"><span class="band-day-label">Sat</span><span class="band-slot is-empty">+</span><span class="band-slot is-empty">+</span><span class="band-slot is-empty">+</span></div>
      <div class="band-day"><span class="band-day-label">Sun</span><span class="band-slot">Roast chicken</span><span class="band-slot">Roast chicken</span><span class="band-slot is-empty">+</span></div>
    </div>
    <div class="band-foot">
      <a class="btn" href="<?= url('planner') ?>">Open the planner <?= icon('arrow-right') ?></a>
      <p class="band-note"><?= current_user() ? 'Your week is one tap away' : 'Free with your account' ?></p>
    </div>
  </div>
</section>
