{$dateselectorjs}
<h1>Ma page</h1><div style="float:right;color:red"><b>{if $next->next_number}Le num&eacute;ro de la prochaine facture est : {$next->next_number}{/if}</b></div>
<hr />

{ if $admin->user_type==1}
<div style="float:right">
<form name="recherche2" action="" method="post">
 <input type="hidden" name="op" value="adminlogin" />
 <input type="hidden" name="action" value="postlogin" />
<label for="subtitle" class="mandatory">Acc&eacute;der en tant que</label>
    
        <select id="gerant_now" name="gerant_now" onchange="this.form.submit()" >
         <option value="-1">--s&eacute;lectionner--</option>	 
     {foreach from=$admins item=admin1}
	  <option value="{$admin1.id}" {if $admin1.id==$gerant_now} selected="selected"{/if}>{$admin1.prenom}</option>
    {/foreach}
      </select>
	  </form>
	  </div>
	   
	  
	 {/if} 
	  <input type="button" value="Nouveau prospect" class="trimite" onclick="window.location='{dispatcher->get_url op='managesettings'  action='edit'}'" />
                <br>
				<hr/>
<table width="100%" border="0">
  <tr>
  	<td width="25%" align="left"><h2>Statistiques de ce  mois</h2></td>
    <td width="25%" align="left"><h2>Statistiques d'ajourd'hui</h2></td>
    <td width="25%" align="left"><h2>Statistiques de cette semaine</h2></td>
   <!-- <td width="25%" align="left"><h2>Relance dans 30 jours</h2></td>-->
  </tr>
  <tr>
  <td valign="top">
<span style="color:red">{$NotrelancedRdv|@count}</span> prospect(s) ajout&eacute;(s)
<br />
<span style="color:red">{$editedrdvMonth|@count} </span>prospect(s) trait&eacute;(s)
<br />
<span style="color:red">{$commentedrdvMonth|@count} </span>commentaire(s) ajout&eacute;(s)
<br />
<span style="color:red">{$createddevisMonth|@count} </span>devis cr&eacute;e(s)
<br />
<span style="color:red">{$updateddevisMonth|@count} </span>devis mis &agrave; jours
<br />
<span style="color:red">{$deleteddevisMonth|@count} </span>devis supprim&eacute;(s)
<br />
<span style="color:red">{$createdinvoiceMonth|@count} </span>factures cr&eacute;e(s)
<br />
<span style="color:red">{$updatedinvoiceMonth|@count} </span>factures mis &agrave; jours
<br />
<span style="color:red">{$deletedinvoiceMonth|@count} </span>factures supprim&eacute;e(s)
<br />
<span style="color:red">{$sendedfilesMonth|@count} </span>emails envoie documents envoy&eacute;(s)
<br />
<span style="color:red">{$editrelancerdvMonth|@count} </span>date r&eacute;lance chang&eacute; sans traitement
<br />
<span style="color:red">{$addcontactrdvMonth|@count} </span>contact(s) ajout&eacute;(s)
<br />
<span style="color:red">{$sendfactureMonth|@count} </span>facture(s) envoy&eacute;e(s)
<br />
<span style="color:red">{$senddevisMonth|@count} </span>devi(s) envoy&eacute;(s)
<br />
</td>
    <td valign="top">
	<span style="color:red">{$relancesRdvToday|@count}</span> prospect(s) ajout&eacute;(s)
	<br />
	<span style="color:red">{$editedrdvToday|@count} </span>prospect(s) trait&eacute;(s)
<br />
<span style="color:red">{$commentedrdvToday|@count} </span>commentaire(s) ajout&eacute;(s)
<br />
<span style="color:red">{$createddevisToday|@count} </span>devis cr&eacute;e(s)
<br />
<span style="color:red">{$updateddevisToday|@count} </span>devis mis &agrave; jours
<br />
<span style="color:red">{$deleteddevisToday|@count} </span>devis supprim&eacute;(s)
<br />

<span style="color:red">{$createdinvoiceToday|@count} </span>factures cr&eacute;e(s)
<br />
<span style="color:red">{$updatedinvoiceToday|@count} </span>factures mis &agrave; jours
<br />
<span style="color:red">{$deletedinvoiceToday|@count} </span>factures supprim&eacute;e(s)
<br />

