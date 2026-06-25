<script type="text/javascript">
{literal}
var attribut_values = new Array();
{/literal}
{foreach from=$images key=id item=image}
attribut_values[{$image.id}] = '{$image.big}';
{/foreach}
{literal}
function changeImage(value_id)
{
	$('bigimage').src = attribut_values[value_id];
}

function validate()
{
	if (1 > {/literal}{$product->stock|default:'0'}{literal})
	{
		alert("Desole mais ce produit n'est pas disponible");
		return false;
	}
	return true;
}
{/literal}
</script>
<strong>{$product->name}</strong>
<br/><br/>
<h2>{if $label->picture}<img src="{$smarty.const.C_URL_THUMBS}/{$label->picture}" alt="{$label->name}" align="middle" />{/if} <p>{$product->name} {if $color}- {$color}{/if}</p></h2>
<form method="post" action="action" onsubmit="return validate()">
<input type="hidden" name="op" value="browse" />
<input type="hidden" name="action" value="dodiscountproduct" />
<input type="hidden" name="code" value="{$smarty.request.code}" />
<input type="hidden" name="color" value="{$color}" />
<input type="hidden" name="stock_id" value="{$stock_id}" />

<table border="0" cellpadding="0" cellspacing="0" class="prod_details">
 <tr>
  <td height="270" valign="top"><img src="{if count($images)}{$images[0].big}{else}images/noimagebig.jpg{/if}"  id="bigimage" /></td>
  <td width="232" valign="top">
		<p>Prix: <span class="redsmall"><strike>{$product->price}&euro;</strike></span> <span class="redbig" style="text-decoration:none">0 &euro; (code avantage)</span></p>
		<p style="margin-bottom:10px;">Stoc: <strong>{$product->stock}</strong></p>
		<p><strong>Choissir les characteristiques: </strong></p>
		{foreach from=$attributs key=attribut item=value_ar}
		<p style="margin-bottom:7px;">
		<select name="{$attribut|lower}" id="{$attribut|lower}">
				{foreach from=$value_ar item=value}
				<option value="{$value.value}" id="o{$value.id}" {if $value.value eq $color}selected{/if}>{$value.value}</option>
				{/foreach}
				</select> {$attribut}</p>
		{/foreach}
		
		<p style="margin-bottom:15px;"><input type="submit" name="submit" class="imp7" onfocus="this.blur()" value="Ajouter au panier" /></p>
		<p class="zoom">{if count($images)}Visualiser produit (cliquez pour agrandir){/if}</p>
		<p>
			{foreach from=$images key=id item=image}
			<a href="javascript:void(0);" onclick="popup('{$smarty.const.C_URL_PHOTOS}{$image.picture}', '{$image.size[0]}', '{$image.size[1]}')" onmouseover="changeImage('{$image.id}')"><img src="{$smarty.const.C_URL_THUMBS_SMALL}/{$image.picture}" border="0" /></a>
			{/foreach}
		</p>
  </td>
 </tr>
 <tr>
  <td height="25" colspan="2">&nbsp;</td>
 </tr>
 <tr>
  <td height="25" colspan="2" bgcolor="#F5F5F5" style="padding-left:10px;"><strong>Description</strong></td>
 </tr>
 <tr>
  <td colspan="2"><p class="desc">{$product->description}</p></td>
 </tr>
 <tr>
 <td height="25" colspan="2" bgcolor="#F5F5F5" style="padding-left:10px;">
 	<strong>Autres informations  {if $product->video}| D&eacute;mo vid&eacute;o{/if}</strong></td>
 </tr>
 <tr>
	  <td colspan="2">
  			<ul>
  				{if $product->video}<li><a href="{$smarty.const.C_URL_PHOTOS}{$product->video}" target="_blank">D&eacute;mo vid&eacute;o</a></li>{/if}
  				<li><a href="{$label->url}">{$label->url}</a></li>
			</ul>
	</td>
 </tr>
 <tr>
  	<td height="25" colspan="2" bgcolor="#F5F5F5" style="padding-left:10px;"><strong>Vente Crois&eacute;e</strong></td>
 </tr>
 <tr>
  <td colspan="2">
  		
  		{foreach from=$associations item=item}
		<div class="prod_3">
			<a href="{dispatcher->get_friendly_url type='product' id=$item.id orderby=$item.color}" title="{$item.name}" onfocus="this.blur()">
				<img src="{if $item.picture}{$smarty.const.C_URL_THUMBS_SMALL}/{$item.picture}{else}images/noimage_5050.jpg{/if}" alt="{$item.name}" border="0" />
			</a>
			<p><a href="{dispatcher->get_friendly_url type='product' id=$item.id orderby=$item.color}" title="{$item.name}">{$item.name}{if $item.color}-{$item.color}{/if}</a></p>
		</div>
		{/foreach}
  </td>
 </tr>
</table>
</form>
