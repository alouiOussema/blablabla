<?php /* Smarty version 2.6.31, created on 2025-06-19 18:50:39
         compiled from manageattachement/edit.tpl */ ?>
<h1></h1>
<script type="text/javascript">
<?php echo '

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

	var url = \''; ?>
<?php echo $this->_tpl_vars['updateur']; ?>
<?php echo '\' + "&nom=" + nom+ "&prenom=" + prenom+ "&raison_sociale=" + raison_sociale+ "&tel=" +tel+ "&rdv=" +id+ "&email="+email+ "&id=" +id +"&groupe_id=" +groupe_id+"&adresse=" +adresse;
	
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

<form method="post" action="" name="form1" enctype="multipart/form-data">
<input type="hidden" name="action" value="doedit" />
<input type="hidden" name="rdv" value="<?php echo $this->_tpl_vars['rendezvou']->id; ?>
" />
<input type="hidden" name="id" value="<?php echo $this->_tpl_vars['attachement']->id; ?>
" />
<input type="hidden" name="file1" value="<?php echo $this->_tpl_vars['attachement']->name; ?>
" /> 
<div id="erreur" align="center"></div>
<hr />
<table>
	<tr><td>
		<label>Groupe</label></td>
    <td>    <select name="groupe_id" id="groupe_id">
        <?php $_from = $this->_tpl_vars['groupe']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['item']):
?>
        	<option value="<?php echo $this->_tpl_vars['item']['id']; ?>
" <?php if ($this->_tpl_vars['attachement']->groupe_id == $this->_tpl_vars['item']['id']): ?> selected <?php endif; ?>><?php echo $this->_tpl_vars['item']['name']; ?>
</option>
        <?php endforeach; endif; unset($_from); ?>
        </select>

	</td>
	</tr>
     <tr>
 <td><label for="source_detail">Titre : </label></td>
  <td> <input name="title" type="text" id="title" value="<?php if ($this->_tpl_vars['attachement']->title): ?><?php echo $this->_tpl_vars['attachement']->title; ?>
<?php endif; ?>" /></td>
  </tr>
 <tr>
 <td><label for="source_detail">Pi&egrave;ce jointe : </label></td>
  <td> <input name="piece" type="file" id="piece" value="<?php if ($this->_tpl_vars['attachement']->name): ?><?php echo $this->_tpl_vars['attachement']->name; ?>
<?php endif; ?>" /></td>
  </tr>
<tr><td></td><td><input type="button" style="min-width: 100px !important;" value="Retour" onClick="window.location='<?php echo $this->_tpl_vars['urlretourbtn']; ?>
'" class="trimite" />
  <!--  <input type="button" style="min-width: 100px !important;"value="Envoyer" class="trimite" onClick="sendadd();" /></td>-->
  <input type="submit" value="Envoyer" style="min-width: 100px !important;"  class="trimite"/></td>
    </tr>
    </table>
</form>