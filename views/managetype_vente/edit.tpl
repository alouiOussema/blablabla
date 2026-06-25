
<div id="maincontainer" >    <div id="content">
  
    <div id="content1">  
 <div class="box">
<form id="issue-form" class="tabular" method="post" action="" name="form1">
<input type="hidden" name="action" value="doedit" />
<input type="hidden" name="id" value="{$type->id}" /><br />
{if $smarty.request.saved}
<div class="message">Les modifications ont été sauvgardés</div>
{/if}
<div id="erreur" align="center"></div>

<div><p>
		<label for="source_detail">Type de vente : </label>
		<input type="text" name="type_vente" value="{$type->type_vente}"/></p>
 </div>

 <div><p><input style="width:130px;" type="submit" value="Confirmer" class="trimite"/> </p></div>

</fieldset>
</form>
</div>
</div>

    </div>
  </div>
      <div class="spacer"></div>
      