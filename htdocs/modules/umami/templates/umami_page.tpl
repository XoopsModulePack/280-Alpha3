<div class="umami" lang="<{$umami_locale|escape:'html'}>" dir="<{$umami_dir|escape:'html'}>">
  <{include file='db:umami_nav.tpl'}>
  <{if $umami_preview}><div class="umami-preview" role="status"><{$umami_labels.preview|escape}></div><{/if}>
  <main id="umami-main"><article class="umami-page"><header class="umami-pagehead"><p class="umami-eyebrow"><{$umami_labels.magazine|escape}></p><h1><{$item.title|escape}></h1><{if $item.summary}><p class="umami-lead"><{$item.summary|escape}></p><{/if}></header><div class="umami-prose"><{$item.body}></div></article></main>
  <{if $umami_build_overlay}><aside class="umami-build"><strong><{$umami_labels.build_with|escape}></strong><span><{$umami_labels.build_detail|escape}></span></aside><{/if}>
</div>
