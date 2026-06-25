<?php /* Smarty version 2.6.31, created on 2026-06-10 11:29:58
         compiled from managefactures/listing.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'intval', 'managefactures/listing.tpl', 85, false),)), $this); ?>
<script language="javascript">
<?php echo '




function showadd(id) {

  
	

	
 document.valider.action.value=document.inscription.type.value;
 
 document.valider.submit();
	
	}

function numerique()
{
	reg = new RegExp("[^ 0-9]", "i");
			if (!reg.test(document.recherche.ref.value))
			{
				
				
			}
			else
			{
			document.recherche.ref.value =document.recherche.ref.value.substr(0,document.recherche.ref.value.length-1);
			alert(\'Donnez une reference numerique!\');
			
			}
}
 
'; ?>

</script>
<h1>Liste de factures</h1>
<div align="center"><h2><?php echo $this->_tpl_vars['document']; ?>
</h2></div>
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
<option <?php if ($this->_tpl_vars['cat'] == 0): ?>"selected" <?php endif; ?> value="<?php echo $this->_tpl_vars['cat']['ref']; ?>
"><?php echo $this->_tpl_vars['cat']['ref']; ?>
</option>
       
 <?php endforeach; endif; unset($_from); ?>
</datalist>   

 </div>
 
		</td>
		<td>
 Date  <input type="text" value="<?php echo $_REQUEST['date']; ?>
" name="date" id="champ_date" size="12" maxlength="10">
<div id="calendarMain">
	</div>
</div>
<?php echo '
<script type="text/javascript">
//<![CDATA[
calInit("calendarMain", "", "champ_date", "jsCalendar", "day", "selectedDay");
//]]>
</script>
'; ?>

  
		</td>
         <TD>
			Ann&eacute;e
<select id="an" name="an">
<option value="0" selected>Ann&eacute;e</option>
 <script>
 <?php echo '
  var myDate = new Date(); var year = myDate.getFullYear(); for(var i = 2014; i < year+1; i++){
	'; ?>

	  if(<?php echo ((is_array($_tmp=$_REQUEST['an'])) ? $this->_run_mod_handler('intval', true, $_tmp) : intval($_tmp)); ?>
==i)
	   document.write('<option value="'+i+'" selected>'+i+'</option>');
	   else 
	   document.write('<option value="'+i+'" >'+i+'</option>');
	    }
		 <?php echo '
  '; ?>

 </script> 
 </select>
		</TD>

       <TD>
			Mois:
        <select id="mois" name="mois">
	<option value="0" <?php if ($_REQUEST['mois'] == 0): ?> selected <?php endif; ?>>Mois</option>
	<option value="1" <?php if ($_REQUEST['mois'] == 1): ?> selected <?php endif; ?>>Janvier</option>
	<option value="2" <?php if ($_REQUEST['mois'] == 2): ?> selected <?php endif; ?>>F&eacute;vrier</option>
	<option value="3" <?php if ($_REQUEST['mois'] == 3): ?> selected <?php endif; ?>>Mars</option>
	<option value="4" <?php if ($_REQUEST['mois'] == 4): ?> selected <?php endif; ?>>Avril</option>
	<option value="5" <?php if ($_REQUEST['mois'] == 5): ?> selected <?php endif; ?>>Mai</option>
	<option value="6" <?php if ($_REQUEST['mois'] == 6): ?> selected <?php endif; ?>>Juin</option>
	<option value="7" <?php if ($_REQUEST['mois'] == 7): ?> selected <?php endif; ?>>Juillet</option>
	<option value="8" <?php if ($_REQUEST['mois'] == 8): ?> selected <?php endif; ?>>Aout</option>
	<option value="9" <?php if ($_REQUEST['mois'] == 9): ?> selected <?php endif; ?>>Septembre</option>
	<option value="10" <?php if ($_REQUEST['mois'] == 10): ?> selected <?php endif; ?>>Octobre</option>
	<option value="11" <?php if ($_REQUEST['mois'] == 11): ?> selected <?php endif; ?>>Novembre</option>
	<option value="12" <?php if ($_REQUEST['mois'] == 12): ?> selected <?php endif; ?>>Decembre</option>
</select>
		</TD>
		<TD>
			Client
  
  <div style="position:relative">
      <input type="text" name="client" list="mylist1"  autocomplete="off"  value="<?php echo $_REQUEST['client']; ?>
"/>
<datalist size="10" id="mylist1"  >
<?php $_from = $this->_tpl_vars['clients']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['key'] => $this->_tpl_vars['cat']):
?>
<option <?php if ($this->_tpl_vars['cat'] == 0): ?>"selected" <?php endif; ?> value="<?php echo $this->_tpl_vars['cat']['identite']; ?>
"><?php echo $this->_tpl_vars['cat']['identite']; ?>
</option>
    
         
 <?php endforeach; endif; unset($_from); ?>
</datalist>   

 </div>
		</TD>
        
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
<form method="post"  id="valider" name="valider">
<input type="hidden" name="action" value="" />
<?php echo $this->_tpl_vars['list']; ?>


</form>