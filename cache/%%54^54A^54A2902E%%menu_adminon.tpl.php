<?php /* Smarty version 2.6.31, created on 2026-01-03 13:21:03
         compiled from menu_adminon.tpl */ ?>
<?php $_from = $this->_tpl_vars['menu']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['menu_categ']):
?>

	<ul style="padding: 0px; margin: 0px; margin-left: 15px;" id="navigation" class="nav-main">
		<li style=" text-align:left"><a href="?op=adminlogin&action=postlogin"> Ma page </a></li>
        <?php $_from = $this->_tpl_vars['menu_categ']['items']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['menu_item']):
?>
		<li class="list" style=" text-align:left"><a href="<?php echo $this->_tpl_vars['menu_item'][1]; ?>
" <?php if ($this->_tpl_vars['menu_item'][2]): ?>onclick="alert('Momentan indisponible'); return false;"<?php endif; ?>><?php echo $this->_tpl_vars['menu_item'][0]; ?>
</a>
		<?php if ($this->_tpl_vars['menu_item'][0] == "<B >Clients</B>"): ?>
		<ul style="width:200px;" class="nav-sub">
		<?php $_from = $this->_tpl_vars['rdv_list']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['cat']):
?>
		<li><a href="?op=managerdvlists&action=listingcv&id=<?php echo $this->_tpl_vars['cat']['id']; ?>
"><?php echo $this->_tpl_vars['cat']['name']; ?>
</a></li>
		<?php endforeach; endif; unset($_from); ?>
		</ul>
		<?php endif; ?>
		<?php if ($this->_tpl_vars['menu_item'][0] == "<B >Configuration</B>"): ?>
		<ul style="width:170px;" class="nav-sub">
		<li><a href="?op=managerdvlists">Gestion des clients</a></li>
		<li><a href="?op=managepermission">Gestion des roles</a></li>
		<li><a href="?op=managegroupes">Gestion des groupes</a></li>
		<li><a href="?op=managetype_vente">Gestion type de vente</a></li>
		<li><a href="?op=managedesignations">Gestion des d&eacute;signations</a></li>
			<li><a href="?op=manageentreprises">Gestion des Entreprises</a></li>
		<li><a href="?op=managesignatures">Gestion des signatures</a></li>
		<li><a href="?op=managefactures&action=add_nextNumber">Num&eacute;ro du facture</a></li>
		</ul>
		<?php endif; ?>
	

</li>



		<?php endforeach; endif; unset($_from); ?>
		<!--<li style=" text-align:left"><a href="#"> Configuration </a>

		<ul style="width:200px;"class="nav-sub">
		<li><a href="?op=managerdvlists">Gestion des clients</a></li>
		<li><a href="?op=managepermission">Gestion des roles</a></li>
		<li><a href="?op=managetype_vente">Gestion type de vente</a></li>
		</ul>

</li>
-->
	</ul>
<?php endforeach; endif; unset($_from); ?>