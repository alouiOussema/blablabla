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
{/literal}
</script>
<h2>Lire annonce</h2>
<table border="0" cellpadding="0" cellspacing="0" class="prod_details">
 <tr>
  <td height="270" valign="top">
  	{if $anounce->pic1}
		<img src="{$smarty.const.C_URL_THUMBS}/{$anounce->pic1}" border="0" id="bigimage" />
	{elseif $anounce->pic2}
		<img src="{$smarty.const.C_URL_THUMBS}/{$anounce->pic2}" border="0" id="bigimage" />
	{elseif $anounce->pic3}
		<img src="{$smarty.const.C_URL_THUMBS}/{$anounce->pic3}" border="0" id="bigimage" />
	{/if}
  </td>
  <td width="232" valign="top">
		<p><strong>Nom:</strong> {$user->nom}</p>
		<p><strong>Pr&eacute;nom: </strong> {$user->prenom}</p>
		<p style="margin-top:15px;">Adresse</p>
		<p><strong>Rue:</strong> {$user->address}</p>
		<p><strong>Ville: </strong> {$user->city}</p>
		<p><strong>Pays: </strong> {$user->country_name}</p>
		<p><input type="button" class="imp4" value="Email" onclick="window.location='email_annonce_{$anounce->id}.html'" /> <input type="button" value="Retour" class="imp4" onclick="history.go(-1)" /></p>
		<p>&nbsp;</p>
		{if count($images)}
		<p class="zoom">Autres photos</p>
		<p>
			{foreach from=$images key=id item=image}
			<a href="javascript:void(0);" onclick="popup('{$smarty.const.C_URL_PHOTOS}{$image.picture}', '{$image.size[0]}', '{$image.size[1]}')" onmouseover="changeImage('{$image.id}')"><img src="{$smarty.const.C_URL_THUMBS_SMALL}/{$image.picture}" border="0" /></a>
			{/foreach}
		</p>
		{/if}
  </td>
 </tr>
 <tr>
  <td height="25" colspan="2">&nbsp;</td>
 </tr>
 <tr>
  <td height="25" colspan="2" bgcolor="#F5F5F5" style="padding-left:10px;"><strong>Description</strong></td>
 </tr>
 <tr>
  <td colspan="2"><p class="desc">{$anounce->description}</p></td>
 </tr>
 
</table>