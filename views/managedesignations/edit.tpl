{literal}<script type="text/javascript" src="js/ckeditor/ckeditor.js"></script> {/literal}
<div id="maincontainer" >    <div id="content">
  
    <div id="content1">  
 <div class="box">
<form id="issue-form" class="tabular" method="post" action="" name="form1">
<input type="hidden" name="action" value="doedit" />
<input type="hidden" name="id" value="{$designation->id}" /><br />
{if $smarty.request.saved}
<div class="message">Les modifications ont été sauvgardés</div>
{/if}
<div id="erreur" align="center"></div>

<div><p>
        <label for="source_detail">D&eacute;signation : </label>
		<input type="text" name="name" value="{$designation->name}"/></p>
 </div>
<div>
		<p><label for="source_detail">Groupes: </label>
	
		<select id="groupes" name="groupes[]" style="width:175px" multiple>

           {foreach from=$groupes key=id item=list}
		<option value="{$list.id}" {if $list.selected} selected {/if}>{$list.name}</option>
		{/foreach}
                        </select>
                        </p>
	 </div>
<div>
<p>
<label>Commentaire</label>
<textarea name="comment" id="comment" cols="10">{if $designation->description}{$designation->description}{/if}</textarea>
   <script type="text/javascript">
    {literal}CKEDITOR.replace( 'comment'); {/literal}
   </script>


</p>
</div>
 <div><p><input style="width:130px;" type="submit" value="Confirmer" class="trimite"/> </p></div>

</fieldset>
</form>
</div>
</div>

    </div>
  </div>
      <div class="spacer"></div>
      