<h1>Editer Compte Admin</h1>
<script type="text/javascript">
{literal}

	function sendadd() 
{
		var nom = document.form1.nom.value;
		var prenom = document.form1.prenom.value;
		var username = document.form1.username.value;
		var pass =  document.form1.pass.value;
		var confpass =  document.form1.confpass.value;
		var email =  document.form1.email.value;
		var groupes=new Array();

 var x=document.getElementById("groupes");
 for (var i = 0; i < x.options.length; i++) {
		if(x.options[i].selected ==true){
   
      groupes.push(x.options[i].value);
  }}
   var t=document.getElementById("type");
   var type="";
 for (var i = 0; i < t.options.length; i++) {
		if(t.options[i].selected ==true){
			type=t.options[i].value;

  }}
	var url = '{/literal}{$updateur2}{literal}' + "&nom=" + nom+ "&prenom=" + prenom+ "&username=" + username+ "&pass=" +pass+ "&confpass=" +confpass+ "&email=" +email+"&groupes=" +groupes+"&type=" +type;;

	new Ajax.Request(url,
	{
		method: 'get',
		onComplete: function(transport)
		 {
			if (transport.responseText ==1) 
			{
				document.form1.submit();
				
				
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
<div id="maincontainer" >    <div id="content">
<div id="erreur" align="center"></div>
    <div id="content1">    
<form method="post" action="" name="form1">
<input type="hidden" name="action" value="process" />
<input type="hidden" name="id" value="{$admin->id}" /><br />
{if $smarty.request.saved}
<div class="message">Les modifications ont été sauvgardés</div>
{/if}


<div>
		<label for="source_detail">Nom : </label>
		<input type="text" name="nom"  />
 </div>
 <div>
		<label for="source_detail">Prénom : </label>
		<input type="text" name="prenom" />
 </div>
 <div>
		<label for="source_detail">login: </label>
		<input type="text" name="username" />
 </div>
	 <div>
		<label for="source_detail">Mot de passe: </label>
		<input type="password" name="pass"/>
	 </div>
	 
	 <div>
		<label for="source_detail">Confirmation Mot de passe: </label>
		<input type="password" name="confpass" />
	 </div>
	 
 <div>
		<label for="source_detail">Email: </label>
		<input type="text" name="email"  />
	 </div>
	 <div>
		<p><label for="source_detail">Type de compte: </label>
	
		<select id="type" name="type" style="width:175px">

           {foreach from=$typeList key=id item=list}
		<option value="{$list.id}" {if $list.selected} selected {/if}>{$list.type}</option>
		{/foreach}
                        </select>
                        </p>
	 </div>
	  <div>
		<p><label for="source_detail">Groupes: </label>
	
		<select id="groupes" name="groupes[]" style="width:175px" multiple>

           {foreach from=$groupes key=id item=list}
		<option value="{$list.id}" {if $list.selected} selected {/if}>{$list.name}</option>
		{/foreach}
                        </select>
                        </p>
	 </div>
 <div><input type="button" onclick="window.location='{dispatcher->get_url action='listing'}'" value="Retour" class="trimite" ><input type="button" value="   Confirmer" class="trimite" onClick="sendadd();"/> </div>

</fieldset>
</form>
</div>

    </div>
  </div>
      <div class="spacer"></div>
      