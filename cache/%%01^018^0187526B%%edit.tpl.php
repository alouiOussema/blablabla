<?php /* Smarty version 2.6.31, created on 2025-06-19 18:22:04
         compiled from managegroupes/edit.tpl */ ?>
<script type="text/javascript">
<?php echo '


	function sendadd() 
{
		var name = document.form1.name.value;
		var abreviation = document.form1.abreviation.value;
		var logo=document.form1.logo.value;
		var logo1=document.form1.logo1.value;
		var color1=document.form1.color1.value;
		var mail=document.form1.mail.value;
		//var iddesg =  document.form1.iddesg.value;
	var url = \''; ?>
<?php echo $this->_tpl_vars['updateurl']; ?>
<?php echo '\' + "&name="+name+"&logo="+logo+"&abreviation="+abreviation+"&logo1="+logo1+"&color1="+color1+"&mail="+mail;
	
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
<div id="maincontainer" >    <div id="content">
  
    <div id="content1">  
 <div class="box">
<form id="form1" class="tabular" method="post"  name="form1" enctype="multipart/form-data">
<input type="hidden" name="action" value="doedit" />
<input type="hidden" name="id" value="<?php echo $this->_tpl_vars['groupe']->id; ?>
" />
<input type="hidden" name="logo1" id="logo1" value="<?php echo $this->_tpl_vars['groupe']->logo; ?>
" /><br />
<div id="erreur" align="center"></div>
<?php if ($_REQUEST['saved']): ?>
<div class="message">Les modifications ont été sauvgardés</div>
<?php endif; ?>
<div id="erreur" align="center"></div>

<div><p>
		<label for="source_detail">Groupe : </label>
		<input type="text" name="name" id="name"value="<?php echo $this->_tpl_vars['groupe']->name; ?>
"/></p>
 </div>
<div><p>
		<label for="source_detail">Abr&eacute;viation : </label>
		<input type="text" name="abreviation" id="abreviation" value="<?php echo $this->_tpl_vars['groupe']->abreviation; ?>
"/></p>
 </div>
 <div><p>
		<label for="source_detail">Email : </label>
		<input type="text" name="mail" id="mail" value="<?php echo $this->_tpl_vars['groupe']->mail; ?>
"/></p>
 </div>
 <div><p>
		<label for="source_detail">Logo : </label>
        <input name="logo" type="file" id="logo" value="" /><br />
        
        </p>
        <p><label></label><?php if ($this->_tpl_vars['groupe']->logo): ?> <img src="images/groupes_logos/<?php echo $this->_tpl_vars['groupe']->logo; ?>
" width="230px" height="74px"/> <?php endif; ?></p>
 </div>
 <div><p>
		<label for="source_detail">Code couleur : </label>
		<input type="text" name="color1" id="color1" value="<?php echo $this->_tpl_vars['groupe']->color; ?>
"/></p>
 </div>
 <div><p><input style="width:130px;" type="button" value="Confirmer"  onclick="sendadd();" class="trimite"/> </p></div>

</fieldset>
</form>
</div>
</div>

    </div>
  </div>
      <div class="spacer"></div>
      