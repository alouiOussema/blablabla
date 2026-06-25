<script type="text/javascript" src="js/ckeditor/ckeditor.js"></script>
<h1>{$rendezvou->identite} : {$rendezvou->name_respensable}(  {$rendezvou->mail})</h1>
<form method="post" action="">
<input type="hidden" name="action" value="doaddnote" />
<input type="hidden" name="rdv" value="{$rendezvou->id}" />

<hr />
<ul>
	<li>
		<label>Commentaire</label>
		<br/><br/>
	<textarea name="content1" cols="10"></textarea>
	<script type="text/javascript">
          {literal}CKEDITOR.replace( 'content1'); {/literal}
		  </script>
	</li>
	
	<li>
		<input type="button" value="Retour" onclick="window.location='{$urlretourbtn}'" class="inapoi" /><input type="submit" value="Envoyer" class="trimite" />
	</li>
</ul>
</form>
