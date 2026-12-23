<{if $block.items}><ol class="umami-block umami-block--latest"><{foreach item=item from=$block.items}><li><a href="<{$item.url|escape:'html'}>"><{$item.title|escape}></a></li><{/foreach}></ol><{/if}>
