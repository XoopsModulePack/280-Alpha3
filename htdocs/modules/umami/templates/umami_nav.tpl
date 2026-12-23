<header class="umami-header">
  <div class="umami-header__utility">
    <div class="umami-header__languages" aria-label="<{$umami_labels.language|escape:'html'}>">
      <{foreach item=language from=$umami_languages}>
        <a href="<{$language.url|escape:'html'}>" lang="<{$language.locale|escape:'html'}>" hreflang="<{$language.locale|escape:'html'}>"<{if $language.active}> aria-current="page"<{/if}>><{$language.label|escape}></a>
      <{/foreach}>
    </div>
    <form class="umami-header__search" action="<{$umami_url|escape:'html'}>/search.php" method="get" role="search">
      <input type="hidden" name="locale" value="<{$umami_locale|escape:'html'}>">
      <label class="umami-sr-only" for="umami-search"><{$umami_labels.search|escape}></label>
      <span aria-hidden="true" class="umami-header__search-icon"></span>
      <input id="umami-search" type="search" name="q" placeholder="<{$umami_labels.search_placeholder|escape:'html'}>">
      <button type="submit"><{$umami_labels.search|escape}></button>
    </form>
    <a class="umami-header__account" href="<{$umami_account.url|escape:'html'}>"><{$umami_account.label|escape}></a>
  </div>
  <div class="umami-header__masthead">
    <a class="umami-logo" href="<{$umami_url|escape:'html'}>/?locale=<{$umami_locale|escape:'url'}>" aria-label="<{$umami_labels.magazine|escape:'html'}>">
      <img src="<{$umami_url|escape:'html'}>/assets/images/logo.svg" width="220" height="92" alt="<{$umami_labels.magazine|escape:'html'}>">
    </a>
    <button class="umami-nav__toggle" type="button" aria-expanded="false" aria-controls="umami-navigation"><span class="umami-sr-only"><{$umami_labels.menu|escape}></span><span aria-hidden="true">☰</span></button>
    <nav class="umami-primary-nav" id="umami-navigation" aria-label="<{$umami_labels.menu|escape:'html'}>">
      <a href="<{$umami_url|escape:'html'}>/?locale=<{$umami_locale|escape:'url'}>"><{$umami_labels.home|escape}></a>
      <a href="<{$umami_url|escape:'html'}>/articles.php?locale=<{$umami_locale|escape:'url'}>"><{$umami_labels.articles|escape}></a>
      <a href="<{$umami_url|escape:'html'}>/recipes.php?locale=<{$umami_locale|escape:'url'}>"><{$umami_labels.recipes|escape}></a>
    </nav>
  </div>
</header>
