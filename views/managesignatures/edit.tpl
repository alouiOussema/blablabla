<script type="text/javascript" src="js/ckeditor/ckeditor.js"></script>
<div id="maincontainer" >   
 <div id="content">
  
    <div id="content1">  
 <div class="box">
<form id="issue-form" class="tabular" method="post" action="" name="form1">
<input type="hidden" name="action" value="doedit" />
<input type="hidden" name="id" value="{$signature->id}" /><br />
{if $smarty.request.saved}
<div class="message">Les modifications ont été sauvgardés</div>
{/if}
<div id="erreur" align="center"></div>
<div>
  <p><label for="subtitle" class="mandatory">Signature de </label>
    
        <select id="gerant" name="gerant" required >
         <option value="0">Signature de</option>
		 
     {foreach from=$admins item=admin}
	  <option value="{$admin.id}" {if $admin.id==$signature->admin} selected="selected"{/if}>{$admin.prenom}</option>
    {/foreach}
	<option value="-1"{if $signature->admin==-1} selected="selected"{/if}>Signature par d&eacute;faut</option>
      </select>
     </p>
	 </div>
<div><p>
		<label for="source_detail">Signature : </label>
		<textarea name="signature">{$signature->signature}</textarea>
		 <script type="text/javascript">
          {literal}CKEDITOR.replace('signature');{/literal}
		  </script></p>
 </div>

 <div><p><input style="width:130px;" type="submit" value="Confirmer" class="trimite"/> </p></div>

</fieldset>
</form>
</div>
</div>

    </div>
  </div>
      <div class="spacer"></div>
      