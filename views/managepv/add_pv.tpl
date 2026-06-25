<h1>Nouveau PV chez {$rendezvou->identite} </h1>
<script type="text/javascript">
{literal}

	function sendadd() 
{
var nom = document.form1.nom.value;
		var prenom = document.form1.prenom.value;
		var tel = document.form1.tel.value;
		var raison_sociale = document.form1.raison_sociale.value;
		var email = document.form1.email.value;
		var id =  document.form1.rdv.value;
		var adresse =  document.form1.adresse.value;
		
	var t=document.getElementById("groupe_id");
   var groupe_id="";
 for (var i = 0; i < t.options.length; i++) {
		if(t.options[i].selected ==true){
			groupe_id=t.options[i].value;

  }}

	var url = '{/literal}{$updateur}{literal}' + "&nom=" + nom+ "&prenom=" + prenom+ "&raison_sociale=" + raison_sociale+ "&tel=" +tel+ "&rdv=" +id+ "&email="+email+ "&id=" +id +"&groupe_id=" +groupe_id+"&adresse=" +adresse;
	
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
}
{/literal}
</script>

<form method="post" action="" name="form1">
<input type="hidden" name="action" value="doadd_pv" />
<input type="hidden" name="rdv" value="{$rendezvou->id}" />
<input type="hidden" name="id" value="{$pv->id}" />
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
		<td><input name="raison_sociale" id="raison_sociale" value="{if $pv->raison_sociale}{$pv->raison_sociale}{else}{$rendezvou->identite}{/if}"  /></td>

</tr>
    
	<tr><td>
		<label>Nom</label></td>
		<td><input name="nom" id="nom" value="{if $pv->nom}{$pv->nom} {elseif $contact.nom}{$contact.nom}{else}{$rendezvou->name_respensable}{/if}"></td>

	</tr>
	<tr><td>
		<label>Prenom</label></td>
		<td><input name="prenom" id="prenom" value="{if $pv->prenom}{$pv->prenom} {elseif $contact.prenom}{$contact.prenom}{else}{/if}"></td>
</tr>
	<tr><td>
		<label>T&eacute;l&eacute;phone</label></td>
		<td><input name="tel" id="tel" value="{if $pv->tel}{$pv->tel} {elseif $contact.tel}{$contact.tel}{else}{$rendezvou->telephone}{/if}"></td>

	</tr>
		<tr>
		<td>
		<label>Email</label></td>
		<td><input name="email" id="email" value="{if $pv->email}{$pv->email}{elseif $contact.email}{$contact.email}{else}{$rendezvou->mail}{/if}">

	</td></tr>
	<tr>
		<td><label>Adresse</label></td>
		<td><input name="adresse"  id="adresse" value="{if $pv->adresse}{$pv->adresse}{else}{$rendezvou->address}{/if}"></td>

	</tr>
<tr><td></td><td><input type="button" style="min-width: 100px !important;" value="Retour" onClick="window.location='{$urlretourbtn}'" class="trimite" />
    <input type="button" style="min-width: 100px !important;"value="Envoyer" class="trimite" onClick="sendadd();" /></td>
    </tr>
    </table>
</form>
