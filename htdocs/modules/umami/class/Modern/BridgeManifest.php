<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

/** @generated Executable inventory for the module's XOOPS 4 bridge corpus. */
final class BridgeManifest
{
    /** @return list<array<string, mixed>> */
    public static function definitions(): array
    {
        return array (
  0 => 
  array (
    'table' => 'umami_item',
    'entity' => 'XoopsModules\\Umami\\Modern\\UmamiItemEntity',
    'schema' => 'XoopsModules\\Umami\\Modern\\UmamiItemSchema',
    'repository' => 'XoopsModules\\Umami\\Modern\\UmamiItemRepository',
    'handler' => 'XoopsModules\\Umami\\Modern\\BridgedUmamiItemHandler',
    'rows' => 
    array (
      0 => 
      array (
        'id' => 1,
        'type' => 'sample-type',
        'created_at' => 3,
      ),
      1 => 
      array (
        'id' => 1,
        'type' => 'sample-type',
        'created_at' => 3,
      ),
    ),
  ),
  1 => 
  array (
    'table' => 'umami_recipe',
    'entity' => 'XoopsModules\\Umami\\Modern\\UmamiRecipeEntity',
    'schema' => 'XoopsModules\\Umami\\Modern\\UmamiRecipeSchema',
    'repository' => 'XoopsModules\\Umami\\Modern\\UmamiRecipeRepository',
    'handler' => 'XoopsModules\\Umami\\Modern\\BridgedUmamiRecipeHandler',
    'rows' => 
    array (
      0 => 
      array (
        'id' => 1,
        'source_id' => NULL,
        'owner_id' => 3,
        'image_id' => NULL,
        'prep_time' => NULL,
        'cook_time' => NULL,
        'servings' => NULL,
        'difficulty' => NULL,
        'promoted' => 9,
        'featured' => 10,
        'author_name' => 'sample-author_name',
        'created_at' => 12,
        'updated_at' => 13,
      ),
      1 => 
      array (
        'id' => 1,
        'source_id' => 2,
        'owner_id' => 3,
        'image_id' => 4,
        'prep_time' => 5,
        'cook_time' => 6,
        'servings' => 7,
        'difficulty' => 'sample-difficulty',
        'promoted' => 9,
        'featured' => 10,
        'author_name' => 'sample-author_name',
        'created_at' => 12,
        'updated_at' => 13,
      ),
    ),
  ),
  2 => 
  array (
    'table' => 'umami_recipe_locale',
    'entity' => 'XoopsModules\\Umami\\Modern\\UmamiRecipeLocaleEntity',
    'schema' => 'XoopsModules\\Umami\\Modern\\UmamiRecipeLocaleSchema',
    'repository' => 'XoopsModules\\Umami\\Modern\\UmamiRecipeLocaleRepository',
    'handler' => 'XoopsModules\\Umami\\Modern\\BridgedUmamiRecipeLocaleHandler',
    'rows' => 
    array (
      0 => 
      array (
        'id' => 1,
        'recipe_id' => 2,
        'locale' => 'sample-locale',
        'draft_revision_id' => NULL,
        'published_revision_id' => NULL,
        'workflow_state' => 'sample-workflow_state',
        'published_at' => NULL,
        'publish_at' => NULL,
        'lock_version' => 9,
      ),
      1 => 
      array (
        'id' => 1,
        'recipe_id' => 2,
        'locale' => 'sample-locale',
        'draft_revision_id' => 4,
        'published_revision_id' => 5,
        'workflow_state' => 'sample-workflow_state',
        'published_at' => 7,
        'publish_at' => 8,
        'lock_version' => 9,
      ),
    ),
  ),
  3 => 
  array (
    'table' => 'umami_recipe_revision',
    'entity' => 'XoopsModules\\Umami\\Modern\\UmamiRecipeRevisionEntity',
    'schema' => 'XoopsModules\\Umami\\Modern\\UmamiRecipeRevisionSchema',
    'repository' => 'XoopsModules\\Umami\\Modern\\UmamiRecipeRevisionRepository',
    'handler' => 'XoopsModules\\Umami\\Modern\\BridgedUmamiRecipeRevisionHandler',
    'rows' => 
    array (
      0 => 
      array (
        'id' => 1,
        'locale_id' => 2,
        'title' => NULL,
        'summary' => NULL,
        'instructions' => NULL,
        'meta_title' => NULL,
        'meta_description' => NULL,
        'author_id' => 8,
        'created_at' => 9,
      ),
      1 => 
      array (
        'id' => 1,
        'locale_id' => 2,
        'title' => 'sample-title',
        'summary' => 'sample-summary',
        'instructions' => 'sample-instructions',
        'meta_title' => 'sample-meta_title',
        'meta_description' => 'sample-meta_description',
        'author_id' => 8,
        'created_at' => 9,
      ),
    ),
  ),
  4 => 
  array (
    'table' => 'umami_recipe_ingredient',
    'entity' => 'XoopsModules\\Umami\\Modern\\UmamiRecipeIngredientEntity',
    'schema' => 'XoopsModules\\Umami\\Modern\\UmamiRecipeIngredientSchema',
    'repository' => 'XoopsModules\\Umami\\Modern\\UmamiRecipeIngredientRepository',
    'handler' => 'XoopsModules\\Umami\\Modern\\BridgedUmamiRecipeIngredientHandler',
    'rows' => 
    array (
      0 => 
      array (
        'id' => 1,
        'revision_id' => 2,
        'delta' => 3,
        'value' => NULL,
      ),
      1 => 
      array (
        'id' => 1,
        'revision_id' => 2,
        'delta' => 3,
        'value' => 'sample-value',
      ),
    ),
  ),
  5 => 
  array (
    'table' => 'umami_article',
    'entity' => 'XoopsModules\\Umami\\Modern\\UmamiArticleEntity',
    'schema' => 'XoopsModules\\Umami\\Modern\\UmamiArticleSchema',
    'repository' => 'XoopsModules\\Umami\\Modern\\UmamiArticleRepository',
    'handler' => 'XoopsModules\\Umami\\Modern\\BridgedUmamiArticleHandler',
    'rows' => 
    array (
      0 => 
      array (
        'id' => 1,
        'source_id' => NULL,
        'owner_id' => 3,
        'image_id' => NULL,
        'promoted' => 5,
        'featured' => 6,
        'author_name' => 'sample-author_name',
        'created_at' => 8,
        'updated_at' => 9,
      ),
      1 => 
      array (
        'id' => 1,
        'source_id' => 2,
        'owner_id' => 3,
        'image_id' => 4,
        'promoted' => 5,
        'featured' => 6,
        'author_name' => 'sample-author_name',
        'created_at' => 8,
        'updated_at' => 9,
      ),
    ),
  ),
  6 => 
  array (
    'table' => 'umami_article_locale',
    'entity' => 'XoopsModules\\Umami\\Modern\\UmamiArticleLocaleEntity',
    'schema' => 'XoopsModules\\Umami\\Modern\\UmamiArticleLocaleSchema',
    'repository' => 'XoopsModules\\Umami\\Modern\\UmamiArticleLocaleRepository',
    'handler' => 'XoopsModules\\Umami\\Modern\\BridgedUmamiArticleLocaleHandler',
    'rows' => 
    array (
      0 => 
      array (
        'id' => 1,
        'article_id' => 2,
        'locale' => 'sample-locale',
        'draft_revision_id' => NULL,
        'published_revision_id' => NULL,
        'workflow_state' => 'sample-workflow_state',
        'published_at' => NULL,
        'publish_at' => NULL,
        'lock_version' => 9,
      ),
      1 => 
      array (
        'id' => 1,
        'article_id' => 2,
        'locale' => 'sample-locale',
        'draft_revision_id' => 4,
        'published_revision_id' => 5,
        'workflow_state' => 'sample-workflow_state',
        'published_at' => 7,
        'publish_at' => 8,
        'lock_version' => 9,
      ),
    ),
  ),
  7 => 
  array (
    'table' => 'umami_article_revision',
    'entity' => 'XoopsModules\\Umami\\Modern\\UmamiArticleRevisionEntity',
    'schema' => 'XoopsModules\\Umami\\Modern\\UmamiArticleRevisionSchema',
    'repository' => 'XoopsModules\\Umami\\Modern\\UmamiArticleRevisionRepository',
    'handler' => 'XoopsModules\\Umami\\Modern\\BridgedUmamiArticleRevisionHandler',
    'rows' => 
    array (
      0 => 
      array (
        'id' => 1,
        'locale_id' => 2,
        'title' => NULL,
        'summary' => NULL,
        'body' => NULL,
        'meta_title' => NULL,
        'meta_description' => NULL,
        'author_id' => 8,
        'created_at' => 9,
      ),
      1 => 
      array (
        'id' => 1,
        'locale_id' => 2,
        'title' => 'sample-title',
        'summary' => 'sample-summary',
        'body' => 'sample-body',
        'meta_title' => 'sample-meta_title',
        'meta_description' => 'sample-meta_description',
        'author_id' => 8,
        'created_at' => 9,
      ),
    ),
  ),
  8 => 
  array (
    'table' => 'umami_page',
    'entity' => 'XoopsModules\\Umami\\Modern\\UmamiPageEntity',
    'schema' => 'XoopsModules\\Umami\\Modern\\UmamiPageSchema',
    'repository' => 'XoopsModules\\Umami\\Modern\\UmamiPageRepository',
    'handler' => 'XoopsModules\\Umami\\Modern\\BridgedUmamiPageHandler',
    'rows' => 
    array (
      0 => 
      array (
        'id' => 1,
        'source_id' => NULL,
        'owner_id' => 3,
        'image_id' => NULL,
        'promoted' => 5,
        'featured' => 6,
        'author_name' => 'sample-author_name',
        'created_at' => 8,
        'updated_at' => 9,
      ),
      1 => 
      array (
        'id' => 1,
        'source_id' => 2,
        'owner_id' => 3,
        'image_id' => 4,
        'promoted' => 5,
        'featured' => 6,
        'author_name' => 'sample-author_name',
        'created_at' => 8,
        'updated_at' => 9,
      ),
    ),
  ),
  9 => 
  array (
    'table' => 'umami_page_locale',
    'entity' => 'XoopsModules\\Umami\\Modern\\UmamiPageLocaleEntity',
    'schema' => 'XoopsModules\\Umami\\Modern\\UmamiPageLocaleSchema',
    'repository' => 'XoopsModules\\Umami\\Modern\\UmamiPageLocaleRepository',
    'handler' => 'XoopsModules\\Umami\\Modern\\BridgedUmamiPageLocaleHandler',
    'rows' => 
    array (
      0 => 
      array (
        'id' => 1,
        'page_id' => 2,
        'locale' => 'sample-locale',
        'draft_revision_id' => NULL,
        'published_revision_id' => NULL,
        'workflow_state' => 'sample-workflow_state',
        'published_at' => NULL,
        'publish_at' => NULL,
        'lock_version' => 9,
      ),
      1 => 
      array (
        'id' => 1,
        'page_id' => 2,
        'locale' => 'sample-locale',
        'draft_revision_id' => 4,
        'published_revision_id' => 5,
        'workflow_state' => 'sample-workflow_state',
        'published_at' => 7,
        'publish_at' => 8,
        'lock_version' => 9,
      ),
    ),
  ),
  10 => 
  array (
    'table' => 'umami_page_revision',
    'entity' => 'XoopsModules\\Umami\\Modern\\UmamiPageRevisionEntity',
    'schema' => 'XoopsModules\\Umami\\Modern\\UmamiPageRevisionSchema',
    'repository' => 'XoopsModules\\Umami\\Modern\\UmamiPageRevisionRepository',
    'handler' => 'XoopsModules\\Umami\\Modern\\BridgedUmamiPageRevisionHandler',
    'rows' => 
    array (
      0 => 
      array (
        'id' => 1,
        'locale_id' => 2,
        'title' => NULL,
        'summary' => NULL,
        'body' => NULL,
        'meta_title' => NULL,
        'meta_description' => NULL,
        'author_id' => 8,
        'created_at' => 9,
      ),
      1 => 
      array (
        'id' => 1,
        'locale_id' => 2,
        'title' => 'sample-title',
        'summary' => 'sample-summary',
        'body' => 'sample-body',
        'meta_title' => 'sample-meta_title',
        'meta_description' => 'sample-meta_description',
        'author_id' => 8,
        'created_at' => 9,
      ),
    ),
  ),
  11 => 
  array (
    'table' => 'umami_media',
    'entity' => 'XoopsModules\\Umami\\Modern\\UmamiMediaEntity',
    'schema' => 'XoopsModules\\Umami\\Modern\\UmamiMediaSchema',
    'repository' => 'XoopsModules\\Umami\\Modern\\UmamiMediaRepository',
    'handler' => 'XoopsModules\\Umami\\Modern\\BridgedUmamiMediaHandler',
    'rows' => 
    array (
      0 => 
      array (
        'id' => 1,
        'source_id' => NULL,
        'file_name' => 'sample-file_name',
        'mime_type' => 'sample-mime_type',
        'width' => NULL,
        'height' => NULL,
        'author_name' => 'sample-author_name',
        'license' => 'sample-license',
        'attribution' => 'sample-attribution',
        'source_url' => 'sample-source_url',
        'created_at' => 11,
      ),
      1 => 
      array (
        'id' => 1,
        'source_id' => 2,
        'file_name' => 'sample-file_name',
        'mime_type' => 'sample-mime_type',
        'width' => 5,
        'height' => 6,
        'author_name' => 'sample-author_name',
        'license' => 'sample-license',
        'attribution' => 'sample-attribution',
        'source_url' => 'sample-source_url',
        'created_at' => 11,
      ),
    ),
  ),
  12 => 
  array (
    'table' => 'umami_media_locale',
    'entity' => 'XoopsModules\\Umami\\Modern\\UmamiMediaLocaleEntity',
    'schema' => 'XoopsModules\\Umami\\Modern\\UmamiMediaLocaleSchema',
    'repository' => 'XoopsModules\\Umami\\Modern\\UmamiMediaLocaleRepository',
    'handler' => 'XoopsModules\\Umami\\Modern\\BridgedUmamiMediaLocaleHandler',
    'rows' => 
    array (
      0 => 
      array (
        'id' => 1,
        'media_id' => 2,
        'locale' => 'sample-locale',
        'title' => NULL,
        'alt' => NULL,
        'caption' => NULL,
        'lock_version' => 7,
      ),
      1 => 
      array (
        'id' => 1,
        'media_id' => 2,
        'locale' => 'sample-locale',
        'title' => 'sample-title',
        'alt' => 'sample-alt',
        'caption' => 'sample-caption',
        'lock_version' => 7,
      ),
    ),
  ),
  13 => 
  array (
    'table' => 'umami_block',
    'entity' => 'XoopsModules\\Umami\\Modern\\UmamiBlockEntity',
    'schema' => 'XoopsModules\\Umami\\Modern\\UmamiBlockSchema',
    'repository' => 'XoopsModules\\Umami\\Modern\\UmamiBlockRepository',
    'handler' => 'XoopsModules\\Umami\\Modern\\BridgedUmamiBlockHandler',
    'rows' => 
    array (
      0 => 
      array (
        'id' => 1,
        'block_key' => 'sample-block_key',
        'block_type' => 'sample-block_type',
        'image_id' => NULL,
        'target_type' => 'sample-target_type',
        'target_id' => NULL,
        'created_at' => 7,
      ),
      1 => 
      array (
        'id' => 1,
        'block_key' => 'sample-block_key',
        'block_type' => 'sample-block_type',
        'image_id' => 4,
        'target_type' => 'sample-target_type',
        'target_id' => 6,
        'created_at' => 7,
      ),
    ),
  ),
  14 => 
  array (
    'table' => 'umami_block_locale',
    'entity' => 'XoopsModules\\Umami\\Modern\\UmamiBlockLocaleEntity',
    'schema' => 'XoopsModules\\Umami\\Modern\\UmamiBlockLocaleSchema',
    'repository' => 'XoopsModules\\Umami\\Modern\\UmamiBlockLocaleRepository',
    'handler' => 'XoopsModules\\Umami\\Modern\\BridgedUmamiBlockLocaleHandler',
    'rows' => 
    array (
      0 => 
      array (
        'id' => 1,
        'block_id' => 2,
        'locale' => 'sample-locale',
        'title' => NULL,
        'summary' => NULL,
        'link_label' => NULL,
        'copyright' => NULL,
        'lock_version' => 8,
      ),
      1 => 
      array (
        'id' => 1,
        'block_id' => 2,
        'locale' => 'sample-locale',
        'title' => 'sample-title',
        'summary' => 'sample-summary',
        'link_label' => 'sample-link_label',
        'copyright' => 'sample-copyright',
        'lock_version' => 8,
      ),
    ),
  ),
  15 => 
  array (
    'table' => 'umami_taxonomies',
    'entity' => 'XoopsModules\\Umami\\Modern\\UmamiTaxonomiesEntity',
    'schema' => 'XoopsModules\\Umami\\Modern\\UmamiTaxonomiesSchema',
    'repository' => 'XoopsModules\\Umami\\Modern\\UmamiTaxonomiesRepository',
    'handler' => 'XoopsModules\\Umami\\Modern\\BridgedUmamiTaxonomiesHandler',
    'rows' => 
    array (
      0 => 
      array (
        'taxonomy_id' => 1,
        'name' => 'sample-name',
        'label' => 'sample-label',
        'module' => 'sample-module',
        'hierarchical' => 5,
        'created_at' => 6,
      ),
      1 => 
      array (
        'taxonomy_id' => 1,
        'name' => 'sample-name',
        'label' => 'sample-label',
        'module' => 'sample-module',
        'hierarchical' => 5,
        'created_at' => 6,
      ),
    ),
  ),
  16 => 
  array (
    'table' => 'umami_terms',
    'entity' => 'XoopsModules\\Umami\\Modern\\UmamiTermsEntity',
    'schema' => 'XoopsModules\\Umami\\Modern\\UmamiTermsSchema',
    'repository' => 'XoopsModules\\Umami\\Modern\\UmamiTermsRepository',
    'handler' => 'XoopsModules\\Umami\\Modern\\BridgedUmamiTermsHandler',
    'rows' => 
    array (
      0 => 
      array (
        'term_id' => 1,
        'taxonomy_id' => 2,
        'parent_id' => 3,
        'source_id' => NULL,
        'weight' => 5,
        'count' => 6,
      ),
      1 => 
      array (
        'term_id' => 1,
        'taxonomy_id' => 2,
        'parent_id' => 3,
        'source_id' => 4,
        'weight' => 5,
        'count' => 6,
      ),
    ),
  ),
  17 => 
  array (
    'table' => 'umami_term_locale',
    'entity' => 'XoopsModules\\Umami\\Modern\\UmamiTermLocaleEntity',
    'schema' => 'XoopsModules\\Umami\\Modern\\UmamiTermLocaleSchema',
    'repository' => 'XoopsModules\\Umami\\Modern\\UmamiTermLocaleRepository',
    'handler' => 'XoopsModules\\Umami\\Modern\\BridgedUmamiTermLocaleHandler',
    'rows' => 
    array (
      0 => 
      array (
        'id' => 1,
        'term_id' => 2,
        'locale' => 'sample-locale',
        'name' => NULL,
        'description' => NULL,
        'lock_version' => 6,
      ),
      1 => 
      array (
        'id' => 1,
        'term_id' => 2,
        'locale' => 'sample-locale',
        'name' => 'sample-name',
        'description' => 'sample-description',
        'lock_version' => 6,
      ),
    ),
  ),
  18 => 
  array (
    'table' => 'umami_field_state',
    'entity' => 'XoopsModules\\Umami\\Modern\\UmamiFieldStateEntity',
    'schema' => 'XoopsModules\\Umami\\Modern\\UmamiFieldStateSchema',
    'repository' => 'XoopsModules\\Umami\\Modern\\UmamiFieldStateRepository',
    'handler' => 'XoopsModules\\Umami\\Modern\\BridgedUmamiFieldStateHandler',
    'rows' => 
    array (
      0 => 
      array (
        'id' => 1,
        'module' => 'sample-module',
        'entity' => 'sample-entity',
        'entity_id' => 4,
        'locale' => 'sample-locale',
        'field' => 'sample-field',
        'delta' => 7,
        'revision_id' => 8,
        'value_hash' => 'sample-value_hash',
        'source_locale' => NULL,
        'source_revision_id' => NULL,
        'source_hash' => NULL,
        'origin' => 'sample-origin',
        'reviewed_by' => NULL,
        'reviewed_at' => NULL,
        'override_by' => NULL,
        'override_at' => NULL,
        'override_hash' => NULL,
      ),
      1 => 
      array (
        'id' => 1,
        'module' => 'sample-module',
        'entity' => 'sample-entity',
        'entity_id' => 4,
        'locale' => 'sample-locale',
        'field' => 'sample-field',
        'delta' => 7,
        'revision_id' => 8,
        'value_hash' => 'sample-value_hash',
        'source_locale' => 'sample-source_locale',
        'source_revision_id' => 11,
        'source_hash' => 'sample-source_hash',
        'origin' => 'sample-origin',
        'reviewed_by' => 14,
        'reviewed_at' => 15,
        'override_by' => 16,
        'override_at' => 17,
        'override_hash' => 'sample-override_hash',
      ),
    ),
  ),
  19 => 
  array (
    'table' => 'umami_translation_memory',
    'entity' => 'XoopsModules\\Umami\\Modern\\UmamiTranslationMemoryEntity',
    'schema' => 'XoopsModules\\Umami\\Modern\\UmamiTranslationMemorySchema',
    'repository' => 'XoopsModules\\Umami\\Modern\\UmamiTranslationMemoryRepository',
    'handler' => 'XoopsModules\\Umami\\Modern\\BridgedUmamiTranslationMemoryHandler',
    'rows' => 
    array (
      0 => 
      array (
        'id' => 1,
        'source_locale' => 'sample-source_locale',
        'target_locale' => 'sample-target_locale',
        'domain' => 'sample-domain',
        'source_hash' => 'sample-source_hash',
        'source_text' => 'sample-source_text',
        'target_text' => 'sample-target_text',
        'origin' => 'sample-origin',
        'reviewed_by' => 9,
        'reviewed_at' => 10,
      ),
      1 => 
      array (
        'id' => 1,
        'source_locale' => 'sample-source_locale',
        'target_locale' => 'sample-target_locale',
        'domain' => 'sample-domain',
        'source_hash' => 'sample-source_hash',
        'source_text' => 'sample-source_text',
        'target_text' => 'sample-target_text',
        'origin' => 'sample-origin',
        'reviewed_by' => 9,
        'reviewed_at' => 10,
      ),
    ),
  ),
  20 => 
  array (
    'table' => 'umami_glossary',
    'entity' => 'XoopsModules\\Umami\\Modern\\UmamiGlossaryEntity',
    'schema' => 'XoopsModules\\Umami\\Modern\\UmamiGlossarySchema',
    'repository' => 'XoopsModules\\Umami\\Modern\\UmamiGlossaryRepository',
    'handler' => 'XoopsModules\\Umami\\Modern\\BridgedUmamiGlossaryHandler',
    'rows' => 
    array (
      0 => 
      array (
        'id' => 1,
        'source_locale' => 'sample-source_locale',
        'term' => 'sample-term',
        'target_locale' => NULL,
        'translation' => NULL,
      ),
      1 => 
      array (
        'id' => 1,
        'source_locale' => 'sample-source_locale',
        'term' => 'sample-term',
        'target_locale' => 'sample-target_locale',
        'translation' => 'sample-translation',
      ),
    ),
  ),
  21 => 
  array (
    'table' => 'umami_slug',
    'entity' => 'XoopsModules\\Umami\\Modern\\UmamiSlugEntity',
    'schema' => 'XoopsModules\\Umami\\Modern\\UmamiSlugSchema',
    'repository' => 'XoopsModules\\Umami\\Modern\\UmamiSlugRepository',
    'handler' => 'XoopsModules\\Umami\\Modern\\BridgedUmamiSlugHandler',
    'rows' => 
    array (
      0 => 
      array (
        'id' => 1,
        'slug' => 'sample-slug',
        'module' => 'sample-module',
        'entity_type' => 'sample-entity_type',
        'entity_id' => 5,
        'locale' => 'sample-locale',
        'is_canonical' => 7,
        'created_at' => 8,
      ),
      1 => 
      array (
        'id' => 1,
        'slug' => 'sample-slug',
        'module' => 'sample-module',
        'entity_type' => 'sample-entity_type',
        'entity_id' => 5,
        'locale' => 'sample-locale',
        'is_canonical' => 7,
        'created_at' => 8,
      ),
    ),
  ),
  22 => 
  array (
    'table' => 'umami_workflow_log',
    'entity' => 'XoopsModules\\Umami\\Modern\\UmamiWorkflowLogEntity',
    'schema' => 'XoopsModules\\Umami\\Modern\\UmamiWorkflowLogSchema',
    'repository' => 'XoopsModules\\Umami\\Modern\\UmamiWorkflowLogRepository',
    'handler' => 'XoopsModules\\Umami\\Modern\\BridgedUmamiWorkflowLogHandler',
    'rows' => 
    array (
      0 => 
      array (
        'id' => 1,
        'module' => 'sample-module',
        'entity' => 'sample-entity',
        'entity_id' => 4,
        'locale' => 'sample-locale',
        'revision_id' => 6,
        'from_state' => 'sample-from_state',
        'to_state' => 'sample-to_state',
        'actor_id' => 9,
        'created_at' => 10,
      ),
      1 => 
      array (
        'id' => 1,
        'module' => 'sample-module',
        'entity' => 'sample-entity',
        'entity_id' => 4,
        'locale' => 'sample-locale',
        'revision_id' => 6,
        'from_state' => 'sample-from_state',
        'to_state' => 'sample-to_state',
        'actor_id' => 9,
        'created_at' => 10,
      ),
    ),
  ),
);
    }
}
