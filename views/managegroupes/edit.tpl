<script type="text/javascript">
{literal}


	function sendadd() 
{
		var name = document.form1.name.value;
		var abreviation = document.form1.abreviation.value;
		var logo=document.form1.logo.value;
		var logo1=document.form1.logo1.value;
		var color1=document.form1.color1.value;
		var mail=document.form1.mail.value;
		//var iddesg =  document.form1.iddesg.value;
	var url = '{/literal}{$updateurl}{literal}' + "&name="+name+"&logo="+logo+"&abreviation="+abreviation+"&logo1="+logo1+"&color1="+color1+"&mail="+mail;
	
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
<form id="form1" class="tabular" method="post"  name="form1" enctype="multipart/form-data">
<input type="hidden" name="action" value="doedit" />
<input type="hidden" name="id" value="{$groupe->id}" />
<input type="hidden" name="logo1" id="logo1" value="{$groupe->logo}" /><br />
<div id="erreur" align="center"></div>
{if $smarty.request.saved}
<div class="message">Les modifications ont été sauvgardés</div>
{/if}
<div id="erreur" align="center"></div>

<div><p>
		<label for="source_detail">Groupe : </label>
		<input type="text" name="name" id="name"value="{$groupe->name}"/></p>
 </div>
<div><p>
		<label for="source_detail">Abr&eacute;viation : </label>
		<input type="text" name="abreviation" id="abreviation" value="{$groupe->abreviation}"/></p>
 </div>
 <div><p>
		<label for="source_detail">Email : </label>
		<input type="text" name="mail" id="mail" value="{$groupe->mail}"/></p>
 </div>
 <div><p>
		<label for="source_detail">Logo : </label>
        <input name="logo" type="file" id="logo" value="" /><br />
        
        </p>
        <p><label></label>{if $groupe->logo} <img src="images/groupes_logos/{$groupe->logo}" width="230px" height="74px"/> {/if}</p>
 </div>
 <div><p>
		<label for="source_detail">Code couleur : </label>
		<input type="text" name="color1" id="color1" value="{$groupe->color}"/></p>
 </div>
 <div><p><input style="width:130px;" type="button" value="Confirmer"  onclick="sendadd();" class="trimite"/> </p></div>

</fieldset>
</form>
</div>
</div>

    </div>
  </div>
      <div class="spacer"></div>
      