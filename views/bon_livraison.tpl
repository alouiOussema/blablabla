<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Bon de livraison</title>
<link href="include/print.css" rel="stylesheet" type="text/css" />
</head>

<body>
<div align="right"><input type="button" value="Imprimer" onclick="window.print()" /></div>
<table width="100%" border="0" align="center" cellpadding="3" cellspacing="1">
 <tr>
  <td width="33%"><img src="images/logo_print.jpg" width="256" height="90" /></td>
  <td width="33%" align="center"><span class="title1">BON DE LIVRAISON</span></td>
  <td width="33%" valign="bottom">&nbsp;</td>
 </tr>
 <tr>
  <td colspan="3">&nbsp;</td>
 </tr>
 <tr>
  <td ><span class="title2">Codelia-Site Raftim</span><br />
		20 rue Monecove<br />
		F-62370 Nortkerque<br />
		Tél : +33 (0)3 21 35 34 01<br />
		Fax : +33 (0)3 21 34 46 76<br />
		Email : <span class="underline">contact@raftim.fr</span></td>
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
{$order->delivery_cp} {$order->delivery_city}<br /></td>
 </tr>
 <tr>
  <td height="30" colspan="3">&nbsp;</td>
 </tr>
</table>



<table width="100%" border="0" align="center" cellpadding="3" cellspacing="1">
 <tr>
  <td><span class="title2">R&eacute;f&eacute;rence</span></td>
  <td><span class="title2">Libell&eacute;</span></td>
  <td align="center"><span class="title2">Qt&eacute;</span></td>
 </tr>
 {foreach from=$order->items item=item}
 <tr bgcolor="#E5E5E5">
  <td bgcolor="#E5E5E5">{$item->product_ref}</td>
  <td bgcolor="#E5E5E5">{$item->product_name}<br/> {$item->attributs}</td>
  <td align="center" bgcolor="#E5E5E5">{$item->quantity}</td>
 </tr>
 {/foreach}
 
</table>
<div align="right"><input type="button" value="Imprimer" onclick="window.print()" /></div>
</body>
</html>
