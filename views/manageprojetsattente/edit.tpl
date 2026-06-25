
<div>
  <div id="maincontainer">    <div id="content">

    <h1 class="bid_1110 icon">Fiche projet {$dossierssigne->name}</h1>

    <div id="content1">
    <fieldset class="long">
  <div>
     <label for="subtitle" class="mandatory">Titre Projet</label>
    {$dossierssigne->name}  </div> 
   <div>
      <label for="subtitle" class="mandatory">Statut</label>
	
	{if $projet->statut eq 0} Ouvert{/if}
	{if $projet->statut eq 1}Fermé{/if}
	
   </div> 
     

    <div>
    
    <label for="subtitle" class="mandatory">Date beta livraison</label>
    <br>
    {$dossierssigne->datebetalivraison|date_format:'%d-%m-%Y'}
    </div>
	 <div>
    
    <label for="subtitle" class="mandatory">Date Final Livraison</label>
    <br>
	 {$dossierssigne->datemaxlivraison|date_format:'%d-%m-%Y'}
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
      <label class="mandatory" for="media">type ftp</label>
     {if $dossierssigne->mutualise eq 0} Non mutualisé{/if}
     {if $dossierssigne->mutualise eq 1}mutualisé{/if}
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
	

     <div id="action">


    <input value="Retour" onclick="window.location='{dispatcher->get_url action='listing'}'" type="button">
     </div>

	
    </div>
      </div>
    </div>
</div>
