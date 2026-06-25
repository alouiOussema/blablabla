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
    <form method="post"   class="tabular" enctype="multipart/form-data" action=""  id="f1" name="f1">
<input type="hidden" name="action" value="doedit" />
<input type="hidden" name="id" value="{$rendezvous->id}" />
<input type="hidden" name="type" value="{$type}" />
<input type="hidden" name="commercial_id" value="{$commercial_id}" />
   
    <fieldset class="long">
    
   <div>
		<p>
     <label for="subtitle" class="mandatory">Nom du vendeur</label>
    <input id="name_respensable" name="name_vendeur" value="{$rendezvous->name_vendeur}" size="80" style="width: 250px;" type="text" ></p>
    </div> 
    <div>
    
    <p>
    <label for="title" class="mandatory">Identité de la société </label>
   
    
    <input id="identite" name="identite" value="{$rendezvous->identite}" size="64" maxlength="64" style="width: 450px;"  type="text"></p>
  
  
	
	</div>

    <div {if $type!=0}style="display:none;"{/if}><p>
    
    <label for="subtitle" class="mandatory">Date :</label>
 
    {$date}</p>
    </div>
	<div><p>
      <label class="mandatory" for="media">Type de site</label>
      <select id="but_visit" name="but_visit">
      <option value="Vitrine" {if $rendezvous->but_visit eq 'Vitrine'} selected="selected"{/if}>Vitrine</option>
      <option value="Dynamique" {if $rendezvous->but_visit eq 'Dynamique'} selected="selected"{/if}>Dynamique</option>
      <option value="E-commerce" {if $rendezvous->but_visit eq 'E-commerce'} selected="selected"{/if}>E-commerce</option>
      </select>
      </div>
	
	<div>
	<p>
    <label for="subtitle" class="mandatory">Nombre de pages</label>
     <select name="prix">
      <option value="1" {if $rendezvous->prix eq '1'} selected="selected"{/if}>1</option>
      <option value="2" {if $rendezvous->prix eq '2'} selected="selected"{/if}>2</option>
      <option value="3" {if $rendezvous->prix eq '3'} selected="selected"{/if}>3</option>
       <option value="4" {if $rendezvous->prix eq '4'} selected="selected"{/if}>4</option>
        <option value="5" {if $rendezvous->prix eq '5'} selected="selected"{/if}>5</option>
         <option value="Illimité" {if $rendezvous->prix eq 'Illimité'} selected="selected"{/if}>Illimité</option></select>
    </div> 
     
   </p>
	
	
		<div>
		<p>
     <label for="subtitle" class="mandatory">Nom du responsable</label>
    <input id="name_respensable" name="name_respensable" value="{$rendezvous->name_respensable}" size="80" style="width: 250px;" type="text" ></p>
    </div> 
    
   <div>
   <p>
     <label for="subtitle" class="mandatory">Téléphone</label>
    <input id="telephone" name="telephone" value="{$rendezvous->telephone}" size="80" style="width: 250px;" type="text" ></p>
    </div> 
	   <div>
   <p>
     <label for="subtitle" class="mandatory">Téléphone 2 </label>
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
     </p>
    </div>
		<div>
	<p>
     <label for="subtitle" class="mandatory">Ville </label>
	  <input id="ville" name="ville" value="{$rendezvous->ville}" size="80" style="width: 250px;" type="text" ></p>
     </p>
    </div>
		<div>
	<p>
     <label for="subtitle" class="mandatory">Code Postal </label>
	  <input id="codepostal" name="codepostal" value="{$rendezvous->codepostal}" size="80" style="width: 250px;" type="text" ></p>
     </p>
    </div>
	<br/><br/>
    <div >
     <p><label for="subtitle" class="mandatory">Options </label><br/>
     
     <input type="checkbox" name="lm" {if $rendezvous->lm==1 }checked="checked"{/if}>   Lecteur multimédia (audio et vidéo)<br/>
     <input type="checkbox" name="ca" {if $rendezvous->ca==1}checked="checked"{/if}>   Création de 5 adresses mail
<br/>
     <input type="checkbox" name="ts" {if $rendezvous->ts==1}checked="checked"{/if}>   Traduction du site
<br/>
     <input type="checkbox" name="gp" {if $rendezvous->gp==1}checked="checked"{/if}>   Gestion de planning
<br/>
     <input type="checkbox" name="rl" {if $rendezvous->rl==1}checked="checked"{/if}>   Réservation en ligne
<br/>
     <input type="checkbox" name="os" {if $rendezvous->os==1}checked="checked"{/if}>   Outil statistique
<br/>
     <input type="checkbox" name="vf"{if $rendezvous->vf==1}checked="checked"{/if}>   Validation finale ,Mise en ligne<br/>
     
     </p>
     <br/><br/>
<div {if $type!=0}style="display:none;"{/if}>
     <p><label for="subtitle" class="mandatory">Avancement </label><br/>
     
     <input type="checkbox" name="valide" {if $rendezvous->valide==1 }checked="checked"{/if}>   Validation du projet<br/>
     <input type="checkbox" name="demare" {if $rendezvous->demare==1}checked="checked"{/if}>    Démarrage du projet<br/>
     <input type="checkbox" name="prop_graph" {if $rendezvous->prop_graph==1}checked="checked"{/if}>   Propostions graphiques<br/>
     <input type="checkbox" name="valid_graph" {if $rendezvous->valid_graph==1}checked="checked"{/if}>   Validation graphique<br/>
     <input type="checkbox" name="ver_beta" {if $rendezvous->ver_beta==1}checked="checked"{/if}>   Livraison version "Béta"<br/>
     <input type="checkbox" name="corr_final" {if $rendezvous->corr_final==1}checked="checked"{/if}>   Corrections finales<br/>
     <input type="checkbox" name="valid_f"{if $rendezvous->valid_f==1}checked="checked"{/if}>   Validation finale ,Mise en ligne<br/>
     
     </p>
         </div>
    
	
	
	
	
	<div>
	<p>
     <label for="subtitle" class="mandatory">Note </label>
     <textarea name="note"   class="wiki-edit">{$rendezvous->note}</textarea></p>
    </div>
	<div>
	<p>
     <label for="subtitle" class="mandatory">Upload fichiers </label>
     <br/><input type="file" name="file1"><br/>
     <input type="file" name="file2"><br/>
     <input type="file" name="file3"><br/>
     <input type="file" name="file4"><br/></p>
    </div>
	    <div id="action">
    <input name="publish"  style="width:130px;" value="Enregistrer" class="main" type="button"  onClick="sendadd();">

    <input value="Retour"  style="width:130px;" onclick="window.location='{dispatcher->get_url action='listing'}'" type="button">
    </div>

	</form>
	
   
	</div>
      </div>
    </div>
</div>
 {$editor}