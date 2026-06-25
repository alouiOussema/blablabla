<script language="javascript">
{literal}




function showadd(id) {

  
	

	
 document.valider.action.value=document.inscription.type.value;
 
 document.valider.submit();
	
	}


{/literal}
</script>

<h1>Liste des Chefs des projet </h1>
<hr />
<form method="post"  id="valider" name="valider">
<input type="hidden" name="action" value="" />
{$list}

</form>
