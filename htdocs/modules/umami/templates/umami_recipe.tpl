<div class="umami umami--detail umami--recipe" lang="<{$umami_locale|escape:'html'}>" dir="<{$umami_dir|escape:'html'}>">
  <{include file='db:umami_nav.tpl'}>
  <{if $umami_preview}><div class="umami-preview" role="status"><{$umami_labels.preview|escape}></div><{/if}>
  <nav class="umami-breadcrumbs" aria-label="<{$umami_labels.breadcrumbs|escape:'html'}>">
    <ol>
      <li><a href="<{$umami_url|escape:'html'}>/?locale=<{$umami_locale|escape:'url'}>"><{$umami_labels.home|escape}></a></li>
      <li><a href="<{$umami_url|escape:'html'}>/recipes.php?locale=<{$umami_locale|escape:'url'}>"><{$umami_labels.recipes|escape}></a></li>
      <li aria-current="page"><{$item.title|escape}></li>
    </ol>
  </nav>
  <main id="umami-main" class="umami-recipe-shell">
    <article class="umami-node umami-node--recipe">
      <header class="umami-node__header">
        <h1><{$item.title|escape}></h1>
        <{if $item.category_terms}><div class="umami-taxonomy-row"><strong><{$umami_labels.recipe_category|escape}>:</strong><{foreach item=term from=$item.category_terms}><a href="<{$umami_url|escape:'html'}>/recipes.php?locale=<{$umami_locale|escape:'url'}>&amp;term=<{$term.id|escape:'html'}>"><{$term.name|escape}></a><{/foreach}></div><{/if}>
        <{if $item.tag_terms}><div class="umami-taxonomy-row"><strong><{$umami_labels.tags|escape}>:</strong><{foreach item=term from=$item.tag_terms}><a href="<{$umami_url|escape:'html'}>/recipes.php?locale=<{$umami_locale|escape:'url'}>&amp;term=<{$term.id|escape:'html'}>"><{$term.name|escape}></a><{/foreach}></div><{/if}>
        <p class="umami-recipe-summary"><{$item.summary|escape}></p>
      </header>
      <div class="umami-recipe-overview">
        <{if $item.image_url}><img class="umami-recipe-overview__image" src="<{$item.image_url|escape:'html'}>"<{if $item.image_srcset}> srcset="<{$item.image_srcset|escape:'html'}>" sizes="(max-width: 767px) 100vw, 540px"<{/if}> width="<{$item.image_width|escape:'html'}>" height="<{$item.image_height|escape:'html'}>" alt="<{$item.image_alt|escape:'html'}>" fetchpriority="high" decoding="async"><{/if}>
        <dl class="umami-recipe-badges">
          <div><img src="<{$umami_url|escape:'html'}>/assets/images/icons/knife.svg" width="56" height="56" alt=""><span><dt><{$umami_labels.prep_time|escape}>:</dt><dd><{$item.recipe.preparation_time|escape}> <{$umami_labels.minutes|escape}></dd></span></div>
          <div><img src="<{$umami_url|escape:'html'}>/assets/images/icons/timer.svg" width="56" height="56" alt=""><span><dt><{$umami_labels.cook_time|escape}>:</dt><dd><{$item.recipe.cooking_time|escape}> <{$umami_labels.minutes|escape}></dd></span></div>
          <div><img src="<{$umami_url|escape:'html'}>/assets/images/icons/serves.svg" width="56" height="56" alt=""><span><dt><{$umami_labels.servings|escape}>:</dt><dd><{$item.recipe.servings|escape}></dd></span></div>
          <div><img src="<{$umami_url|escape:'html'}>/assets/images/icons/difficulty.svg" width="56" height="56" alt=""><span><dt><{$umami_labels.difficulty|escape}>:</dt><dd><{$item.recipe.difficulty_label|escape}></dd></span></div>
        </dl>
      </div>
      <div class="umami-recipe-content">
        <section class="umami-recipe-ingredients">
          <h2><{$umami_labels.ingredients|escape}></h2>
          <ul><{foreach item=ingredient from=$item.ingredients}><li><{$ingredient.text|escape}></li><{/foreach}></ul>
        </section>
        <section class="umami-recipe-instructions">
          <h2><{$umami_labels.recipe_instruction|escape}></h2>
          <{$item.instructions}>
          <{if $item.body}><div class="umami-node__body"><{$item.body}></div><{/if}>
        </section>
      </div>
    </article>
    <{if $related}>
      <section class="umami-related-recipes" aria-labelledby="umami-related-recipes-title">
        <h2 id="umami-related-recipes-title"><{$umami_labels.related|escape}></h2>
        <div class="umami-related-recipes__grid"><{foreach item=related_item from=$related}><article><h3><a href="<{$related_item.url|escape:'html'}>"><{$related_item.title|escape}></a></h3><p><{$related_item.summary|escape}></p></article><{/foreach}></div>
      </section>
    <{/if}>
  </main>
</div>
