<script type="text/javascript">
{literal}

	function sendadd() 
{
		var nom = document.f1.nom.value;
		var prenom = document.f1.prenom.value;
		var email = document.f1.email.value;
	    var telephone = document.f1.telephone.value;
		
		var username =  document.f1.username.value;
		var pass =  document.f1.pass.value;
		var id =  document.f1.id.value;
		
	var url = '{/literal}{$updateur4}{literal}' + "&nom=" + nom+ "&prenom=" + prenom+ "&email=" + email+ "&telephone=" +telephone+ "&username=" +username+ "&pass=" +pass+ "&id=" +id;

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
    <h1 class="bid_1110 icon">Profil du Commercial </h1>

    <div id="content1">

{if $smarty.request.saved eq 1}<div class="message">Les modifications ont été sauvgardées avec succès.</div>{/if}
    <form method="post" enctype="multipart/form-data" action=""  id="f1" name="f1">
<input type="hidden" name="action" value="doedit" />
<input type="hidden" name="id" value="{$chef_projet->id}" />
   
    <fieldset class="long">
    
    <div style="display: none;">
    
    <label for="reference" class="mandatory">Référence</label>
    <span>Référence Interne</span>
    <input id="reference" name="reference" value="" size="64" style="width: 500px;" type="text">
    </div>


   

    <div>
    
    <label for="title" class="mandatory">Nom</label><span><br>
    
    <input id="nom" name="nom" value="{$chef_projet->nom}" size="64" maxlength="64" style="width: 450px;" onkeydown="CountLeft(this,$('left'),64);" onkeyup="CountLeft(this,$('left'),64);" type="text">
    <input name="left" id="left" readonly="readonly" size="3" maxlength="3" value="64" type="text">
    <span><b>caractères restants</b></span>
    </span>
	
	</div>


    <div>
    
    <label for="subtitle" class="mandatory">Pr&eacute;nom</label>
    <br>
    <input id="prenom" name="prenom" value="{$chef_projet->prenom}" size="80" style="width: 450px;" type="text" onkeydown="CountLeft(this,$('leftp'),64);" onkeyup="CountLeft(this,$('leftp'),64);">
	    <input name="leftp" id="leftp" readonly="readonly" size="3" maxlength="3" value="64" type="text">
    <span><b>caractères restants</b></span>
    </div>
<div>
    <label for="subtitle" class="mandatory">E-mail</label>
    <input id="email" name="email" value="{$chef_projet->email}" size="80" style="width: 250px;" type="text" >
    </div> 
    
    
	

	
	
	<div>
    <label for="subtitle" class="mandatory">T&eacute;l&eacute;phone</label>

    <input id="telephone" name="telephone" value="{$chef_projet->telephone}" size="80" style="width: 250px;" type="text" >
    </div>
	<div>
    <label for="subtitle" class="mandatory">Portable</label>
    <input id="portable" name="portable" value="{$chef_projet->portable}" size="80" style="width: 250px;" type="text" >
    </div> 
     
   <div>
    <label for="subtitle" class="mandatory">Date d'embauche </label>

     {$dateselectorstart}
    </div>
	
	
		<div>
    
    <label for="description" class="mandatory">Adresse</label>
  <textarea name="adresse" >{$chef_projet->adresse}</textarea>
    </div>   
	
	 <div>
		<label for="source_detail" class="mandatory">login: </label>
		<input type="text" name="username" value="{$chef_projet->username}" />
 </div>
	 <div>
		<label for="source_detail" class="mandatory">Mot de passe: </label>
		<input type="password" name="pass" value="{$chef_projet->pass}" />
	 </div>

	
	
	
	
	
	
        <br />

    
    <div id="action">
    <input name="publish" value="Enregistrer et publier" class="main" type="button" onClick="sendadd();">

    <input value="Retour" onclick="window.location='{dispatcher->get_url action='listing'}'" type="button">
    </div>
	
	</form>
    </div>
      </div>
    </div>
</div>
 {$editor}