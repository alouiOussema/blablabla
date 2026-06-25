
<h1>Client Numéro {$client->id} : {$client->identite} </h1>
{if $client->deleted==1}
<table style="float:right;color:red"><td><span><b>Ce client a eté supprimé.Voulez-vous l'activer?<b></td><td><input type="button" value="Activer" class="trimite" onclick="window.location='{dispatcher->get_url op='managesettings'  action='ActivateRdv' id=$client->id}'" /> </span></td></table>
{/if}
<hr />
{if $smarty.request.savednote eq 1}
Votre commentaire a été ajouté avec succés.
<hr />
{/if}
{if $smarty.request.saveddeletenote eq 1}
Votre commentaire a été supprimé avec succés.
<hr />
{/if}
{if $smarty.request.savedcontact eq 1}
Votre contact a été mis àjours avec succés.
<hr />
{/if}
{if $smarty.request.saveddeletecontact eq 1}
Votre contact a été supprimé avec succés.
<hr />
{/if}
{if $smarty.request.savedsendmail eq 1}
Votre email a été envoyé avec succés.
<hr />
{/if}
{if $smarty.request.savedaddtolist eq 1}
CV ajouté à la liste avec succés.
<hr />
{/if}
{if $smarty.request.saveddeletefromlist eq 1}
CV supprimé de la liste avec succés .
<hr />
{/if}
<table width="100%" border="0" cellpadding="0" cellspacing="0">

  <tr valign="top">
   <td>
<ul class="detailcv" >

<table width="100%"><tr>
<td width="11%" valign="top"> 
{if $client->file5}
  <img src="user_files/{$client->file5}"  style="width:120px; height:120px" alt="" />
 {/if}
  
  </td>
  
  <td>
 
    	<li class="bg_color">
		<label>Client :</label>
		<span class="box2">{$client->identite}</span>
		</li>
  
		<li>
		<label>Responsable :</label>
		<span class="box2">{$client->name_respensable}</span>
		</li>


		<li class="bg_color">
		<label>Email :</label>
		<span class="box2">{$client->mail}</span>
		</li>
   
    	<li>
		<label>Tél :</label>
		<span class="box2">{$client->telephone} {if $client->telephone1}-{$client->telephone1}{/if}</span>
		</li>

		<li class="bg_color">
		<label>Adresse :</label>
		<span class="box2">{$client->address}</span>
		</li>
		
        <li>
		<label>Registre de commerce :</label>
		<span class="box2">{$client->registrecom}</span>
		</li>
        
        <li class="bg_color">
		<label>Code TVA :</label>
		<span class="box2">{$client->tva}</span>
		</li>
        
        
		<li>
		<label>Type de vente :</label>
		<span class="box2">
		{if $client->but_visit == 0} - {else}{$client->but_visit}{/if}<br>
		{foreach from=$but_visit key=key item=cat}
		    
		       {$cat.type_vente} &nbsp;&nbsp; 
		 {/foreach}

		</span>
		</li>
        
        
         <li class="bg_color">
		<label>Groupe :</label>
		<span class="box2">{$group}</span>
		</li>
		{ if $admin->user_type==1}
     <li >
		<label>G&eacute;r&eacute; par :</label>
		<span class="box2">{$gerant->prenom}</span>
		</li>
		{/if}

<br>	
<br/>

	


	
</ul>

</td>

<td width="11%" valign="top"> 

  <img src="images/groupes_logos/{$entreprise->logo}"  style="width:200px; height:150px" alt="" />

  
  </td>



</tr></table>
{if count($contacts)}

<ul>
	{foreach from=$contacts key=id item=contact}
	<li>
    <div class="adpcomment">
    <b>{$contact.nom}  {$contact.prenom} {if $contact.principale} <span style="color:#F00">(Principale){/if}</span> </b><br>
	<b>{$contact.fonction}  </b><br>
 {$contact.email}<br>
	{$contact.tel}<br>
	{$contact.mobile}
    </div>
		  <img src="images/edit.png" width="16" height="16"  border="0" onclick="window.location='{dispatcher->get_url op='managesettings'  action='addcontact' id=$contact.id}'" align="right" style="cursor:pointer" alt="modifier contact"/> 
      
	
        <img src="images/removecomment.png" width="16" height="16"  border="0" onclick="window.location='{dispatcher->get_url op='managesettings'  action='deletecontact' id=$contact.id}'" align="right" style="cursor:pointer" alt="Supprimer contact"/> 
        
			 		
					 
				<br><br>	
				 
	
	</li>
		{/foreach}
