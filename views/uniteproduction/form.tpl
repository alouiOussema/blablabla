<h1>Accès Reservé pour l'unité de production</h1>

<form method="post" action="">
<input type="hidden" name="action" value="process" />

<div class="window" style="width: 550px;">
<div class="title">Afin d'accéder à votre espace , merci de renseigner le login et le mot de passe</div>
<ul>
	<li><label>Login: </label> <input type="text" name="user" /></li>
	<li><label>Mot de passe: </label> <input type="password" name="pass" /></li>
	<li>
		<label>
		&nbsp;
		</label>
		{if $smarty.request.err eq 1}
		<div class="error">Utilisateur ou mot de passe erron&eacute;</div>
		{/if}
		<input type="submit" value="Envoyer" class="trimite" />
	</li>

</ul>
</div>
</form>


