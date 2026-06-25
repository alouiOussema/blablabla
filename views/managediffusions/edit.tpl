
<h1>Les collaborateurs</h1>

<hr/>
<form method="post"  action="">
<input type="hidden" name="action" value="doedit" />
<input type="hidden" name="id" value="{$diffusion->id}" />
{if $smarty.request.saved eq 1}<div class="message">Les modifications ont été sauvgardées avec succès.</div>{/if}
<div>


</div>
<ul>
	<li>
		<label>Responsable</label>
		<input type="text" name="nom" value="{$diffusion->nom}" />
	</li>
<li>
		<label>Entreprise</label>
		<input type="text" name="company" value="{$diffusion->company}" />
	</li>
	<li>
		<label>Email</label>
		<input type="text" name="email" value="{$diffusion->email}" />
	</li>
	 <li >
     <label for="subtitle" class="mandatory">Groupe </label>
        <select id="group" name="groupes[]" multiple>
		 
     {foreach from=$groups item=group}
	  <option value="{$group.id}" {if $group.selected} selected="selected"{/if}>{$group.name}</option>
    {/foreach}
      </select>
     
         </li>
		  {if $type==1 || $type==2}
		  <li >
     <p><label for="subtitle" class="mandatory">G&eacute;r&eacute; par </label>
    
        <select id="gerant" name="gerant" >
         <option value="0">G&eacute;r&eacute; par</option>	 
     {foreach from=$admins item=admin}
	  <option value="{$admin.id}" {if $admin.id==$diffusion->admin} selected="selected"{/if}>{$admin.prenom}</option>
    {/foreach}
      </select>
     </p>
         </li>
		 {/if}
	<li>
		<input type="button" value="Retour" onclick="window.location='{$urlretourbtn}'" class="inapoi" /><input type="submit" value="Envoyer" class="trimite" />
	</li>
</ul>
