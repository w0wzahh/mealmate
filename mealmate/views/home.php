<section class="home-hero">
  <div class="hero-copy">
    <p class="eyebrow"><span class="eyebrow-mark"></span> Recipes · meal plans · shopping lists</p>
    <h1>What are we<br><em>cooking tonight?</em></h1>
    <p class="hero-intro">Save the recipes you like, plan out the week, and get a shopping list without touching a spreadsheet.</p>
    <form class="hero-search" method="get" action="<?= url('') ?>" role="search">
      <label class="sr-only" for="homeSearch">Search recipes and ingredients</label>
      <?= icon('search') ?>
      <input id="homeSearch" type="search" name="q" value="<?= e($q) ?>"
             placeholder="Try &quot;pasta&quot; or &quot;chicken&quot;…">
      <button class="btn btn-primary" type="submit">Search <?= icon('arrow-right') ?></button>
    </form>
    <div class="hero-quickline">
      <a href="<?= url('recipe-random') ?>"><?= icon('shuffle') ?> Surprise me</a>
      <span><?= count($categories) ?> categories</span>
    </div>
  </div>
  <?php if ($featured):
    $featuredImg = recipe_image_url($featured['image_path']); ?>
    <a class="hero-feature" href="<?= url('recipe/' . (int)$featured['id']) ?>">
      <div class="hero-feature-art">
        <span class="feature-label"><?= icon('sparkles') ?> Most viewed</span>
        <?php if ($featuredImg): ?>
          <img src="<?= e($featuredImg) ?>" alt="<?= e($featured['title']) ?>">
        <?php else: ?>
          <img src="<?= url('uploads/deco_plate.svg') ?>" alt="">
        <?php endif; ?>
        <span class="feature-index">MM · <?= str_pad((string)$featured['id'], 2, '0', STR_PAD_LEFT) ?></span>
      </div>
      <div class="hero-feature-copy">
        <div>
          <span class="eyebrow"><?= e($featured['category']) ?> <span>·</span> by <?= e($featured['author']) ?></span>
          <h2><?= e($featured['title']) ?></h2>
          <p><?= icon('clock') ?> <?= total_minutes($featured) ?> min <span>·</span>
             <?= icon('star-solid') ?> <?= $featured['avg_rating'] !== null
                 ? number_format((float)$featured['avg_rating'], 1) : 'New' ?></p>
        </div>
        <span class="feature-arrow"><?= icon('arrow-right') ?></span>
      </div>
    </a>
  <?php endif; ?>
</section>

<section class="category-section" aria-label="Browse by category">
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
</section>

<?php if ($picks): ?>
<section class="picks">
  <div class="section-heading">
    <div>
      <p class="eyebrow">Top rated</p>
      <h2><?= icon('star-solid') ?> Community favourites</h2>
    </div>
    <span class="section-aside">Rated by people who cooked them</span>
  </div>
  <div class="grid cards">
    <?php foreach ($picks as $r) echo recipe_card($r); ?>
  </div>
</section>
<?php endif; ?>

<section class="recipe-discovery">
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
</section>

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
