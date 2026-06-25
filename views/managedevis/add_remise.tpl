<h1>Ajouter une remise</h1>
<form method="post" action="" name="form1" id="form1">
<input type="hidden" name="id" id="id" value="{$iddevis}" />
<input type="hidden" name="action" value="doadd_remise" />
<input type="hidden" name="rdv" value="{$rdv}" />
<div id="erreur" align="center"></div>
<hr />
<table>
<tr>
<td><label>Type de remise</label></td>
<td><select name="type_remise" id="type_remise" ><option value="0" selected>En pourcentage</option><option value="1">En montant</option></select></td>
<td><label>Remise</label></td>
<td><input name="remise" id="remise" value="0"></td>
</tr>
<tr>
<td></td><td><input type="submit" value="Valider" />&nbsp;&nbsp;&nbsp;&nbsp;
<input Type="reset"  value="Annuler" onclick="window.location='{$urlretourbtn}'"/></td></td>
</tr>
</table>
</form>