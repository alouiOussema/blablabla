<h1>Nouveau devis chez {$rendezvou->identite} </h1> <a style="float:right" href="{dispatcher->get_url op='managesettings'  action='view' id=$devis->prospect_id}"> &laquo;Retour fiche prospect</a>
{$js}
<script type="text/javascript">
{literal}
function changeNum()
{
	if(document.getElementById("type_pro").checked == true)
	{
		document.getElementById("type_pro").checked = true;
	document.getElementById("num_fact").value="Proforma";
	}
else if(document.getElementById("type_pro").checked == false)
{
	document.getElementById("type_pro").checked = false;
	document.getElementById("num_fact").value=document.getElementById("num_fact_next").value;
}
}

function changeNumentreprise()
{
	
	var currentnumFCT = document.getElementById("num_fact_next").value;
	
	document.getElementById("num_fact_next").value=document.getElementById("num_fact_next1").value;
	document.getElementById("num_fact_next1").value=currentnumFCT;
	
	
	
	if(document.getElementById("type_pro").checked == false)
{
	document.getElementById("type_pro").checked = false;
	document.getElementById("num_fact").value=document.getElementById("num_fact_next").value;
}
}
	function sendadd() 
{
var nom = document.form1.nom.value;
		var prenom = document.form1.prenom.value;
		var tel = document.form1.tel.value;
		var raison_sociale = document.form1.raison_sociale.value;
		var email =encodeURIComponent(document.form1.email.value);
		var id =  document.form1.rdv.value;
		var adresse =encodeURIComponent(document.form1.adresse.value);
			var entreprise = document.form1.entreprise.value;
		
	var t=document.getElementById("groupe_id");
   var groupe_id="";
 for (var i = 0; i < t.options.length; i++) {
		if(t.options[i].selected ==true){
			groupe_id=t.options[i].value;

  }}
var reg = new RegExp('^[a-z0-9]+([_|\.|-]{1}[a-z0-9]+)*@[a-z0-9]+([_|\.|-]{1}[a-z0-9]+)*[\.]{1}[a-z]{2,6}$', 'i');
	 var email=document.getElementById("email").value;
	   if(document.getElementById("num_fact").value=="")
	 {
	 document.getElementById('erreur').innerHTML ="Le num&eacutero du facture est obligatoire";
	 return false;
	 }
	 else if(email.trim().length==0)
	 {
	 document.getElementById('erreur').innerHTML ="Le champ email est obligatoire";
	 return false;
	 }
	else if(!reg.test(email))
      {
		document.getElementById('erreur').innerHTML ="Le format de l'email est invalide";
	return false;
      }
	   else if(document.getElementById("date_fact").value=="")
	 {
	 document.getElementById('erreur').innerHTML ="La date est obligatoire";
	 return false;
	 }
	 else   if(document.getElementById("nom").value=="")
	 {
	 document.getElementById('erreur').innerHTML ="Le nom est obligatoire";
	 return false;
	 }
	
	  else{
	//var url = '{/literal}{$updateur}{literal}' + "&nom=" + nom+ "&prenom=" + prenom+ "&raison_sociale=" + raison_sociale+ "&tel=" +tel+ "&rdv=" +id+ "&email="+email+ "&id=" +id +"&groupe_id=" +groupe_id+"&adresse=" +adresse;
	var url = '{/literal}{$updateur}{literal}' + "&nom=" + nom+ "&prenom=" + prenom+ "&raison_sociale=" + raison_sociale+ "&tel=" +tel+ "&rdv=" +id+"&id=" +id +"&groupe_id=" +groupe_id+"&entreprise=" +entreprise;
	new Ajax.Request(url,
	{
		method: 'get',
		onComplete: function(transport) {
			
			if (transport.responseText ==1) {
				
				document.form1.submit();
				
				
			} else {
				
				document.getElementById('erreur').innerHTML =transport.responseText;
			}
		}
	}
	);
}}
{/literal}
</script>

<form method="post" action="" name="form1">
<input type="hidden" name="action" value="doadd_devis" />
<input type="hidden" name="rdv" value="{$rendezvou->id}" />
<input type="hidden" name="id" value="{$devis->id}" />

<div id="erreur" align="center">{if $smarty.request.err=="num"}Le num&eacutero du facture existe d&eacute;j&agrave; {elseif $smarty.request.err=="mnt"}Vous devez remplir le montant en lettres avant d'envoyer la facture{/if}</div>
<hr />
<table>
	<tr><td>
		<label>Facturation</label></td>
    <td>    <select name="entreprise" id="entreprise" onchange="changeNumentreprise();">
	     {if $devis->entreprise}
        {foreach from=$entreprises item=item}
		
        	<option value="{$item.id}" {if $devis->entreprise==$item.id} selected="selected"{/if}>{$item.name}</option>
      
          {if $devis->entreprise==$item.id} 
		  {assign var=fctnumber value=$item.next+1}
		   {else}
		   {assign var=fctnumber1 value=$item.next+1}
		  {/if}
	  {/foreach}
	  
	  {else}
	  {foreach from=$entreprises item=item}
		
        	<option value="{$item.id}" {if $rendezvou->entreprise==$item.id}selected="selected"{/if} >{$item.name}</option>
      {if $rendezvou->entreprise==$item.id}
 {assign var=fctnumber value=$item.next+1}
	 {else}
	  {assign var=fctnumber1 value=$item.next+1}
 {/if}
	  {/foreach}
		  {/if}
        </select>
