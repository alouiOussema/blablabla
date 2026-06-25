{foreach from=$menu key=group_name item=group_items}
<h3>{$group_name}</h3>
	{foreach from=$group_items key=key item=menu_item}
		<a href="{$menu_item[1]}">{$menu_item[0]}</a> <br />
	{/foreach}
{/foreach}