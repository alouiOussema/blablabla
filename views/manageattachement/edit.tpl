<h1></h1>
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

<form method="post" action="" name="form1" enctype="multipart/form-data">
<input type="hidden" name="action" value="doedit" />
<input type="hidden" name="rdv" value="{$rendezvou->id}" />
<input type="hidden" name="id" value="{$attachement->id}" />
<input type="hidden" name="file1" value="{$attachement->name}" /> 
<div id="erreur" align="center"></div>
<hr />
<table>
	<tr><td>
		<label>Groupe</label></td>
    <td>    <select name="groupe_id" id="groupe_id">
        {foreach from=$groupe item=item}
        	<option value="{$item.id}" {if $attachement->groupe_id==$item.id} selected {/if}>{$item.name}</option>
        {/foreach}
        </select>

	</td>
	</tr>
     <tr>
 <td><label for="source_detail">Titre : </label></td>
  <td> <input name="title" type="text" id="title" value="{if $attachement->title}{$attachement->title}{/if}" /></td>
  </tr>
 <tr>
 <td><label for="source_detail">Pi&egrave;ce jointe : </label></td>
  <td> <input name="piece" type="file" id="piece" value="{if $attachement->name}{$attachement->name}{/if}" /></td>
  </tr>
<tr><td></td><td><input type="button" style="min-width: 100px !important;" value="Retour" onClick="window.location='{$urlretourbtn}'" class="trimite" />
  <!--  <input type="button" style="min-width: 100px !important;"value="Envoyer" class="trimite" onClick="sendadd();" /></td>-->
  <input type="submit" value="Envoyer" style="min-width: 100px !important;"  class="trimite"/></td>
    </tr>
    </table>
</form>
