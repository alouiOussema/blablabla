

<div>
  <div id="maincontainer">    <div id="content">
<div id="erreur" align="center" style="color:#FF0000; font-size:18px"></div>
    <h1 class="bid_1110 icon"><a href="http://www.amessia.com/intranet/?op=docrdv&id={$id_rdv}"><input type="button" name="Retour" value="Retour" /></a></h1>

    <div id="content1">

{if $smarty.request.saved eq 1}<div class="message">Les modifications ont été sauvgardées avec succès.</div>{/if}
    <div></div>
    <form method="post" enctype="multipart/form-data" action=""  id="f1" name="f1">
<input type="hidden" name="action" value="doedit" />
<input type="hidden" name="id" value="{$id}" />
<input type="hidden" name="id_rdv" value="{$id_rdv}" />
    
   
    <div>
    
    <label for="title" class="mandatory"></label>
    <label for="title" class="mandatory">Nom de document: </label>
    <span></span><span><br>
    
    <input id="name" name="name" value="{$name}" size="64" maxlength="64" style="width: 450px;" onkeydown="CountLeft(this,$('left'),64);" onkeyup="CountLeft(this,$('left'),64);" type="text">
    <input name="left" id="left" readonly="readonly" size="3" maxlength="3" value="64" type="text">
    <span><b>caractères restants</b></span>
    </span>
	
	</div>


    <div>
    
   
	<div>
      <label class="mandatory" for="media">Document:</label>
	  <a href="docrdv/{$title}">{$title}</a>
     <input id="title" name="title" value="" size="80"  type="file" >
      </div>
	
	<input type="submit" name="valider" value="valider"/>
	</form>
    </div>
      </div>
    </div>
</div>
