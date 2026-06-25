{$js}
<h1>Recherche prospects</h1>
<hr />
<div class="list">
<form method="post" action="">
<input type="hidden" name="dosearch" value="dosearch" />
  <table style="border-collapse: collapse;" valign="top" width="100%" align="center" border="0" cellpadding="5" cellspacing="0">
				  <tbody>
				 			  <tr class="Fieldbg">
				  <td >
R&eacute;f
</td><td><input type="text" name="ref" value="{$ref}" /></td>
</tr>
			  <tr class="Fieldbg">
				  <td >
Email
</td><td><input type="text" name="email" value="{$email}" /></td>
</tr>
			  <tr class="Fieldbg">
				  <td >
T&eacute;l
</td><td><input type="text" name="tel" value="{$tel}" /></td>
</tr>
			  <tr class="Fieldbg">
				  <td >
R.Sociale
</td><td><input type="text" name="identite" value="{$identite}" /></td>
</tr>

 <tr class="Fieldbg">
				  <td >
Responsable
</td><td><input type="text" name="name_respensable" value="{$name_respensable}" /></td>
</tr>
			  <tr class="Fieldbg">
				  <td >
Nom
</td><td><input type="text" name="nom" value="{$nom}" /></td>
</tr>
			  <tr class="Fieldbg">
				  <td >
Pr&eacute;nom
</td><td><input type="text" name="prenom" value="{$prenom}" /></td>
</tr>
 <tr class="Fieldbg">
				  <td >
Groupe</td><td>
<select id="group" name="group" >
		<option value="">--S&eacute;lectionner--</option> 
     {foreach from=$groups item=group}
      {if $group.selected} 
	  <option value="{$group.id}" {if $smarty.request.group eq $group.id} selected="selected"{/if}>{$group.name}</option>
	  {/if}
    {/foreach}
      </select>
	</td>
</tr>	
 <tr class="Fieldbg">
				  <td >
Date d'ajout
</td><td>{$dateadded}</td>
</tr>
 <tr class="Fieldbg">
				  <td >
Date mise &agrave; jour
</td><td>{$dateupdate}</td>
</tr>
 <tr class="Fieldbg">
				  <td >
Date de relance
</td><td>{$daterelance}</td>
</tr>

 <tr class="Fieldbg">
				  <td >
Etat</td><td>
<select id="etat" name="etat" >
		<option value="">--S&eacute;lectionner--</option> 
     {foreach from=$etats item=etat}

	  <option value="{$etat.id}" {if $smarty.request.etat eq $etat.id} selected="selected"{/if}>{$etat.name}</option>
    {/foreach}
      </select>
	</td>
</tr>
    <tr class="Fieldbg">
				 
   <td>&nbsp;</td>
    <td><input type="submit" value="Ok" class="trimite" /></td>
   </tr>
</tbody>
</table>
</form>


<script language="javascript">
{literal}




function showadd(id) {

  
	

	
 document.valider.action.value=document.inscription.type.value;
 
 document.valider.submit();
	
	}


{/literal}
</script>
<h1>Liste des prospects</h1>
<hr />
<div class="list">
<form method="post"  id="valider" name="valider">
<input type="hidden" name="action" value="" />
{$list}
</form>

</form>
</div>


