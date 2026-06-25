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
<h1>Liste des dossiers </h1>
<div align="center"><h2>{$document}</h2></div>
<hr />
 <div align="center">

{$list}
</div>