</ul>
{/if}


</td>
<td width="20%">
<table>


				  
               <tr>
                <td class="whiteborders" colspan="2" width="59%" align="center"><br>
               	
                <input type="button" value="Modifier la fiche client" class="trimite" onclick="window.location='{dispatcher->get_url op='managesettings'  action='edit' id=$client->id}'" />
                <br>
                <input type="button" value="Ajouter commentaire" class="trimite" onclick="window.location='{dispatcher->get_url op='managesettings'  action='addnote' id=$client->id}'" />
                <br>
                 <input type="button" value="Ajouter à une liste" class="trimite" onclick="window.location='{dispatcher->get_url op='managesettings'  action='addtolist' id=$client->id}'" />
                <br>
                <input type="button" value="Envoyer Email" class="trimite" onclick="window.location='{dispatcher->get_url op='managesettings'  action='sendmail' id=$client->id}'" />
                <br>
                <input type="button" value="Email de renouvellement" class="trimite" onclick="window.location='{dispatcher->get_url op='managesettings'  action='sendmailRenew' id=$client->id}'" />
				<br>
				<input type="button" value="Email d'activation produit" class="trimite" onclick="window.location='{dispatcher->get_url op='managesettings'  action='sendmailisRenew' id=$client->id}'" />
				<br>
                <input type="button" value="Ajouter contact" class="trimite" onclick="window.location='{dispatcher->get_url op='managesettings'  action='addcontact' rdv=$client->id}'" />
                <br>
                <input type="button" value="Ajouter des documents" class="trimite" onclick="window.location='{dispatcher->get_url op='managesettings'  action='addfiles' id=$client->id}'" />
                <br>
       <!--  <input type="button" value="Générer un devis" class="trimite" onclick="window.location='{dispatcher->get_url op='managedevis'  action='add_devis' rdv=$client->id}'" />  -->
                <br />
				<input type="button" value="Générer une facture" class="trimite" onclick="window.location='{dispatcher->get_url op='managefactures'  action='add_devis' rdv=$client->id}'" />
                <br />
                 <input type="button" value="Envoyer des documents" class="trimite" onclick="window.location='{dispatcher->get_url op='manageattachement'  action='sendmail' rdv=$client->id}'" />
                 <br>
                 <input type="button" value="Générer un PV" class="trimite" onclick="window.location='{dispatcher->get_url op='managepv'  action='add_pv' rdv=$client->id}'" />
                <br />
         <input type="button" value="Ajouter un déplacement" class="trimite" onclick="window.location='{dispatcher->get_url op='managesettings'  action='edit_deplacement' id=$client->id}'" />
                <br />
                </td>
               </tr>
                            
               <tr>
<td>
<h2>Date de relance</h2>


{if $client->daterelance && $client->daterelance!="0000-00-00"}
<img src="images/edit.png" width="16" height="16"  border="0" onclick="window.location='{dispatcher->get_url op='managesettings'  action='editrelance' id=$client->id}'" align="right" style="margin-right:15px;" style="cursor:pointer" alt="modifier la relance"/> 
      
        <br />
<div  style="color:red" class="adprelance">
         Relance 1: <br>       
        <div align="center"><strong>
        	R&eacute;lanc&eacute;  le: {$client->daterelance}
       
        <br />
       R&eacute;lanc&eacute; Par  : {$client->relanced_by1} <br>
	   </strong></div>
      <div align="center"><strong>{$client->objectifrelance}</strong> </div>
                 
</div>
<br>
{/if}



{if $client->date_relance1 && $client->date_relance1!="0000-00-00"}
<img src="images/edit.png" width="16" height="16"  border="0" onclick="window.location='{dispatcher->get_url op='managesettings'  action='editrelance' id=$client->id}'" align="right" style="margin-right:15px;" style="cursor:pointer" alt="modifier la relance"/> 
      
        <br />
