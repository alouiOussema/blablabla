
<h1>Client Numéro {$client->id} : {$client->identite} </h1>
<hr />
{if $smarty.request.savednote eq 1}
Votre commentaire à été ajouté avec succès.
<hr />
{/if}
{if $smarty.request.saveddeletenote eq 1}
Votre commentaire à été supprimé avec succès.
<hr />
{/if}
{if $smarty.request.savedcontact eq 1}
Votre contact à été mis à jours avec succès.
<hr />
{/if}
{if $smarty.request.saveddeletecontact eq 1}
Votre contact à été supprimé avec succès.
<hr />
{/if}
{if $smarty.request.savedsendmail eq 1}
Votre email à été envoyé avec succès.
<hr />
{/if}
{if $smarty.request.savedaddtolist eq 1}
CV ajouté à la liste avec succès.
<hr />
{/if}
{if $smarty.request.saveddeletefromlist eq 1}
CV supprimé de la liste avec succès .
<hr />
{/if}
<table width="100%" border="0" cellpadding="0" cellspacing="0">

  <tr valign="top">
  <td>
<ul class="detailcv" >
    	<li class="bg_color">
		<label>Client :</label>
		<span class="box2"> {$client->identite}</span>
		</li>
  
		<li>
		<label>Responsable :</label>
		<span class="box2"> {$client->name_respensable}</span>
		</li>


		<li class="bg_color">
		<label>Email :</label>
		<span class="box2"> {$client->mail}</span>
		</li>
   
    	<li>
		<label>Tél :</label>
		<span class="box2"> {$client->telephone} {if $client->telephone1}-{$client->telephone1}{/if}</span>
		</li>

		<li class="bg_color">
		<label>Adresse :</label>
		<span class="box2"> {$client->address}</span>
		</li>
		
        <li>
		<label>Registre de commerce :</label>
		<span class="box2"> {$client->registrecom}</span>
		</li>
        
        <li class="bg_color">
		<label>Code TVA :</label>
		<span class="box2"> {$client->tva}</span>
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
		<span class="box2"> {$group}</span>
		</li>
    


<br>	
<br/>

	


	
</ul>
{if count($contacts)}

<ul>
	{foreach from=$contacts key=id item=contact}
	<li>
    <div class="adpcomment">
    <b>{$contact.nom}  {$contact.prenom}  </b><br>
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
                <input type="button" value="Ajouter contact" class="trimite" onclick="window.location='{dispatcher->get_url op='managesettings'  action='addcontact' rdv=$client->id}'" />
                <br>
                <input type="button" value="Ajouter une facture" class="trimite" onclick="window.location='{dispatcher->get_url op='managesettings'  action='addinvoice' id=$client->id}'" />
                <br>
        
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
        	{$client->daterelance}</strong></div>
       
        <br />
       
      <div align="center"><strong> {$client->objectifrelance}</strong> </div>
                 
</div>
<br>
{/if}



{if $client->date_relance1 && $client->date_relance1!="0000-00-00"}
<img src="images/edit.png" width="16" height="16"  border="0" onclick="window.location='{dispatcher->get_url op='managesettings'  action='editrelance' id=$client->id}'" align="right" style="margin-right:15px;" style="cursor:pointer" alt="modifier la relance"/> 
      
        <br />
<div style="color:green" class="adprelance">
         Relance 2: <br>        
        <div align="center"><strong> {$client->date_relance1}</strong></div>
       
        <br />
       
      <div align="center"><strong> {$client->objectifrelance1}</strong> </div>
                 
</div>
<br>

{/if}


      
       
{if $client->date_relance2 && $client->date_relance2!="0000-00-00"}

<img src="images/edit.png" width="16" height="16"  border="0" onclick="window.location='{dispatcher->get_url op='managesettings'  action='editrelance' id=$client->id}'" align="right" style="margin-right:15px;" style="cursor:pointer" alt="modifier la relance"/> 
 <br />
<div style="color:blue" class="adprelance">
        Relance 3: <br>           
        <div align="center"><strong> {$client->date_relance2}</strong></div>
       
        <br />
       
      <div align="center"><strong> {$client->objectifrelance2}</strong> </div>
                 
</div>
{/if}




</td>
</tr>




<tr>
<td>

{if count($invoices)}
        <br />
<h2>Liste des factures</h2>
<div class="adprelance">
       
       {foreach from=$invoices key=id item=invoice}   
        <div align="center"><a href="user_files/{$invoice.file1}"><strong>Facture n°: {$invoice.nbfacture}</strong></a></div>
       
        <br />
       {/foreach}
      
                 
</div>

{/if}


</td>
</tr>
               
               
               
               
               
               
               
               
               
               
               
               
               
               
               
               
               
               
               
               
               
               
               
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
<li>
 <div class="adpdetail">
<p>  

			{$client->note}
				 
</p>
</div>
</li>

</ul>
<br>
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


