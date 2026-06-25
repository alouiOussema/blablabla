<h1> Descriptif de la facture n&deg;{$devis->ref}</h1>
{literal}<script type="text/javascript" src="js/ckeditor/ckeditor.js"></script>
<script type="text/javascript" src="js/jquery-1.3.2.min.js"></script> {/literal}
<br />
<style>
{literal}
th {
    background-color:#900;;
    color: white;
	height:25px;
	//#F9F9F9
}
#prod td{
	//border-bottom: 1px solid #900;
	border: 1px solid #900;
}

{/literal}
</style>
<script type="text/javascript">
{literal}


	function sendadd() 
{
		var produit = document.form1.prod.value;
		var qte = document.form1.qte.value;
		var prix=  document.form1.prix.value;
		//var iddesg =  document.form1.iddesg.value;

		
	var t=document.getElementById("iddesg");
   var design_id="";
 for (var i = 0; i < t.options.length; i++) {
		if(t.options[i].selected ==true){
			design_id=t.options[i].value;

  }}

	var url = '{/literal}{$updateur}{literal}' + "&designation="+design_id+"&prix="+prix+"&qte="+qte+"&produit="+produit;
	
	new Ajax.Request(url,
	{
		method: 'get',
		onComplete: function(transport) {
			
			if (transport.responseText ==1) {
				
				document.form1.submit();
				
				
			} else {
				
				document.getElementById('erreur').innerHTML =transport.responseText;
			}
		}
	}
	);
}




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
			 	$.ajax({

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

		});	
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


<form method="post" action="" name="form1" id="form1">
<input type="hidden" name="id" id="id" value="{$devis->id}" />
<input type="hidden" name="idrow" value="{$row->id}" />
<input type="hidden" name="action" value="doadd_designRow" />
<input type="hidden" name="rdv" value="{$rdv->id}" />
<div id="erreur" align="center"></div>
<hr />
<!--<input type="button" value="Ajouter"  id="add_prd" />-->
<table style="float:right"><tr>
 <td>   <input type="button" value="Visualiser factures"  style="min-width:159px!important" class="trimite" onclick="window.location='{dispatcher->get_url op='managefactures'  action='view' id=$devis->id}'" /></td>

</tr>
<tr>
<td> <input type="button" style="min-width:159px!important" value="Ajouter une remise sp&eacute;ciale" onclick="window.location='{dispatcher->get_url op='managefactures'  action='add_remise' id_dev=$devis->id rdv=$devis->prospect_id}'" class="trimite" /></td>

</tr></table>
<table id="ul_1" name="ul_1">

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

<tr>
<td><label>Quantit&eacute;</label></td>
<td><input type="number"  min="1" name="qte" id="qte" {if $row->qte} value="{$row->qte}" {else} value="1"{/if}/></td><td></td>
</tr>
<tr>
<td><li><label>Prix unitaire</label></td>
<td><input type="number" name="prix" id="prix" step="0.1" {if $row->prix_unit} value="{$row->prix_unit}" {else} value="" {/if}></td><td></td>
</tr>
<tr>
<td><label>Type de remise</label></td>
<td><select name="type_remise" id="type_remise">
{if $row->type_remise && $row->type_remise==1 }
<option value="0"> En pourcentage</option>
<option value="1" selected >En montant</option>
{else}

<option value="0" selected >En pourcentage</option>
<option value="1">En montant</option>
{/if}
</select>
</td><td></td></tr>
<tr><td><label>Remise</label></td>
<td><input name="remise" id="remise" {if $row->remise} value="{$row->remise|string_format:"%d"}" {else} value="0" {/if}></td><td></td>
</tr>

<tr>
<td><label>Commentaire</label></td>
<td><textarea name="comment" id="comment" cols="10">{if $row->commentaire}{$row->commentaire}{/if}</textarea>
   <script type="text/javascript">
    {literal}CKEDITOR.replace( 'comment'); {/literal}
   </script>

</td>
<td><div style="float:right"id="descp"></div></td>
</tr>
<tr>
<td></td><td><input type="button" value="Valider"  onclick="sendadd();" />&nbsp;&nbsp;&nbsp;&nbsp;
<input Type="reset"  value="Annuler"/></td></td>
</tr>
 </table>
</form>


<hr />
{if $rows}
<table id="prod" style=" border:0px solid #900;border-spacing: 0px 0px;empty-cells: hide;">
  <tr>
    <th width="60%">D&eacute;signation</th>
    <th>Quantit&eacute;</th>
    <th>Prix unitaire</th>
    {if $count > 0}
     <th>Remise</th>
     {/if}
     <th>Montant HT</th>
     <th></th>
  </tr>
  
{foreach from=$rows item=item}

  <tr><td><b>{$item.nom_prd}</b><br />{$item.commentaire}</td><td>{$item.qte}</td><td>{$item.prix_unit}</td>{if $count > 0}<td> {if $item.type_remise eq 1} {$item.remise} TND {else} {$item.remise|string_format:"%d"} %{/if}</td>{/if}<td>{$item.prix_ht}</td><td><a href="{dispatcher->get_url op='managefactures'  action='add_designation' id=$item.id id_dev=$devis->id rdv=$devis->prospect_id idrow=$item.id}"  ><img src="images/edit.gif" style="display:inline" align="middle" border="0"></img></a>&nbsp;<a href="{dispatcher->get_url op='managefactures'  action='delete_designRow' id=$item.id id_devis=$devis->id rdv=$devis->prospect_id}"><img src="images/delete_ico.jpg" style="display:inline" align="middle" border="0"></img></a></td></tr>
  

{/foreach}
<tr><td {if $count > 0} colspan="3" {else}  colspan="2" {/if}></td><th style="border-bottom: 1px solid #fff">Total HT(TND)</th><td>{$devis->tht_ss_remise}</td></tr>
{if $devis->remise>0}
<tr><td {if $count > 0} colspan="3" {else}  colspan="2" {/if}></td><th style="border-bottom: 1px solid #fff">Remise</th><td>{if $devis->type_remise eq 1} {$devis->remise} TND {else} {$devis->remise|string_format:"%d"} %{/if}</td></tr>
<tr><td {if $count > 0} colspan="3" {else}  colspan="2" {/if}></td><th style="border-bottom: 1px solid #fff">Total HT(TND)<br />avec remise</th><td>{$devis->tht}</td></tr>
{/if}
</table >
{/if}
<table>
</table>