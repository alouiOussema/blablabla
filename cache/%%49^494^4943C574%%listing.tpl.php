<?php /* Smarty version 2.6.31, created on 2025-06-19 18:50:34
         compiled from manageattachement/listing.tpl */ ?>
<h1>Liste des documents</h1>
<hr />
 <div align="center">
 <form name="recherche" action="" method="post">
 <input type="hidden" name="action" value="listing" />
<table cellpadding="2" cellspacing="4" width="100%">
	<tr>
		<td><strong>Recherche</strong>
 
		</td>
		<td>
			R&eacute;f
  
   <div style="position:relative">
 <input type="text" name="ref"  value="<?php echo $_REQUEST['ref']; ?>
"   list="mylist2"  autocomplete="off" onkeyup="numerique()"/>
<datalist size="10" id="mylist2"  >
<?php $_from = $this->_tpl_vars['refs']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['key'] => $this->_tpl_vars['cat']):
?>
<option <?php if ($this->_tpl_vars['cat'] == 0): ?>"selected" <?php endif; ?> value="<?php echo $this->_tpl_vars['cat']['id']; ?>
"><?php echo $this->_tpl_vars['cat']['id']; ?>
</option>
       
 <?php endforeach; endif; unset($_from); ?>
</datalist>   

 </div>
 
		</td>
        
        <TD>
			Groupe
   <select id="group" name="group">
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
 
		</TD>
        
        
		<TD>
			 <input type="submit" value="   OK   " />

		</TD>
	</tr>
</table> 
</form>
 </div>
<div class="list">
<?php echo $this->_tpl_vars['list']; ?>

</div>