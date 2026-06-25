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
<input type="hidden" name="action" value="ajoutrdv" />
<input type="hidden" name="id" value="{$rendezvous->id}" />
<input type="hidden" name="commercial_id" value="{$commercial_id}" />
   
    <fieldset class="long">
    
   
    <div>
    
    <label for="title" class="mandatory"></label>
    <label for="title" class="mandatory">Identit&eacute; de la soci&eacute;t&eacute; </label>
    <span></span><span><br>
    
    <input id="identite" name="identite" value="{$rendezvous->identite}" size="64" maxlength="64" style="width: 450px;" onkeydown="CountLeft(this,$('left'),64);" onkeyup="CountLeft(this,$('left'),64);" type="text">
    <input name="left" id="left" readonly="readonly" size="3" maxlength="3" value="64" type="text">
    <span><b>caractères restants</b></span>
    </span>
	
	</div>


    <div>
    
    <label for="subtitle" class="mandatory">Date</label>
    <br>
    {$date}
    </div>
 <div>
    
    <label for="subtitle" class="mandatory">Horaire</label>
    <br> hh:mm (ex: 09:30)
    <input id="horaire" name="horaire" value="{$rendezvous->horaire}" size="80" style="width: 75px;" type="text" >
    </div>
	<div>
      <label class="mandatory" for="media">But de la visite</label>
     <input id="but_visit" name="but_visit" value="{$rendezvous->but_visit}" size="80" style="width: 250px;" type="text" >
      </div>
	
	<div>
    <label for="subtitle" class="mandatory">D&eacute;couverte du SONCAS </label>

    <input id="soncas" name="soncas" value="{$rendezvous->soncas}" size="80" style="width: 250px;" type="text" >
    </div>
	<div>
    <label for="subtitle" class="mandatory">Descente de prix</label>
    <input id="prix" name="prix" value="{$rendezvous->prix}" size="80" style="width: 250px;" type="text" >
    </div> 
     
   <div>
     <label for="subtitle" class="mandatory">Elements recup&eacute;r&eacute;s </label>
    <input id="element_recuperer" name="element_recuperer" value="{$rendezvous->element_recuperer}" size="80" style="width: 250px;" type="text" >
    </div> 
	
	
		<div>
     <label for="subtitle" class="mandatory">Nom du responsable</label>
    <input id="name_respensable" name="name_respensable" value="{$rendezvous->name_respensable}" size="80" style="width: 250px;" type="text" >
    </div> 
	
		
	
	
	
	
	
	
        <br />

    
   <div>
     <label for="subtitle" class="mandatory">T&eacute;l&eacute;phone</label>
    <input id="telephone" name="telephone" value="{$rendezvous->telephone}" size="80" style="width: 250px;" type="text" >
    </div> 
	
	 <div>
     <label for="subtitle" class="mandatory">E-mail</label>
    <input id="mail" name="mail" value="{$rendezvous->mail}" size="80" style="width: 250px;" type="text" >
    </div> 
	
	 <div>
     <label for="subtitle" class="mandatory">Mensualit&eacute;</label>
    <input id="mensualite" name="mensualite" value="{$rendezvous->mensualite}" size="80" style="width: 250px;" type="text" >
    </div>
	
	<div>
     <label for="subtitle" class="mandatory">Budget communication</label>
    <input id="budget_communication" name="budget_communication" value="{$rendezvous->budget_communication}" size="80" style="width: 250px;" type="text" >
    </div>
	
	<div>
     <label for="subtitle" class="mandatory">Tremplins</label>
    <input id="tremplins" name="tremplins" value="{$rendezvous->tremplins}" size="80" style="width: 250px;" type="text" >
    </div>
	
	<div>
     <label for="subtitle" class="mandatory">Pack propos&eacute; Nombre de page </label>
    <input id="pack_page" name="pack_page" value="{$rendezvous->pack_page}" size="80" style="width: 250px;" type="text" >
    </div>
	
	<div>
     <label for="subtitle" class="mandatory">A recup&eacute;r&eacute; </label>
    <input id="a_recuperer" name="a_recuperer" value="{$rendezvous->a_recuperer}" size="80" style="width: 250px;" type="text" >
    </div>
	
	<div>
     <label for="subtitle" class="mandatory">Note </label>
     <textarea name="note" >{$rendezvous->note}</textarea>
    </div>
	
	    <div id="action">
    <input name="publish" value="Enregistrer" class="main" type="submit" />

    <input value="Retour" onclick="window.location='{dispatcher->get_url action='listing'}'" type="button">
    </div>

	</form>
    </div>
      </div>
    </div>
</div>
 {$editor}