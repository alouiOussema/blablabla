{if $ln eq fr}

<!-- Products -->
<table width="774" border="0" cellpadding="5" cellspacing="0" style="margin-left: 6px;">
  <tr>
    <td width="471" colspan="2"><div class="bc"><h1></h1></div></td>
  </tr>


</table>

<div class="cleaner"></div>

{foreach from=$products key=key item=product}

<div class="box1">
<table width="252" border="0" cellpadding="0" cellspacing="7" class="tb1">
<form action="action" method="post">
<input type="hidden" name="op" value="browse" />
<input type="hidden" name="action" value="addtocart" />
<input type="hidden" name="id" value="{$product.id}" />
<input type="hidden" name="color" value="{$product.color}" />
<input type="hidden" name="color_id" value="{$product.color_id}" />
  <tr>
    <td colspan="2" align="center"><div class="pic">{if $product.picture}<a href="#" onclick="javascript:popupimage('{if $product.picture}{$smarty.const.C_URL_THUMBS_MEDIUM}/{$product.picture}{else}images/noimage_5050.jpg{/if}','');" title="{$product.name}" onfocus="this.blur();" >{/if}
<img src="{if $product.picture}{$smarty.const.C_URL_THUMBS_SMALL}/{$product.picture}{else}images/noimage_5050.jpg{/if}"  alt="{if $product.alt}{$product.alt}{else}{$product.name}{/if}"  height="80" title="{if $product.alt}{$product.alt}{else}{$product.name}{/if}" width="180"  border="0"/>{if $product.picture}</a>{/if}</div></td>
  </tr>
  <tr>
    <td colspan="2" align="center"><span><strong><a href="{dispatcher->get_friendly_url type='product' id=$product.id orderby=$product.color}" title="{$product.name}" onfocus="this.blur()">{$product.name}{if $product.color}-{$product.color}{/if}</a></strong></span></td>
  </tr>
  <tr>
    <td colspan="2">{$product.description}</td>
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
</form>
</table>
</div>
{foreachelse}
<div class="prod_1">Pas des produits dans cette cat&eacute;gorie</div>
{/foreach}
	{if $show_pagination}{$pagination}{/if}
<!--
{foreach from=$products key=key item=product}
<div class="prod_1">
<a href="{dispatcher->get_friendly_url type='product' id=$product.id orderby=$product.color}" title="{$product.name}" onfocus="this.blur()"><img src="{if $product.picture}{$smarty.const.C_URL_THUMBS}/{$product.picture}{else}images/noimage.jpg{/if}" alt="{if $product.alt}{$product.alt}{else}{$product.name}{/if}" title="{if $product.alt}{$product.alt}{else}{$product.name}{/if}"  ></a>
<a href="{dispatcher->get_friendly_url type='product' id=$product.id orderby=$product.color}" title="{$product.name}" onfocus="this.blur()">{$product.name}{if $product.color}-{$product.color}{/if}</a>
<p>Prix : {if $product.promoprice}<span class="redsmall" >{$product.price}&euro;</span> <span class="redbig" style="text-decoration:none;" >{$product.promoprice}&euro;</span>{else}<span class="redbig" style="text-decoration:none">{$product.price}&euro;</span>{/if}</p>
</div>
{if ($key+1)%3 eq 0}<div class="cleaner"></div>{/if}
{foreachelse}
<div  align="center">Pas des produits resultats</div>
{/foreach}
<div class="cleaner"></div>-->

{else}






<!-- Products -->
<table width="774" border="0" cellpadding="5" cellspacing="0" style="margin-left: 6px;">
  <tr>
    <td width="471" colspan="2"><div class="bc"><h1></h1></div></td>
  </tr>


</table>

<div class="cleaner"></div>

{foreach from=$products key=key item=product}

<div class="box1">
<table width="252" border="0" cellpadding="0" cellspacing="7" class="tb1">
<form action="action" method="post">
<input type="hidden" name="op" value="browse" />
<input type="hidden" name="action" value="addtocart" />
<input type="hidden" name="id" value="{$product.id}" />
<input type="hidden" name="color" value="{$product.color}" />
<input type="hidden" name="color_id" value="{$product.color_id}" />
  <tr>
    <td colspan="2" align="center"><div class="pic">{if $product.picture}<a href="#" onclick="javascript:popupimage('{if $product.picture}{$smarty.const.C_URL_THUMBS_MEDIUM}/{$product.picture}{else}images/noimage_5050.jpg{/if}','');" title="{$product.name}" onfocus="this.blur();" >{/if}
<img src="{if $product.picture}{$smarty.const.C_URL_THUMBS_SMALL}/{$product.picture}{else}images/noimage_5050.jpg{/if}"  alt="{if $product.alt}{$product.alt}{else}{$product.name_en}{/if}"  height="80" title="{if $product.alt}{$product.alt}{else}{$product.name_en}{/if}" width="180"  border="0"/>{if $product.picture}</a>{/if}</div></td>
  </tr>
  <tr>
    <td colspan="2" align="center"><span><strong><a href="{dispatcher->get_friendly_url type='product' id=$product.id orderby=$product.color}" title="{$product.name}" onfocus="this.blur()">{$product.name_en}{if $product.color}-{$product.color}{/if}</a></strong></span></td>
  </tr>
  <tr>
    <td colspan="2">{$product.description_en}</td>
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
    </table></td><td align="center" valign="top">{if $product.ventep}<img src="images/privilege_sale.gif" alt="Privilege sale" />{/if}</td></tr>
  <tr>
  <td colspan="2" align="center">{$product.promoprice} {if $product.promoprice}<span style="text-decoration:line-through;">{$product.price} &euro;</span> <span>{$product.promoprice} &euro;</span>{else}<span style="text-decoration:none">{$product.price} &euro;</span>{/if}</td>
  </tr>
  <tr>
    <td colspan="2" align="center"><input type="submit" name="Submit" value="Add to the basket" title="Add to the basket" class="butt" style="width: 125px; margin-left: 53px;" /></td>
  </tr>
</form>
</table>
</div>
{foreachelse}
<div class="prod_1">No products in this category</div>
{/foreach}
	{if $show_pagination}{$pagination}{/if}
<!--
{foreach from=$products key=key item=product}
<div class="prod_1">
<a href="{dispatcher->get_friendly_url type='product' id=$product.id orderby=$product.color}" title="{$product.name_en}" onfocus="this.blur()"><img src="{if $product.picture}{$smarty.const.C_URL_THUMBS}/{$product.picture}{else}images/noimage.jpg{/if}" alt="{if $product.alt}{$product.alt}{else}{$product.name}{/if}" title="{if $product.alt}{$product.alt}{else}{$product.name}{/if}"  ></a>
<a href="{dispatcher->get_friendly_url type='product' id=$product.id orderby=$product.color}" title="{$product.name}" onfocus="this.blur()">{$product.name_en}{if $product.color}-{$product.color}{/if}</a>
<p>Prix : {if $product.promoprice}<span class="redsmall" >{$product.price}&euro;</span> <span class="redbig" style="text-decoration:none;" >{$product.promoprice}&euro;</span>{else}<span class="redbig" style="text-decoration:none">{$product.price}&euro;</span>{/if}</p>
</div>
{if ($key+1)%3 eq 0}<div class="cleaner"></div>{/if}
{foreachelse}
<div  align="center">No resultats products</div>
{/foreach}
<div class="cleaner"></div>
--> {/if}
