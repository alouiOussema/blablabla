{$dateselectorjs}
<h1>Ma page</h1>
<hr />
<div align="center">
 <form name="recherche" action="" method="post">
 <input type="hidden" name="op" value="managesettings" />
 <input type="hidden" name="action" value="listing" />
<table cellpadding="2" cellspacing="4" width="100%">
	<tr>
		<td><strong>Recherche</strong>
 
		</td>
		<td>
			Réf
<div style="position:relative">
 <input type="text" name="ref"  value=""   list="mylist2"  autocomplete="off" onkeyup="numerique()"/>
<datalist size="10" id="mylist2"  >
{foreach from=$refs key=key item=cat}
<option {if $cat == 0}"selected" {/if} value="{$cat.id}">{$cat.id}</option>
       
 {/foreach}
</datalist>   

 </div> 
		</td>
		<td>
			Date
  {$date}
  
		</td>
		<TD>
			Client
 <div style="position:relative">
      <input type="text" name="client" list="mylist1"  autocomplete="off"  />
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
		<option value="">--Sélectionner--</option>  
     {foreach from=$groups item=group}
     {if $group.selected} 
    <option value="{$group.id}" {if $rendezvous->group eq $group.id} selected="selected"{/if}>{$group.name}</option>
    {/if}
	  <!--<option value="{$group.id}" {if $rendezvous->group eq $group.id} selected="selected"{/if}>{$group.name}</option>-->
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
 <hr />





 

<table width="100%" border="0">
  <tr>
  	<td width="25%" align="left"><h2>Non Relancé</h2></td>
    <td width="25%" align="left"><h2>Relance ajourd'hui</h2></td>
    <td width="25%" align="left"><h2>Relance dans 7 jours</h2></td>
    <td width="25%" align="left"><h2>Relance dans 30 jours</h2></td>
  </tr>
  <tr>
  <td valign="top">

{if $countnotrelanced > 0}

   <table style=" border-collapse:collapse;">
 
    <tr style="background-color:#EEEEEE;">
    <th width="25%" align="center">R.Sociale</th>
    <th width="25%" align="center">Responsable</th>
    <th width="25%" align="center">Date</th>
    <th width="25%" align="center">Objectif</th>
    </tr>

{if !$private}
{foreach from=$Notrelanced item=Notrelanced}
{if $Notrelanced.private==0}
<tr class="bg_color">

<td>
<a href="index.php?op=managesettings&action=view&id={$Notrelanced.id}">{$Notrelanced.identite}</a>
</td>

<td>
{$Notrelanced.name_respensable}
</td>

<td>
{$Notrelanced.daterelance}
</td>

<td>
{$Notrelanced.objectifrelance}
</td>

</tr>
{/if}

{/foreach}
{else}
{foreach from=$Notrelanced item=Notrelanced}
<tr class="bg_color">

<td>
<a href="index.php?op=managesettings&action=view&id={$Notrelanced.id}">{$Notrelanced.identite}</a>
</td>

<td>
{$Notrelanced.name_respensable}
</td>

<td>
{$Notrelanced.daterelance}
</td>

<td>
{$Notrelanced.objectifrelance}
</td>

</tr>


{/foreach}
{/if}
</table>
{else}
<h5>Aucune relance</h5>
{/if}

  
  </td>
    <td valign="top">
{if $countrelancetoday > 0}
    <table style=" border-collapse:collapse;">
   
   <tr style="background-color:#EEEEEE;">
    <th width="25%" align="center">R.Sociale</th>
    <th width="25%" align="center">Responsable</th>
    <th width="25%" align="center">Groupe</th>
    <th width="25%" align="center">Objectif</th>
    </tr>
{if !$private}
{foreach from=$relancesToday item=relancesToday}
{if $relancesToday.private==0}


<tr class="bg_color">

<td>
<a href="index.php?op=managesettings&action=view&id={$relancesToday.id}">{$relancesToday.identite}</a>
</td>

<td>
{$relancesToday.name_respensable}
</td>

<td>
{if $relancesToday.groupe}
{$relancesToday.groupe}
{else}
Non assigné
{/if}
</td>

{if $relancesToday.nb_rel1==1}
<td style="color:red">

