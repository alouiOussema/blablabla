
<script type="text/javascript">
{literal}

function changeOrdBy(sel)
{



	window.location='{/literal}{$smarty.request.url}?ordby=' + sel.value+'{literal}';
	

}

{/literal}
</script>
{if $ln eq en}

<table width="774" border="0" cellpadding="5" cellspacing="0" style="margin-left: 6px;">
  <tr>
    <td width="471"><div class="bc"><a href="{$smarty.const.C_SERVER_NAME}" title="Accueil">{if $ln eq en}Home{else}Accueil{/if}</a> : {foreach from=$path item=category}{if $category->id eq $current_category->id}<span>{$category->name_en}</span>{else}<a href="{dispatcher->get_friendly_url id=$category->id type='category'}">{$category->name_en}</a> : {/if}{/foreach}</div>
</td>
	<td width="138" align="right">{if count($products)}classment Filter:{/if}</td>
    <td width="135">{if count($products)}
					<select name="ordby" class="dropdown_2" onchange="changeOrdBy(this);">
		<option value="par_prix_asc" {if $ordby eq 'par_prix_asc'}selected{/if}>by price asc</option>
	
		<option value="par_prix_desc" {if $ordby eq 'par_prix_desc'}selected{/if}>by price desc</option>
	
		</select>{/if}
					</td>
  </tr>
</table>
{foreach from=$products key=key item=product}
<form action="" method="post">
<input type="hidden" name="op" value="browse" />
<input type="hidden" name="action" value="addtocart" />
<input type="hidden" name="lastpage" value="{dispatcher->get_friendly_url id=$current_category->id type='category' page=$page}" />

<div class="box1">
  <table width="252" border="0" cellpadding="0" cellspacing="7" class="tb1">
<input type="hidden" name="id" value="{$product.id}" />

  <tr>
    <td colspan="2" align="center"><div class="pic" >{if $product.picture}<a href="#" onclick="javascript:popupimage('{if $product.picture}{$smarty.const.C_URL_THUMBS_MEDIUM}/{$product.picture}{else}images/noimage_5050.jpg{/if}','');" title="{$product.name}" onfocus="this.blur();" >{/if}
<img src="{if $product.picture}{$smarty.const.C_URL_THUMBS_LIST}/{$product.picture}{else}images/noimage_5050.jpg{/if}"  alt="{if $product.alt}{$product.alt}{else}{$product.name}{/if}"  height="80" title="{if $product.alt}{$product.alt}{else}{$product.name}{/if}" width="180"  border="0"/>{if $product.picture}</a>{/if}
</div></td>
  </tr>
  <tr>
    <td colspan="2" align="center"><span><strong><a href="{dispatcher->get_friendly_url type='product' id=$product.id orderby=$product.color}" title="{$product.name}" onfocus="this.blur()">{$product.name_en} {if $product.color}-{$product.color}{/if}</a></strong></span></td>
  </tr>
  <tr>
    <td colspan="2">{if $ln eq en}{$product.description_en}{else}{$product.description}{/if}</td>
  </tr>
  <tr>
			<td >
  <table border="0">
  {foreach from=$product.attributs key=attribut item=value_ar}
  	{if $attribut|lower eq 'tailles'}
		   {if count($value_ar)}
		   <tr><td><span>Sizes :</span></td>
			<td><select name="{$attribut|lower}" id="{$attribut|lower}" class="inp2" style="width: 45px;">
					{foreach from=$value_ar item=value}
					<option value="{$value.id}" id="o{$value.id}" {if $value.value eq $color}selected{/if}>{$value.value}</option>
					{/foreach}
				</select></td></tr>
		    {/if}
		   {/if}
     {/foreach}
    </table></td><td align="center" valign="top">{if $product.ventep}<img src="images/privilege_sale.gif" alt="Privilege sale privilege" />{/if}</td></tr>
  <tr>
  <td colspan="2" align="center">{$product.promoprice} {if $product.promoprice}<span style="text-decoration:line-through;">{$product.price} &euro;</span> <span>{$product.promoprice} &euro;</span>{else}<span style="text-decoration:none">{$product.price} &euro;</span>{/if}</td>
  </tr>
  <tr>
    <td colspan="2" align="center"><input type="submit" name="Submit" value="Add to the basket" title="Add to the basket" class="butt" style="width: 125px; margin-left: 53px;" /></td>
	
  </tr>
</table>
</div>
</form>
{foreachelse}
<div class="prod_1">&nbsp;&nbsp;No products in this category</div>
{/foreach}
{if $show_pagination}<div id="footer1">

  
{$pagination}

