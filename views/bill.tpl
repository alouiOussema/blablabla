{if $ln eq fr}
<div align="right"><input type="button" value="Imprimer" onClick="window.print()" /></div>
<table  border="0" align="center" cellpadding="3" cellspacing="1">
 <tr>
  <td ><img src="images/logo_syntax.gif" width="256" height="90" alt="logo" /></td>
  <td  align="center"><span class="title1">FACTURE</span></td>
  <td  valign="bottom">Commande N&deg; : {$order->id}<br />
  Date&nbsp;: {$order->dateadded|date_format:"%d-%m-%Y"}</td>
 </tr>
 <tr>
  <td colspan="3">&nbsp;</td>
 </tr>
 <tr>
  <td ><span class="title2">Codelia-Site Sintax</span><br />
		20 rue Monecove<br />
		F-62370 Nortkerque<br />
		Tél : +33 (0)3 21 35 34 01<br />
		Fax : +33 (0)3 21 34 46 76<br />
		Email : <span class="underline">contact@sintax.fr</span></td>
		<td>&nbsp;</td>
		<td><span class="title2">{$oder->nom} {$order->prenom}</span></td>
 </tr>
 <tr>
  <td colspan="3">&nbsp;</td>
 </tr>
 <tr>
  <td colspan="3">Siret : 33852547000021<br />
		Code APE : 175G<br />
		N°TVA : FR02338525470</td>
 </tr>
 <tr>
  <td colspan="3">&nbsp;</td>
 </tr>
 <tr>
  <td><span class="title2">Adresse de facturation</span></td>
  <td>&nbsp;</td>
  <td align="right"><span class="title2">Adresse de livraison</span></td>
 </tr>
 <tr>
  <td valign="top">{$order->nom} {$order->prenom}<br/>{$order->bill_address}<br />
		{$order->bill_cp} {$order->bill_city}<br />
		{if $order->tel}T&eacute;l&nbsp;:{/if} {$order->tel}</td>
  <td>&nbsp;</td>
  <td align="right" valign="top">{$order->delivery_nom} {$order->delivery_prenom}<br/>{$order->delivery_address}<br />
{$order->delivery_cp} {$order->delivery_city}<br />
</td>
 </tr>
 <tr>
  <td colspan="3">&nbsp;</td>
 </tr>
</table>



<table border="0" cellspacing="1" cellpadding="3">
 <tr>
  <td ><span class="title2">R&eacute;f&eacute;rence</span></td>
  <td ><span class="title2">Libell&eacute;</span></td>
  <td align="center"><span class="title2">Qt&eacute;</span></td>
  <td  align="center"><span class="title2">P.U.</span></td>
  <td  align="right"><span class="title2">Total</span></td>
 </tr>
 {foreach from=$order->items item=item}
 <tr >
  <td >{$item->product_ref}</td>
  <td>{$item->product_name}<br/> {$item->attributs}</td>
  <td >{$item->quantity}</td>
  <td >{$item->product_price}</td>
  <td >{math equation="x*y" x=$item->product_price y=$item->quantity format="%.2f"} &euro;</td>
 </tr>
 {/foreach}
 <tr>
  <td>&nbsp;</td>
 </tr>
</table>

<table  cellspacing="1" cellpadding="3" style="float:right;">

  <tr>
  <td align="right"><span class="title2">Total  TTC</span> &nbsp;</td>
  <td>{$order->price}</td>
 </tr>
 <tr>
  <td align="right"><span class="title2">dont TVA</span> &nbsp;</td>
  <td >{$order->tva}</td>
 </tr>

 <tr>
  <td align="right"><span class="title2">Frais de port</span> &nbsp;</td>
  <td >{$order->transport_price}</td>
 </tr>
{if $order->discount_code && !$discount_code->is_gift}
<tr>
	<td align="right">Remise c.a. :</td>
	<td >-{$order->discounted_price} &euro;</td>
</tr>
{/if}
 <tr>
  <td align="right"><span class="title2">Net &agrave; payer</span> &nbsp;</td>
  <td >{math equation="x+y" x=$order->price y=$order->transport_price format="%.2f"}</td>
 </tr>
</table>

<table cellspacing="1" cellpadding="3" style="clear:both;">
 <tr>
  <td>&nbsp;</td>
 </tr>
 <tr>
  <td>Le client d&eacute;clare avoir pris connaissance des conditions g&eacute;n&eacute;rales de vente de la soci&eacute;t&eacute; Codelia, conditions g&eacute;n&eacute;rales de vente figurant &agrave; l&rsquo;adresse&nbsp;: <span class="underline">www.sintax.fr</span></td>
 </tr>
 <tr>
  <td>&nbsp;</td>
 </tr>
 <tr>
  <td><span class="title2">Clause de r&eacute;serve de propri&eacute;t&eacute;</span></td>
 </tr>
 <tr>
  <td>Les marchandises restent notre propri&eacute;t&eacute; jusqu'au paiement int&eacute;gral de leur prix  (loi 80-395 du 12/05/1980 et loi 95-98 du 25/01/1985).<br />
  Si non respect des dates de r&egrave;glement par le d&eacute;biteur, il sera appliqu&eacute; une p&eacute;nalit&eacute; d'une fois et demi le taux de l'int&eacute;r&ecirc;t l&eacute;gal.</td>
 </tr>
