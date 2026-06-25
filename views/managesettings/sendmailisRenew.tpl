{literal}<script type="text/javascript" src="js/ckeditor/ckeditor.js"></script> {/literal}
<script type="text/javascript" src="uploadify/jquery-1.4.2.min.js"></script>
<script type="text/javascript">
{literal}


	

	function update1() {
var t=document.getElementById("iddesg");
   var design_name="";
     var design_id="";
 for (var i = 0; i < t.options.length; i++) {
		if(t.options[i].selected ==true){
			if(t.options[i].value!="0")
			{
			 var name=t.options[i].value.split("_"); 
			// alert(t.options[i].value);
			 design_name=name[0];
			 design_id=name[1];
			 	/*$.ajax({

			url: '{/literal}{$getdesignurl}{literal}'+"&iddesig="+design_id,
			async: false,
			cache: false,
			type: "GET",
			data: "",
			error : function( XMLHttpRequest, textStatus, errorThrown ){ alert( textStatus ); },
		 	success: function( responseText ){
				var chaine=responseText.split("<!DOCTYPE ");
				//alert(chaine[0]);
				var description=chaine[0];
				if( description!=" " )
					    $('#descp').html(description);
					CKEDITOR.instances.comment.setData(description); 
						 
						 
				}

		});*/	
			}
			else{
				design_name="";
				 design_id="";
				}
			
			// 
			 

  }}

 document.getElementById("prod").value=design_name;
//document.getElementById("iddesg").value=design_id;

  
}


{/literal}
</script>
<form method="post" action="" name="frmsend" id="frmsend" enctype="multipart/form-data">
<input type="hidden" name="action" value="sendmailisRenew_etape2" />
<input type="hidden" name="id" value="{$rendezvou->id}" />
<!--<input type="hidden" name="pdf" value="{$filename}" />
<input type="hidden" name="groupe" value="{$groupe->id}" />-->
<h1>Email de r&eacute;nouvellement: {$rendezvou->identite}</h1>
<table>
<tr>
<td>
<label>Designation</label>
</td>
<td><select name="iddesg" id="iddesg" onchange="update1();">
        <option value="0">----S&eacute;lectionner-------</option>
        {foreach from=$designation item=item}
        {if $row->id_designtaion && $row->id_designtaion==$item.id }
        	<option value="{$item.name}_{$item.id}"  selected >{$item.name}</option>
            {else}
            <option value="{$item.name}_{$item.id}" >{$item.name}</option>
            {/if}
	        {/foreach}
        </select></td><td></td></tr>
<tr>
<td><label>Produit</label></td>
<td><input type="text" name="prod" id="prod" {if $row->nom_prd} value="{$row->nom_prd}" {else} value="" {/if}></td><td></td>
</tr>
	 <tr>  <td>
		<label>De </label></td>
		<td>{$date_from}</td>
		<!--<td><input name="date_fact" id="date_fact" value="{$devis->date_facturation}"  /></td>-->

</tr>
 <tr>  <td>
		<label>&agrave; </label></td>
		<td>{$date_to}</td>
		<!--<td><input name="date_fact" id="date_fact" value="{$devis->date_facturation}"  /></td>-->

</tr>
<tr><td></td><td><input type="button" value="Retour" onclick="window.location='{$urlretourbtn}'" class="inapoi" /><input type="submit" value="Envoyer" class="trimite" /></td>
	
</tr>
</table>
</form>
</div>
