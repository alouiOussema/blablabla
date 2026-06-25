<script language="javascript" type="text/javascript">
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
<h1>Liste de devis</h1>
<div align="center"><h2>{$document}</h2></div>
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
 <input type="text" name="ref"  value="{$smarty.request.ref}"   list="mylist2"  autocomplete="off" onkeyup="numerique()"/>
<datalist size="10" id="mylist2"  >
{foreach from=$refs key=key item=cat}
<option {if $cat == 0}"selected" {/if} value="{$cat.ref}">{$cat.ref}</option>
       
 {/foreach}
</datalist>   

 </div>
 
		</td>
		<td>
 Date  <input type="text" value="{$smarty.request.date}" name="date" id="champ_date" size="12" maxlength="10">
<div id="calendarMain">
	</div>
</div>
{literal}
<script type="text/javascript">
//<![CDATA[
calInit("calendarMain", "", "champ_date", "jsCalendar", "day", "selectedDay");
//]]>
</script>
{/literal}
  
		</td>
 
    
		<TD>
			Client
  
  <div style="position:relative">
      <input type="text" name="client" list="mylist1"  autocomplete="off"  value="{$smarty.request.client}"/>
<datalist size="10" id="mylist1"  >
{foreach from=$clients key=key item=cat}
<option {if $cat == 0}"selected" {/if} value="{$cat.identite}">{$cat.identite}</option>
    
         
 {/foreach}
</datalist>   

 </div>
		</TD>
        
        <TD>
			Groupe
   <select id="group" name="group">
		<option value="">--S&eacute;lectionner--</option> 
     {foreach from=$groups item=group}
      {if $group.selected} 
	  <option value="{$group.id}" {if $smarty.request.group eq $group.id} selected="selected"{/if}>{$group.name}</option>
	  {/if}
    {/foreach}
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
{$list}

</form>