<div style="color:green" class="adprelance">
         Relance 2: <br>    
        <div align="center"><strong>
		R&eacute;lanc&eacute;  le:{$client->date_relance1}
		<br />
       R&eacute;lanc&eacute; Par  : {$client->relanced_by2} <br>
		</strong></div>
       
        <br />
       
      <div align="center"><strong>{$client->objectifrelance1}</strong> </div>
                 
</div>
<br>

{/if}


      
       
{if $client->date_relance2 && $client->date_relance2!="0000-00-00"}

<img src="images/edit.png" width="16" height="16"  border="0" onclick="window.location='{dispatcher->get_url op='managesettings'  action='editrelance' id=$client->id}'" align="right" style="margin-right:15px;" style="cursor:pointer" alt="modifier la relance"/> 
 <br />
<div style="color:blue" class="adprelance">
        Relance 3: <br>         
        <div align="center"><strong>R&eacute;lanc&eacute;  le:{$client->date_relance2}
		<br />
       R&eacute;lanc&eacute; Par  : {$client->relanced_by3} <br>
		</strong></div>
       
        <br />
       
      <div align="center"><strong>{$client->objectifrelance2}</strong> </div>
                 
</div>
{/if}




</td>
</tr>





{if $client->datedeplacement && $client->datedeplacement!="0000-00-00"}

<tr>
<td>
<h2>Déplacement</h2>
<img src="images/edit.png" width="16" height="16"  border="0" onclick="window.location='{dispatcher->get_url op='managesettings'  action='edit_deplacement' id=$client->id}'" align="right" style="margin-right:15px;" style="cursor:pointer" alt="modifier le d&eacute;placement"/> 
      
        <br />
<div  style="color:red" class="adprelance">
         Date déplacement: <img {if $client->depla_isdone==1} src="images/tick.png" {else} src="images/publish_x.png" {/if} align="middle" border="0" style="float:right;display:inline"><br>�       �       
        <div align="center"><strong> Le : {$client->datedeplacement}
		<br />
		{if $client->heuredeplacement}
			Heure déplacement:
			{$client->heuredeplacement}
			          
			{/if}
       
        <br />
       Affect&eacute;  &agrave; : {$client->coursier} <br>
	   </strong></div>
      <div align="center"><strong>{$client->objectifdeplacement}</strong> </div>
                 
</div>
</td>
</tr>
{/if}






{if count($invoices)}
<tr>
<td>
        <br />
<h2>Liste des factures</h2>
<div class="adprelance">
       
       {foreach from=$invoices key=id item=invoice}   
        <div align="center"><a href="user_files/{$invoice.file1}" target="_blank"><strong>Facture n&deg;:{$invoice.nbfacture}</strong></a></div>
       
        <br />
       {/foreach}
      
                 
</div>
</td>
</tr>
{/if}





{if count($deviss)}
<tr>
<td>
        <br />
<h2>Liste des devis</h2>
<div class="adprelance">
       
       {foreach from=$deviss key=id item=devis}   
        <div align="center"><a href="{dispatcher->get_url op='managedevis'  action='view' id=$devis.id}" target="_blank"><strong>Devis n&deg;:{$devis.ref}</strong></a></div>
       
        <br />
       {/foreach}
      
                 
</div>
</td>
</tr>
{/if}
{if count($factures)}
<tr>
<td>
        <br />
<h2>Liste des factures</h2>
<div class="adprelance">
       
       {foreach from=$factures key=id item=facture}   
        <div align="center"><a href="{dispatcher->get_url op='managefactures'  action='view' id=$facture.id}" target="_blank"><strong>Facture {$facture.ref}</strong></a></div>
       
        <br />
       {/foreach}
      
                 
</div>
</td>
</tr>
{/if}
{if count($pvs)}
<tr>
<td>
        <br />
<h2>Liste des Pvs</h2>
<div class="adprelance">
       
       {foreach from=$pvs key=id item=pv}   
        <div align="center"><a href="{dispatcher->get_url op='managepv'  action='view' id=$pv.id}" target="_blank"><strong>PV n&deg;:{$pv.id}</strong></a></div>
       
        <br />
       {/foreach}
      
                 
