<script type="text/javascript">
{literal}

	function sendadd() 
{
		
				document.f1.submit();

}
	
	
{/literal}
</script>
{$dateselectorjs}
<div>
  <div id="maincontainer">    <div id="content">
<div id="erreur" align="center" style="color:#FF0000; font-size:18px"></div>
    <h1 class="bid_1110 icon">&nbsp;</h1>

    <div id="content1">

{if $smarty.request.saved eq 1}<div class="message">Les modifications ont été sauvgardées avec succès.</div>{/if}
    <form method="post"   class="tabular" enctype="multipart/form-data" action=""  id="f1" name="f1">
<input type="hidden" name="action" value="doeditrelance" />
<input type="hidden" name="id" value="{$rendezvous->id}" />

<input type="hidden" name="commercial_id" value="1" />
   
    <fieldset class="long">
  		
	<div >
    
    <p>
    <label  for="title" class="mandatory">Date prochaine relance 1</label>
       
  {$daterelance}
  	
	</div>
 <div >
     <p><label for="subtitle" class="mandatory">Relanc&eacute; par </label>
    
        <select id="admin" name="admin[]" multiple>
         <option value="0" disabled>Tout le monde</option>	 
     {foreach from=$admins item=admin}
	  <option value="{$admin.id}" {if $admin.selected} selected="selected"{/if}>{$admin.prenom}</option>
    {/foreach}
      </select>
     </p>
         </div>
	<div>
	<p>
    <label for="subtitle" class="mandatory">Objectif de la relance 1</label>
    <input id="objectifrelance" name="objectifrelance" value="{$rendezvous->objectifrelance}" size="80" style="width: 250px;" type="text" ></p>
    </div>
    <div>
    
    <p>
    <label for="title" class="mandatory">Date prochaine relance 2</label>
       
  {$daterelance1}
    
  </div>
 <div>
     <p><label for="subtitle" class="mandatory">Relanc&eacute; par </label>
 <select id="admin2" name="admin2[]" multiple>
         <option value="0" disabled="disabled">Tout le monde</option>	 
     {foreach from=$admins2 item=admin}
	  <option value="{$admin.id}" {if $admin.selected} selected="selected"{/if}>{$admin.prenom}</option>
    {/foreach}
      </select>
     </p>
         </div>
  <div>
  <p>
    <label for="subtitle" class="mandatory">Objectif de la relance 2</label>
    <input id="objectifrelance1" name="objectifrelance1" value="{$rendezvous->objectifrelance1}" size="80" style="width: 250px;" type="text" ></p>
    </div>
    <div>
    
    <p>
    <label for="title" class="mandatory">Date prochaine relance 3</label>
       
  {$daterelance2}
    
  </div>
<div>
     <p><label for="subtitle" class="mandatory">Relanc&eacute; par </label>
 <select id="admin3" name="admin3[]" multiple  >
         <option value="0" disabled>Tout le monde</option>	 
     {foreach from=$admins3 item=admin}
	  <option value="{$admin.id}" {if $admin.selected} selected="selected"{/if}>{$admin.prenom}</option>
    {/foreach}
      </select>
     </p>
         </div>
  <div>
  <p>
    <label for="subtitle" class="mandatory">Objectif de la relance 3</label>
    <input id="objectifrelance2" name="objectifrelance2" value="{$rendezvous->objectifrelance2}" size="80" style="width: 250px;" type="text" ></p>
    </div>
    
    <div id="action">
   <p> <input name="publish"  style="width:130px;" value="Enregistrer" class="main" type="button"  onClick="sendadd();">
</p>
    </div>

	</form>
	
   
	</div>
      </div>
    </div>
</div>
 {$editor}