<span style="color:red">{$sendedfilesToday|@count} </span>emails envoie documents envoy&eacute;(s)
<br />
<span style="color:red">{$editrelancerdvToday|@count} </span>date r&eacute;lance chang&eacute; sans traitement
<br />
<span style="color:red">{$addcontactrdvToday|@count} </span>contact(s) ajout&eacute;(s)
<br />
<span style="color:red">{$sendfactureToday|@count} </span>facture(s) envoy&eacute;(s)
<br />
<span style="color:red">{$senddevisToday|@count} </span>devi(s) envoy&eacute;(s)
<br />
</td>
   <td valign="top">
<span style="color:red">{$relancesRdvWeek|@count} </span>prospect(s) ajout&eacute;(s)
<br />
<span style="color:red">{$editedrdvWeek|@count} </span>prospect(s) trait&eacute;(s)
<br />
<span style="color:red">{$commentedrdvWeek|@count} </span>commentaire(s) ajout&eacute;(s)
<br />
<span style="color:red">{$createddevisWeek|@count} </span>devis cr&eacute;e(s)
<br />
<span style="color:red">{$updateddevisWeek|@count} </span>devis mis &agrave; jours
<br />
<span style="color:red">{$deleteddevisWeek|@count} </span>devis supprim&eacute;(s)
<br />

<span style="color:red">{$createdinvoiceWeek|@count} </span>factures cr&eacute;e(s)
<br />
<span style="color:red">{$updatedinvoiceWeek|@count} </span>factures mis &agrave; jours
<br />
<span style="color:red">{$deletedinvoiceWeek|@count} </span>factures supprim&eacute;e(s)
<br />
<span style="color:red">{$sendedfilesWeek|@count} </span>emails envoie documents envoy&eacute;(s)
<br />
<span style="color:red">{$editrelancerdvWeek|@count} </span>date r&eacute;lance chang&eacute; sans traitement
<br />
<span style="color:red">{$addcontactrdvWeek|@count} </span>contact(s) ajout&eacute;(s)
<br />
<span style="color:red">{$sendfactureWeek|@count} </span>facture(s) envoy&eacute;(s)
<br />
<span style="color:red">{$senddevisWeek|@count} </span>devi(s) envoy&eacute;(s)
<br />
</td>
</tr>
</table>
<br /><br />


 <h1>Liste de d√©placements</h1>
   <hr>
{if $deplacementTOday|@count > 0}
 <form name="recherche" action="" method="post">
 <input type="hidden" name="op" value="managesettings" />
 <input type="hidden" name="action" value="deplacement_pdf" />
{foreach from=$deplacementTOday item=deplaToday}
<div class="row">

<div class="title">
<input type="checkbox" name="dep_{$deplaToday.id}" value="1" id="dep_{$deplaToday.id}" checked><a href="index.php?op=managesettings&action=view&id={$deplaToday.id}"><strong>{$deplaToday.identite}</strong></a><img src="images/edit.png" width="16" height="16"  border="0" onclick="window.location='{dispatcher->get_url op='managesettings'  action='edit_deplacement' id=$deplaToday.id}'"  style="margin-left:15px;" style="cursor:pointer" alt="modifier le d&eacute;placement"/><img src="images/delete_ico.jpg" width="16" height="16"  border="0" onclick="window.location='{dispatcher->get_url op='managesettings'  action='delete_deplacement' id=$deplaToday.id}'"  style="margin-left:15px;" style="cursor:pointer" alt="Supprimer le d&eacute;placement"/>
</div>

<!--<div>
<div>
<span><strong>Adresse :</strong></span>
{$relancesToday.address}
</div>
{if $relancesToday.heuredeplacement}
<div>
<span><strong>Heure dÈplacement: </strong></span>
{$relancesToday.heuredeplacement}
</div>           
{/if}

<span><strong>Responsable: </strong></span>
{$relancesToday.name_respensable}
</div>
<div>
<span><strong>Email :</strong></span>
†{$relancesToday.mail}
</div>
<div>
<span><strong>TÈl :</strong></span>
{$relancesToday.telephone} {if $relancesToday.telephone1}-{$relancesToday.telephone1}{/if}
</div>