</div>
</td>
</tr>
{/if}
      
				  <tr>
				  <td>
	{if $client->file1}<a href="download.php?f={$client->file1}" target="_blank">Télécharger Devis</a> {/if}<br/>
    {if $client->file2}<a href="download.php?f={$client->file1}" target="_blank">Télécharger Facture</a> {/if}<br/>
    {if $client->file3}<a href="download.php?f={$client->file1}" target="_blank">Télécharger Contrat</a> {/if} <br/>
   	{if $client->file4}<a href="download.php?f={$client->file1}" target="_blank">Télécharger Document divers</a> {/if}<br/></p>
				  
				  </td>
				  </tr>
				   </table>
</td>
</tr>
</table>
<h2>Note</h2>

<br/>
<ul>
{if $client->note|count_characters>0}<li>
 <div class="adpdetail">
<p>  

			{$client->note} 
				 
</p>
<img src="images/removecomment.png" width="16" height="16"  border="0" onclick="window.location='{dispatcher->get_url op='managesettings'  action='deleterdvnote' id=$client->id}'" align="right" style="cursor:pointer" alt="Supprimer note"/> 
</div>
{/if}
</li>

</ul>
<br>
<h2>Documents et Emails</h2>
{if $devisnotes}
{foreach from=$devisnotes item=item}
<li>
<div class="adpdetail">
{if $item.ismail==1}
<p>
Le {$item.datecrea} {$item.username} {$item.content} 

</p>
{else}
<p>
{$item.username} {$item.content} le devis <a href="{dispatcher->get_url op='managedevis'  action='view' id=$item.id_devis}" target="_blank">{$item.ref}</a> le {$item.datecrea}.
</p>
{/if}
<img src="images/removecomment.png" width="16" height="16"  border="0" onclick="window.location='{dispatcher->get_url op='managesettings'  action='deletedevisnote' id=$item.id rdv=$client->id}'" align="right" style="cursor:pointer" alt="Supprimer note"/> 
</div>
<br />
{/foreach}

{/if}


{if $facturenotes}
{foreach from=$facturenotes item=item}
<li>
<div class="adpdetail">
{if $item.ismail==1}
<p>
Le {$item.datecrea} {$item.username} {$item.content} 

</p>
{else}
<p>
{$item.username} {$item.content} la facture <a href="{dispatcher->get_url op='managefactures'  action='view' id=$item.id_devis}" target="_blank">{$item.ref}</a> le {$item.datecrea}.
</p>
{/if}
<img src="images/removecomment.png" width="16" height="16"  border="0" onclick="window.location='{dispatcher->get_url op='managesettings'  action='deletefacturenote' id=$item.id rdv=$client->id}'" align="right" style="cursor:pointer" alt="Supprimer note"/> 
</div>
<br />
{/foreach}

{/if}
</li>

</ul>
<h2>PVs</h2>
{if $pvnotes}
{foreach from=$pvnotes item=item}
<li>
<div class="adpdetail">
{if $item.ismail==1}
<p>
Le {$item.datecrea} {$item.username} {$item.content} 

</p>
{else}
<p>
{$item.username} {$item.content} le PV <a href="{dispatcher->get_url op='managepv'  action='view' id=$item.id_pv}" target="_blank">{$item.id}</a> le {$item.datecrea}.
</p>
{/if}
<img src="images/removecomment.png" width="16" height="16"  border="0" onclick="window.location='{dispatcher->get_url op='managesettings'  action='deletepvnote' id=$item.id rdv=$client->id}'" align="right" style="cursor:pointer" alt="Supprimer note"/> 
</div>
<br />
{/foreach}

{/if}



</li>

</ul>
<br/>
{if $client->commentaires}
<h2>Commentaires</h2>

<br/>
<ul>
	{foreach from=$notes key=id item=note}
	<li>
    <div class="adpcomment">
   
	{$note.content}
    </div>
		<span class="adpdate">Le {$note.datecrea}</span><span class="adpdate"> par {$note.admin}</span>
	
        <img src="images/removecomment.png" width="16" height="16"  border="0" onclick="window.location='{dispatcher->get_url op='managesettings'  action='deletenote' id=$note.id}'" align="right" style="cursor:pointer" alt="Supprimer commentaire"/> 
        
			 		
					 
				<br><br>	
				 
	
	</li>
		{/foreach}
</ul>
{/if}
<br/>


