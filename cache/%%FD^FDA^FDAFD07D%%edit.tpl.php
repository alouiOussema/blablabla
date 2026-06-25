<?php /* Smarty version 2.6.31, created on 2026-06-10 11:30:22
         compiled from manageentreprises/edit.tpl */ ?>
<script type="text/javascript">
<?php echo '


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
	var url = \''; ?>
<?php echo $this->_tpl_vars['updateurl']; ?>
<?php echo '\' + "&name="+name+"&logo="+logo+"&abreviation="+abreviation+"&logo1="+logo1+"&rne1="+rne1+"&patente1="+patente1+"&tel="+tel+"&mail="+mail+"&rib="+rib+"&mf="+mf+"&adresse="+adresse;
	
	new Ajax.Request(url,
	{
		method: \'get\',
		onComplete: function(transport) {
			
			if (transport.responseText ==1) {
				
				document.form1.submit();
				
				
			} else {
				
				document.getElementById(\'erreur\').innerHTML =transport.responseText;
			}
		}
	}
	);
}
'; ?>

</script>
<script type="text/javascript" src="js/ckeditor/ckeditor.js"></script>
<div id="maincontainer" >    <div id="content">
  
    <div id="content1">  
 <div class="box">
<form id="form1" class="tabular" method="post"  name="form1" enctype="multipart/form-data">
<input type="hidden" name="action" value="doedit" />
<input type="hidden" name="id" value="<?php echo $this->_tpl_vars['entreprise']->id; ?>
" />
<input type="hidden" name="logo1" id="logo1" value="<?php echo $this->_tpl_vars['entreprise']->logo; ?>
" /><br />
<input type="hidden" name="rne1" value="<?php echo $this->_tpl_vars['entreprise']->rne; ?>
" /> 
<input type="hidden" name="patente1" value="<?php echo $this->_tpl_vars['entreprise']->patente; ?>
" /> 
<div id="erreur" align="center"></div>
<?php if ($_REQUEST['saved']): ?>
<div class="message">Les modifications ont été sauvgardés</div>
<?php endif; ?>
<div id="erreur" align="center"></div>

<div><p>
		<label for="source_detail">Entreprise : </label>
		<input type="text" name="name" id="name"value="<?php echo $this->_tpl_vars['entreprise']->name; ?>
"/></p>
 </div>
<div><p>
		<label for="source_detail">Abr&eacute;viation : </label>
		<input type="text" name="abreviation" id="abreviation" value="<?php echo $this->_tpl_vars['entreprise']->abreviation; ?>
"/></p>
 </div>
 <div><p>
		<label for="source_detail">Email : </label>
		<input type="text" name="mail" id="mail" value="<?php echo $this->_tpl_vars['entreprise']->mail; ?>
"/></p>
 </div>
 <div><p>
		<label for="source_detail">Téléphone : </label>
		<input type="text" name="tel" id="tel" value="<?php echo $this->_tpl_vars['entreprise']->tel; ?>
"/></p>
 </div>
 <div><p>
		<label for="source_detail">Adresse : </label>
		<input type="text" name="adresse" id="adresse" value="<?php echo $this->_tpl_vars['entreprise']->adresse; ?>
"/></p>
 </div>
 <div><p>
		<label for="source_detail">Matricule Fiscale : </label>
		<input type="text" name="mf" id="mf" value="<?php echo $this->_tpl_vars['entreprise']->mf; ?>
"/></p>
 </div>
  <div><p>
		<label for="source_detail">RIB: </label>
		
		    <textarea  name="rib" id="rib" cols="10" ><?php echo $this->_tpl_vars['entreprise']->rib; ?>
</textarea>
		<br/><br/>
	
	<script type="text/javascript">
          <?php echo 'CKEDITOR.replace( \'rib\'); '; ?>

		  </script>
		</p>
 </div>
   
 <div><p>
		<label for="source_detail">Logo : </label>
        <input name="logo" type="file" id="logo" value="" /><br />
        
        </p>
        <p><label></label><?php if ($this->_tpl_vars['entreprise']->logo): ?> <img src="images/groupes_logos/<?php echo $this->_tpl_vars['entreprise']->logo; ?>
" width="230px" height="74px"/> <?php endif; ?></p>
 </div>
  <div><p>
		<label for="source_detail">RNE : </label>
             <input name="rne" type="file" id="rne" value="<?php if ($this->_tpl_vars['entreprise']->rne): ?><?php echo $this->_tpl_vars['entreprise']->rne; ?>
<?php endif; ?>" />  <br />
     <br />  <?php echo $this->_tpl_vars['entreprise']->rne; ?>
 
	   </p>
  </div>
  <div><p>
		<label for="source_detail">Patente : </label>
      
        <input name="patente" type="file" id="patente" value="<?php if ($this->_tpl_vars['entreprise']->patente): ?><?php echo $this->_tpl_vars['entreprise']->patente; ?>
<?php endif; ?>" />  <br />
        <br /><?php echo $this->_tpl_vars['entreprise']->patente; ?>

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
      