<script type="text/javascript">
{literal}


	function sendadd() 
{
		var name = document.form1.name.value;
		var abreviation = document.form1.abreviation.value;
		var logo=document.form1.logo.value;
		var logo1=document.form1.logo1.value;
		var rne1=document.form1.rne1.value;
		var patente1=document.form1.patente1.value;
		var tel=document.form1.tel.value;
		var rib=document.form1.rib.value;
		var mf=document.form1.mf.value;
		var adresse=document.form1.adresse.value;
		var mail=document.form1.mail.value;
		//var iddesg =  document.form1.iddesg.value;
	var url = '{/literal}{$updateurl}{literal}' + "&name="+name+"&logo="+logo+"&abreviation="+abreviation+"&logo1="+logo1+"&rne1="+rne1+"&patente1="+patente1+"&tel="+tel+"&mail="+mail+"&rib="+rib+"&mf="+mf+"&adresse="+adresse;
	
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
<script type="text/javascript" src="js/ckeditor/ckeditor.js"></script>
<div id="maincontainer" >    <div id="content">
  
    <div id="content1">  
 <div class="box">
<form id="form1" class="tabular" method="post"  name="form1" enctype="multipart/form-data">
<input type="hidden" name="action" value="doedit" />
<input type="hidden" name="id" value="{$entreprise->id}" />
<input type="hidden" name="logo1" id="logo1" value="{$entreprise->logo}" /><br />
<input type="hidden" name="rne1" value="{$entreprise->rne}" /> 
<input type="hidden" name="patente1" value="{$entreprise->patente}" /> 
<div id="erreur" align="center"></div>
{if $smarty.request.saved}
<div class="message">Les modifications ont été sauvgardés</div>
{/if}
<div id="erreur" align="center"></div>

<div><p>
		<label for="source_detail">Entreprise : </label>
		<input type="text" name="name" id="name"value="{$entreprise->name}"/></p>
 </div>
<div><p>
		<label for="source_detail">Abr&eacute;viation : </label>
		<input type="text" name="abreviation" id="abreviation" value="{$entreprise->abreviation}"/></p>
 </div>
 <div><p>
		<label for="source_detail">Email : </label>
		<input type="text" name="mail" id="mail" value="{$entreprise->mail}"/></p>
 </div>
 <div><p>
		<label for="source_detail">Téléphone : </label>
		<input type="text" name="tel" id="tel" value="{$entreprise->tel}"/></p>
 </div>
 <div><p>
		<label for="source_detail">Adresse : </label>
		<input type="text" name="adresse" id="adresse" value="{$entreprise->adresse}"/></p>
 </div>
 <div><p>
		<label for="source_detail">Matricule Fiscale : </label>
		<input type="text" name="mf" id="mf" value="{$entreprise->mf}"/></p>
 </div>
  <div><p>
		<label for="source_detail">RIB: </label>
		
		    <textarea  name="rib" id="rib" cols="10" >{$entreprise->rib}</textarea>
		<br/><br/>
	
	<script type="text/javascript">
          {literal}CKEDITOR.replace( 'rib'); {/literal}
		  </script>
		</p>
 </div>
   
 <div><p>
		<label for="source_detail">Logo : </label>
        <input name="logo" type="file" id="logo" value="" /><br />
        
        </p>
        <p><label></label>{if $entreprise->logo} <img src="images/groupes_logos/{$entreprise->logo}" width="230px" height="74px"/> {/if}</p>
 </div>
  <div><p>
		<label for="source_detail">RNE : </label>
             <input name="rne" type="file" id="rne" value="{if $entreprise->rne}{$entreprise->rne}{/if}" />  <br />
     <br />  {$entreprise->rne} 
	   </p>
  </div>
  <div><p>
		<label for="source_detail">Patente : </label>
      
        <input name="patente" type="file" id="patente" value="{if $entreprise->patente}{$entreprise->patente}{/if}" />  <br />
        <br />{$entreprise->patente}
        </p>
        </div>
 <div><p><input style="width:130px;" type="button" value="Confirmer"  onclick="sendadd();" class="trimite"/> </p></div>

</fieldset>
</form>
</div>
</div>

    </div>
  </div>
      <div class="spacer"></div>
      