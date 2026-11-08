SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS mealmate
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE mealmate;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS recipe_notes, shopping_items, shopping_checks, cooks, meal_plans,
                     favorites, comments, ratings, recipe_steps,
                     recipe_ingredients, ingredients, recipes, categories, users;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  username      VARCHAR(40)  NOT NULL,
  email         VARCHAR(190) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role          ENUM('user','admin') NOT NULL DEFAULT 'user',
  created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_users_username (username),
  UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB;

CREATE TABLE categories (
  id   INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(60) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_categories_name (name)
) ENGINE=InnoDB;

CREATE TABLE recipes (
  id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id      INT UNSIGNED NOT NULL,
  category_id  INT UNSIGNED NOT NULL,
  title        VARCHAR(140) NOT NULL,
  description  TEXT NOT NULL,
  image_path   VARCHAR(255) DEFAULT NULL,
  prep_minutes SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  cook_minutes SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  servings     TINYINT UNSIGNED NOT NULL DEFAULT 2,
  difficulty   ENUM('easy','medium','hard') NOT NULL DEFAULT 'easy',
  views        INT UNSIGNED NOT NULL DEFAULT 0,
  created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY ix_recipes_user (user_id),
  KEY ix_recipes_category (category_id),
  KEY ix_recipes_created (created_at),
  CONSTRAINT fk_recipes_user
    FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
  CONSTRAINT fk_recipes_category
    FOREIGN KEY (category_id) REFERENCES categories (id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE ingredients (
  id   INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(80) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_ingredients_name (name)
) ENGINE=InnoDB;

CREATE TABLE recipe_ingredients (
  recipe_id     INT UNSIGNED NOT NULL,
  ingredient_id INT UNSIGNED NOT NULL,
  quantity      DECIMAL(7,2) DEFAULT NULL,
  unit          VARCHAR(20)  DEFAULT NULL,
  note          VARCHAR(60)  DEFAULT NULL,
  PRIMARY KEY (recipe_id, ingredient_id),
  KEY ix_ri_ingredient (ingredient_id),
  CONSTRAINT fk_ri_recipe
    FOREIGN KEY (recipe_id) REFERENCES recipes (id) ON DELETE CASCADE,
  CONSTRAINT fk_ri_ingredient
    FOREIGN KEY (ingredient_id) REFERENCES ingredients (id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE recipe_steps (
  recipe_id   INT UNSIGNED NOT NULL,
  step_no     SMALLINT UNSIGNED NOT NULL,
  instruction TEXT NOT NULL,
  PRIMARY KEY (recipe_id, step_no),
  CONSTRAINT fk_steps_recipe
    FOREIGN KEY (recipe_id) REFERENCES recipes (id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE ratings (
  user_id   INT UNSIGNED NOT NULL,
  recipe_id INT UNSIGNED NOT NULL,
  stars     TINYINT UNSIGNED NOT NULL,
  rated_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
            ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (user_id, recipe_id),
  KEY ix_ratings_recipe (recipe_id),
  CONSTRAINT fk_ratings_user
    FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
  CONSTRAINT fk_ratings_recipe
    FOREIGN KEY (recipe_id) REFERENCES recipes (id) ON DELETE CASCADE,
  CONSTRAINT chk_stars CHECK (stars BETWEEN 1 AND 5)
) ENGINE=InnoDB;

CREATE TABLE comments (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  recipe_id  INT UNSIGNED NOT NULL,
  user_id    INT UNSIGNED NOT NULL,
  body       TEXT NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY ix_comments_recipe (recipe_id),
  CONSTRAINT fk_comments_recipe
    FOREIGN KEY (recipe_id) REFERENCES recipes (id) ON DELETE CASCADE,
  CONSTRAINT fk_comments_user
    FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE favorites (
  user_id   INT UNSIGNED NOT NULL,
  recipe_id INT UNSIGNED NOT NULL,
  added_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (user_id, recipe_id),
  KEY ix_favorites_recipe (recipe_id),
  CONSTRAINT fk_fav_user
    FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
  CONSTRAINT fk_fav_recipe
    FOREIGN KEY (recipe_id) REFERENCES recipes (id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE meal_plans (
  id        INT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id   INT UNSIGNED NOT NULL,
  plan_date DATE NOT NULL,
  slot      ENUM('breakfast','lunch','dinner') NOT NULL,
  recipe_id INT UNSIGNED NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_plan_slot (user_id, plan_date, slot),
  CONSTRAINT fk_plan_user
    FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
  CONSTRAINT fk_plan_recipe
    FOREIGN KEY (recipe_id) REFERENCES recipes (id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE shopping_checks (
  user_id    INT UNSIGNED NOT NULL,
  week_start DATE NOT NULL,
  item_key   VARCHAR(200) NOT NULL,
  checked_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (user_id, week_start, item_key),
  CONSTRAINT fk_check_user
    FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE shopping_items (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id    INT UNSIGNED NOT NULL,
  week_start DATE NOT NULL,
  name       VARCHAR(120) NOT NULL,
  checked    TINYINT(1) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY ix_shopitems_week (user_id, week_start),
  CONSTRAINT fk_shopitems_user
    FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE cooks (
  user_id   INT UNSIGNED NOT NULL,
  recipe_id INT UNSIGNED NOT NULL,
  cooked_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (user_id, recipe_id),
  KEY ix_cooks_recipe (recipe_id),
  CONSTRAINT fk_cooks_user
    FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
  CONSTRAINT fk_cooks_recipe
    FOREIGN KEY (recipe_id) REFERENCES recipes (id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE recipe_notes (
  user_id    INT UNSIGNED NOT NULL,
  recipe_id  INT UNSIGNED NOT NULL,
  note       TEXT NOT NULL,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
             ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (user_id, recipe_id),
  KEY ix_recipe_notes_recipe (recipe_id),
  CONSTRAINT fk_recipe_notes_user
    FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
  CONSTRAINT fk_recipe_notes_recipe
    FOREIGN KEY (recipe_id) REFERENCES recipes (id) ON DELETE CASCADE
) ENGINE=InnoDB;
