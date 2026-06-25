<script  language="javascript">
{literal}

	function envoyer() 
{

if(!document.f1.contenu.value)
{
alert("ecrivez votre commentaire");
return false;
}
else
{
document.f1.submit();
}
}



function showadd(id) {
	$(('addvalue')).style.display = "";
}
function sendadd(id) {
	var url = '{/literal}{$updateurl}{literal}'  + "&value=" + $('t').value;
	
	if ($('t').value.match(/.*\/.*/))
	{
		alert("Le character '/' est interdit");
		return;
	}
	new Ajax.Request(url,
	{
		method: 'get',
		onComplete: function(transport) {
		
			if (transport.responseText > 0) {
				$('a').options[$('a').options.length] = new Option($('t').value, transport.responseText);
				$('t').value = '';
				$('addvalue').style.display = 'none';
			} else {
				alert("Une erreur est apparue. SVP reessayez");
			}
		}
	}
	);
}

{/literal}
</script>

 <div id="maincontainer">    <div id="content">
     <h1 class="bid_1110 icon">Suivre le projet  {$dossierssigne->name}</h1>
{if $smarty.request.saved eq 1}<div class="message">Le commentaire a été bien ajouté.</div>{/if}
 <fieldset class="long">
    <div id="erreur" align="center" style="color:#FF0000; font-size:18px"> Projet:{foreach from=$statuts item=statut}
		{if $statut.id eq $dossierssigne->etat}{$statut.name}{/if}
		{/foreach}</div>
 


   
 <div>
     <label for="subtitle" class="mandatory">Titre Dossier</label>
    {$dossierssigne->name}
  </div> 
  
     

    <div>
    
    <label for="subtitle" class="mandatory">Date beta livraison</label>
    <br>
	 {$dossierssigne->datebetalivraison}
    
    </div>
	 <div>
    
    <label for="subtitle" class="mandatory">Date Final Livraison</label>
    <br>
	{$dossierssigne->datemaxlivraison}
  
    </div>
	<div>
      <label class="mandatory" for="media">Url de test</label>
   {$dossierssigne->url}
    </div>
	<div>
      <label class="mandatory" for="media">Lien de maquette</label>
   {$dossierssigne->lienmaquette}
    </div>
	 <div>
      <label class="mandatory" for="media">Lien de test</label>
     {$dossierssigne->lientest}
     </div>
	
	 	 <div>
      <label class="mandatory" for="media">url ftp</label>
    {$dossierssigne->urlftp}
     </div>
	   <div>
      <label class="mandatory" for="media">utilisateur ftp</label>
  {$dossierssigne->userftp}
     </div>
	  <div>
      <label class="mandatory" for="media">mot de passe ftp</label>
     {$dossierssigne->passftp}
     </div>
	 <div>
      <label class="mandatory" for="media">Changez Etat du projet</label>
   
     </div>
	
	 
	 </fieldset>
	 
	 
<form method="post" enctype="multipart/form-data" action=""  id="f1" name="f1">
<input type="hidden" name="action" value="modifieretat" />
<input type="hidden" name="dossierssigne" value="{$dossierssigne->id}" />

 
 
 <div>
		<label>{$attribut.name}</label>
		<select name="a"   id="a" style="width: 300px">
		{foreach from=$statuts item=statut}
		<option value="{$statut.id}" {if $statut.id eq $dossierssigne->etat}selected{/if}>{$statut.name}</option>
		{/foreach}
		</select><br/>
		<label>&nbsp;</label><input type="button" value="  Nouveau" class="trimite" onclick="showadd()" /> 
		<div style="display:none" id="addvalue">
			<label>&nbsp;</label><input type="text" id="t"> <input type="button" value="Ajouter" onclick="sendadd()" />
		</div>
	 <div>
    <div id="action">
	 <input value="Retour" onclick="window.location='{dispatcher->get_url action='listing'}'" type="button">
       <input name="publish" value="Enregistrer" class="main" type="submit" > 
    </div>
</form>
</div>
</div>


{$list}