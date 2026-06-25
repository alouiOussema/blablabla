<div class="anounce">
<h2>Ajouter une petite anonnce</h2>
<form method="post" action="action" enctype="multipart/form-data">
<input type="hidden" name="op" value="anounces" />
<input type="hidden" name="action" value="doedit" />
<input type="hidden" name="id" value="{$anounce->id}" />
<ul class="ajouter_annonces">
	<li>
		<label>Type: </label>
		<select name="category">
		{foreach from=$categories item=category}
		<option value="{$category.id}" {if $category.id eq $anounce->category}selected{/if}>{$category.name}</option>
		{/foreach}
		</select>
	</li>
	<li>
		<label>Photos:</label>
			<input type="file" name="pic1" /><br />
			<label>&nbsp;</label><input type="file" name="pic2" /><br />
			<label>&nbsp;</label><input type="file" name="pic3" />

	</li>
	<li>
		<label>Texte de l'annonce: </label>
		<textarea name="description" rows="10">{$anounce->description}</textarea>
	</li>
	<li>
		<label></label>
		<input type="submit" value="Envoyer" class="imp1" />
	</li>
</ul>
</form>
</div>