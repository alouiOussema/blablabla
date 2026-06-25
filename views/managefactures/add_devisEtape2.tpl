<h1>Nouveau devis chez {$rendezvou->identite} </h1>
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
<input type="hidden" name="action" value="doadd_devisEtape2" />
<input type="hidden" name="id" value="{$devis->id}" />
<div id="erreur" align="center"></div>
<hr />
<table>
	 <tr>  <td>
		<label>Numéro Facture</label></td>
		<td><input type="number" min="1" step="1" name="num_fact" id="num_fact" value="{$devis->num}"  /></td>

</tr>
    
	 <tr>  <td>
		<label>Date Facture</label></td>
		<td>{$date_fact}</td>
		<td><input name="date_fact" id="date_fact" value="{$devis->date_facturation}"  /></td>

</tr>
    
<tr><td></td><td><input type="button" style="min-width: 100px !important;" value="Retour" onclick="window.location='{$urlretourbtn}'" class="trimite" />
    <input type="button" style="min-width: 100px !important;"value="Envoyer" class="trimite" onclick="sendadd();" /></td>
    </tr>
    </table>
</form>
