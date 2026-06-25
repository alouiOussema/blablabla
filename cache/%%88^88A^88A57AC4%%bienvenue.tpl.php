<?php /* Smarty version 2.6.31, created on 2025-06-19 17:42:08
         compiled from bienvenue.tpl */ ?>
<?php if ($this->_tpl_vars['admin_logged']): ?>
&nbsp;



<table width="90%">
<tr>
			<td ><h3>Bienvenue <?php echo $this->_tpl_vars['admin']->username; ?>
 </h3></td>
			<td  align="right"> <a href="#" onfocus="this.blur();" title="Gestion des D'où nous connaissez" onclick="window.location='<?php echo $this->_reg_objects['dispatcher'][0]->get_url(array('op' => 'adminlogin','action' => 'logout'), $this);?>
'" style="color:#000033; text-align:right">Déconnexion</a></td>
		</tr>
		</table>





<?php endif; ?>