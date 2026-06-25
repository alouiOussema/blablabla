<?php /* Smarty version 2.6.31, created on 2026-06-10 09:58:38
         compiled from managesettings/search.tpl */ ?>
<?php echo $this->_tpl_vars['js']; ?>

<h1>Recherche prospects</h1>
<hr />
<div class="list">
<form method="post" action="">
<input type="hidden" name="dosearch" value="dosearch" />
  <table style="border-collapse: collapse;" valign="top" width="100%" align="center" border="0" cellpadding="5" cellspacing="0">
				  <tbody>
				 			  <tr class="Fieldbg">
				  <td >
R&eacute;f
</td><td><input type="text" name="ref" value="<?php echo $this->_tpl_vars['ref']; ?>
" /></td>
</tr>
			  <tr class="Fieldbg">
				  <td >
Email
</td><td><input type="text" name="email" value="<?php echo $this->_tpl_vars['email']; ?>
" /></td>
</tr>
			  <tr class="Fieldbg">
				  <td >
T&eacute;l
</td><td><input type="text" name="tel" value="<?php echo $this->_tpl_vars['tel']; ?>
" /></td>
</tr>
			  <tr class="Fieldbg">
				  <td >
R.Sociale
</td><td><input type="text" name="identite" value="<?php echo $this->_tpl_vars['identite']; ?>
" /></td>
</tr>

 <tr class="Fieldbg">
				  <td >
Responsable
</td><td><input type="text" name="name_respensable" value="<?php echo $this->_tpl_vars['name_respensable']; ?>
" /></td>
</tr>
			  <tr class="Fieldbg">
				  <td >
Nom
</td><td><input type="text" name="nom" value="<?php echo $this->_tpl_vars['nom']; ?>
" /></td>
</tr>
			  <tr class="Fieldbg">
				  <td >
Pr&eacute;nom
</td><td><input type="text" name="prenom" value="<?php echo $this->_tpl_vars['prenom']; ?>
" /></td>
</tr>
 <tr class="Fieldbg">
				  <td >
Groupe</td><td>
<select id="group" name="group" >
		<option value="">--S&eacute;lectionner--</option> 
     <?php $_from = $this->_tpl_vars['groups']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['group']):
?>
      <?php if ($this->_tpl_vars['group']['selected']): ?> 
	  <option value="<?php echo $this->_tpl_vars['group']['id']; ?>
" <?php if ($_REQUEST['group'] == $this->_tpl_vars['group']['id']): ?> selected="selected"<?php endif; ?>><?php echo $this->_tpl_vars['group']['name']; ?>
</option>
	  <?php endif; ?>
    <?php endforeach; endif; unset($_from); ?>
      </select>
	</td>
</tr>	
 <tr class="Fieldbg">
				  <td >
Date d'ajout
</td><td><?php echo $this->_tpl_vars['dateadded']; ?>
</td>
</tr>
 <tr class="Fieldbg">
				  <td >
Date mise &agrave; jour
</td><td><?php echo $this->_tpl_vars['dateupdate']; ?>
</td>
</tr>
 <tr class="Fieldbg">
				  <td >
Date de relance
</td><td><?php echo $this->_tpl_vars['daterelance']; ?>
</td>
</tr>

 <tr class="Fieldbg">
				  <td >
Etat</td><td>
<select id="etat" name="etat" >
		<option value="">--S&eacute;lectionner--</option> 
     <?php $_from = $this->_tpl_vars['etats']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['etat']):
?>

	  <option value="<?php echo $this->_tpl_vars['etat']['id']; ?>
" <?php if ($_REQUEST['etat'] == $this->_tpl_vars['etat']['id']): ?> selected="selected"<?php endif; ?>><?php echo $this->_tpl_vars['etat']['name']; ?>
</option>
    <?php endforeach; endif; unset($_from); ?>
      </select>
	</td>
</tr>
    <tr class="Fieldbg">
				 
   <td>&nbsp;</td>
    <td><input type="submit" value="Ok" class="trimite" /></td>
   </tr>
</tbody>
</table>
</form>


<script language="javascript">
<?php echo '




function showadd(id) {

  
	

	
 document.valider.action.value=document.inscription.type.value;
 
 document.valider.submit();
	
	}


'; ?>

</script>
<h1>Liste des prospects</h1>
<hr />
<div class="list">
<form method="post"  id="valider" name="valider">
<input type="hidden" name="action" value="" />
<?php echo $this->_tpl_vars['list']; ?>

</form>

</form>
</div>

