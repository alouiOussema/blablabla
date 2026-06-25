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

    <h1 class="bid_1110 icon">Fiche rendez-vous {$rendezvous->id}</h1>

    <div id="content1">


<div id="action">
      <input value="Retour" onclick="window.location='{dispatcher->get_url action='listing'}'" type="button">
    </div>
   
    <fieldset class="long">
    
 


   

    <div>
    
    <label for="title" class="mandatory"></label>
    <label for="title" class="mandatory">Identit&eacute; de la soci&eacute;t&eacute; </label>
   <span>
    
   {$rendezvous->identite}
   
  
    </span>
	
	</div>


    <div>
    
    <label for="subtitle" class="mandatory">Date</label>
   
    {$rendezvous->date}
    </div>
<div>
    <label for="subtitle" class="mandatory">Horaire</label>
    {$rendezvous->horaire}
    </div> 
    
    
	

	<div>
      <label class="mandatory" for="media">But de la visite</label>
     {$rendezvous->but_visit}
      </div>
	
	<div>
    <label for="subtitle" class="mandatory">D&eacute;couverte de la SONCAS </label>

    {$rendezvous->soncas}
    </div>
	<div>
    <label for="subtitle" class="mandatory">Descente de prix</label>
    {$rendezvous->prix}
    </div> 
     
   <div>
     <label for="subtitle" class="mandatory">Element r&amp;cup&eacute;r&eacute;s </label>
    {$rendezvous->element_recuperer}
    </div> 
	
	
		<div>
     <label for="subtitle" class="mandatory">Nom du responsable</label>
    {$rendezvous->name_respensable}
    </div> 
	
		
	
	
	
	
	
	
        <br />

    
   <div>
     <label for="subtitle" class="mandatory">T&eacute;l&eacute;phone</label>
    {$rendezvous->telephone}
    </div> 
	
	 <div>
     <label for="subtitle" class="mandatory">E-mail</label>
   {$rendezvous->mail}
    </div> 
	
	 <div>
     <label for="subtitle" class="mandatory">Mensualit&eacute;</label>
   {$rendezvous->mensualite}
    </div>
	
	<div>
     <label for="subtitle" class="mandatory">Budget communication</label>
    {$rendezvous->budget_communication}
    </div>
	
	<div>
     <label for="subtitle" class="mandatory">Tremplins</label>
   {$rendezvous->tremplins}
    </div>
	
	<div>
     <label for="subtitle" class="mandatory">Pack propos&eacute; Nombre de page </label>
    {$rendezvous->pack_page}
    </div>
	
	<div>
     <label for="subtitle" class="mandatory">A recup&eacute;r&eacute; </label>
    {$rendezvous->a_recuperer}
    </div>
	
	<div>
     <label for="subtitle" class="mandatory">Note </label>
    {$rendezvous->note}
    </div>
	
	    

	{if $smarty.request.saved eq 1}<div class="message">Les modifications ont été sauvgardées avec succès.</div>{/if}
  
  <div id="erreur" align="center" style="color:#FF0000; font-size:16px"></div>
  
    <form method="post" enctype="multipart/form-data" action=""  id="f1" name="f1">
<input type="hidden" name="action" value="doaffecterchef" />
<input type="hidden" name="rendezvou" value="{$rendezvous->id}" />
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
			    <td align="center"> <a href="#" onclick="window.open('{dispatcher->get_url op='managedossiers' action='listprojets' id=$chef_projet.id}', 'edit', 'height=320, width=800, left=' + (screen.width-800)/2 + ', top=' + (screen.height-300)/2)" ><img src="images/edit.gif" border="0" style="display:inline"></a></td>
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
