{if $ln eq fr}
<form action="action" method="post">
<input type="hidden"name="op" value="browse" />
<input type="hidden" name="action" value="search" />
<table width="400" border="0" cellpadding="5" cellspacing="0" style="margin-left: 190px;">
  <tr>
    <td colspan="2" align="center"><h1>Recherche avancee</h1></td>
    </tr>
  <tr>
    <td colspan="2"><span><strong>&nbsp;</strong></span></td>
    </tr>
  <tr>
    <td><span>Mot clé :</span></td>
    <td><input type="text" name="recherche" style="width:180px;" /></td>
  </tr>   <tr><td>&nbsp;</td></tr>
  <tr>
    <td><span>Cat&eacute;gorie:</span></td>
    <td><select name="category"   style="width:180px;">
	<option value="">--------</option>
			{foreach from=$categories key=id item=category}
			<option value="{$id}">{$category}</option>
			{/foreach}
			</select></td>
  </tr>
  <tr><td>&nbsp;</td></tr>
  <tr>
    <td><span>Marque:</span></td>
    <td><select name="label" style="width:180px;">
	<option value="">--------</option>
	{foreach from=$labels item=label}
	<option value="{$label.id}">{$label.name}</option>
	{/foreach}
	</select></td>
  </tr> 
    <tr><td>&nbsp;</td></tr>
  <tr>
    <td><span>Prix min:</span></td>
    <td><input type="text" name="min" style="width:180px;" /></td>
  </tr> 
    <tr><td>&nbsp;</td></tr>
  <tr>
    <td><span>Prix max:</span></td>
    <td><input type="text" name="max" style="width:180px;" /></td>
  </tr> 
    <tr><td>&nbsp;</td></tr>
   <tr>
    <td><span>&nbsp;</span></td>
    <td><input type="submit" name="Submit" value="Rechercher" title="Rechercher" class="butt" style="width: 90px;" /></td>
  </tr> 
   
  </table>

</form>
{else}
<form action="action" method="post">
<input type="hidden"name="op" value="browse" />
<input type="hidden" name="action" value="search" />
<table width="400" border="0" cellpadding="5" cellspacing="0" style="margin-left: 190px;">
  <tr>
    <td colspan="2" align="center"><h1>Advanced search</h1></td>
    </tr>
  <tr>
    <td colspan="2"><span><strong>&nbsp;</strong></span></td>
    </tr>
  <tr>
    <td><span>Keyword :</span></td>
    <td><input type="text" name="recherche" style="width:180px;" /></td>
  </tr>   <tr><td>&nbsp;</td></tr>
  <tr>
    <td><span>Category:</span></td>
    <td><select name="category"   style="width:180px;">
	<option value="">--------</option>
			{foreach from=$categories_en key=id item=category}
			<option value="{$id}">{$category}</option>
			{/foreach}
			</select></td>
  </tr>
  <tr><td>&nbsp;</td></tr>
  <tr>
    <td><span>Mark:</span></td>
    <td><select name="label" style="width:180px;">
	<option value="">--------</option>
	{foreach from=$labels item=label}
	<option value="{$label.id}">{$label.name_en}</option>
	{/foreach}
	</select></td>
  </tr> 
    <tr><td>&nbsp;</td></tr>
  <tr>
    <td><span>Price min:</span></td>
    <td><input type="text" name="min" style="width:180px;" /></td>
  </tr> 
    <tr><td>&nbsp;</td></tr>
  <tr>
    <td><span>Price max:</span></td>
    <td><input type="text" name="max" style="width:180px;" /></td>
  </tr> 
    <tr><td>&nbsp;</td></tr>
   <tr>
    <td><span>&nbsp;</span></td>
    <td><input type="submit" name="Submit" value="Research" title="Research" class="butt" style="width: 90px;" /></td>
  </tr> 
   
  </table>

</form>{/if}
