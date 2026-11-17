<?php $id = (int)$recipe->getId(); $img = recipe_image_url($recipe->getImagePath()); ?>
<article class="recipe">
  <div class="recipe-head">
    <div class="recipe-img">
      <?php if ($img): ?>
        <img src="<?= e($img) ?>" alt="<?= e($recipe->getTitle()) ?>">
      <?php else: ?>
        <div class="card-ph big"><span><?= e(mb_substr($recipe->getTitle(), 0, 1)) ?></span></div>
      <?php endif; ?>
    </div>
    <div class="recipe-info">
      <span class="chip"><?= e($recipe->getCategory()) ?></span>
      <h1><?= e($recipe->getTitle()) ?></h1>
      <p class="byline">by <strong><?= e($recipe->getAuthor()) ?></strong> ·
         <?= date('j M Y', $recipe->getCreatedAt() ? $recipe->getCreatedAt()->getTimestamp() : time()) ?></p>
      <div class="stat-row">
        <div class="stat"><b><?= stars_html($recipe->getAvgRating()) ?></b>
          <small><?= number_format((float)$recipe->getAvgRating(), 1) ?> (<?= (int)$recipe->getRatingCount() ?>)</small></div>
        <div class="stat"><b><?= icon('clock') ?> <?= (int)$recipe->getPrepMinutes() ?> min</b><small>prep</small></div>
        <div class="stat"><b><?= icon('clock') ?> <?= (int)$recipe->getCookMinutes() ?> min</b><small>cook</small></div>
        <div class="stat"><b><?= icon('users') ?> <?= (int)$recipe->getServings() ?></b><small>servings</small></div>
        <div class="stat"><b><?= icon('fire') ?> <?= e(ucfirst($recipe->getDifficulty())) ?></b><small>difficulty</small></div>
        <div class="stat"><b><?= icon('eye') ?> <?= (int)$recipe->getViews() ?></b><small>views</small></div>
      </div>
      <p class="desc"><?= nl2br(e($recipe->getDescription())) ?></p>

      <div class="recipe-actions">
        <?php if ($user): ?>
          <form method="post" action="<?= url('favorite') ?>" class="inline-form">
            <?= csrf_field() ?>
            <input type="hidden" name="recipe_id" value="<?= $id ?>">
            <input type="hidden" name="back" value="<?= url('recipe/' . $id) ?>">
            <button class="btn <?= $is_fav ? 'btn-accent' : '' ?>" type="submit">
              <?= $is_fav ? icon('heart-solid') . ' Saved' : icon('heart') . ' Save' ?>
            </button>
          </form>
          <form method="post" class="inline-form">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="cook">
            <input type="hidden" name="id" value="<?= $id ?>">
            <button class="btn <?= $is_cooked ? 'btn-accent' : '' ?>" type="submit">
              <?= $is_cooked ? icon('check') . ' You made this' : icon('fire') . ' I made this' ?>
              <?= $cook_count ? '(' . $cook_count . ')' : '' ?>
            </button>
          </form>
          <form method="post" class="inline-form plan-form">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="plan">
            <input type="hidden" name="id" value="<?= $id ?>">
            <input type="date" name="plan_date" value="<?= date('Y-m-d') ?>" required>
            <select name="slot">
              <option value="breakfast">Breakfast</option>
              <option value="lunch" selected>Lunch</option>
              <option value="dinner">Dinner</option>
            </select>
            <button class="btn" type="submit"><?= icon('calendar') ?> Add to plan</button>
          </form>
        <?php endif; ?>
        <button class="btn no-print" type="button" onclick="window.print()"><?= icon('printer') ?> Print</button>
        <?php if ($can_edit): ?>
          <a class="btn" href="<?= url('recipe-edit/' . $id) ?>"><?= icon('pencil') ?> Edit</a>
          <form method="post" action="<?= url('recipe-delete') ?>" class="inline-form"
                onsubmit="return confirm('Delete this recipe permanently?')">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= $id ?>">
            <button class="btn btn-danger" type="submit"><?= icon('trash') ?> Delete</button>
          </form>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="recipe-cols">
    <section class="ingredients">
      <div class="ing-head">
        <h2><?= icon('cart') ?> Ingredients</h2>
        <div class="scaler" role="group" aria-label="Scale quantities">
          <button type="button" data-mult="0.5">½×</button>
          <button type="button" data-mult="1" class="on">1×</button>
          <button type="button" data-mult="2">2×</button>
          <button type="button" data-mult="4">4×</button>
        </div>
      </div>
      <ul>
        <?php foreach ($ingredients as $ing): ?>
          <li>
            <span class="qty"<?= $ing['quantity'] !== null ? ' data-qty="' . (float)$ing['quantity'] . '" data-unit="' . e($ing['unit'] ?? '') . '"' : '' ?>>
              <?= $ing['quantity'] !== null ? rtrim(rtrim(number_format((float)$ing['quantity'], 2, '.', ''), '0'), '.') : '' ?>
              <?= e($ing['unit'] ?? '') ?>
            </span>
            <?= e($ing['name']) ?>
            <?= $ing['note'] ? '<em>(' . e($ing['note']) . ')</em>' : '' ?>
          </li>
        <?php endforeach; ?>
      </ul>
    </section>
    <section class="steps">
      <div class="section-heading">
        <div>
          <p class="eyebrow">How to make it</p>
          <h2><?= icon('fire') ?> Method</h2>
        </div>
        <?php if ($steps): ?>
          <button class="btn btn-primary" type="button" data-cook-open aria-controls="cookMode">
            <?= icon('play') ?> Cook mode
          </button>
        <?php endif; ?>
      </div>
      <ol class="step-list">
        <?php foreach ($steps as $s): ?>
          <li data-cook-step><?= e($s['instruction']) ?></li>
        <?php endforeach; ?>
      </ol>
    </section>
  </div>

  <?php if ($steps): ?>
    <dialog class="cook-dialog" id="cookMode" aria-labelledby="cookTitle"
            data-recipe-id="<?= $id ?>" data-cooked="<?= $is_cooked ? '1' : '0' ?>">
      <div class="cook-shell">
        <header class="cook-header">
          <div>
            <p class="eyebrow">Cook mode</p>
            <h2 id="cookTitle"><?= e($recipe->getTitle()) ?></h2>
          </div>
          <button class="cook-close" type="button" data-cook-close aria-label="Close cook mode">
            <?= icon('x-mark') ?>
          </button>
        </header>
        <div class="cook-progress-copy">
          <span id="cookStepLabel">Step 1 of <?= count($steps) ?></span>
          <span id="cookStepPercent">0%</span>
        </div>
        <div class="cook-progress" role="progressbar" aria-label="Cooking progress"
             aria-valuemin="0" aria-valuemax="<?= count($steps) ?>" aria-valuenow="1">
          <span id="cookProgressFill"></span>
        </div>
        <div class="cook-content">
          <span class="cook-step-number" id="cookStepNumber">01</span>
          <p class="cook-instruction" id="cookInstruction" aria-live="polite"></p>
        </div>
        <footer class="cook-controls">
          <button class="btn btn-ghost" id="cookPrevious" type="button"><?= icon('arrow-left') ?> Back</button>
          <span class="cook-key-hint">
            <?= $user ? 'Tip: the ← → keys work here' : 'Log in to keep track of what you cooked' ?>
          </span>
          <button class="btn btn-primary" id="cookNext" type="button">Next step <?= icon('arrow-right') ?></button>
          <button class="btn btn-primary" id="cookFinish" type="button" hidden>
            <?= $user && !$is_cooked ? icon('fire') . ' I made this' : icon('check') . ' Done cooking' ?>
          </button>
        </footer>
      </div>
    </dialog>
    <?php if ($user && !$is_cooked): ?>
      <form method="post" id="cookCompleteForm" class="sr-only">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="cook">
        <input type="hidden" name="id" value="<?= $id ?>">
      </form>
    <?php endif; ?>
  <?php endif; ?>

  <?php if ($user): ?>
    <section class="kitchen-note">
      <div class="kitchen-note-intro">
        <p class="eyebrow">Private notes</p>
        <h2><?= icon('pencil') ?> Notes to self</h2>
        <p>Swapped an ingredient? Changed a timing? Write it down. It's only visible to you.</p>
        <?php if ($note_updated): ?>
          <small>Last saved <?= date('j M Y, H:i', strtotime($note_updated)) ?></small>
        <?php endif; ?>
      </div>
      <form method="post" class="kitchen-note-form">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="note">
        <input type="hidden" name="id" value="<?= $id ?>">
        <label class="sr-only" for="recipeNote">Private notes for <?= e($recipe->getTitle()) ?></label>
        <textarea id="recipeNote" name="note" rows="4" maxlength="3000"
                  placeholder="e.g. less salt next time, or swap the cream for yoghurt…"><?= e($note) ?></textarea>
        <div class="kitchen-note-actions">
          <span><b data-note-count><?= mb_strlen($note) ?></b> / 3,000 characters</span>
          <button class="btn btn-primary" type="submit"><?= icon('check') ?> Save note</button>
        </div>
      </form>
    </section>
  <?php endif; ?>

  <section class="rate">
    <h2><?= icon('star') ?> Rate this recipe</h2>
    <?php if ($rating_total): ?>
      <div class="rating-bars">
        <?php for ($i = 5; $i >= 1; $i--):
          $pct = (int)round($dist[$i] / $rating_total * 100); ?>
          <div class="rbar">
            <span class="rbar-label"><?= $i ?> <?= icon('star-solid') ?></span>
            <div class="rbar-track"><div class="rbar-fill" style="width:<?= $pct ?>%"></div></div>
            <span class="rbar-n"><?= $dist[$i] ?></span>
          </div>
        <?php endfor; ?>
      </div>
    <?php endif; ?>
    <?php if ($user): ?>
      <form method="post" class="rate-form">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="rate">
        <input type="hidden" name="id" value="<?= $id ?>">
        <div class="star-input">
          <?php for ($i = 5; $i >= 1; $i--): ?>
            <input type="radio" id="star<?= $i ?>" name="stars" value="<?= $i ?>"
                   <?= (int)$my_rating === $i ? 'checked' : '' ?>>
            <label for="star<?= $i ?>"><?= icon('star-solid') ?></label>
          <?php endfor; ?>
        </div>
        <button class="btn" type="submit"><?= $my_rating ? 'Update rating' : 'Rate' ?></button>
      </form>
      <?php if ($my_rating): ?><p class="muted">Your rating: <?= (int)$my_rating ?> / 5</p><?php endif; ?>
    <?php else: ?>
      <p class="muted"><a href="<?= url('login') ?>">Log in</a> to rate it.</p>
    <?php endif; ?>
  </section>

  <section class="comments">
    <h2><?= icon('list') ?> Comments (<?= count($comments) ?>)</h2>
    <?php if ($user): ?>
      <form method="post" class="comment-form">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="comment">
        <input type="hidden" name="id" value="<?= $id ?>">
        <textarea name="body" rows="3" maxlength="2000" required
                  placeholder="Made this? Tell others how it went…"></textarea>
        <button class="btn btn-primary" type="submit">Post comment</button>
      </form>
    <?php else: ?>
      <p class="muted"><a href="<?= url('login') ?>">Log in</a> to leave a comment.</p>
    <?php endif; ?>

    <ul class="comment-list">
      <?php foreach ($comments as $c): ?>
        <li class="comment">
          <div class="comment-head">
            <b><?= e($c['username']) ?></b>
            <small><?= date('j M Y, H:i', strtotime($c['created_at'])) ?></small>
            <?php if ($user && ($user['id'] === (int)$c['user_id'] || is_admin())): ?>
              <form method="post" action="<?= url('comment-delete') ?>" class="inline-form"
                    onsubmit="return confirm('Delete this comment?')">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                <input type="hidden" name="recipe_id" value="<?= $id ?>">
                <button class="link-danger" type="submit"><?= icon('trash') ?> delete</button>
              </form>
            <?php endif; ?>
          </div>
          <p><?= nl2br(e($c['body'])) ?></p>
        </li>
      <?php endforeach; ?>
      <?php if (!$comments): ?>
        <li class="muted">No comments yet. If you make it, say how it went.</li>
      <?php endif; ?>
    </ul>
  </section>

  <?php if ($related): ?>
    <section class="related">
      <div class="section-head">
        <h2><?= icon('sparkles') ?> More <?= e(strtolower((string)$recipe->getCategory())) ?> recipes</h2>
        <a class="btn btn-ghost" href="<?= url('recipe-random') ?>"><?= icon('shuffle') ?> Surprise me</a>
      </div>
      <div class="grid cards">
        <?php foreach ($related as $r) echo recipe_card($r); ?>
      </div>
    </section>
  <?php endif; ?>
</article>
