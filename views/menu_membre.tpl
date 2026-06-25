{foreach from=$menu item=menu_categ}
<div class="category" style=" margin-bottom: 0px; height: 10px"><p>{$menu_categ.title}</p>
	
</div>
	<ul style="padding: 0px; margin: 0px; margin-left: 15px">
    		{if $type!=0}<li style=" text-align:left"><a href="?op=manageproducts&action=interfacee&id={$commercial_id}&commercial_id={$commercial_id}"> Retour </a></li>{/if}

		{foreach from=$menu_categ.items item=menu_item}
		<li style=" text-align:left"><a href="{$menu_item[1]}" {if $menu_item[2]}onclick="alert('Momentan indisponible'); return false;"{/if}>{$menu_item[0]}</a></li>
		{/foreach}
	</ul>
{/foreach}