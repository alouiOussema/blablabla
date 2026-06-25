<h1>Nouveau devis chez {$rendezvou->identite} </h1><a style="float:right" href="{dispatcher->get_url op='managesettings'  action='view' id=$devis->prospect_id}"> &laquo;Retour fiche prospect</a>
<script type="text/javascript">
{literal}

	function sendadd() 
{
var nom = document.form1.nom.value;
		var prenom = document.form1.prenom.value;
		var tel = document.form1.tel.value;
		var raison_sociale = document.form1.raison_sociale.value;
		var email =encodeURIComponent(document.form1.email.value);
		var id =  document.form1.rdv.value;
		var adresse =encodeURIComponent(document.form1.adresse.value);
		
	var t=document.getElementById("groupe_id");
   var groupe_id="";
 for (var i = 0; i < t.options.length; i++) {
		if(t.options[i].selected ==true){
			groupe_id=t.options[i].value;

  }}
var reg = new RegExp('^[a-z0-9]+([_|\.|-]{1}[a-z0-9]+)*@[a-z0-9]+([_|\.|-]{1}[a-z0-9]+)*[\.]{1}[a-z]{2,6}$', 'i');
	 var email=document.getElementById("email").value;
	 if(email.trim().length==0)
	 {
	 document.getElementById('erreur').innerHTML ="Le champ email est obligatoire";
	 return false;
	 }
	else if(!reg.test(email))
      {
		document.getElementById('erreur').innerHTML ="Le format de l'email est invalide";
	return false;
      }
	  else{
	//var url = '{/literal}{$updateur}{literal}' + "&nom=" + nom+ "&prenom=" + prenom+ "&raison_sociale=" + raison_sociale+ "&tel=" +tel+ "&rdv=" +id+ "&email="+email+ "&id=" +id +"&groupe_id=" +groupe_id+"&adresse=" +adresse;
	var url = '{/literal}{$updateur}{literal}' + "&nom=" + nom+ "&prenom=" + prenom+ "&raison_sociale=" + raison_sociale+ "&tel=" +tel+ "&rdv=" +id+"&id=" +id +"&groupe_id=" +groupe_id;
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
<div id="erreur" align="center"></div>
<hr />
<table>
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
<tr><td></td><td><input type="button" style="min-width: 100px !important;" value="Retour" onclick="window.location='{$urlretourbtn}'" class="trimite" />
    <input type="button" style="min-width: 100px !important;"value="Envoyer" class="trimite" onclick="sendadd();" /></td>
    </tr>
    </table>
</form>
