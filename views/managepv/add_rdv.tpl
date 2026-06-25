<h1> Descriptif du PV n&deg;{$pv->id}</h1>
{literal}<script type="text/javascript" src="../js/ckeditor/ckeditor.js"></script>
<script type="text/javascript" src="../js/jquery-1.3.2.min.js"></script> {/literal}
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
		var present1 = document.form1.present1.value;
		var present2 = document.form1.present2_1.value;
		var fonction1 = document.form1.fonction1.value;
		var fonction2 = document.form1.fonction2_1.value;
		var date = document.form1.date.value;
		var sujet = document.form1.sujet.value;
		var description=  document.form1.description.value;
		var redacteur=  document.form1.redacteur.value;
		//var iddesg =  document.form1.iddesg.value;


	var url = '{/literal}{$updateur}{literal}' + "&present1="+present1+"&present2="+present2+"&fonction1="+fonction1+"&fonction2="+fonction2+"&date="+date+"&sujet="+sujet+"&redacteur="+redacteur;
	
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
/*
function addRow(tableID) {
	var table = document.getElementById(tableID);
	var rowCount = table.rows.length;
	if(rowCount <7){                            // limit the user from creating fields more than your limits
		var row = table.insertRow(rowCount);
		var colCount = table.rows[0].cells.length;
		for(var i=0; i <colCount; i++) {
			var newcell = row.insertCell(i);
			newcell.innerHTML = table.rows[0].cells[i].innerHTML;
		}
	}else{
		 alert("Maximum Passenger per ticket is 5");
			   
	}
}*/
function addRow(tableID) {
	var table = document.getElementById(tableID);
	var rowCount = table.rows.length;
	if(rowCount < 5){                            // limit the user from creating fields more than your limits
		var row = table.insertRow(rowCount);
		var colCount = table.rows[0].cells.length;
		//for(var i=0; i <colCount; i++) {
			$new_row=rowCount+1;
			var newcell1 = row.insertCell(0);
			var element1 = document.createElement("input");
			
			element1.type = "text";
            element1.name="present2_"+$new_row;
			element1.placeholder="Nom et prenom";
			element1.id="present2_"+$new_row;
			element1.style="float:left";
			
           newcell1.appendChild(element1);
			var newcell2 = row.insertCell(1);
			var element2 = document.createElement("input");
			element2.type = "text";
            element2.name="fonction2_"+$new_row;
			element2.placeholder="Fonction";
			element2.id="fonction2_"+$new_row;
			element2.style="float:left";
           newcell2.appendChild(element2);
		   
		   var newcell3 = row.insertCell(2);
			var element3 = document.createElement("input");
			element3.type = "hidden";
			element3.id="id2_"+$new_row;
			element3.name="id2_"+$new_row;
			element3.value="";
			element3.style="float:left";
           newcell3.appendChild(element3);
			//newcell1.innerHTML = table.rows[0].cells[0].innerHTML;
			//newcell2.innerHTML = table.rows[0].cells[1].innerHTML;
		//}
	}else{
		 alert("Le nombre maximum de présents est 5");
			   
	}
}
 function deleteRow(tableID) {
            try {
            var table = document.getElementById(tableID);
            var rowCount = table.rows.length;
 
            for(var i=0; i<rowCount; i++) {
                var row = table.rows[i];
                var chkbox = row.cells[0].childNodes[0];
                if(null != chkbox && true == chkbox.checked) {
                    table.deleteRow(i);
                    rowCount--;
                    i--;
                }
 
 
            }
            }catch(e) {
                alert(e);
            }
        }
 
{/literal}
</script>


