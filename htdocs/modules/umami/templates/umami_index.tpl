<div class="umami" lang="<{$umami_locale|escape:'html'}>" dir="<{$umami_dir|escape:'html'}>">
  <{include file='db:umami_nav.tpl'}>

  <main id="umami-main">
    <{if $hero}>
      <section class="umami-hero">
        <div class="umami-hero__media"><img src="<{$hero.image_url|escape:'html'}>"<{if $hero.image_srcset}> srcset="<{$hero.image_srcset|escape:'html'}>" sizes="(max-width: 800px) 100vw, 50vw"<{/if}> width="<{$hero.image_width}>" height="<{$hero.image_height}>" alt="" fetchpriority="high" decoding="async"></div>
        <div class="umami-hero__copy">
          <p class="umami-eyebrow"><{$umami_labels.featured|escape}></p>
          <h1><{$hero.title|escape}></h1>
          <p><{$hero.summary|escape}></p>
          <a class="umami-button" href="<{$hero.url|escape:'html'}>"><{$hero.link_label|escape}></a>
        </div>
      </section>
    <{/if}>

    <section class="umami-section">
      <div class="umami-section__heading"><div><p class="umami-eyebrow"><{$umami_labels.fresh|escape}></p><h2><{$umami_labels.recipes|escape}></h2></div><a href="<{$umami_url|escape:'html'}>/recipes.php?locale=<{$umami_locale|escape:'url'}>"><{$umami_labels.all_recipes|escape}> →</a></div>
      <div class="umami-grid umami-grid--3">
        <{foreach item=item from=$recipes}>
          <article class="umami-card">
            <a class="umami-card__image" href="<{$item.url|escape:'html'}>"><img src="<{$item.image_url|escape:'html'}>"<{if $item.image_srcset}> srcset="<{$item.image_srcset|escape:'html'}>" sizes="(max-width: 700px) 100vw, (max-width: 1100px) 50vw, 33vw"<{/if}> width="<{$item.image_width}>" height="<{$item.image_height}>" alt="<{$item.image_alt|escape:'html'}>" loading="lazy" decoding="async"></a>
            <div class="umami-card__body"><p class="umami-card__type"><{$umami_labels.recipes|escape}></p><h3><a href="<{$item.url|escape:'html'}>"><{$item.title|escape}></a></h3><p><{$item.summary|escape}></p><a class="umami-text-link" href="<{$item.url|escape:'html'}>"><{$umami_labels.view_recipe|escape}> →</a></div>
          </article>
        <{/foreach}>
      </div>
    </section>

    <section class="umami-section umami-section--tint">
      <div class="umami-section__heading"><div><p class="umami-eyebrow"><{$umami_labels.collections|escape}></p><h2><{$umami_labels.collections|escape}></h2></div></div>
      <div class="umami-chips">
        <{foreach item=category from=$categories}><a href="<{$umami_url|escape:'html'}>/recipes.php?locale=<{$umami_locale|escape:'url'}>&amp;term=<{$category.id}>"><{$category.name|escape}></a><{/foreach}>
      </div>
    </section>

    <section class="umami-section">
      <div class="umami-section__heading"><div><p class="umami-eyebrow"><{$umami_labels.latest|escape}></p><h2><{$umami_labels.articles|escape}></h2></div><a href="<{$umami_url|escape:'html'}>/articles.php?locale=<{$umami_locale|escape:'url'}>"><{$umami_labels.all_articles|escape}> →</a></div>
      <div class="umami-grid umami-grid--3">
        <{foreach item=item from=$articles}>
          <article class="umami-card umami-card--article">
            <a class="umami-card__image" href="<{$item.url|escape:'html'}>"><img src="<{$item.image_url|escape:'html'}>"<{if $item.image_srcset}> srcset="<{$item.image_srcset|escape:'html'}>" sizes="(max-width: 700px) 100vw, (max-width: 1100px) 50vw, 33vw"<{/if}> width="<{$item.image_width}>" height="<{$item.image_height}>" alt="<{$item.image_alt|escape:'html'}>" loading="lazy" decoding="async"></a>
            <div class="umami-card__body"><h3><a href="<{$item.url|escape:'html'}>"><{$item.title|escape}></a></h3><p><{$item.summary|escape}></p><a class="umami-text-link" href="<{$item.url|escape:'html'}>"><{$umami_labels.read_more|escape}> →</a></div>
          </article>
        <{/foreach}>
      </div>
    </section>

    <{if $footer_promo}>
      <aside class="umami-magazine"><div><p class="umami-eyebrow"><{$umami_labels.magazine|escape}></p><h2><{$footer_promo.title|escape}></h2><p><{$footer_promo.summary|escape}></p><a class="umami-button umami-button--light" href="<{$footer_promo.url|escape:'html'}>"><{$footer_promo.link_label|escape}></a></div><img src="<{$footer_promo.image_url|escape:'html'}>"<{if $footer_promo.image_srcset}> srcset="<{$footer_promo.image_srcset|escape:'html'}>" sizes="(max-width: 800px) 100vw, 50vw"<{/if}> width="<{$footer_promo.image_width}>" height="<{$footer_promo.image_height}>" alt="" loading="lazy" decoding="async"></aside>
    <{/if}>
  </main>

  <{if $umami_build_overlay}><aside class="umami-build"><strong><{$umami_labels.build_with|escape}></strong><span><{$umami_labels.build_detail|escape}></span></aside><{/if}>
</div>
