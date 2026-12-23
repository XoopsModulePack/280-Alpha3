# XOOPS 4 bridge status: umami

This module is **XOOPS 4 runtime-compatible, Level 1 (WRAP-ready)**. It is not yet architecture-native.
The generated handlers are opt-in: existing handlers remain the default until forms, permissions, uploads,
notifications, and other side effects have their own executable parity corpus.

## Generated single-identity bridges

- `umami_item` — key `id`.
- `umami_recipe` — key `id`.
- `umami_recipe_locale` — key `id`.
- `umami_recipe_revision` — key `id`.
- `umami_recipe_ingredient` — key `id`.
- `umami_article` — key `id`.
- `umami_article_locale` — key `id`.
- `umami_article_revision` — key `id`.
- `umami_page` — key `id`.
- `umami_page_locale` — key `id`.
- `umami_page_revision` — key `id`.
- `umami_media` — key `id`.
- `umami_media_locale` — key `id`.
- `umami_block` — key `id`.
- `umami_block_locale` — key `id`.
- `umami_taxonomies` — key `taxonomy_id`.
- `umami_terms` — key `term_id`.
- `umami_term_locale` — key `id`.
- `umami_field_state` — key `id`.
- `umami_translation_memory` — key `id`.
- `umami_glossary` — key `id`.
- `umami_slug` — key `id`.
- `umami_workflow_log` — key `id`.

## Explicitly deferred tables

- `umami_term_items` — composite-primary-key.

Run `tests/run-bridge-smoke.php` with `XOOPS4_ROOT` pointing to the XOOPS 4 `htdocs` directory.
