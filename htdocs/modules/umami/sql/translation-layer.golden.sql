-- Umami translation layer: golden DDL (design: docs/umami/translation-layer-design.md, rev. 3)

-- The single source of the schema shape for XOOPS 2.8 Umami and the XOOPS 4.0 Blueprint
-- generator. The 4.0 generator test must reproduce this file (with the five service twins
-- renamed umami_* -> xmf_*); the 2.8 installer compares live columns against it.

-- Rules encoded here:
--   * one integer `id` primary key per table (XOOPS convention; bridge generator requirement);
--     recipe/article/page ids come from umami_item (shared id space),
--     natural keys as UNIQUE; the taxonomy item link mirrors xmf_term_items' composite key;
--   * locale columns are BCP 47, VARCHAR(35) ascii_bin: canonical casing is applied on write,
--     so exact-match indexes stay small however many locales an item has (38+);
--   * no FOREIGN KEYs: integrity lives in the repository;
--   * no slug columns on content rows: slugs live only in umami_slug;
--   * InnoDB utf8mb4 everywhere.

-- ---------------------------------------------------------------- content identity
-- One id space for recipe, article and page (Drupal's node id): XOOPS comments,
-- notifications and search key on (module, item id), so ids must not collide across types.

CREATE TABLE `umami_item` (
    `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `type`       VARCHAR(20) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    `created_at` INT UNSIGNED NOT NULL,
    PRIMARY KEY (`id`),
    KEY          `idx_type` (`type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------- recipe (Translatable + Moderated + Seo)

CREATE TABLE `umami_recipe` (
    `id`          INT UNSIGNED NOT NULL,
    `source_id`   INT UNSIGNED NULL,
    `owner_id`    INT UNSIGNED NOT NULL DEFAULT 0,
    `image_id`    INT UNSIGNED NULL,
    `prep_time`   SMALLINT UNSIGNED NULL,
    `cook_time`   SMALLINT UNSIGNED NULL,
    `servings`    SMALLINT UNSIGNED NULL,
    `difficulty`  ENUM('easy','medium','hard') NULL,
    `promoted`    TINYINT UNSIGNED NOT NULL DEFAULT 0,
    `featured`    TINYINT UNSIGNED NOT NULL DEFAULT 0,
    `author_name` VARCHAR(255) NOT NULL DEFAULT '',
    `created_at`  INT UNSIGNED NOT NULL,
    `updated_at`  INT UNSIGNED NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_source` (`source_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `umami_recipe_locale` (
    `id`                    INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `recipe_id`             INT UNSIGNED NOT NULL,
    `locale`                VARCHAR(35) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    `draft_revision_id`     INT UNSIGNED NULL,
    `published_revision_id` INT UNSIGNED NULL,
    `workflow_state`        VARCHAR(20) CHARACTER SET ascii COLLATE ascii_bin NOT NULL DEFAULT 'new',
    `published_at`          INT UNSIGNED NULL,
    `publish_at`            INT UNSIGNED NULL,
    `lock_version`          INT UNSIGNED NOT NULL DEFAULT 0,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_entity_locale` (`recipe_id`, `locale`),
    KEY                     `idx_locale_published` (`locale`, `published_revision_id`),
    KEY                     `idx_schedule` (`publish_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `umami_recipe_revision` (
    `id`               INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `locale_id`        INT UNSIGNED NOT NULL,
    `title`            VARCHAR(255) NULL,
    `summary`          TEXT NULL,
    `instructions`     MEDIUMTEXT NULL,
    `meta_title`       VARCHAR(255) NULL,
    `meta_description` VARCHAR(500) NULL,
    `author_id`        INT UNSIGNED NOT NULL DEFAULT 0,
    `created_at`       INT UNSIGNED NOT NULL,
    PRIMARY KEY (`id`),
    KEY                `idx_locale` (`locale_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `umami_recipe_ingredient` (
    `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `revision_id` INT UNSIGNED NOT NULL,
    `delta`       SMALLINT UNSIGNED NOT NULL,
    `value`       VARCHAR(500) NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_revision_delta` (`revision_id`, `delta`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------- article (Translatable + Moderated + Seo)

CREATE TABLE `umami_article` (
    `id`          INT UNSIGNED NOT NULL,
    `source_id`   INT UNSIGNED NULL,
    `owner_id`    INT UNSIGNED NOT NULL DEFAULT 0,
    `image_id`    INT UNSIGNED NULL,
    `promoted`    TINYINT UNSIGNED NOT NULL DEFAULT 0,
    `featured`    TINYINT UNSIGNED NOT NULL DEFAULT 0,
    `author_name` VARCHAR(255) NOT NULL DEFAULT '',
    `created_at`  INT UNSIGNED NOT NULL,
    `updated_at`  INT UNSIGNED NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_source` (`source_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `umami_article_locale` (
    `id`                    INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `article_id`            INT UNSIGNED NOT NULL,
    `locale`                VARCHAR(35) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    `draft_revision_id`     INT UNSIGNED NULL,
    `published_revision_id` INT UNSIGNED NULL,
    `workflow_state`        VARCHAR(20) CHARACTER SET ascii COLLATE ascii_bin NOT NULL DEFAULT 'new',
    `published_at`          INT UNSIGNED NULL,
    `publish_at`            INT UNSIGNED NULL,
    `lock_version`          INT UNSIGNED NOT NULL DEFAULT 0,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_entity_locale` (`article_id`, `locale`),
    KEY                     `idx_locale_published` (`locale`, `published_revision_id`),
    KEY                     `idx_schedule` (`publish_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `umami_article_revision` (
    `id`               INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `locale_id`        INT UNSIGNED NOT NULL,
    `title`            VARCHAR(255) NULL,
    `summary`          TEXT NULL,
    `body`             MEDIUMTEXT NULL,
    `meta_title`       VARCHAR(255) NULL,
    `meta_description` VARCHAR(500) NULL,
    `author_id`        INT UNSIGNED NOT NULL DEFAULT 0,
    `created_at`       INT UNSIGNED NOT NULL,
    PRIMARY KEY (`id`),
    KEY                `idx_locale` (`locale_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------- page (Translatable + Moderated + Seo)

CREATE TABLE `umami_page` (
    `id`          INT UNSIGNED NOT NULL,
    `source_id`   INT UNSIGNED NULL,
    `owner_id`    INT UNSIGNED NOT NULL DEFAULT 0,
    `image_id`    INT UNSIGNED NULL,
    `promoted`    TINYINT UNSIGNED NOT NULL DEFAULT 0,
    `featured`    TINYINT UNSIGNED NOT NULL DEFAULT 0,
    `author_name` VARCHAR(255) NOT NULL DEFAULT '',
    `created_at`  INT UNSIGNED NOT NULL,
    `updated_at`  INT UNSIGNED NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_source` (`source_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `umami_page_locale` (
    `id`                    INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `page_id`               INT UNSIGNED NOT NULL,
    `locale`                VARCHAR(35) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    `draft_revision_id`     INT UNSIGNED NULL,
    `published_revision_id` INT UNSIGNED NULL,
    `workflow_state`        VARCHAR(20) CHARACTER SET ascii COLLATE ascii_bin NOT NULL DEFAULT 'new',
    `published_at`          INT UNSIGNED NULL,
    `publish_at`            INT UNSIGNED NULL,
    `lock_version`          INT UNSIGNED NOT NULL DEFAULT 0,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_entity_locale` (`page_id`, `locale`),
    KEY                     `idx_locale_published` (`locale`, `published_revision_id`),
    KEY                     `idx_schedule` (`publish_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `umami_page_revision` (
    `id`               INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `locale_id`        INT UNSIGNED NOT NULL,
    `title`            VARCHAR(255) NULL,
    `summary`          TEXT NULL,
    `body`             MEDIUMTEXT NULL,
    `meta_title`       VARCHAR(255) NULL,
    `meta_description` VARCHAR(500) NULL,
    `author_id`        INT UNSIGNED NOT NULL DEFAULT 0,
    `created_at`       INT UNSIGNED NOT NULL,
    PRIMARY KEY (`id`),
    KEY                `idx_locale` (`locale_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------- media (Translatable, not revisioned)

CREATE TABLE `umami_media` (
    `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `source_id`   INT UNSIGNED NULL,
    `file_name`   VARCHAR(255) NOT NULL,
    `mime_type`   VARCHAR(100) NOT NULL DEFAULT '',
    `width`       SMALLINT UNSIGNED NULL,
    `height`      SMALLINT UNSIGNED NULL,
    `author_name` VARCHAR(255) NOT NULL DEFAULT '',
    `license`     VARCHAR(100) NOT NULL DEFAULT '',
    `attribution` VARCHAR(500) NOT NULL DEFAULT '',
    `source_url`  VARCHAR(500) NOT NULL DEFAULT '',
    `created_at`  INT UNSIGNED NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_source` (`source_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `umami_media_locale` (
    `id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `media_id`     INT UNSIGNED NOT NULL,
    `locale`       VARCHAR(35) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    `title`        VARCHAR(255) NULL,
    `alt`          VARCHAR(500) NULL,
    `caption`      TEXT NULL,
    `lock_version` INT UNSIGNED NOT NULL DEFAULT 0,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_entity_locale` (`media_id`, `locale`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------- block / promo (Translatable, not revisioned)

CREATE TABLE `umami_block` (
    `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `block_key`   VARCHAR(64) NOT NULL,
    `block_type`  VARCHAR(32) NOT NULL DEFAULT '',
    `image_id`    INT UNSIGNED NULL,
    `target_type` VARCHAR(32) NOT NULL DEFAULT '',
    `target_id`   INT UNSIGNED NULL,
    `created_at`  INT UNSIGNED NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_block_key` (`block_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `umami_block_locale` (
    `id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `block_id`     INT UNSIGNED NOT NULL,
    `locale`       VARCHAR(35) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    `title`        VARCHAR(255) NULL,
    `summary`      TEXT NULL,
    `link_label`   VARCHAR(255) NULL,
    `copyright`    VARCHAR(255) NULL,
    `lock_version` INT UNSIGNED NOT NULL DEFAULT 0,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_entity_locale` (`block_id`, `locale`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------- taxonomy (after-shape of xmf_taxonomies / xmf_terms / xmf_term_items)

CREATE TABLE `umami_taxonomies` (
    `taxonomy_id`  INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name`         VARCHAR(100) NOT NULL,
    `label`        VARCHAR(255) NOT NULL,
    `module`       VARCHAR(64)  NOT NULL DEFAULT '',
    `hierarchical` TINYINT UNSIGNED NOT NULL DEFAULT 0,
    `created_at`   INT UNSIGNED NOT NULL,
    PRIMARY KEY (`taxonomy_id`),
    UNIQUE KEY `uq_name_module` (`name`, `module`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `umami_terms` (
    `term_id`     INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `taxonomy_id` INT UNSIGNED NOT NULL,
    `parent_id`   INT UNSIGNED NOT NULL DEFAULT 0,
    `source_id`   INT UNSIGNED NULL,
    `weight`      INT NOT NULL DEFAULT 0,
    `count`       INT UNSIGNED NOT NULL DEFAULT 0,
    PRIMARY KEY (`term_id`),
    KEY           `idx_taxonomy` (`taxonomy_id`),
    KEY           `idx_parent` (`parent_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `umami_term_locale` (
    `id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `term_id`      INT UNSIGNED NOT NULL,
    `locale`       VARCHAR(35) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    `name`         VARCHAR(255) NULL,
    `description`  TEXT NULL,
    `lock_version` INT UNSIGNED NOT NULL DEFAULT 0,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_entity_locale` (`term_id`, `locale`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `umami_term_items` (
    `term_id`    INT UNSIGNED NOT NULL,
    `item_type`  VARCHAR(100) NOT NULL,
    `item_id`    INT UNSIGNED NOT NULL,
    `created_at` INT UNSIGNED NOT NULL,
    PRIMARY KEY (`term_id`, `item_type`, `item_id`),
    KEY          `idx_item` (`item_type`, `item_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------- shared services (2.8 twins of xmf_*)

CREATE TABLE `umami_field_state` (
    `id`                 INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `module`             VARCHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    `entity`             VARCHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    `entity_id`          INT UNSIGNED NOT NULL,
    `locale`             VARCHAR(35) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    `field`              VARCHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    `delta`              SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    `revision_id`        INT UNSIGNED NOT NULL DEFAULT 0,
    `value_hash`         CHAR(64) CHARACTER SET ascii COLLATE ascii_bin    NOT NULL,
    `source_locale`      VARCHAR(35) CHARACTER SET ascii COLLATE ascii_bin NULL,
    `source_revision_id` INT UNSIGNED NULL,
    `source_hash`        CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NULL,
    `origin`             ENUM('human','mt','tm','import') NOT NULL DEFAULT 'human',
    `reviewed_by`        INT UNSIGNED NULL,
    `reviewed_at`        INT UNSIGNED NULL,
    `override_by`        INT UNSIGNED NULL,
    `override_at`        INT UNSIGNED NULL,
    `override_hash`      CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_field` (`module`, `entity`, `entity_id`, `locale`, `revision_id`, `field`, `delta`),
    KEY                  `idx_revision` (`module`, `entity`, `revision_id`),
    KEY                  `idx_unreviewed` (`origin`, `reviewed_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `umami_translation_memory` (
    `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `source_locale` VARCHAR(35) CHARACTER SET ascii COLLATE ascii_bin  NOT NULL,
    `target_locale` VARCHAR(35) CHARACTER SET ascii COLLATE ascii_bin  NOT NULL,
    `domain`        VARCHAR(128) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    `source_hash`   CHAR(64) CHARACTER SET ascii COLLATE ascii_bin     NOT NULL,
    `source_text`   MEDIUMTEXT                                         NOT NULL,
    `target_text`   MEDIUMTEXT                                         NOT NULL,
    `origin`        ENUM('human','mt','tm','import') NOT NULL,
    `reviewed_by`   INT UNSIGNED NOT NULL,
    `reviewed_at`   INT UNSIGNED NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_segment` (`source_locale`, `target_locale`, `domain`, `source_hash`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `umami_glossary` (
    `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `source_locale` VARCHAR(35) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    `term`          VARCHAR(255)                                      NOT NULL,
    `target_locale` VARCHAR(35) CHARACTER SET ascii COLLATE ascii_bin NULL,
    `translation`   VARCHAR(255) NULL,
    PRIMARY KEY (`id`),
    KEY             `idx_source` (`source_locale`, `term`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `umami_slug` (
    `id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `slug`         VARCHAR(191)                                      NOT NULL,
    `module`       VARCHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    `entity_type`  VARCHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    `entity_id`    INT UNSIGNED NOT NULL,
    `locale`       VARCHAR(35) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    `is_canonical` TINYINT UNSIGNED NOT NULL DEFAULT 1,
    `created_at`   INT UNSIGNED NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_slug` (`module`, `entity_type`, `locale`, `slug`),
    KEY            `idx_entity` (`module`, `entity_type`, `entity_id`, `locale`, `is_canonical`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `umami_workflow_log` (
    `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `module`      VARCHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    `entity`      VARCHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    `entity_id`   INT UNSIGNED NOT NULL,
    `locale`      VARCHAR(35) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    `revision_id` INT UNSIGNED NOT NULL DEFAULT 0,
    `from_state`  VARCHAR(20) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    `to_state`    VARCHAR(20) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    `actor_id`    INT UNSIGNED NOT NULL DEFAULT 0,
    `created_at`  INT UNSIGNED NOT NULL,
    PRIMARY KEY (`id`),
    KEY           `idx_entity` (`module`, `entity`, `entity_id`, `locale`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
