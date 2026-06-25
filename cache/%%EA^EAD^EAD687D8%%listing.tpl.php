<?php /* Smarty version 2.6.31, created on 2025-06-19 18:49:14
         compiled from managediffusions/listing.tpl */ ?>
<script language="javascript">
<?php echo '
function showadd(id) 
{
 document.getElementById(\'action\').value=document.getElementById(\'type\').value;
 document.getElementById(\'valider\').submit();
}
'; ?>

</script>
<h1>Liste de diffusion</h1>
<hr />
<div class="list">
<?php if ($_REQUEST['erreur'] == 1): ?><div class="message">Cet email existe deja dans notre base.</div><?php endif; ?>
<?php if ($_REQUEST['savedsendmail'] == 1): ?><div class="message">Votre email a été envoyé avec succeés.</div><?php endif; ?>

<form method="post" action="" style="float:left;">
<input type="hidden" name="action" value="listing" />
<label>Recherche</label>
<select name="field">
	<option value="">--Sélectionner--</option>
	<option value="email" <?php if ($_REQUEST['field'] == 'email'): ?>selected<?php endif; ?> >Email</option>
	<option value="company" <?php if ($_REQUEST['field'] == 'company'): ?>selected<?php endif; ?>>Entreprise</option>
	<option value="id" <?php if ($_REQUEST['field'] == 'id'): ?>selected<?php endif; ?>>No Client</option>
	
</select> 
<input type="text" name="value" value="<?php echo $_REQUEST['value']; ?>
" />  
<select id="group" name="group">
		<option value="">--Sélectionner--</option> 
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
<input type="submit" value="Ok" class="trimite" />
</form><br><br>
<form method="post" action="" enctype="multipart/form-data" style="float:right;">

<input type="hidden" name="action" value="importcontacts" />

<label>Importer: Fichier CSV</label>

	<input type="file" name="contactfile"  />
	<select id="group1" name="group1">
		<option value="">--Sélectionner--</option> 
     <?php $_from = $this->_tpl_vars['groups']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['group']):
?>
      <?php if ($this->_tpl_vars['group']['selected']): ?> 
	  <option value="<?php echo $this->_tpl_vars['group']['id']; ?>
" <?php if ($_REQUEST['group1'] == $this->_tpl_vars['group']['id']): ?> selected="selected"<?php endif; ?>><?php echo $this->_tpl_vars['group']['name']; ?>
</option>
	  <?php endif; ?>
    <?php endforeach; endif; unset($_from); ?>
      </select>
	  
    <input type="submit" value="Ok" class="trimite" />
</form>
<div style="clear:both"></div>
<form method="post"  id="valider" name="valider">
<input type="hidden" name="action" id="action"  value="" />
<?php echo $this->_tpl_vars['list']; ?>

</form>
<form  method="post"  name="inscription" action="" >


		
		<select name="type"   id="type" onchange="showadd();">		
          <option value="0">Action pour les contact selectionnées</option>		
		<option value="sendemailall"  onclick="showadd();">Email de prospection  </option>	
	
		 
</select>
</form>
<hr/>
</div>