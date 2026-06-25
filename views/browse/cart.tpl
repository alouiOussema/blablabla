<script type="text/javascript">
{literal}

function changeOrdBy(sel)
{



	window.location='{/literal}{$smarty.request.url}?ordby=' + sel.value+'{literal}';
	

}
{/literal}
</script>
{if $ln eq fr}
<form action="action" method="post">
<input type="hidden" name="op" value="browse" />
<input type="hidden" name="action" value="discountcode" />
<table width="774" border="0" cellpadding="5" cellspacing="0" style="margin-left: 6px;">
  <tr>
    <td width="471"><a href="accueil.html" title="Accueil" onfocus="this.blur()" class="lien">Accueil</a> &raquo; Panier</td>
	<td width="138" align="right">Filtre de classement:</td>
    <td width="135"><select name="ordby" class="dropdown_2" onchange="changeOrdBy(this);">
		<option value="par_prix_asc" {if $ordby eq 'par_prix_asc'}selected{/if}>par prix asc</option>
	
		<option value="par_prix_desc" {if $ordby eq 'par_prix_desc'}selected{/if}>par prix desc</option>
		
		</select></td>
  </tr>
</table>


<table width="650" border="0" cellpadding="7" cellspacing="0" style="margin-left: 65px; margin-top: 20px;">
  <tr>
    <td align="center" bgcolor="#E9E9E9"><span>Libelle</span></td>
    <td align="center" bgcolor="#E9E9E9"><span>Photo</span></td>
    <td align="center" bgcolor="#E9E9E9"><span>Prix</span></td>
    <td align="center" bgcolor="#E9E9E9"><span>Qte.</span></td>
    <td align="center" bgcolor="#E9E9E9"><span>Total</span></td>
    <td align="center" bgcolor="#E9E9E9">&nbsp;</td>
  </tr>
{foreach from=$cart->items item=item}
  <tr>
    <td align="center" style="border-bottom: #ccc solid 1px; border-right: #ccc solid 1px; border-left: #ccc solid 1px;"><span><strong>{$item->product_name}</strong></span></td>
    <td align="center" style="border-bottom: #ccc solid 1px; border-right: #ccc solid 1px;"><div class="pic"><img src="{if $item->picture}{$smarty.const.C_URL_THUMBS_LIST}/{$item->picture}{else}images/noimage_5050.jpg{/if}" alt="Produit 1" width="135" height="60" /></div></td>
    <td align="center" style="border-bottom: #ccc solid 1px; border-right: #ccc solid 1px;">{$item->product_price|default:'0'}</td>
    <td align="center" style="border-bottom: #ccc solid 1px; border-right: #ccc solid 1px;"><a href="{dispatcher->get_url op='browse' action='decrease_item'  id=$item->id}" title="" onfocus="this.blur()" class="lien" style="font-size:16px; text-decoration: none; visibility: {if $item->quantity > 1 and !$item->is_gift}visible{else}hidden{/if};">&laquo;</a> 
      <input name="textfield" type="text" class="inp1" style="width: 30px;" value="{$item->quantity}" /> {if !$item->is_gift}<a href="{dispatcher->get_url op='browse' action='increase_item' id=$item->id}" title="Suprimer" onfocus="this.blur()" class="lien" style="font-size:16px; text-decoration: none;">&raquo;</a>{/if}</td>
    <td align="center" style="border-bottom: #ccc solid 1px; border-right: #ccc solid 1px;">{$item->total_price}</td>
    <td align="center" style="border-bottom: #ccc solid 1px; border-right: #ccc solid 1px;"><a href="{dispatcher->get_url op='browse' action='deleteitem' id=$item->id}" title="Suprimer" onfocus="this.blur()" class="lien">Supprimer</a></td>
  </tr>
{foreachelse}
<tr>
	<td colspan="6" style="border-bottom: #ccc solid 1px; border-right: #ccc solid 1px; border-left: #ccc solid 1px;">Aucun produit dans le panier</td>
</tr>
{/foreach}
  <tr>
    <td style="border-bottom: #ccc solid 1px; border-right: #ccc solid 1px; border-left: #ccc solid 1px;"><span>Total :</span></td>
    <td colspan="5" align="right" style="border-bottom: #ccc solid 1px; border-right: #ccc solid 1px;"><span>Total : {$cart->price}</span><br />
      <span>Frais de port : {$cart->transport_price|default:'0.00'}</span></td>
    </tr>
  <tr>
    <td colspan="2" style="border-bottom: #ccc solid 1px; border-left: #ccc solid 1px;">Saisissez votre code avantage ou parrainage :
      <input type="text" name="textfield2" class="inp1" /></td>
    <td colspan="3" style="border-bottom: #ccc solid 1px;"><input type="submit" name="code" value="OK" title="OK" class="butt" style="width: 35px;" /></td>
    <td style="border-bottom: #ccc solid 1px; border-right: #ccc solid 1px;">&nbsp;</td>
  </tr>
  <tr>
    <td><input type="button" name="Submit2" value="Continuer mes achats" title="Continuer mes achats" class="butt" style="width: 150px;" onclick="window.location='{dispatcher->get_friendly_url type='category' id=$lastcategory}'" /></td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td align="right">{if count($cart->items)}<input type="button" name="Submit" value="Commander" title="Commander" class="butt" style="width: 90px;" onclick="window.location='commander.html'" />{/if}</td>
  </tr>
