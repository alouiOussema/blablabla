<?php /* Smarty version 2.6.31, created on 2026-06-10 11:30:02
         compiled from managepv/listing.tpl */ ?>
<script language="javascript" type="text/javascript">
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
<h1>Liste de devis</h1>
<div align="center"><h2><?php echo $this->_tpl_vars['document']; ?>
</h2></div>
<hr />
 <div align="center">
 <form action="" method="post" name="recherche" id="recherche">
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