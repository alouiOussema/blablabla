{literal}<script type="text/javascript" src="js/ckeditor/ckeditor.js"></script> {/literal}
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
<input type="hidden" name="action" value="dosendmailisRenew" />
<input type="hidden" name="id" value="{$rendezvou->id}" />
<h1>Email</h1>
<table>
 <tr>
	<td>	<label>De:</label></td>
	<td><input type="text"  name="from" style="width: 80%;" value="{$admin->email}"/></td>
</tr>
 <tr>
	<td>	<label>&Agrave;:</label></td>
	<td><input type="text" name="to" style="width:80%;" value="{$rendezvou->mail}"/></td>
</tr>
<tr>
	<td>	<label>CC:</label></td>
	<td><input type="text" name="cc" style="width:80%;" value="{$emails}{if $issuper !=1},{$admin->email}{/if}"/></td>
</tr>
   <tr>
	<td>	<label>Objet:</label></td>
	<td><input type="text" name="subject" style="width: 80%;" value="{$mail_templates.subject}"/></td>
</tr><tr>
	<td>	<label>Email:</label></td>
	<td><textarea name="mail_cont"  rows="20" cols="50">{$mail_templates.content}{$signature->signature}</textarea>
      <script type="text/javascript">
    {literal}CKEDITOR.replace( 'mail_cont'); {/literal}
   </script>
	</td>
</tr>
<!--
{if count($files)>0}
<tr><td>Factures proforma:</td><td>
 {foreach from=$files item=item}
<input type="checkbox" name="file_{$item.id}" value="{$item.id}"><a href="{dispatcher->get_url op='managefactures'  action='devis_pdf' id=$item.id}" target="_blank">Facture_{$item.ref}({$item.date_facturation})</a><br>
 {/foreach}
</td></tr>
{else}
<tr><td></td><td style="color:red">
Aucune facture proforma n'est disponible.Veuillez ajouter une.
</td></tr>
{/if}-->
<tr><td>Autre document:</td><td>
  <input type="file" name="my_file" value="" />
 
</td></tr>
<!--<tr><td>Facture proforma:</td> <td><a href="{dispatcher->get_url op='managedevis'  action='devis_pdf' id=$devis->id}" target="_blank"><h1>{$filename}</h1></a></td></tr>-->
<tr><td></td><td><input type="button" value="Retour" onclick="window.location='{$urlretourbtn}'" class="inapoi" /><input type="submit" value="Envoyer" class="trimite" /></td>
	
</tr>
</table>
</form>
</div>
