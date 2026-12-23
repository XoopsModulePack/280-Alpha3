<{if $block.items}><nav class="umami-block umami-block--links"><{foreach item=item from=$block.items}><a href="<{$item.url|escape:'html'}>"><{$item.name|escape}></a><{/foreach}></nav><{/if}>
