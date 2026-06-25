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
<h1>Liste de factures</h1>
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
			Ann&eacute;e
<select id="an" name="an">
<option value="0" selected>Ann&eacute;e</option>
 <script>
 {literal}
  var myDate = new Date(); var year = myDate.getFullYear(); for(var i = 2014; i < year+1; i++){
	{/literal}
	  if({$smarty.request.an|intval}==i)
	   document.write('<option value="'+i+'" selected>'+i+'</option>');
	   else 
	   document.write('<option value="'+i+'" >'+i+'</option>');
	    }
		 {literal}
  {/literal}
 </script> 
 </select>
		</TD>

       <TD>
			Mois:
        <select id="mois" name="mois">
	<option value="0" {if $smarty.request.mois eq 0} selected {/if}>Mois</option>
	<option value="1" {if $smarty.request.mois eq 1} selected {/if}>Janvier</option>
	<option value="2" {if $smarty.request.mois eq 2} selected {/if}>F&eacute;vrier</option>
	<option value="3" {if $smarty.request.mois eq 3} selected {/if}>Mars</option>
	<option value="4" {if $smarty.request.mois eq 4} selected {/if}>Avril</option>
	<option value="5" {if $smarty.request.mois eq 5} selected {/if}>Mai</option>
	<option value="6" {if $smarty.request.mois eq 6} selected {/if}>Juin</option>
	<option value="7" {if $smarty.request.mois eq 7} selected {/if}>Juillet</option>
	<option value="8" {if $smarty.request.mois eq 8} selected {/if}>Aout</option>
	<option value="9" {if $smarty.request.mois eq 9} selected {/if}>Septembre</option>
	<option value="10" {if $smarty.request.mois eq 10} selected {/if}>Octobre</option>
	<option value="11" {if $smarty.request.mois eq 11} selected {/if}>Novembre</option>
	<option value="12" {if $smarty.request.mois eq 12} selected {/if}>Decembre</option>
</select>
		</TD>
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