<div>
<span><strong>Objectif: </strong></span>
{$relancesToday.objectifdeplacement}
</div>
<div>
<span><strong>AffectÈ ‡: </strong></span>
{$relancesToday.coursier}
</div>-->
</div>
<br />

{/foreach}
<input type="submit" value="G√©n√©rer Rapport" class="trimite" style="float:right;" />
</form>   
   {else}
  <h5>Aucun d√©placement pour aujourd'hui</h5> 
  {/if}
<br><br>
<h1>Liste de r&eacute;lances</h1>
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
			R√©f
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
		<option value="">--S√©lectionner--</option>  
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
  	<td width="25%" align="left"><h2>Non Relanc√©</h2></td>
    <td width="25%" align="left"><h2>Relance ajourd'hui</h2></td>
    <td width="25%" align="left"><h2>Relance dans 7 jours</h2></td>
   <!-- <td width="25%" align="left"><h2>Relance dans 30 jours</h2></td>-->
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
     <th width="25%" align="center">Relanc√© par</th>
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
<td>
{$Notrelanced.relanced_by1}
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
<td>
{$Notrelanced.relanced_by1}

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
     <th width="25%" align="center">Relanc√© par</th>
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
Non assign√©
{/if}
</td>
<td>
{$relancesToday.objectifrelance}
</td>
<td>
{$relancesToday.relanced_by1}
</td>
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
Non assign√©
{/if}
</td>
<td>
{$relancesToday.objectifrelance}
</td>
<td>
{$relancesToday.relanced_by1}
</td>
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
    <th width="20%" align="center">Responsable</th>
    <th width="10%" align="center">Groupe</th>
    <th width="10%" align="center">Date</th>
    <th width="25%" align="center">Objectif</th>
     <th width="10%" align="center">Relanc√© par</th>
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
{$relancesWeek.groupe}
</td>
<td>
{$relancesWeek.daterelance}
</td>

<td>
{$relancesWeek.objectifrelance}
</td>
<td>
{$relancesWeek.relanced_by1}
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
{$relancesWeek.groupe}
</td>
<td>
{$relancesWeek.daterelance}
</td>

<td>
{$relancesWeek.objectifrelance}
</td>
<td>
{$relancesWeek.relanced_by1}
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

 <!--
<table width="100%" border="0">
  <tr>
  	<td width="25%" align="left"><h2>‡ faire ce mois</h2></td>
    <td width="25%" align="left"><h2>‡ faire ajourd'hui</h2></td>
    <td width="25%" align="left"><h2>‡ faire dans 7 jours    <input type="button" value="GÈnÈrer Rapport" class="trimite" style="float:right;margin-top:-12px"onclick="window.location='{dispatcher->get_url op='managesettings'  action='deplacement_pdf'}'" /></h2></td>

  </tr>
  <tr>
  <td valign="top">

{if $deplacementMonth|@count > 0}

   <table style=" border-collapse:collapse;">
 
    <tr style="background-color:#EEEEEE;">
    <th width="25%" align="center">R.Sociale</th>
    <th width="25%" align="center">Responsable</th>
    <th width="25%" align="center">Date</th>
    <th width="25%" align="center">Objectif</th>
     <th width="25%" align="center">AffectÈ ‡</th>
    </tr>

{foreach from=$deplacementMonth item=Notrelanced}
<tr class="bg_color">

<td>
<a href="index.php?op=managesettings&action=view&id={$Notrelanced.id}">{$Notrelanced.identite}</a>
</td>

<td>
{$Notrelanced.name_respensable}
</td>

<td>
{$Notrelanced.datedeplacement}
</td>

<td>
{$Notrelanced.objectifdeplacement}
</td>
<td>
{$Notrelanced.coursier}

</td>
</tr>