<form method="post" action="" name="form1" id="form1">
<input type="hidden" name="id" id="id" value="{$pv->id}" />
<input type="hidden" name="action" value="doadd_rdv" />
<input type="hidden" name="rdv" value="{$rdv->id}" />
<div id="erreur" align="center"></div>
<hr />
<!--<input type="button" value="Ajouter"  id="add_prd" />-->
<table style="float:right"><tr>
 <td>   <input type="button" value="Visualiser PV"  style="min-width:159px!important" class="trimite" onclick="window.location='{dispatcher->get_url op='managepv'  action='view' id=$pv->id}'" /></td>


</tr>
</table>
<table id="ul_1" name="ul_1">
<tr>
<td><label>Redig&eacute; par</label></td>
<td><input type="text" name="redacteur" id="redacteur" value="{if $pv->redacteur}{$pv->redacteur}{else}{/if}" ></td><td></td>
</tr>
<tr><td><label>Date de rdv</label></td><td>
   <input type="text" value="{if $date_rdv}{$date_rdv}{else}{/if}" name="date" id="date" size="12" maxlength="10">
<div id="calendarMain">
	</div>
</div>
{literal}
<script type="text/javascript">
//<![CDATA[
calInit("calendarMain", "", "date", "jsCalendar", "day", "selectedDay");
//]]>
</script>
{/literal}
</td><td></td></tr>

<tr>
<td><label>Responsable {$groupe->name}</label></td>
{if $presents1}
{foreach from=$presents1 key=k item=item}
<input type="hidden" value="{if $item.id} {$item.id}{else}{/if}" name="id1_{$k+1}">
<td><input type="text" name="present1" id="present1" {if $item.nomprenom} value="{$item.nomprenom}" {else} value="" {/if} placeholder="Nom et prenom">&nbsp;&nbsp;<input type="text" name="fonction1" id="fonction1" {if $item.fonction} value="{$item.fonction}" {else} value="" {/if} placeholder="Fonction"></td><td></td>
{/foreach}
{else}
<input type="hidden" value="" name="id1_1">
<td><input type="text" name="present1" id="present1" value=""  placeholder="Nom et prenom">&nbsp;&nbsp;<input type="text" name="fonction1" id="fonction1" value=""  placeholder="Fonction"></td><td></td>
{/if}
</tr>
<tr>
<tr>
<td><label>Responsable(s) {$pv->raison_sociale}</label></td>
<td><table id="add_pr">
{if $presents2}
{foreach from=$presents2 key=k item=item}
<tr><td ><input type="text" name="present2_{$k+1}" id="present2_{$k+1}" style="float:left" {if $item.nomprenom} value="{$item.nomprenom}" {else} value="" {/if} placeholder="Nom et prenom"></td><td ><input type="text" name="fonction2_{$k+1}" id="fonction2_{$k+1}" style="float:left" {if $item.fonction} value="{$item.fonction}" {else} value="" {/if} placeholder="Fonction"></td><td style="float:left">{if $k+1==1}
<button type="button" onclick="addRow('add_pr');">+</button>{/if}<input type="hidden" value="{if $item.id}{$item.id}{else}{/if}" name="id2_{$k+1}" id="id2_{$k+1}"></td></tr>
{/foreach}

{else}

<tr><td><input type="text" name="present2_1" id="present2_1" value="" placeholder="Nom et prenom"></td><td><input type="text" name="fonction2_1" id="fonction2_1" value="" placeholder="Fonction"></td><td><button type="button" onclick="addRow('add_pr');">+</button><input type="hidden" value="" name="id2_1" id="id2_1"></td></tr>
{/if}
</table></td><td></td>
</tr>
<tr>
<td><label>Sujet de rdv</label></td>
<td><input type="text" name="sujet" id="sujet" {if $pv->title} value="{$pv->title}" {else} value="" {/if} ></td><td></td>
</tr>
<tr>
<td><label>D&eacute;tails du rdv</label></td>
<td><textarea name="description" id="description" cols="10">{if $pv->description}{$pv->description}{/if}</textarea>
   <script type="text/javascript">
    {literal}CKEDITOR.replace( 'description'); {/literal}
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
