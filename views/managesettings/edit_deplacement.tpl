
{$dateselectorjs}
<div>
  <div id="maincontainer">
  <div id="content">
<div id="erreur" align="center" style="color:#FF0000; font-size:18px"></div>
    <h1 class="bid_1110 icon">&nbsp;</h1>

    <div id="content1">

{if $smarty.request.saved eq 1}<div class="message">Les modifications ont &eacute;t&eacute; sauvgard&eacute;es avec succ&egrave;s.</div>{/if}
    <form method="post"   class="tabular" enctype="multipart/form-data" action=""  id="f1" name="f1">
<input type="hidden" name="action" value="doeditdeplacement" />
<input type="hidden" name="id" value="{$deplacement->id}" />
   
    <fieldset class="long">
  		
  <div>
  <p>  <label for="title" class="mandatory">Date d&eacute;placement</label>
   
    
  {$datedeplacement}
    </p>
  </div>
   <div>
 
   <p>
    <label for="subtitle" class="mandatory">Heure d&eacute;placement</label>
    <input id="heuredeplacement" name="heuredeplacement" value="{$deplacement->heuredeplacement}" size="80" style="width: 250px;" type="text" ></p>
    </div>
<div>
      <p><label for="subtitle" class="mandatory">Affect&eacute; &agrave;: </label>
    
        <select id="admin" name="id_coursier">
         <option value="0">Tout le monde</option>	 
     {foreach from=$admins item=admin}
	  <option value="{$admin.id}" {if $admin.id==$deplacement->id_coursier} selected="selected"{/if}>{$admin.prenom}</option>
    {/foreach}
      </select>
     </p>
         </div>
  <div>
 
   <p>
    <label for="subtitle" class="mandatory">Objectif d&eacute;placement</label>
    <input id="objectifdeplacement" name="objectifdeplacement" value="{$deplacement->objectifdeplacement}" size="80" style="width: 250px;" type="text" ></p>
    </div>
	<div>
	<p>
<input type="checkbox" name="depla_isdone" value="1" id="depla_isdone" {if $deplacement->depla_isdone==1} checked {/if}> <label class="mandatory">D&eacute;j&agrave; effectu&eacute;</label>
</p>
 </div>
    
    <div id="action">
   <p> <input name="publish"  style="width:130px;" value="Enregistrer" class="main" type="submit">
</p>
    </div>

	</form>
	</fieldset>
   
	</div>
      </div>
    </div>
</div>