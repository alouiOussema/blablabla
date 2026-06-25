<script type="text/javascript">
{literal}

	function sendadd() 
{
		

			if (!document.f1.date_debut.value) 
			{
				document.getElementById('erreur').innerHTML ="entrer la date de debut du projet";
				return false;
				
			} 
			else if(!document.f1.date_fin.value)
			{
		
				document.getElementById('erreur').innerHTML ="entrer la date de fin du projet";
			return false;
			}
			else 
			{
		
				document.f1.submit();
			}
	
}
	
	
{/literal}
</script>
{$dateselectorjs}
<div>
  <div id="maincontainer">    <div id="content">

    <h1 class="bid_1110 icon">Fiche rendez-vous {$dossierssigne->id}</h1>

    <div id="content1">


<div id="action">
      <input value="Retour" onclick="window.location='{dispatcher->get_url action='listing'}'" type="button">
    </div>
   
    <fieldset class="long">
    
 


   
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
	
	    

	{if $smarty.request.saved eq 1}<div class="message">Les modifications ont été sauvgardées avec succès.</div>{/if}
  
  <div id="erreur" align="center" style="color:#FF0000; font-size:16px"></div>
  
    <form method="post" enctype="multipart/form-data" action=""  id="f1" name="f1">
<input type="hidden" name="action" value="doaffecterchef" />
<input type="hidden" name="rendezvou" value="{$dossierssigne->id}" />
<input type="hidden" name="id" value="{$projet->id}" />
	 <h1 class="bid_1110 icon">Affectez cet projet à l'un des ces chefs des projet</h1>
	  <div>
     <label for="subtitle" class="mandatory">Date de debut de projet</label>
    {$date_debut}
    </div> 
	 <div>
     <label for="subtitle" class="mandatory">Date Fin  de projet</label>
    {$date_fin}
    </div>
		<div>
     <label for="subtitle" class="mandatory">Note </label>
     <textarea name="commentaire" >{$projet->commentaire}</textarea>
    </div>
	<div>
     <input name="publish" value="Enregistrer" class="main" type="button"  onClick="sendadd();"> 
    </div>
	
 <div class="list">

{if count($chef_projets)}
<table align="center" width="100%" bgcolor="#FFFFFF" bordercolor="#993300" cellspacing="0" border="1">

	<tr>
		<td ><b>Affecter à</b></td>
		<td ><b>chef_projet</b></td>
		<td><b>email</b></td>
		<td ><b> telephone</b></td>
		<td ><b> pseudo</b></td>
		<td ><b> liste des projets</b></td>
	</tr>

{foreach from=$chef_projets item=chef_projet}
					 <tr >
					 <td ><input type="radio"   name="chef" value="{$chef_projet.id}" {if $chef_projet.id eq $projet->chef}  checked="checked"{/if}/></td>
				<td >{$chef_projet.nom}&nbsp;{$chef_projet.prenom} </td>
				<td  >{$chef_projet.email} </td>
				<td >{$chef_projet.telephone} </td>
			    <td >{$chef_projet.username} </td>
			    <td align="center"> <a href="#" onclick="window.open('{dispatcher->get_url op='manageprojets' action='listprojets' id=$chef_projet.id}', 'edit', 'height=320, width=800, left=' + (screen.width-800)/2 + ', top=' + (screen.height-300)/2)" ><img src="images/edit.gif" border="0" style="display:inline"></a></td>
					</tr>
			
		
{/foreach}

</table>
{/if}
</div>
</form>
    </div>
	
      </div>
	  
    </div>
	
</div>
