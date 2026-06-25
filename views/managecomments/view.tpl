<script type="text/javascript">
{literal}

	function sendadd() 
{
		var name = document.f1.name.value;
		var des_court = document.f1.des_court.value;
		var des_long = document.f1.des_long.value;
		var file =  document.f1.file.value;
		var region =  document.f1.region.value;
		var parraintechnique =  document.f1.parrain_technique.value;
		var parrainaffaire =  document.f1.parrain_affaire.value;
		var site_web =  document.f1.site_web.value;
		var couriel =  document.f1.couriel.value;
		var telephone =  document.f1.telephone.value;
		var cellulaire =  document.f1.cellulaire.value;
		var membre_actif =  document.f1.membre_actif.value;
		var intervalle =  document.f1.intervalle.value;
		var username =  document.f1.username.value;
		var pass =  document.f1.pass.value;
		var id =  document.f1.id.value;
		if(id)
	var url = '{/literal}{$updateur4}{literal}' + "&name=" + name+ "&des_court=" + des_court+ "&des_long=" + des_long+ "&file=" +file+ "&region=" +region+ "&parraintechnique=" +parraintechnique+ "&parrainaffaire=" +parrainaffaire+ "&site_web=" +site_web+ "&couriel=" +couriel+ "&telephone=" +telephone+ "&cellulaire=" +cellulaire+ "&membre_actif=" +membre_actif+ "&intervalle=" +intervalle+ "&username=" +username+ "&pass=" +pass+ "&id=" +id;
else
var url = '{/literal}{$updateur5}{literal}' + "&name=" + name+ "&des_court=" + des_court+ "&des_long=" + des_long+ "&file=" +file+ "&region=" +region+ "&parraintechnique=" +parraintechnique+ "&parrainaffaire=" +parrainaffaire+ "&site_web=" +site_web+ "&couriel=" +couriel+ "&telephone=" +telephone+ "&cellulaire=" +cellulaire+ "&membre_actif=" +membre_actif+ "&intervalle=" +intervalle+ "&username=" +username+ "&pass=" +pass;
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
<div id="erreur" align="center"></div>
    <h1 class="bid_1110 icon">Fiche rendez-vous {$rendezvous->id}</h1>

    <div id="content1">

{if $smarty.request.saved eq 1}<div class="message">Les modifications ont été sauvgardées avec succès.</div>{/if}
    <form method="post" enctype="multipart/form-data" action=""  id="f1" name="f1">
<input type="hidden" name="action" value="doedit" />
<input type="hidden" name="id" value="{$rendezvous->id}" />

<div id="action">
    <input name="publish" value="Imprimer" class="main" type="button" onclick="window.print();">

    <input value="Retour" onclick="window.location='{dispatcher->get_url action='listing'}'" type="button">
    </div>
   
    <fieldset class="long">
    
    <div style="display: none;">
    
    <label for="reference" class="mandatory">Référence</label>
    <span>Référence Interne</span>
    <input id="reference" name="reference" value="" size="64" style="width: 500px;" type="text">
    </div>


   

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
	
	    

	</form>
    </div>
      </div>
    </div>
</div>
 {$editor}