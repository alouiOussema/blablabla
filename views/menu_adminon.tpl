{foreach from=$menu item=menu_categ}

	<ul style="padding: 0px; margin: 0px; margin-left: 15px;" id="navigation" class="nav-main">
		<li style=" text-align:left"><a href="?op=adminlogin&action=postlogin"> Ma page </a></li>
        {foreach from=$menu_categ.items item=menu_item}
		<li class="list" style=" text-align:left"><a href="{$menu_item[1]}" {if $menu_item[2]}onclick="alert('Momentan indisponible'); return false;"{/if}>{$menu_item[0]}</a>
		{if $menu_item[0]=="<B >Clients</B>"}
		<ul style="width:200px;" class="nav-sub">
		{foreach from=$rdv_list item=cat}
		<li><a href="?op=managerdvlists&action=listingcv&id={$cat.id}">{$cat.name}</a></li>
		{/foreach}
		</ul>
		{/if}
		{if $menu_item[0]=="<B >Configuration</B>"}
		<ul style="width:170px;" class="nav-sub">
		<li><a href="?op=managerdvlists">Gestion des clients</a></li>
		<li><a href="?op=managepermission">Gestion des roles</a></li>
		<li><a href="?op=managegroupes">Gestion des groupes</a></li>
		<li><a href="?op=managetype_vente">Gestion type de vente</a></li>
		<li><a href="?op=managedesignations">Gestion des d&eacute;signations</a></li>
			<li><a href="?op=manageentreprises">Gestion des Entreprises</a></li>
		<li><a href="?op=managesignatures">Gestion des signatures</a></li>
		<li><a href="?op=managefactures&action=add_nextNumber">Num&eacute;ro du facture</a></li>
		</ul>
		{/if}
	

</li>



		{/foreach}
		<!--<li style=" text-align:left"><a href="#"> Configuration </a>

		<ul style="width:200px;"class="nav-sub">
		<li><a href="?op=managerdvlists">Gestion des clients</a></li>
		<li><a href="?op=managepermission">Gestion des roles</a></li>
		<li><a href="?op=managetype_vente">Gestion type de vente</a></li>
		</ul>

</li>
-->
	</ul>
{/foreach}
