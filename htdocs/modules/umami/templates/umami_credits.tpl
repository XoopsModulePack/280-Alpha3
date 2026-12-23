<div class="umami" lang="<{$umami_locale|escape:'html'}>" dir="<{$umami_dir|escape:'html'}>">
  <{include file='db:umami_nav.tpl'}>
  <main id="umami-main" class="umami-section">
    <header class="umami-pagehead"><p class="umami-eyebrow"><{$umami_labels.magazine|escape}></p><h1><{$umami_labels.credits|escape}></h1><p><{$umami_labels.credits_intro|escape}></p></header>
    <div class="umami-credits">
      <{foreach item=image from=$credits}><article class="umami-credit"><img src="<{$image.image_url|escape:'html'}>"<{if $image.image_srcset}> srcset="<{$image.image_srcset|escape:'html'}>" sizes="(max-width: 700px) 100vw, (max-width: 1100px) 50vw, 33vw"<{/if}> width="<{$image.image_width}>" height="<{$image.image_height}>" alt="<{$image.image_alt|escape:'html'}>" loading="lazy" decoding="async"><div><h2><{$image.title|escape}></h2><p><strong><{$umami_labels.creator|escape}>:</strong> <{$image.author_name|escape}></p><p><strong><{$umami_labels.license|escape}>:</strong> <a href="<{$license_url|escape:'html'}>"><{$image.license|escape}></a></p></div></article><{/foreach}>
    </div>
  </main>
  <{if $umami_build_overlay}><aside class="umami-build"><strong><{$umami_labels.build_with|escape}></strong><span><{$umami_labels.build_detail|escape}></span></aside><{/if}>
</div>
