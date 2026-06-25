<?php /* Smarty version 2.6.31, created on 2026-06-09 11:08:32
         compiled from managedevis/view.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'string_format', 'managedevis/view.tpl', 100, false),)), $this); ?>
<style type="text/css">
<style type="text/css">
<?php echo '

th {
    background-color:'; ?>
<?php echo $this->_tpl_vars['groupe']->color; ?>
<?php echo ';
    color: white;
	height:25px;
	
	//
}

#prod td{
	border: 1px solid ;

}
#tanitoss{
	padding-left:30px;
	padding-right:30px;

}
#tanitoss img{
	width:230px;
	 height=74px;

}
.design_tab{
border: 0px solid '; ?>
<?php echo $this->_tpl_vars['groupe']->color; ?>
<?php echo ';
border-spacing: 0px 0px;
border-bottom:none; empty-cells: hide;	
}
#prod .total{
	border-bottom: 1px solid #fff;text-align:left;

}
.foot{
	width:95%;position: absolute;
	 background-color: '; ?>
<?php echo $this->_tpl_vars['groupe']->color; ?>
<?php echo ';
	color: white;
	font-size:14px;
	min-height:70px;
	text-align:center;
	margin-bottom: 0px;
bottom: 0px;
	//bottom: -250px;
	padding-top: 10px;
}
.icones{
	float:right;
	margin-right:300px;
	background-color:#e5e5e5;;    
	height: 26px;
	text-align:center;
	width: 86px;
	}
/*#footer{
	display:none;}*/
'; ?>

</style>
<a style="float:left" href="<?php echo $this->_reg_objects['dispatcher'][0]->get_url(array('op' => 'managesettings','action' => 'view','id' => $this->_tpl_vars['devis']->prospect_id), $this);?>
"> &laquo;Retour fiche prospect</a>
<div class="icones"><a href="<?php echo $this->_reg_objects['dispatcher'][0]->get_url(array('op' => 'managedevis','action' => 'add_devis','id' => $this->_tpl_vars['devis']->id), $this);?>
" target="_blank"><img src="images/edit.gif" style="display:inline" align="middle" border="0"></img></a>&nbsp;&nbsp;<a href="<?php echo $this->_reg_objects['dispatcher'][0]->get_url(array('op' => 'managefactures','action' => 'fromDevisToFacture','id' => $this->_tpl_vars['devis']->id), $this);?>
"><img src="images/icone_invoice.png" style="display:inline" align="middle" border="0"></img></a>&nbsp;&nbsp;<a href="<?php echo $this->_reg_objects['dispatcher'][0]->get_url(array('op' => 'managedevis','action' => 'devis_pdf','id' => $this->_tpl_vars['devis']->id), $this);?>
" target="_blank"><img src="images/icone_pdf.gif" style="display:inline" align="middle" border="0"></img></a>&nbsp;&nbsp;<a href="<?php echo $this->_reg_objects['dispatcher'][0]->get_url(array('op' => 'managedevis','action' => 'sendmail','id' => $this->_tpl_vars['devis']->id), $this);?>
" target="_blank"><img src="images/adp_email.png" style="display:inline" align="middle" border="0"></img></a></div>
<br />
<br />
<br />
<center>
<div id="tanitoss"  style="width: 85%;" >
<center><table width="100%"><tr>
<td><img src="images/groupes_logos/<?php echo $this->_tpl_vars['groupe']->logo; ?>
" /></td><td></td><td style="float:right"><b>Tanit online Services SARL</b><br>
<b>Adresse:</b>01,R&eacute;sidence ELHabib, Mourouj 5 Ben Arous, 2074<br>
<b>Email:</b>contact@tanitoss.com<br>
<b>Matricule Fiscale:</b>973157/GAM000<br>
</td></tr>
<tr>
</tr><tr>
<td></td><td ><center><h1 style="color:<?php echo $this->_tpl_vars['groupe']->color; ?>
"> Devis N&deg;<?php echo $this->_tpl_vars['devis']->ref; ?>
</h1></center></td><td></td>
</tr>
</table>
<br />
<br />
<table id="prod" class="design_tab"  width="100%">
<tr><td style="text-align:left;border:none"><b>CLIENT:</b><br>
Nom de l'entreprise: <b><?php echo $this->_tpl_vars['devis']->raison_sociale; ?>
</b></td></tr>
<br />
  <tr>

    <th width="70%">D&eacute;signation</th>
    <th>Quantit&eacute;</th>
    <th>PU</th>
     <th>Remise</th>
     <?php if ($this->_tpl_vars['count'] > 0): ?>
     <th>Montant HT(TND)</th>
     <?php endif; ?>
  </tr>
<?php if ($this->_tpl_vars['rows']): ?>
<?php $_from = $this->_tpl_vars['rows']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['item']):
?>

  


  <tr><td><b><?php echo $this->_tpl_vars['item']['nom_prd']; ?>
</b><br /><?php echo $this->_tpl_vars['item']['commentaire']; ?>
</td><td><?php echo $this->_tpl_vars['item']['qte']; ?>
</td><td><?php echo $this->_tpl_vars['item']['prix_unit']; ?>
</td><?php if ($this->_tpl_vars['count'] > 0): ?> <td> <?php if ($this->_tpl_vars['item']['type_remise'] == 1): ?> <?php echo $this->_tpl_vars['item']['remise']; ?>
 TND <?php else: ?> <?php echo ((is_array($_tmp=$this->_tpl_vars['item']['remise'])) ? $this->_run_mod_handler('string_format', true, $_tmp, "%d") : smarty_modifier_string_format($_tmp, "%d")); ?>
 %<?php endif; ?></td> <?php endif; ?><td><?php echo $this->_tpl_vars['item']['prix_ht']; ?>
</td></tr>

<?php endforeach; endif; unset($_from); ?>
<tr><td <?php if ($this->_tpl_vars['count'] > 0): ?> colspan="2"<?php endif; ?>  ></td><th colspan="2" class="total">Total HT(TND)</th><td><?php echo $this->_tpl_vars['devis']->tht_ss_remise; ?>
</td></tr>

<?php if ($this->_tpl_vars['devis']->remise > 0): ?>
<tr><td <?php if ($this->_tpl_vars['count'] > 0): ?> colspan="2"<?php endif; ?>  ></td><th colspan="2" class="total">Remise</th><td><?php if ($this->_tpl_vars['devis']->type_remise == 1): ?> <?php echo $this->_tpl_vars['devis']->remise; ?>
 TND <?php else: ?> <?php echo ((is_array($_tmp=$this->_tpl_vars['devis']->remise)) ? $this->_run_mod_handler('string_format', true, $_tmp, "%d") : smarty_modifier_string_format($_tmp, "%d")); ?>
 %<?php endif; ?></td></tr>
<tr><td <?php if ($this->_tpl_vars['count'] > 0): ?> colspan="2"<?php endif; ?>  ></td><th colspan="2" class="total">Total HT(TND)<br />avec remise</th><td><?php echo $this->_tpl_vars['devis']->tht; ?>
</td></tr>
<?php endif; ?>
<br /><br />
</table>
<?php endif; ?>
</center>
<!--<div class="foot">Tanit Online Services SARL Adresse:01,R&eacute;sidence EL Habib EL Mourouj 5, 2074<br />    E-mail:contact@tanitoss.com t&eacute;l:79.493.684 <br />
MF:973157/GAM000</div>-->
</div>