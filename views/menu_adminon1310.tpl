{foreach from=$menu item=menu_categ}

	<ul style="padding: 0px; margin: 0px; margin-left: 15px" id="navigation" class="nav-main">
		<li style=" text-align:left"><a href="?op=adminlogin&action=postlogin"> Ma page </a></li>
        {foreach from=$menu_categ.items item=menu_item}
		<li class="list" style=" text-align:left"><a href="{$menu_item[1]}" {if $menu_item[2]}onclick="alert('Momentan indisponible'); return false;"{/if}>{$menu_item[0]}</a>

<!--<ul class="nav-sub">
<li><a href="#">Themes</a></li>
<li><a href="#">HTML5</a></li>
<li><a href="#">CSS3</a></li>
<li><a href="#">JQuery</a></li>

	</ul>
-->
</li>


		{/foreach}
	</ul>
{/foreach}