<br>
<input type="hidden" name="num_fact_next" id="num_fact_next" value="{$fctnumber}"/>
	<input type="hidden" name="num_fact_next1" id="num_fact_next1" value="{$fctnumber1}"/>

	</td>
<tr>  <td>
		<label>Facture proforma</label></td>
		<td><input type="checkbox"  value="1" name="type_pro" id="type_pro"{if $devis->id} {if $devis->type_fact==1} checked{/if}{else}checked{/if} onclick="changeNum();"/></td>

</tr>
	<tr><td>
		<label>Groupe</label></td>
    <td>    <select name="groupe_id" id="groupe_id">
        {foreach from=$groupe item=item}
        	<option value="{$item.id}">{$item.name}</option>
        {/foreach}
        </select>

	</td>
	</tr>
	 <tr>  <td>
		<label>Numéro Facture</label></td>
		<td><input type="text" name="num_fact" id="num_fact" value="{if $devis->id}  {if $devis->type_fact==1}Proforma{else}{if $devis->num_facture} {$devis->num_facture}{else}{$fctnumber}{/if}{/if}{else}Proforma{/if}"  /></td>

</tr>
     <tr>  <td>
		<label>Bon de commande</label></td>
		<td><input type="text" name="bon_commande" id="bon_commande" value="{$devis->bon_commande}"  /></td>

</tr>
	 <tr>  <td>
		<label>Date Facture</label></td>
		<td>{$date_fact}</td>
		<!--<td><input name="date_fact" id="date_fact" value="{$devis->date_facturation}"  /></td>-->

</tr>

	 <tr>  <td>
		<label>TVA</label></td>
		<td><select id="tva" name="tva"> 
		{if $devis->tva} 
     {foreach from=$tvas item=tva}
	  <option value="{$tva.id}" {if $devis->tva==$tva.id} selected="selected"{/if}>{$tva.tva}%</option>
    {/foreach}
		{else}
		
		 {foreach from=$tvas item=tva}
	  <option value="{$tva.id}" {if $tva.id=="2"} selected="selected"{/if}>{$tva.tva}%</option>
    {/foreach}
	{/if}
      </select></td>
		<!--<td><input name="date_fact" id="date_fact" value="{$devis->date_facturation}"  /></td>-->

</tr>
	 <tr>  <td>
		<label>Statut</label></td>
		<td><select id="statut" name="statut"> 
     {foreach from=$statuss item=status}
	  <option value="{$status.id}" {if $devis->statut==$status.id} selected="selected"{/if}>{$status.status}</option>
    {/foreach}
      </select></td>
		<!--<td><input name="date_fact" id="date_fact" value="{$devis->date_facturation}"  /></td>-->

</tr>
        <tr>  <td>
		<label>Montant en lettres</label></td>
		<td><textarea   name="montant_lettres" id="montant_lettres"> {$devis->montant_en_lettres} </textarea></td>

</tr>
  <tr>  <td>
		<label>Raison sociale</label></td>
		<td><input name="raison_sociale" id="raison_sociale" value="{if $devis->raison_sociale}{$devis->raison_sociale}{else}{$rendezvou->identite}{/if}"  /></td>

</tr>
    
	<tr><td>
		<label>Nom</label></td>
		<td><input name="nom" id="nom" value="{if $devis->nom}{$devis->nom} {elseif $contact.nom}{$contact.nom}{else}{$rendezvou->name_respensable}{/if}"></td>

	</tr>
	<tr><td>
		<label>Prenom</label></td>
		<td><input name="prenom" id="prenom" value="{if $devis->prenom}{$devis->prenom} {elseif $contact.prenom}{$contact.prenom}{else}{/if}"></td>
</tr>
	<tr><td>
		<label>Téléphone</label></td>
		<td><input name="tel" id="tel" value="{if $devis->tel}{$devis->tel} {elseif $contact.tel}{$contact.tel}{else}{$rendezvou->telephone}{/if}"></td>

	</tr>
		<tr>
		<td>
		<label>Email</label></td>
		<td><input name="email" id="email" value="{if $devis->email}{$devis->email}{elseif $contact.email}{$contact.email}{else}{$rendezvou->mail}{/if}" required>

	</td></tr>
	<tr>
		<td><label>Adresse</label></td>
		<td><input name="adresse"  id="adresse" value="{if $devis->adresse}{$devis->adresse}{else}{$rendezvou->address}{/if}"></td>

	</tr>
	<tr>
		<td><label>Matricule Fiscale</label></td>
		<td><input name="matriculef"  id="matriculef" value="{if $devis->id}{$devis->mf}{else}{$rendezvou->tva}{/if}"></td>

	</tr>
<tr><td></td><td><input type="button" style="min-width: 100px !important;" value="Retour" onclick="window.location='{$urlretourbtn}'" class="trimite" />
    <input type="button" style="min-width: 100px !important;"value="Envoyer" class="trimite" onclick="sendadd();" /></td>
    </tr>
    </table>
</form>
