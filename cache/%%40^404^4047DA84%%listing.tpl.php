<?php /* Smarty version 2.6.31, created on 2025-06-19 18:48:21
         compiled from managepermission/listing.tpl */ ?>

 <table style=" margin-left: 0.5cm;">
 	<tr valign="top " style="color:red"class="bg_color"><th>Permission</th><th></th><th>Administrateur</th><th>Manager</th><th>Commercial</th><th>Assistant commercial</th></tr>
<?php $_from = $this->_tpl_vars['res']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['id'] => $this->_tpl_vars['cont']):
?>

<tr></tr>
 <tr class="bg_color"> 
	<form action="" method="post">
		<input type="hidden" name="action" value="listing">
		<input type="hidden" name="op" value="managepermission">
		<input type="hidden" name="update_controller" value="1">
		<input name="id_controller"type="hidden" value="<?php echo $this->_tpl_vars['cont']['id']; ?>
">
		<td><strong><?php echo $this->_tpl_vars['cont']['title']; ?>
</strong></td>
		<td></td>
		<td><input name="controller_<?php echo $this->_tpl_vars['cont']['id']; ?>
_1" type="checkbox" value="1"<?php if ($this->_tpl_vars['cont']['admin'] == 1): ?>checked<?php endif; ?> onclick="this.form.submit();"></td>
		<td><input name="controller_<?php echo $this->_tpl_vars['cont']['id']; ?>
_2" type="checkbox" value="1"<?php if ($this->_tpl_vars['cont']['manager'] == 1): ?>checked<?php endif; ?> onclick="this.form.submit();"></td>
		<td><input name="controller_<?php echo $this->_tpl_vars['cont']['id']; ?>
_3" type="checkbox" value="1"<?php if ($this->_tpl_vars['cont']['commerc'] == 1): ?>checked<?php endif; ?> onclick="this.form.submit();"></td>
		<td><input name="controller_<?php echo $this->_tpl_vars['cont']['id']; ?>
_4" type="checkbox" value="1"<?php if ($this->_tpl_vars['cont']['assiscommerc'] == 1): ?>checked<?php endif; ?> onclick="this.form.submit();"></td>
	</form>
 </tr>


<?php $_from = $this->_tpl_vars['cont']['func']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['key'] => $this->_tpl_vars['list']):
?>

<tr>
	<form action="" method="post">
	<input type="hidden" name="action" value="listing">
	<input type="hidden" name="op" value="managepermission">
	<input name="id_controller"type="hidden" value="<?php echo $this->_tpl_vars['cont']['id']; ?>
">
	<input name="id_funct"type="hidden" value="<?php echo $this->_tpl_vars['list']['id']; ?>
">
  <td><?php echo $this->_tpl_vars['list']['role']; ?>
  </td>
  <td></td>
  <td><input name="check[1][]" type="checkbox" value="1"<?php if ($this->_tpl_vars['list']['admin'] == 1): ?>checked<?php endif; ?> onclick="this.form.submit();"></td>
  <td><input name="check[2][]" type="checkbox" value="1"<?php if ($this->_tpl_vars['list']['manager'] == 1): ?>checked<?php endif; ?> onclick="this.form.submit();"></td>
  <td><input name="check[3][]" type="checkbox" value="1"<?php if ($this->_tpl_vars['list']['commerc'] == 1): ?>checked<?php endif; ?> onclick="this.form.submit();"></td>
    <td><input name="check[4][]" type="checkbox" value="1"<?php if ($this->_tpl_vars['list']['assiscommerc'] == 1): ?>checked<?php endif; ?> onclick="this.form.submit();"></td>
</form>
</tr>


		<?php endforeach; endif; unset($_from); ?>
<?php if ($this->_tpl_vars['cont']['id'] == 3): ?>
<tr>
	<form action="" method="post">
	<input type="hidden" name="action" value="view_privaterdv">
	<input type="hidden" name="op" value="managepermission">
	<input name="id_controller"type="hidden" value="<?php echo $this->_tpl_vars['cont']['id']; ?>
">
	<input name="id_funct"type="hidden" value="<?php echo $this->_tpl_vars['list']['id']; ?>
">
  <td>Voir les clients priv&eacute;s  </td><td></td>
  <?php $_from = $this->_tpl_vars['private']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['key'] => $this->_tpl_vars['prv']):
?>
  <?php if ($this->_tpl_vars['prv']['id_type'] == 1): ?>
  <td>
  <input name="check[1][]" type="checkbox" value="1"<?php if ($this->_tpl_vars['prv']['has_access'] == 1): ?>checked<?php endif; ?> onclick="this.form.submit();"></td>
 <?php elseif ($this->_tpl_vars['prv']['id_type'] == 2): ?><td><input name="check[2][]" type="checkbox" value="1"<?php if ($this->_tpl_vars['prv']['has_access'] == 1): ?>checked<?php endif; ?> onclick="this.form.submit();"></td><?php elseif ($this->_tpl_vars['prv']['id_type'] == 3): ?><td><input name="check[3][]" type="checkbox" value="1"<?php if ($this->_tpl_vars['prv']['has_access'] == 1): ?>checked<?php endif; ?> onclick="this.form.submit();">
 </td>
 <?php elseif ($this->_tpl_vars['prv']['id_type'] == 4): ?><td><input name="check[4][]" type="checkbox" value="1"<?php if ($this->_tpl_vars['prv']['has_access'] == 1): ?>checked<?php endif; ?> onclick="this.form.submit();"></td>
 <?php endif; ?>
<?php endforeach; endif; unset($_from); ?>

</form>
</tr>
<?php endif; ?>
<?php endforeach; endif; unset($_from); ?>
 </table>