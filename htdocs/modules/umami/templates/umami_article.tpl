<div class="umami umami--detail umami--article" lang="<{$umami_locale|escape:'html'}>" dir="<{$umami_dir|escape:'html'}>">
  <{include file='db:umami_nav.tpl'}>
  <{if $umami_preview}><div class="umami-preview" role="status"><{$umami_labels.preview|escape}></div><{/if}>
  <nav class="umami-breadcrumbs" aria-label="<{$umami_labels.breadcrumbs|escape:'html'}>">
    <ol>
      <li><a href="<{$umami_url|escape:'html'}>/?locale=<{$umami_locale|escape:'url'}>"><{$umami_labels.home|escape}></a></li>
      <li><a href="<{$umami_url|escape:'html'}>/articles.php?locale=<{$umami_locale|escape:'url'}>"><{$umami_labels.articles|escape}></a></li>
      <li aria-current="page"><{$item.title|escape}></li>
    </ol>
  </nav>
  <main id="umami-main" class="umami-detail-layout">
    <article class="umami-node umami-node--article">
      <header class="umami-node__header">
        <h1><{$item.title|escape}></h1>
        <p class="umami-submitted"><{$item.byline|escape}><{if $item.published_date}> <span aria-hidden="true">•</span> <{$item.published_date|escape}><{/if}></p>
        <{if $item.tag_terms}>
          <div class="umami-taxonomy-row"><strong><{$umami_labels.tags|escape}>:</strong><{foreach item=term from=$item.tag_terms}><a href="<{$umami_url|escape:'html'}>/articles.php?locale=<{$umami_locale|escape:'url'}>&amp;term=<{$term.id|escape:'html'}>"><{$term.name|escape}></a><{/foreach}></div>
        <{/if}>
      </header>
      <{if $item.image_url}>
        <img class="umami-node__hero" src="<{$item.image_url|escape:'html'}>"<{if $item.image_srcset}> srcset="<{$item.image_srcset|escape:'html'}>" sizes="(max-width: 959px) 100vw, 820px"<{/if}> width="<{$item.image_width|escape:'html'}>" height="<{$item.image_height|escape:'html'}>" alt="<{$item.image_alt|escape:'html'}>" fetchpriority="high" decoding="async">
      <{/if}>
      <div class="umami-node__body"><{$item.body}></div>
    </article>
    <{if $related}>
      <aside class="umami-article-aside" aria-labelledby="umami-related-title">
        <h2 id="umami-related-title"><{$umami_labels.more_featured_articles|escape}></h2>
        <div class="umami-article-aside__items">
          <{foreach item=related_item from=$related}>
            <article class="umami-article-card">
              <h3><a href="<{$related_item.url|escape:'html'}>"><{$related_item.title|escape}></a></h3>
              <{if $related_item.image_url}><a class="umami-article-card__image" href="<{$related_item.url|escape:'html'}>" tabindex="-1"><img src="<{$related_item.image_url|escape:'html'}>"<{if $related_item.image_srcset}> srcset="<{$related_item.image_srcset|escape:'html'}>" sizes="280px"<{/if}> width="<{$related_item.image_width|escape:'html'}>" height="<{$related_item.image_height|escape:'html'}>" alt="<{$related_item.image_alt|escape:'html'}>" loading="lazy" decoding="async"></a><{/if}>
              <a class="umami-card-action" href="<{$related_item.url|escape:'html'}>"><{$umami_labels.view_article|escape}> <span aria-hidden="true">›</span></a>
            </article>
          <{/foreach}>
        </div>
      </aside>
    <{/if}>
  </main>
</div>
