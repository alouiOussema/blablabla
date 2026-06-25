<h4>Petites annonces</h4>
	
<form method="post" action="annonces.html">
<table width="507" border="0" cellpadding="3" cellspacing="1" class="form1">
 <tr>
  <td colspan="5"><strong>Chercher une petite annonce</strong></td>
  </tr>
 <tr>
  <td width="60" height="35" align="center" bgcolor="#F5F5F5">Phrase :</td>
  <td width="131" bgcolor="#F5F5F5">
   <input type="text" name="recherche" value="{$smarty.request.recherche}" class="imp3" style="width:120px" /></td>
  <td width="45" align="right" bgcolor="#F5F5F5">Type :  </td>
  <td bgcolor="#F5F5F5">
   <select name="category">{foreach from=$categories item=category}<option value="{$category.id}" {if $category.id eq $smarty.request.category}selected{/if}>{$category.name}</option>{/foreach}</select>
  </td>
  <td bgcolor="#F5F5F5"><input type="submit" name="submit2" class="imp4" onfocus="this.blur()" value="Chercher" /></td>
 </tr>
</table>
</form>

	<h3>{if $categoryobj->name}{$categoryobj->name}{else}Dernières annonces{/if}</h3>
	<div class="bar3"></div>
	{foreach from=$anounces item=anounce}
	<div class="prod_4">
	{if $anounce.pic1}
	<a href="annonce_{$anounce.id}.html" title="Voir annonce"><img src="{$smarty.const.C_URL_THUMBS}/{$anounce.pic1}" border="0" /></a>
	{elseif $anounce.pic2}
		<a href="annonce_{$anounce.id}.html" title="Voir annonce"><img src="{$smarty.const.C_URL_THUMBS}/{$anounce.pic2}" border="0" /></a>
	{elseif $anounce.pic3}
		<a href="annonce_{$anounce.id}.html" title="Voir annonce"><img src="{$smarty.const.C_URL_THUMBS}/{$anounce.pic3}" border="0" /></a>
	{else}
		<a href="annonce_{$anounce.id}.html" title="Voir annonce"><img src="images/noimage105.jpg" border="0" /></a>
	{/if}
	<p>{$anounce.description|truncate:340:'...'}<br/> [<a href="annonce_{$anounce.id}.html" title="Voir annonce" class="link3" onfocus="this.blur()">lire tous les details</a>]<br /><br />
	<strong>Nom:</strong> {$anounce.username}</p>
	</div>
	{/foreach}

	<div class="bar4"></div>
	<div class="pages">
	{$paginaton}
	</div>
	