</table>

</form>


{else}


<form action="action" method="post">
<input type="hidden" name="op" value="browse" />
<input type="hidden" name="action" value="discountcode" />
<table width="774" border="0" cellpadding="5" cellspacing="0" style="margin-left: 6px;">
  <tr>
    <td width="471"><a href="accueil.html" title="Accueil" onfocus="this.blur()" class="lien">Home</a> &raquo; Basket</td>
	<td width="138" align="right">classment Filter:</td>
    <td width="135"><select name="ordby" class="dropdown_2" onchange="changeOrdBy(this);">
		<option value="par_prix_asc" {if $ordby eq 'par_prix_asc'}selected{/if}>by price asc</option>
	
		<option value="par_prix_desc" {if $ordby eq 'par_prix_desc'}selected{/if}>by price desc</option>
		
		</select></td>
  </tr>
</table>


<table width="650" border="0" cellpadding="7" cellspacing="0" style="margin-left: 65px; margin-top: 20px;">
  <tr>
    <td align="center" bgcolor="#E9E9E9">Lampoon</td>
    <td align="center" bgcolor="#E9E9E9"><span>Picture</span></td>
    <td align="center" bgcolor="#E9E9E9"><span>Price</span></td>
    <td align="center" bgcolor="#E9E9E9"><span>Qte.</span></td>
    <td align="center" bgcolor="#E9E9E9"><span>Total</span></td>
    <td align="center" bgcolor="#E9E9E9">&nbsp;</td>
  </tr>
{foreach from=$cart->items item=item}
  <tr>
    <td align="center" style="border-bottom: #ccc solid 1px; border-right: #ccc solid 1px; border-left: #ccc solid 1px;"><span><strong>{$item->product_name_en}</strong></span></td>
    <td align="center" style="border-bottom: #ccc solid 1px; border-right: #ccc solid 1px;"><div class="pic"><img src="{if $item->picture}{$smarty.const.C_URL_THUMBS_LIST}/{$item->picture}{else}images/noimage_5050.jpg{/if}" alt="Produit 1" width="135" height="60" /></div></td>
    <td align="center" style="border-bottom: #ccc solid 1px; border-right: #ccc solid 1px;">{$item->product_price|default:'0'}</td>
    <td align="center" style="border-bottom: #ccc solid 1px; border-right: #ccc solid 1px;"><a href="{dispatcher->get_url op='browse' action='decrease_item'  id=$item->id}" title="" onfocus="this.blur()" class="lien" style="font-size:16px; text-decoration: none; visibility: {if $item->quantity > 1 and !$item->is_gift}visible{else}hidden{/if};">&laquo;</a> 
      <input name="textfield" type="text" class="inp1" style="width: 30px;" value="{$item->quantity}" /> {if !$item->is_gift}<a href="{dispatcher->get_url op='browse' action='increase_item' id=$item->id}" title="Suprimer" onfocus="this.blur()" class="lien" style="font-size:16px; text-decoration: none;">&raquo;</a>{/if}</td>
    <td align="center" style="border-bottom: #ccc solid 1px; border-right: #ccc solid 1px;">{$item->total_price}</td>
    <td align="center" style="border-bottom: #ccc solid 1px; border-right: #ccc solid 1px;"><a href="{dispatcher->get_url op='browse' action='deleteitem' id=$item->id}" title="Suprimer" onfocus="this.blur()" class="lien">delete</a></td>
  </tr>
{foreachelse}
<tr>
	<td colspan="6" style="border-bottom: #ccc solid 1px; border-right: #ccc solid 1px; border-left: #ccc solid 1px;">No products in this Basket</td>
</tr>
{/foreach}
  <tr>
    <td style="border-bottom: #ccc solid 1px; border-right: #ccc solid 1px; border-left: #ccc solid 1px;"><span>Total :</span></td>
    <td colspan="5" align="right" style="border-bottom: #ccc solid 1px; border-right: #ccc solid 1px;"><span>Total : {$cart->price}</span><br />
      <span>Postal charges : {$cart->transport_price|default:'0.00'}</span></td>
    </tr>
  <tr>
    <td colspan="2" style="border-bottom: #ccc solid 1px; border-left: #ccc solid 1px;">Seize your code favor or sponsoring :
      <input type="text" name="textfield2" class="inp1" /></td>
    <td colspan="3" style="border-bottom: #ccc solid 1px;"><input type="submit" name="code" value="OK" title="OK" class="butt" style="width: 35px;" /></td>
    <td style="border-bottom: #ccc solid 1px; border-right: #ccc solid 1px;">&nbsp;</td>
  </tr>
  <tr>
    <td><input type="button" name="Submit2" value="Continue my purchases" title="Continue my purchases" class="butt" style="width: 150px;" onclick="window.location='{dispatcher->get_friendly_url type='category' id=$lastcategory}'" /></td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td align="right">{if count($cart->items)}<input type="button" name="Submit" value="Command" title="Command" class="butt" style="width: 90px;" onclick="window.location='commander.html'" />{/if}</td>
  </tr>
</table>

</form>

{/if}