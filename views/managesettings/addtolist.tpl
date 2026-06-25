<h1>CV Numéro {$user->id} : {$user->nom}  {$user->prenom}</h1>
<form method="post" action="">
<input type="hidden" name="action" value="doaddtolist" />
<input type="hidden" name="user" value="{$user->id}" />

<hr />
<ul>

  <li>
		<label>Liste</label>
<select name="list">

		{foreach from=$lists key=id item=list}
		<option value="{$list.id}" >{$list.name}</option>
		{/foreach}
		</select>
	</li>

	
	<li>
	<input type="button" value="Retour" onclick="window.location='{$urlretourbtn}'" class="inapoi" /><input type="submit" value="Envoyer" class="trimite" />
	</li>
</ul>
</form>
