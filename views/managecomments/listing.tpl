<script language="javascript">
{literal}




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
			alert('Donnez une reference numerique!');
			
			}
}
{/literal}
</script>
{$dateselectorjs}
<h1>Liste des rendez-vous </h1>
<div align="center"><h2>{$document}</h2></div>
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
  <input type="text" name="ref"  value="" onkeyup="numerique()"/>
 
		</td>
		<td>
			Date
  {$date}
  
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
{$list}

</form>