{$relancesToday.objectifrelance}
</td>
{elseif $relancesToday.nb_rel2==1}
<td style="color:green">

{$relancesToday.objectifrelance}
</td>
{elseif $relancesToday.nb_rel3==1}
<td style="color:yellow">

{$relancesToday.objectifrelance}
</td>
{/if}

</tr>
{/if}

{/foreach}
{else}
{foreach from=$relancesToday item=relancesToday}



<tr class="bg_color">

<td>
<a href="index.php?op=managesettings&action=view&id={$relancesToday.id}">{$relancesToday.identite}</a>
</td>

<td>
{$relancesToday.name_respensable}
</td>

<td>
{if $relancesToday.groupe}
{$relancesToday.groupe}
{else}
Non assigné
{/if}
</td>

{if $relancesToday.nb_rel1==1}
<td style="color:red">

{$relancesToday.objectifrelance}
</td>
{elseif $relancesToday.nb_rel2==1}
<td style="color:green">

{$relancesToday.objectifrelance}
</td>
{elseif $relancesToday.nb_rel3==1}
<td style="color:yellow">

{$relancesToday.objectifrelance}
</td>
{/if}

</tr>


{/foreach}
{/if}
</table>
    {else}
  <h5>Aucune relance pour aujourd'hui</h5> 
  {/if}
    
    
    
    </td>
   <td valign="top">

{if $countrelanceweek > 0}
    <table style=" border-collapse:collapse;">
   
   <tr style="background-color:#EEEEEE;">
    <th width="25%" align="center">R.Sociale</th>
    <th width="25%" align="center">Responsable</th>
    <th width="25%" align="center">Date</th>
    <th width="25%" align="center">Objectif</th>
    </tr>
    {if !$private}
{foreach from=$relancesWeek item=relancesWeek}
{if $relancesWeek.private==0}
<tr class="bg_color">

<td>
<a href="index.php?op=managesettings&action=view&id={$relancesWeek.id}">{$relancesWeek.identite}</a>
</td>

<td>
{$relancesWeek.name_respensable}
</td>

<td>
{$relancesWeek.daterelance}
</td>

<td>
{$relancesWeek.objectifrelance}
</td>


</tr>

{/if}
{/foreach}
{else}
{foreach from=$relancesWeek item=relancesWeek}
<tr class="bg_color">

<td>
<a href="index.php?op=managesettings&action=view&id={$relancesWeek.id}">{$relancesWeek.identite}</a>
</td>

<td>
{$relancesWeek.name_respensable}
</td>

<td>
{$relancesWeek.daterelance}
</td>

<td>
{$relancesWeek.objectifrelance}
</td>
</tr>

{/foreach}
{/if}
</table>
    
    {else}
  <h5>Aucune relance</h5> 
  {/if} 
</td>
    <td valign="top">

{if $countrelancemonth > 0}
    <table style=" border-collapse:collapse;">
   
   <tr style="background-color:#EEEEEE;">
    <th width="25%" align="center">R.Sociale</th>
    <th width="25%" align="center">Responsable</th>
    <th width="25%" align="center">Date</th>
    <th width="25%" align="center">Objectif</th>
    </tr>
       {if !$private}
{foreach from=$relancesMonth item=relancesMonth}
{if $relancesMonth.private==0}


<tr class="bg_color">

<td>
<a href="index.php?op=managesettings&action=view&id={$relancesMonth.id}">{$relancesMonth.identite}</a>
</td>

<td>
{$relancesMonth.name_respensable}
</td>
<td>
{$relancesMonth.daterelance}
</td>

<td>
{$relancesMonth.objectifrelance}
</td>
</tr>

{/if}
{/foreach}
{else}
{foreach from=$relancesMonth item=relancesMonth}
<tr class="bg_color">

<td>
<a href="index.php?op=managesettings&action=view&id={$relancesMonth.id}">{$relancesMonth.identite}</a>
</td>

<td>
{$relancesMonth.name_respensable}
</td>

<td>
{$relancesMonth.daterelance}
</td>

<td>
{$relancesMonth.objectifrelance}
</td>
</tr>
{/foreach}
{/if}
</table>
  {else}
  <h5>Aucune relance</h5> 
  {/if}   
    </td>
  </tr>
</table>


































