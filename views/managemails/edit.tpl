<script type="text/javascript" src="js/ckeditor/ckeditor.js"></script>
<h1>Les templates des emails automatiques</h1>
<h3>Editer template</h3>
<hr/>
<form method="post"  action="">
<input type="hidden" name="action" value="doedit" />
<input type="hidden" name="id" value="{$mailtpl->id}" />
{if $smarty.request.saved eq 1}<div class="message">Les modifications ont été sauvgardées avec succès.</div>{/if}
<div>

</div>
<ul>
	<li>
		<label>Titre</label>
		<input type="text" name="title" style="width: 20%;" value="{$mailtpl->title}" />
	</li>
	<li>
		<label>Sujet</label>
		<input type="text" name="subject"  style="width: 20%;"  value="{$mailtpl->subject}" />
	</li>
	<li>
		<label>Template</label>
		</br>
		<br />
		<textarea name="content1">{$mailtpl->content}</textarea>
		 <script type="text/javascript">
          {literal}CKEDITOR.replace( 'content1'); {/literal}
		  </script>
		
	</li>	
	<li >
     <label for="subtitle" class="mandatory">Groupe </label>
        <select id="group" name="groupe" >
		 
     {foreach from=$groupes item=group}
	 {if $group.selected}
	  <option value="{$group.id}" {if $group.id == $mailtpl->groupe} selected="selected"{/if}>{$group.name}</option>
	  {/if}
    {/foreach}
      </select>
     
	</li>
	<li >
     <label for="subtitle" class="mandatory">Type </label>
        <select id="type" name="type" >
		 
     {foreach from=$types item=type}
	  <option value="{$type.id}" {if $type.id == $mailtpl->type} selected="selected"{/if}>{$type.name}</option>
    {/foreach}
      </select>
     
	</li>
	<li>
		<input type="button" value="Retour" class="inapoi" onclick="window.location='{dispatcher->get_url action='listing'}'" /><input type="submit" value="Envoyer" class="trimite" />
	</li>
</ul>
</form>
