<script type="text/javascript">
{literal}

	function sendadd() 
{
		
				document.f1.submit();
				
				

}
	
	
{/literal}
</script>
{$dateselectorjs}
<div>
  <div id="maincontainer">    <div id="content">
<div id="erreur" align="center" style="color:#FF0000; font-size:18px"></div>
    <h1 class="bid_1110 icon">&nbsp;</h1>

    <div id="content1">

{if $smarty.request.saved eq 1}<div class="message">Les modifications ont été sauvgardées avec succès.</div>{/if}
    <form method="post"   class="tabular" enctype="multipart/form-data" action=""  id="f1" name="f1">
<input type="hidden" name="action" value="doedit" />
<input type="hidden" name="id" value="{$rendezvous->id}" />

<input type="hidden" name="commercial_id" value="1" />
   
    <fieldset class="long">
    
	      
	
	<div>
    
    <p>
    <label for="title" class="mandatory">Date prochaine relance 1</label>
   
    
  {$daterelance}
  
  
	
	</div>
  <div >
     <p><label for="subtitle" class="mandatory">Relanc&eacute; par </label>
    
        <select id="admin" name="admin[]" multiple>
         <option value="0" disabled>Tout le monde</option>	 
     {foreach from=$admins item=admin}
	  <option value="{$admin.id}" {if $admin.selected} selected="selected"{/if}>{$admin.prenom}</option>
    {/foreach}
      </select>
     </p>
         </div>
	<div>
	<p>
    <label for="subtitle" class="mandatory">Objectif de la relance 1</label>
    <input id="objectifrelance" name="objectifrelance" value="{$rendezvous->objectifrelance}" size="80" style="width: 250px;" type="text" ></p>
    </div>

<div>
    
    <p>
    <label for="title" class="mandatory">Date prochaine relance 2</label>
   
    
  {$daterelance1}
  
  
    
    </div>
    <div>
     <p><label for="subtitle" class="mandatory">Relanc&eacute; par </label>
 <select id="admin2" name="admin2[]" multiple>
         <option value="0" disabled="disabled">Tout le monde</option>	 
     {foreach from=$admins2 item=admin}
	  <option value="{$admin.id}" {if $admin.selected} selected="selected"{/if}>{$admin.prenom}</option>
    {/foreach}
      </select>
     </p>
         </div>
    <div>
    <p>
    <label for="subtitle" class="mandatory">Objectif de la relance 2</label>
    <input id="objectifrelance" name="objectifrelance1" value="{$rendezvous->objectifrelance1}" size="80" style="width: 250px;" type="text" ></p>
    </div>
<div>
    
    <p>
    <label for="title" class="mandatory">Date prochaine relance 3</label>
   
    
  {$daterelance2}
  
  
    
    </div>
    <div>
     <p><label for="subtitle" class="mandatory">Relanc&eacute; par </label>
 <select id="admin3" name="admin3[]" multiple  >
         <option value="0" disabled>Tout le monde</option>	 
     {foreach from=$admins3 item=admin}
	  <option value="{$admin.id}" {if $admin.selected} selected="selected"{/if}>{$admin.prenom}</option>
    {/foreach}
      </select>
     </p>
         </div>
    <div>
    <p>
    <label for="subtitle" class="mandatory">Objectif de la relance 3</label>
    <input id="objectifrelance" name="objectifrelance2" value="{$rendezvous->objectifrelance2}" size="80" style="width: 250px;" type="text" ></p>
    </div>
    <div>
    
	
	<!--
	<div>
    
    <p>
    <label for="title" class="mandatory">Date déplacement</label>
   

	
	</div>
	 <div>
 
   <p>
    <label for="subtitle" class="mandatory">Heure d&eacute;placement</label>
    <input id="heuredeplacement" name="heuredeplacement" value="{$rendezvous->heuredeplacement}" size="80" style="width: 250px;" type="text" ></p>
    </div>
  <div >
     <p><label for="subtitle" class="mandatory">Affecté &agrave;: </label>
    
        <select id="admin" name="id_coursier">
         <option value="0">Tout le monde</option>	 
     {foreach from=$admins4 item=admin}
	  <option value="{$admin.id}" {if $admin.id==$rendezvous->id_coursier} selected="selected"{/if}>{$admin.prenom}</option>
    {/foreach}
      </select>
     </p>
         </div>
	<div>
	<p>
    <label for="subtitle" class="mandatory">Objectif déplacement</label>
    <input id="objectifdeplacement" name="objectifdeplacement" value="{$rendezvous->objectifdeplacement}" size="80" style="width: 250px;" type="text" ></p>
    </div>
	-->
    <p>
    <label for="title" class="mandatory">Raison social</label>
   
    
    <input id="identite" name="identite" value="{$rendezvous->identite}" size="64" maxlength="64" style="width: 450px;"  type="text" {if $rendezvous->identite}{if $type!=1 && $type!=2} disabled{/if}{/if}></p>
  
  
	
	</div>


	
		<div>
		<p>
     <label for="subtitle" class="mandatory">Nom du responsable</label>
    <input id="name_respensable" name="name_respensable" value="{$rendezvous->name_respensable}" size="80" style="width: 250px;" type="text" ></p>
    </div> 
    
   <div>
   <p>
     <label for="subtitle" class="mandatory">Téléphone mobile</label>
    <input id="telephone" name="telephone" value="{$rendezvous->telephone}" size="80" style="width: 250px;" type="text" ></p>
    </div> 
	   <div>
   <p>
     <label for="subtitle" class="mandatory">Téléphone fixe </label>
    <input id="telephone1" name="telephone1" value="{$rendezvous->telephone1}" size="80" style="width: 250px;" type="text" ></p>
    </div> 
	 <div>
	 <p>
     <label for="subtitle" class="mandatory">E-mail</label>
    <input id="mail" name="mail" value="{$rendezvous->mail}" size="80" style="width: 250px;" type="text" ></p>
    </div> 
	
	 
	<div>
	<p>
     <label for="subtitle" class="mandatory">Adresse </label>
	  <input id="address" name="address" value="{$rendezvous->address}" size="80" style="width: 250px;" type="text" ></p>
 
    </div>
    
    <div>
	<!--
	<p>
     <label for="subtitle" class="mandatory">R.C </label>
	  <input id="registrecom" name="registrecom" value="{$rendezvous->registrecom}" size="80" style="width: 250px;" type="text" ></p>
 
    </div>
    
    -->
    <div>
	<p>
     <label for="subtitle" class="mandatory">Matricule Fiscale</label>
	  <input id="tva" name="tva" value="{$rendezvous->tva}" size="80" style="width: 250px;" type="text" ></p>
 
    </div>
    
    
    <div >
     <p><label for="subtitle" class="mandatory">Facturation </label><br/>
        <select id="entreprise" name="entreprise">
		     {foreach from=$entreprises item=entreprise}
	  <option value="{$entreprise.id}" {if $rendezvous->entreprise eq $entreprise.id} selected="selected"{/if}>{$entreprise.name}</option>
    {/foreach}
      </select>
     </p>
         </div>
    
