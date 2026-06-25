<h1>Liste des documents</h1>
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
<option {if $cat == 0}"selected" {/if} value="{$cat.id}">{$cat.id}</option>
       
 {/foreach}
</datalist>   

 </div>
 
		</td>
        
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
<div class="list">
{$list}
</div>