{/foreach}
</table>
{else}
<h5>Aucun dÈplacement pour ce mois</h5>
{/if}

  
  </td>
    <td valign="top">
{if $deplacementTOday|@count > 0}
    <table style=" border-collapse:collapse;">
   
   <tr style="background-color:#EEEEEE;">
    <th width="25%" align="center">R.Sociale</th>
    <th width="25%" align="center">Responsable</th>
    <th width="25%" align="center">Objectif</th>
     <th width="25%" align="center">AffectÈ ‡</th>
    </tr>

{foreach from=$deplacementTOday item=relancesToday}



<tr class="bg_color">

<td>
<a href="index.php?op=managesettings&action=view&id={$relancesToday.id}">{$relancesToday.identite}</a>
</td>

<td>
{$relancesToday.name_respensable}
</td>

<td>
{$relancesToday.objectifdeplacement}
</td>
<td>
{$relancesToday.coursier}
</td>
</tr>


{/foreach}
</table>
    {else}
  <h5>Aucun dÈplacement pour aujourd'hui</h5> 
  {/if}
    
    
    
    </td>
   <td valign="top">

{if $deplacementWeek|@count > 0}
    <table style=" border-collapse:collapse;">
   
   <tr style="background-color:#EEEEEE;">
    <th width="25%" align="center">R.Sociale</th>
    <th width="20%" align="center">Responsable</th>
    <th width="10%" align="center">Date</th>
    <th width="25%" align="center">Objectif</th>
     <th width="10%" align="center">AffectÈ ‡</th>
    </tr>
   
{foreach from=$deplacementWeek item=relancesWeek}
<tr class="bg_color">

<td>
<a href="index.php?op=managesettings&action=view&id={$relancesWeek.id}">{$relancesWeek.identite}</a>
</td>

<td>
{$relancesWeek.name_respensable}
</td>
<td>
{$relancesWeek.datedeplacement}
</td>

<td>
{$relancesWeek.objectifdeplacement}
</td>
<td>
{$relancesWeek.coursier}
</td>
</tr>

{/foreach}
</table>
    
    {else}
  <h5>Aucun dÈplacement pour cette semaine</h5> 
  {/if} 
</td>

  </tr>
</table>-->
<br /><br />
 <h1>Liste de prospects</h1>
<hr />
{ if $admin->user_type==1} 
<div align="center">
 <form name="recherche" action="" method="post">
 <input type="hidden" name="op" value="adminlogin" />
 <input type="hidden" name="action" value="postlogin" />
<table cellpadding="2" cellspacing="4" width="100%">
	<tr>
		<td><strong>Recherche</strong>
 
		</td>

		<TD>
		<label for="subtitle" class="mandatory">G&eacute;r&eacute; par </label>
    
        <select id="gerant" name="gerant" >
         <option value="0">G&eacute;r&eacute; par</option>	 
     {foreach from=$admins item=admin1}
	  <option value="{$admin1.id}" {if $admin1.id==$gerant} selected="selected"{/if}>{$admin1.prenom}</option>
    {/foreach}
      </select>
        </TD>
  <!--      <TD>
			Groupe
   <select id="group1" name="group1">
		<option value="">--SÈlectionner--</option>  
     {foreach from=$groups item=group}
     {if $group.selected} 
    <option value="{$group.id}" {if $rendezvous->group eq $group.id} selected="selected"{/if}>{$group.name}</option>
    {/if}
	 
    {/foreach}
      </select>
 
		</TD>-->
        
        
        
		<TD>
			 <input type="submit" value="   OK   " />

		</TD>
	</tr>
</table> 
</form>
 </div>
 <hr />
 {/if}
<table width="100%" border="0">
  <tr>
  	<td width="25%" align="left"><h2>Ajout√© durant ce  mois</h2></td>
    <td width="25%" align="left"><h2>Ajout√© ajourd'hui</h2></td>
    <td width="25%" align="left"><h2>Ajout√© durant cette semaine</h2></td>
   <!-- <td width="25%" align="left"><h2>Relance dans 30 jours</h2></td>-->
  </tr>
  <tr>
  <td valign="top">
