<table width="505" border="0" cellpadding="4" cellspacing="1" class="form1">
<td bgcolor="#E8E8E8">Produit</td>
<td bgcolor="#E8E8E8">Caracteristiques</td>
<td bgcolor="#E8E8E8">Prix unitaire</td>
<td bgcolor="#E8E8E8">Quantit&eacute;</td>
<td bgcolor="#E8E8E8">Prix total</td>
{foreach from=$order->items item=item}
<tr>
	<td bgcolor="#F5F5F5">{$item->product_name}</td>
	<td bgcolor="#F5F5F5">{$item->attributs}</td>
	<td bgcolor="#F5F5F5">{$item->product_price} &euro; {if $item->is_gift}<div style="font-size: 9px; color: red;">cadeaux code avantage !</div>{/if}</td>
	<td bgcolor="#F5F5F5">&nbsp;&nbsp;{$item->quantity} </td>
	<td bgcolor="#F5F5F5">{$item->total_price} &euro;</td>
</tr>
{/foreach}

 <tr>
	<td colspan="3" bgcolor="#E8E8E8">&nbsp;</td>
	<td bgcolor="#E8E8E8"><strong>Total TTC:</strong></td>
	<td bgcolor="#E8E8E8">{$order->price} &euro;</td>
</tr>
 <tr>
  <td align="right" colspan="4" bgcolor="#E8E8E8"><span class="title2">dont TVA</span> &nbsp;</td>
  <td width="20%" bgcolor="#E5E5E5">{$order->tva}</td>
 </tr>

<tr>
	<td colspan="3" bgcolor="#E8E8E8">&nbsp;</td>
	<td bgcolor="#E8E8E8"><strong>Frais de port:</strong></td>
	<td bgcolor="#E8E8E8">{$order->transport_price} &euro;</td>
</tr>
{if $order->discount_code && !$discount_code->is_gift}
<tr>
	<td colspan="3"  bgcolor="#E8E8E8">&nbsp;</td>
	<td bgcolor="#E8E8E8">Remise c.a. :</td>
	<td bgcolor="#E8E8E8">-{$order->discounted_price} &euro;</td>
</tr>
{/if}
<tr style="font-weight: bold;">
	<td colspan="3" bgcolor="#E8E8E8">&nbsp;</td>
	<td bgcolor="#E8E8E8"><span class="red">Total g&eacute;n&eacute;ral:</span></td>
	<td bgcolor="#E8E8E8"><span class="red">{math equation="x + y" x=$order->price y=$order->transport_price format="%.2f"} &euro;</span></td>
</tr>
</table>