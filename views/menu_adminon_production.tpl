



{foreach from=$menu item=menu_categ}

<div class="category" style=" margin-bottom: 0px; height: 10px"><p>{$menu_categ.title}</p>
	</div>
</div>
	<ul style="padding: 0px; margin: 0px; margin-left: 15px">
		{foreach from=$menu_categ.items item=menu_item}
		<li style=" text-align:left"><a href="{$menu_item[1]}" {if $menu_item[2]}onclick="alert('Momentan indisponible'); return false;"{/if}>{$menu_item[0]}</a></li>
		{/foreach}
	</ul>
{/foreach}