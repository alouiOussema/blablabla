<script language="javascript">
{literal}
function showadd(id) 
{
 document.getElementById('action').value=document.getElementById('type').value;
 document.getElementById('valider').submit();
}
{/literal}
</script>
<h1>Liste de diffusion</h1>
<hr />
<div class="list">
{if $smarty.request.erreur eq 1}<div class="message">Cet email existe deja dans notre base.</div>{/if}
{if $smarty.request.savedsendmail eq 1}<div class="message">Votre email a été envoyé avec succeés.</div>{/if}

<form method="post" action="" style="float:left;">
<input type="hidden" name="action" value="listing" />
<label>Recherche</label>
<select name="field">
	<option value="">--Sélectionner--</option>
	<option value="email" {if $smarty.request.field eq 'email'}selected{/if} >Email</option>
	<option value="company" {if $smarty.request.field eq 'company'}selected{/if}>Entreprise</option>
	<option value="id" {if $smarty.request.field eq 'id'}selected{/if}>No Client</option>
	
</select> 
<input type="text" name="value" value="{$smarty.request.value}" />  
<select id="group" name="group">
		<option value="">--Sélectionner--</option> 
     {foreach from=$groups item=group}
      {if $group.selected} 
	  <option value="{$group.id}" {if $smarty.request.group eq $group.id} selected="selected"{/if}>{$group.name}</option>
	  {/if}
    {/foreach}
      </select>
<input type="submit" value="Ok" class="trimite" />
</form><br><br>
<form method="post" action="" enctype="multipart/form-data" style="float:right;">

<input type="hidden" name="action" value="importcontacts" />

<label>Importer: Fichier CSV</label>

	<input type="file" name="contactfile"  />
	<select id="group1" name="group1">
		<option value="">--Sélectionner--</option> 
     {foreach from=$groups item=group}
      {if $group.selected} 
	  <option value="{$group.id}" {if $smarty.request.group1 eq $group.id} selected="selected"{/if}>{$group.name}</option>
	  {/if}
    {/foreach}
      </select>
	  
    <input type="submit" value="Ok" class="trimite" />
</form>
<div style="clear:both"></div>
<form method="post"  id="valider" name="valider">
<input type="hidden" name="action" id="action"  value="" />
{$list}
</form>
<form  method="post"  name="inscription" action="" >


		
		<select name="type"   id="type" onchange="showadd();">		
          <option value="0">Action pour les contact selectionnées</option>		
		<option value="sendemailall"  onclick="showadd();">Email de prospection  </option>	
	
		 
</select>
</form>
<hr/>
</div>