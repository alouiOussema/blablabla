<script  language="javascript">
{literal}

	function envoyer() 
{

if(!document.f1.contenu.value)
{
alert("ecrivez votre commentaire");
return false;
}
else
{
document.f1.submit();
}
}
{/literal}
</script>

 <div id="maincontainer">    <div id="content">
     <h1 class="bid_1110 icon">Suivre le projet  {$dossierssigne->name}</h1>
{if $smarty.request.saved eq 1}<div class="message">Le commentaire a été bien ajouté.</div>{/if}
{if count($listtickets)}
        <table align="center" width="100%" bgcolor="#FFFFFF" bordercolor="#993300" cellspacing="0" border="1">
	    <tr>
		<td ><b>N°</b></td>
		<td ><b>Type de remarque</b></td>
		<td ><b>Date d'ajout</b></td>
		<td><b>contenu</b></td>
	   </tr>

    {foreach from=$listtickets item=ticket key=key}
					 <tr >
					     <td >{$key}</td>
						 <td >{if $ticket.type_emeteur eq 0}Demande{else} {if $ticket.type_emeteur eq 1}Reponse du chef{else}Client{/if} {/if}</td>
						<td >{$ticket.date_envoi|date_format:'%d-%m-%Y'}</td>
						<td  >{$ticket.contenu} </td>
					</tr>
	{/foreach}

       </table>
{else}
 <p align="center">pas des commentaires</p>
{/if}
<form method="post" enctype="multipart/form-data" action=""  id="f1" name="f1">
<input type="hidden" name="action" value="ajouterticket" />
<input type="hidden" name="dossierssigne" value="{$dossierssigne->id}" />

 <div>
    <span><table style="margin-left:10px; margin-bottom:20px; margin-top:20px"><tbody><tr><td dir="ltr" align="left" height="1" nowrap="nowrap">Ajouter commentaire</td>
    </tr><tr>
        <td align="center"><textarea  rows="8" cols="50" name="contenu" id="contenu"></textarea></td></tr></tbody></table>
	</span>
 </div>
    <div id="action">
	 <input value="Retour" onclick="window.location='{dispatcher->get_url action='listing'}'" type="button">
       <input name="publish" value="Enregistrer" class="main" type="button" onclick="envoyer();"> 
    </div>
</form>
</div>
</div>