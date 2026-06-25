<?php /* Smarty version 2.6.31, created on 2025-06-19 17:52:19
         compiled from managerdvlists/listingcv.tpl */ ?>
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
<?php echo $this->_tpl_vars['dateselectorjs']; ?>

<h1>Suivi Clients</h1>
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
			Réf
  <input type="text" name="ref"  value="" onkeyup="numerique()"/>
 
		</td>
		<td>
			Date
  <?php echo $this->_tpl_vars['date']; ?>

  
		</td>
		<TD>
			Client
  <input type="text" name="client" />
 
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