<span style="color:red">{$NotrelancedRdv|@count}</span> prospect(s) ajout&eacute;(s)
<br />
<!--<span style="color:red">{$editedrdvMonth|@count} </span>prospect(s) trait&eacute;(s)
<br />
<span style="color:red">{$commentedrdvMonth|@count} </span>commentaire(s) ajout&eacute;(s)
<br />
<span style="color:red">{$createddevisMonth|@count} </span>devis cr&eacute;e(s)
<br />
<span style="color:red">{$updateddevisMonth|@count} </span>devis mis &agrave; jours
<br />
<span style="color:red">{$createdinvoiceMonth|@count} </span>factures cr&eacute;e(s)
<br />
<span style="color:red">{$updatedinvoiceMonth|@count} </span>factures mis &agrave; jours
<br />
<span style="color:red">{$sendedfilesMonth|@count} </span>emails envoie documents envoy&eacute;(s)
<br />
<span style="color:red">{$editrelancerdvMonth|@count} </span>date r&eacute;lance chang&eacute; sans traitement
<br />
<span style="color:red">{$addcontactrdvMonth|@count} </span>contact(s) ajout&eacute;(s)
<br />
<span style="color:red">{$sendfactureMonth|@count} </span>facture(s) envoy&eacute;(s)
<br />
<span style="color:red">{$senddevisMonth|@count} </span>devi(s) envoy&eacute;(s)
<br />-->

{if $NotrelancedRdv|@count > 0}

   <table style=" border-collapse:collapse;">
 
    <tr style="background-color:#EEEEEE;">
    <th width="25%" align="center">R.Sociale</th>
    <th width="25%" align="center">Responsable</th>
	{ if $admin->user_type==1} <th width="25%" align="center">Ajout√© le</th>
	<th width="25%" align="center">Ajout√© par</th>{/if}
    <th width="25%" align="center">Date r√©lance</th>
    <th width="25%" align="center">Objectif</th>
     <th width="25%" align="center">Relanc√© par</th>
    </tr>


{foreach from=$NotrelancedRdv item=Notrelanced}
<tr class="bg_color">

<td>
<a href="index.php?op=managesettings&action=view&id={$Notrelanced.id}">{$Notrelanced.identite}</a>
</td>

<td>
{$Notrelanced.name_respensable}
</td>
{ if $admin->user_type==1}
<td>
{$Notrelanced.dateadded}
</td>
<td>
{$Notrelanced.gerant}
</td>
{/if}
<td>
{$Notrelanced.daterelance}
</td>

<td>
{$Notrelanced.objectifrelance}
</td>
<td>
{$Notrelanced.relanced_by1}
</td>
</tr>


{/foreach}
</table>
{else}
<h5>Aucun prospect</h5>
{/if}

  
  </td>
    <td valign="top">
	<span style="color:red">{$relancesRdvToday|@count}</span> prospect(s) ajout&eacute;(s)
	<br />
	<!--<span style="color:red">{$editedrdvToday|@count} </span>prospect(s) trait&eacute;(s)
<br />
<span style="color:red">{$commentedrdvToday|@count} </span>commentaire(s) ajout&eacute;(s)
<br />
<span style="color:red">{$createddevisToday|@count} </span>devis cr&eacute;e(s)
<br />
<span style="color:red">{$updateddevisToday|@count} </span>devis mis &agrave; jours
<br />
<span style="color:red">{$createdinvoiceToday|@count} </span>factures cr&eacute;e(s)
<br />
<span style="color:red">{$updatedinvoiceToday|@count} </span>factures mis &agrave; jours
<br />
<span style="color:red">{$sendedfilesToday|@count} </span>emails envoie documents envoy&eacute;(s)
<br />
<span style="color:red">{$editrelancerdvToday|@count} </span>date r&eacute;lance chang&eacute; sans traitement
<br />
<span style="color:red">{$addcontactrdvToday|@count} </span>contact(s) ajout&eacute;(s)
<br />
<span style="color:red">{$sendfactureToday|@count} </span>facture(s) envoy&eacute;(s)
<br />
<span style="color:red">{$senddevisToday|@count} </span>devi(s) envoy&eacute;(s)
<br />-->
{if $relancesRdvToday|@count > 0}

    <table style=" border-collapse:collapse;">
   
   <tr style="background-color:#EEEEEE;">
    <th width="25%" align="center">R.Sociale</th>
    <th width="25%" align="center">Responsable</th>
		{ if $admin->user_type==1} <th width="25%" align="center">Ajout√© le</th>
	 <th width="25%" align="center">Ajout√© par</th>{/if}
    <th width="25%" align="center">Groupe</th>
    <th width="25%" align="center">Objectif</th>
     <th width="25%" align="center">Relanc√© par</th>
    </tr>