</div>{/if}
</form>

{else}







<table width="774" border="0" cellpadding="5" cellspacing="0" style="margin-left: 6px;">
  <tr>
    <td width="471"><div class="bc"><a href="{$smarty.const.C_SERVER_NAME}" title="Accueil">{if $ln eq en}Home{else}Accueil{/if}</a> : {foreach from=$path item=category}{if $category->id eq $current_category->id}<span>{$category->name}</span>{else}<a href="{dispatcher->get_friendly_url id=$category->id type='category'}">{$category->name}</a> : {/if}{/foreach}</div>
</td>
	<td width="138" align="right">{if count($products)}Filtre de classement:{/if}</td>
    <td width="135">{if count($products)}
					<select name="ordby" class="dropdown_2" onchange="changeOrdBy(this);">
		<option value="par_prix_asc" {if $ordby eq 'par_prix_asc'}selected{/if}>par prix asc</option>
	
		<option value="par_prix_desc" {if $ordby eq 'par_prix_desc'}selected{/if}>par prix desc</option>
	
		</select>{/if}
					</td>
  </tr>
</table>
{foreach from=$products key=key item=product}
<form action="" method="post">
<input type="hidden" name="op" value="browse" />
<input type="hidden" name="action" value="addtocart" />
<input type="hidden" name="lastpage" value="{dispatcher->get_friendly_url id=$current_category->id type='category' page=$page}" />

<div class="box1">
  <table width="252" border="0" cellpadding="0" cellspacing="7" class="tb1">
<input type="hidden" name="id" value="{$product.id}" />

  <tr>
    <td colspan="2" align="center"><div class="pic" >{if $product.picture}<a href="#" onclick="javascript:popupimage('{if $product.picture}{$smarty.const.C_URL_THUMBS_MEDIUM}/{$product.picture}{else}images/noimage_5050.jpg{/if}','');" title="{$product.name}" onfocus="this.blur();" >{/if}
<img src="{if $product.picture}{$smarty.const.C_URL_THUMBS_LIST}/{$product.picture}{else}images/noimage_5050.jpg{/if}"  alt="{if $product.alt}{$product.alt}{else}{$product.name}{/if}"  height="80" title="{if $product.alt}{$product.alt}{else}{$product.name}{/if}" width="180"  border="0"/>{if $product.picture}</a>{/if}
</div></td>
  </tr>
  <tr>
    <td colspan="2" align="center"><span><strong><a href="{dispatcher->get_friendly_url type='product' id=$product.id orderby=$product.color}" title="{$product.name}" onfocus="this.blur()">{$product.name} {if $product.color}-{$product.color}{/if}</a></strong></span></td>
  </tr>
  <tr>
    <td colspan="2">{if $ln eq en}{$product.description_en}{else}{$product.description}{/if}</td>
  </tr>
  <tr>
			<td >
  <table border="0">
  {foreach from=$product.attributs key=attribut item=value_ar}
  	{if $attribut|lower eq 'tailles'}
		   {if count($value_ar)}
		   <tr><td><span>{$attribut} :</span></td>
			<td><select name="{$attribut|lower}" id="{$attribut|lower}" class="inp2" style="width: 45px;">
					{foreach from=$value_ar item=value}
					<option value="{$value.id}" id="o{$value.id}" {if $value.value eq $color}selected{/if}>{$value.value}</option>
					{/foreach}
				</select></td></tr>
		    {/if}
		   {/if}
     {/foreach}
    </table></td><td align="center" valign="top">{if $product.ventep}<img src="images/vente_privilege.gif" alt="Vente privilege" />{/if}</td></tr>
  <tr>
  <td colspan="2" align="center">{$product.promoprice} {if $product.promoprice}<span style="text-decoration:line-through;">{$product.price} &euro;</span> <span>{$product.promoprice} &euro;</span>{else}<span style="text-decoration:none">{$product.price} &euro;</span>{/if}</td>
  </tr>
  <tr>
    <td colspan="2" align="center"><input type="submit" name="Submit" value="Ajouter au panier" title="Ajouter au panier" class="butt" style="width: 125px; margin-left: 53px;" /></td>
  </tr>
</table>
</div>
</form>
{foreachelse}
<div class="prod_1">&nbsp;&nbsp;Pas des produits dans cette cat&eacute;gorie</div>
{/foreach}
{if $show_pagination}<div id="footer1">

  
{$pagination}

</div>{/if}
</form>

{/if}


