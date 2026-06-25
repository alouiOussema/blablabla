<script type="text/javascript">
{literal}

	function sendadd() 
{
		
		var identite = document.f1.identite.value;
		
		var but_visit =  document.f1.but_visit.value;
		
		var id =  document.f1.id.value;
		if(id)
	var url = '{/literal}{$updateur4}{literal}' + "&identite=" +identite+ "&but_visit=" +but_visit+ "&id=" +id;
else
var url = '{/literal}{$updateur5}{literal}' + "&identite=" +identite+ "&but_visit=" +but_visit;
	new Ajax.Request(url,
	{
		method: 'get',
		onComplete: function(transport)
		 {
			if (transport.responseText ==1) 
			{
				document.f1.submit();
				
				
			} 
			else 
			{
		
				document.getElementById('erreur').innerHTML =transport.responseText;
				document.location='#erreur';
			}
		}
	}
	);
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
    <form method="post" enctype="multipart/form-data" action=""  id="f1" name="f1">
<input type="hidden" name="action" value="doedit" />
<input type="hidden" name="id" value="{$dossierssigne->id}" />

   
    <fieldset class="long">
  <div>
     <label for="subtitle" class="mandatory">Titre Dossier</label>
    <input id="name" name="name" value="{$dossierssigne->name}" size="80" style="width: 250px;" type="text" >
  </div> 
   <div>
      <label for="subtitle" class="mandatory">Statut</label>
	<select name="statut">
	<option value="0" {if $dossierssigne->statut eq 0} selected="selected" {/if}>En attente</option>
	<option value="1" {if $dossierssigne->statut eq 1} selected="selected" {/if}>En cours de réalisation</option>
	</select>
   </div> 
     

    <div>
    
    <label for="subtitle" class="mandatory">Date beta livraison</label>
    <br>
    {$datebetalivraison}
    </div>
	 <div>
    
    <label for="subtitle" class="mandatory">Date Final Livraison</label>
    <br>
    {$datemaxlivraison}
    </div>
	<div>
      <label class="mandatory" for="media">Url de test</label>
     <input id="url" name="url" value="{$dossierssigne->url}" size="80" style="width: 250px;" type="text" >
    </div>
	<div>
      <label class="mandatory" for="media">Lien de maquette</label>
     <input id="lienmaquette" name="lienmaquette" value="{$dossierssigne->lienmaquette}" size="80" style="width: 250px;" type="text" >
    </div>
	 <div>
      <label class="mandatory" for="media">Lien de test</label>
     <input id="lientest" name="lientest" value="{$dossierssigne->lientest}" size="80" style="width: 250px;" type="text" >
     </div>
	 <div>
      <label class="mandatory" for="media">type ftp</label>
    <select name="mutualise">
	<option value="0" {if $dossierssigne->mutualise eq 0} selected="selected" {/if}>Non mutualisé</option>
	<option value="1" {if $dossierssigne->mutualise eq 1} selected="selected" {/if}>mutualisé</option>
	</select>
     </div>
	 	 <div>
      <label class="mandatory" for="media">url ftp</label>
     <input id="urlftp" name="urlftp" value="{$dossierssigne->urlftp}" size="80" style="width: 250px;" type="text" >
     </div>
	   <div>
      <label class="mandatory" for="media">utilisateur ftp</label>
     <input id="userftp" name="userftp" value="{$dossierssigne->userftp}" size="80" style="width: 250px;" type="text" >
     </div>
	  <div>
      <label class="mandatory" for="media">mot de passe ftp</label>
     <input id="passftp" name="passftp" value="{$dossierssigne->passftp}" size="80" style="width: 250px;" type="text" >
     </div>
	

     <div id="action">
    <input name="publish" value="Enregistrer" class="main" type="submit"  >

    <input value="Retour" onclick="window.location='{dispatcher->get_url action='listing'}'" type="button">
     </div>

	</form>
    </div>
      </div>
    </div>
</div>
