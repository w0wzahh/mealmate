<h1><?= icon('sparkles') ?> <?= $edit_id ? 'Edit recipe' : 'New recipe' ?></h1>

<?php foreach ($errors as $err): ?>
  <div class="flash flash-err"><?= e($err) ?></div>
<?php endforeach; ?>

<form method="post" enctype="multipart/form-data" class="recipe-form" id="recipeForm">
  <?= csrf_field() ?>
  <input type="hidden" name="id" value="<?= (int)$edit_id ?>">

  <div class="form-grid">
    <label class="span-2">Title
      <input type="text" name="title" value="<?= e($recipe['title']) ?>"
             minlength="3" maxlength="140" required>
    </label>
    <label>Category
      <select name="category_id" required>
        <option value="">Choose…</option>
        <?php foreach ($categories as $c): ?>
          <option value="<?= (int)$c['id'] ?>"
            <?= (int)$recipe['category_id'] === (int)$c['id'] ? 'selected' : '' ?>>
            <?= e($c['name']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>Difficulty
      <select name="difficulty">
        <?php foreach (['easy' => 'Easy', 'medium' => 'Medium', 'hard' => 'Hard'] as $v => $l): ?>
          <option value="<?= $v ?>" <?= $recipe['difficulty'] === $v ? 'selected' : '' ?>><?= $l ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>Prep (min)
      <input type="number" name="prep_minutes" min="0" max="1440"
             value="<?= (int)$recipe['prep_minutes'] ?>">
    </label>
    <label>Cook (min)
      <input type="number" name="cook_minutes" min="0" max="1440"
             value="<?= (int)$recipe['cook_minutes'] ?>">
    </label>
    <label>Servings
      <input type="number" name="servings" min="1" max="50"
             value="<?= (int)$recipe['servings'] ?>">
    </label>
    <label class="span-2">Photo <small>(JPG/PNG/WebP/GIF, max 3 MB)</small>
      <input type="file" name="image" accept="image/jpeg,image/png,image/webp,image/gif">
      <?php if ($edit_id && $recipe['image_path']): ?>
        <img class="thumb" src="<?= e(recipe_image_url($recipe['image_path'])) ?>" alt="">
      <?php endif; ?>
    </label>
    <label class="span-2">Description
      <textarea name="description" rows="4" required><?= e($recipe['description']) ?></textarea>
    </label>
  </div>

  <h2><?= icon('cart') ?> Ingredients</h2>
  <datalist id="ingNames">
    <?php foreach ($ing_names as $n): ?>
      <option value="<?= e($n) ?>">
    <?php endforeach; ?>
  </datalist>
  <div id="ingRows">
    <?php
      $rows = $ingredients ?: [['quantity' => '', 'unit' => '', 'name' => '', 'note' => '']];
      foreach ($rows as $row):
    ?>
      <div class="ing-row">
        <input type="number" step="0.01" min="0" name="ing_qty[]" placeholder="Qty"
               value="<?= e((string)($row['quantity'] ?? '')) ?>">
        <input type="text" name="ing_unit[]" placeholder="Unit" maxlength="20"
               value="<?= e($row['unit'] ?? '') ?>">
        <input type="text" name="ing_name[]" placeholder="Ingredient" maxlength="80"
               list="ingNames" value="<?= e($row['name'] ?? '') ?>" required>
        <input type="text" name="ing_note[]" placeholder="Note (optional)" maxlength="60"
               value="<?= e($row['note'] ?? '') ?>">
        <button type="button" class="btn btn-ghost row-del" title="Remove"><?= icon('x-mark') ?></button>
      </div>
    <?php endforeach; ?>
  </div>
  <button type="button" class="btn" id="addIng"><?= icon('plus') ?> Add ingredient</button>

  <h2><?= icon('fire') ?> Method</h2>
  <div id="stepRows">
    <?php
      $stepRows = $steps ?: [''];
      foreach ($stepRows as $i => $text):
    ?>
      <div class="step-row">
        <span class="step-num"><?= $i + 1 ?></span>
        <textarea name="step[]" rows="2" required><?= e($text) ?></textarea>
        <button type="button" class="btn btn-ghost row-del" title="Remove"><?= icon('x-mark') ?></button>
      </div>
    <?php endforeach; ?>
  </div>
  <button type="button" class="btn" id="addStep"><?= icon('plus') ?> Add step</button>

  <div class="form-actions">
    <button class="btn btn-primary" type="submit">
      <?= $edit_id ? 'Save changes' : 'Post recipe' ?>
    </button>
    <a class="btn btn-ghost" href="<?= $edit_id ? url('recipe/' . (int)$edit_id) : url('') ?>">Cancel</a>
  </div>
</form>