</table>
<div align="right"><input type="button" value="Imprimer" onClick="window.print()" /></div>
{else}

<div align="right"><input type="button" value="Print" onClick="window.print()" /></div>
<table  border="0" align="center" cellpadding="3" cellspacing="1">
 <tr>
  <td ><img src="images/logo_syntax.gif" width="256" height="90" alt="logo" /></td>
  <td  align="center"><span class="title1">INVOICE</span></td>
  <td  valign="bottom">Command N&deg; : {$order->id}<br />
  Date&nbsp;: {$order->dateadded|date_format:"%d-%m-%Y"}</td>
 </tr>
 <tr>
  <td colspan="3">&nbsp;</td>
 </tr>
 <tr>
  <td ><span class="title2">Codelia-Site Sintax</span><br />
		20 rue Monecove<br />
		F-62370 Nortkerque<br />
		Tél : +33 (0)3 21 35 34 01<br />
		Fax : +33 (0)3 21 34 46 76<br />
		Email : <span class="underline">contact@sintax.fr</span></td>
		<td>&nbsp;</td>
		<td><span class="title2">{$oder->nom} {$order->prenom}</span></td>
 </tr>
 <tr>
  <td colspan="3">&nbsp;</td>
 </tr>
 <tr>
  <td colspan="3">Siret : 33852547000021<br />
		Code APE : 175G<br />
		N°TVA : FR02338525470</td>
 </tr>
 <tr>
  <td colspan="3">&nbsp;</td>
 </tr>
 <tr>
  <td><span class="title2">invoicing Address </span></td>
  <td>&nbsp;</td>
  <td align="right"><span class="title2">delivery Address </span></td>
 </tr>
 <tr>
  <td valign="top">{$order->nom} {$order->prenom}<br/>{$order->bill_address}<br />
		{$order->bill_cp} {$order->bill_city}<br />
		{if $order->tel}T&eacute;l&nbsp;:{/if} {$order->tel}</td>
  <td>&nbsp;</td>
  <td align="right" valign="top">{$order->delivery_nom} {$order->delivery_prenom}<br/>{$order->delivery_address}<br />
{$order->delivery_cp} {$order->delivery_city}<br />
</td>
 </tr>
 <tr>
  <td colspan="3">&nbsp;</td>
 </tr>
</table>



<table border="0" cellspacing="1" cellpadding="3">
 <tr>
  <td ><span class="title2">R&eacute;f&eacute;rence</span></td>
  <td ><span class="title2">Libell&eacute;</span></td>
  <td align="center"><span class="title2">Qt&eacute;</span></td>
  <td  align="center"><span class="title2">P.U.</span></td>
  <td  align="right"><span class="title2">Total</span></td>
 </tr>
 {foreach from=$order->items item=item}
 <tr >
  <td >{$item->product_ref}</td>
  <td>{$item->product_name}<br/> {$item->attributs}</td>
  <td >{$item->quantity}</td>
  <td >{$item->product_price}</td>
  <td >{math equation="x*y" x=$item->product_price y=$item->quantity format="%.2f"} &euro;</td>
 </tr>
 {/foreach}
 <tr>
  <td>&nbsp;</td>
 </tr>
</table>

<table  cellspacing="1" cellpadding="3" style="float:right;">

  <tr>
  <td align="right"><span class="title2">Total  TTC</span> &nbsp;</td>
  <td>{$order->price}</td>
 </tr>
 <tr>
  <td align="right"><span class="title2">dont TVA</span> &nbsp;</td>
  <td >{$order->tva}</td>
 </tr>

 <tr>
  <td align="right"><span class="title2">Frais de port</span> &nbsp;</td>
  <td >{$order->transport_price}</td>
 </tr>
{if $order->discount_code && !$discount_code->is_gift}
<tr>
	<td align="right">Remise c.a. :</td>
	<td >-{$order->discounted_price} &euro;</td>
</tr>
{/if}
 <tr>
  <td align="right"><span class="title2">Net &agrave; payer</span> &nbsp;</td>
  <td >{math equation="x+y" x=$order->price y=$order->transport_price format="%.2f"}</td>
 </tr>
</table>

<table cellspacing="1" cellpadding="3" style="clear:both;">
 <tr>
  <td>&nbsp;</td>
 </tr>
 <tr>
  <td>The customer declares to have acquainted with the general conditions of sale of the company Codelia, the general conditions of sale appearing at the address: <span class="underline">www.sintax.fr</span></td>
 </tr>
 <tr>
  <td>&nbsp;</td>
 </tr>
 <tr>
  <td><span class="title2">Clause of property reserve:</span></td>
 </tr>
 <tr>
  <td>The goods stay our property up to the complete payment of their price (law 80-395 of 12/05/1980 and law 95-98 of 25/01/1985).<br />
If not respect for the dates of payment by the debtor, will be applied a penalty of one and a half time the legal interest rate.</td>
 </tr>
</table>
<div align="right"><input type="button" value="Print" onClick="window.print()" /></div>
{/if}