<!--	
	 
<div >
     <p><label for="subtitle" class="mandatory">Etat d'Avancement </label><br/>
        <select id="status" name="status">
		  <option value="0" >------------</option>
     {foreach from=$etats item=etat}
	  <option value="{$etat.id}" {if $rendezvous->status eq $etat.id} selected="selected"{/if}>{$etat.name}</option>
    {/foreach}
      </select>
     </p>
         </div>
         
        --> 
         <div >
     <p><label for="subtitle" class="mandatory">Groupe </label><br/>
        <select id="group" name="groupes[]" multiple>
		 
     {foreach from=$groups item=group}
	  <option value="{$group.id}" {if $group.selected} selected="selected"{/if}>{$group.name}</option>
    {/foreach}
      </select>
     </p>
         </div>
		 {if $type==1 || $type==2}
	 <div >
     <p><label for="subtitle" class="mandatory">G&eacute;r&eacute; par </label>
    
        <select id="gerant" name="gerant" >
         <option value="0">G&eacute;r&eacute; par</option>	 
     {foreach from=$admins4 item=admin}
	  <option value="{$admin.id}" {if $admin.id==$rendezvous->admin} selected="selected"{/if}>{$admin.prenom}</option>
    {/foreach}
      </select>
     </p>
         </div>
		 
		 {/if}
		     
<!--	
	<div>
	<p>
      <label class="mandatory" for="media">Type de vente</label>
   
   <select id="but_visit" name="but_visit[]" multiple>
         
     {foreach from=$type_ventes item=type}
      <option value="{$type.id}" {if $type.selected} selected="selected"{/if}>{$type.type_vente}</option>
    {/foreach}
      </select></p>
	  </p>
      </div>
	  
	
	<div>
    <p>
      <label class="mandatory" for="media">Client priv&eacute;:</label>
    
  <input id="private" name="private" value="1"type="radio" {if $rendezvous->private==1} checked {/if} >Oui
<input id="private" name="private" value="0" type="radio" {if $rendezvous->private==0} checked {/if}  >Non
</p>
 
      </p>
      </div>
	  -->
	<div>
	<p>
     <label for="subtitle" class="mandatory">Note </label>
     <textarea name="note"   class="wiki-edit">{$rendezvous->note}</textarea></p>
    </div>
	<div>
	<p>
     <label for="subtitle" class="mandatory">Upload fichiers</label>
     <br/><br/><br/>
     
	 <!---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
     
      <label for="subtitle" class="mandatory">Devis </label>
	   <input type="file" name="file1">    {if $rendezvous->file1}<a href="download.php?f={$rendezvous->file1}" target="_blank">Télécharger Devis</a> {/if}<br/>
	    <label for="subtitle" class="mandatory">Facture </label>
     <input type="file" name="file2">      {if $rendezvous->file2}<a href="download.php?f={$rendezvous->file1}" target="_blank">Télécharger Facture</a> {/if}<br/>
	  <label for="subtitle" class="mandatory">Contrat </label>
     <input type="file" name="file3">      {if $rendezvous->file3}<a href="download.php?f={$rendezvous->file1}" target="_blank">Télécharger Contrat</a> {/if} <br/>
     
     ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------->
	
    <label for="subtitle" class="mandatory">Logo </label>
    <input type="file" name="file5">{if $rendezvous->file5}<a href="user_files/{$rendezvous->file5}" target="_blank">Voir logo</a> {/if}<br/>
    
    <br /><br />
    <img src="{if $rendezvous->file5}user_files/{$rendezvous->file5}{else}images/noimage.jpg{/if}"  style="width:120px; height:120px" alt="" />
    
    
    <br/><br/><br/>
         
	<label for="subtitle" class="mandatory">Titre du document </label>
    <input id="titlefile4" name="titlefile4" value="{$rendezvous->titlefile4}" size="80" style="width: 250px;" type="text" >
        
    <input type="file" name="file4">      {if $rendezvous->file4}<a href="download.php?f={$rendezvous->file1}" target="_blank">Télécharger Document</a> {/if}<br/></p>

    </div>
	
    
    
    
    <div id="action">
    <input name="publish"  style="width:130px;" value="Enregistrer" class="main" type="button"  onClick="sendadd();">


    </div>

	</form>
	
   
	</div>
      </div>
    </div>
</div>
 {$editor}