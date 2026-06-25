<h1>Mon Compte</h1>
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
		var id =  document.form1.id.value;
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
 // alert(groupes);
	var url = '{/literal}{$updateurl}{literal}' + "&nom=" + nom+ "&prenom=" + prenom+ "&username=" + username+ "&pass=" +pass+ "&confpass=" +confpass+ "&email=" +email+ "&id=" +id +"&groupes=" +groupes+"&type=" +type;
	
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
<div id="maincontainer" >    <div id="content">
  
    <div id="content1">  
 <div class="box">
<form id="issue-form" class="tabular" method="post" action="" name="form1">
<input type="hidden" name="action" value="process" />
<input type="hidden" name="id" value="{$admin->id}" /><br />
{if $smarty.request.saved}
<div class="message">Les modifications ont été sauvgardés</div>
{/if}
<div id="erreur" align="center"></div>

<div><p>
		<label for="source_detail">Nom : </label>
		<input type="text" name="nom" value="{$admin->nom}" {if $disabled==1} disabled="disabled" {/if}/></p>
 </div>
 <div><p>
		<label for="source_detail">Prénom : </label>
		<input type="text" name="prenom" value="{$admin->prenom}" {if $disabled==1} disabled="disabled" {/if}/></p>
 </div>
 <div><p>
		<label for="source_detail">login: </label>
		<input type="text" name="username" value="{$admin->username}"{if $disabled==1} disabled="disabled" {/if} /></p>
 </div>
	 <div><p>
		<label for="source_detail">Mot de passe: </label>
		<input type="password" name="pass" value="{$admin->pass}" {if $disabled==1} disabled="disabled" {/if}/></p>
	 </div>
	 
	 <div><p>
		<label for="source_detail">Confirmation Mot de passe: </label>
		<input type="password" name="confpass" value="{$admin->pass}"  {if $disabled==1} disabled="disabled" {/if}/></p>
	 </div>
	 
 <div>
		<p><label for="source_detail">Email: </label>
		<input type="text" name="email" value="{$admin->email}" {if $disabled==1} disabled="disabled" {/if}/></p>
	 </div>
<div>
		<p><label for="source_detail">Type de compte: </label>
	
		<select id="type" name="type" style="width:175px" {if $disabled==1} disabled="disabled" {/if}>

           {foreach from=$typeList key=id item=list}
		<option value="{$list.id}" {if $list.selected} selected {/if} {if $list.id==1} disabled {/if}>{$list.type}</option>
		{/foreach}
                        </select>
                        </p>
	 </div>
	  <div>
		<p><label for="source_detail">Groupes: </label>
	
		<select id="groupes" name="groupes[]" style="width:175px" multiple {if $disabled==1} disabled="disabled" {/if}>

           {foreach from=$groupes key=id item=list}
		<option value="{$list.id}" {if $list.selected} selected {/if}>{$list.name}</option>
		{/foreach}
                        </select>
                        </p>
	 </div>
  <div>
		
		<p><label for="source_detail">Il peut g&eacute;rer les cat&eacute;gories suivantes: </label>
			<ul class="tab">
				{foreach from=$controllers key=key item=controller}<li><input type="checkbox" name = "c{$controller.id}" value="1" {if $controller.checked or $admin->id eq 1}checked{/if} {if $admin->id eq 1}disabled{/if} />{$controller.name}</li>
				{/foreach}
			</ul>
		 </p>
	</div>
 <div><p><input style="width:130px;" type="button" value="   Confirmer" class="trimite" onclick="sendadd();" {if $disabled==1} disabled="disabled" {/if}/> </p></div>

</fieldset>
</form>
</div>
</div>

    </div>
  </div>
      <div class="spacer"></div>
      