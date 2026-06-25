<?php /* Smarty version 2.6.31, created on 2025-06-19 17:50:55
         compiled from menucommercial.tpl */ ?>
<?php $_from = $this->_tpl_vars['menu']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['menu_categ']):
?>
<div class="category" style=" margin-bottom: 0px; height: 10px"><p><?php echo $this->_tpl_vars['menu_categ']['title']; ?>
</p>
	
</div>
	<ul style="padding: 0px; margin: 0px; margin-left: 15px">
		<?php $_from = $this->_tpl_vars['menu_categ']['items']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['menu_item']):
?>
		<li style=" text-align:left"><a href="<?php echo $this->_tpl_vars['menu_item'][1]; ?>
" <?php if ($this->_tpl_vars['menu_item'][2]): ?>onclick="alert('Momentan indisponible'); return false;"<?php endif; ?>><?php echo $this->_tpl_vars['menu_item'][0]; ?>
</a></li>
		<?php endforeach; endif; unset($_from); ?>
	</ul>
<?php endforeach; endif; unset($_from); ?>