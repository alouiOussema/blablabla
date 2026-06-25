<h1>Les listes </h1>
<h3>Editer Liste</h3>
<hr/>
<form method="post"  action="">
<input type="hidden" name="action" value="doedit" />
<input type="hidden" name="id" value="{$userlist->id}" />
{if $smarty.request.saved eq 1}<div class="message">Les modifications ont été sauvgardées avec succès.</div>{/if}
<ul>
	<li>
		<label>Nom</label>
		<input name="name" id="name" value="{$userlist->name}" type="text" />
	</li>	
	<li>
		<input type="button" value="Retour" onclick="window.location='{$urlretourbtn}'" class="inapoi" /><input type="submit" value="Envoyer" class="trimite" />
	</li>
</ul>
</form>
