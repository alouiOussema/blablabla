<script language="javascript">
{literal}




function showadd(id) {

  
	

	
 document.valider.action.value=document.inscription.type.value;
 
 document.valider.submit();
	
	}


{/literal}
</script>

<h1>Liste des commerciaux </h1>
<hr />
<form method="post"  id="valider" name="valider">
<input type="hidden" name="action" value="" />
{$list}

</form>