{foreach from=$relancesRdvToday item=relancesToday}



<tr class="bg_color">

<td>
<a href="index.php?op=managesettings&action=view&id={$relancesToday.id}">{$relancesToday.identite}</a>
</td>

<td>
{$relancesToday.name_respensable}
</td>
{ if $admin->user_type==1}
<td>
{$relancesToday.dateadded}
</td>
<td>
{$relancesToday.gerant}
</td>
{/if}
<td>
{if $relancesToday.groupe}
{$relancesToday.groupe}
{else}
Non assign√©
{/if}
</td>
<td>
{$relancesToday.objectifrelance}
</td>
<td>
{$relancesToday.relanced_by1}
</td>
</tr>

{/foreach}

</table>
    {else}
  <h5>Aucun prospect pour aujourd'hui</h5> 
  {/if}
    
    
    
    </td>
   <td valign="top">
<span style="color:red">{$relancesRdvWeek|@count} </span>prospect(s) ajout&eacute;(s)
<br />
<!--<span style="color:red">{$editedrdvWeek|@count} </span>prospect(s) trait&eacute;(s)
<br />
<span style="color:red">{$commentedrdvWeek|@count} </span>commentaire(s) ajout&eacute;(s)
<br />
<span style="color:red">{$createddevisWeek|@count} </span>devis cr&eacute;e(s)
<br />
<span style="color:red">{$updateddevisWeek|@count} </span>devis mis &agrave; jours
<br />
<span style="color:red">{$createdinvoiceWeek|@count} </span>factures cr&eacute;e(s)
<br />
<span style="color:red">{$updatedinvoiceWeek|@count} </span>factures mis &agrave; jours
<br />
<span style="color:red">{$sendedfilesWeek|@count} </span>emails envoie documents envoy&eacute;(s)
<br />
<span style="color:red">{$editrelancerdvWeek|@count} </span>date r&eacute;lance chang&eacute; sans traitement
<br />
<span style="color:red">{$addcontactrdvWeek|@count} </span>contact(s) ajout&eacute;(s)
<br />
<span style="color:red">{$sendfactureWeek|@count} </span>facture(s) envoy&eacute;(s)
<br />
<span style="color:red">{$senddevisWeek|@count} </span>devi(s) envoy&eacute;(s)
<br />-->
{if $relancesRdvWeek|@count > 0}

    <table style=" border-collapse:collapse;">
   
   <tr style="background-color:#EEEEEE;">
    <th width="25%" align="center">R.Sociale</th>
    <th width="20%" align="center">Responsable</th>
	 { if $admin->user_type==1}<th width="25%" align="center">Ajout√© le</th>
	 <th width="25%" align="center">Ajout√© par</th>{/if}
    <th width="10%" align="center">Groupe</th>
    <th width="10%" align="center">Date</th>
    <th width="25%" align="center">Objectif</th>
     <th width="10%" align="center">Relanc√© par</th>
    </tr>

{foreach from=$relancesRdvWeek item=relancesWeek}

<tr class="bg_color">

<td>
<a href="index.php?op=managesettings&action=view&id={$relancesWeek.id}">{$relancesWeek.identite}</a>
</td>

<td>
{$relancesWeek.name_respensable}
</td>
{ if $admin->user_type==1}<td>
{$Notrelanced.dateadded}
</td>
<td>
{$Notrelanced.gerant}
</td>
{/if}
<td>
{$relancesWeek.groupe}
</td>
<td>
{$relancesWeek.daterelance}
</td>

<td>
{$relancesWeek.objectifrelance}
</td>
<td>
{$relancesWeek.relanced_by1}
</td>

</tr>


{/foreach}

</table>
    
    {else}
  <h5>Aucun prospect</h5> 
  {/if} 
</td>

  </tr>
</table>





























