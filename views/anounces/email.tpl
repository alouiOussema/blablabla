<form method="post" action="action">
<input type="hidden" name="op" value="anounces" />
<input type="hidden" name="action" value="sendmail" />
<input type="hidden" name="id" value="{$smarty.request.id}" />
<div class="sendmail">
<h2>Contacter {$user->prenom} {$user->nom}</h2>
<p><label>Ton email:</label> <input type="text" name="email" id="email" /></p>
<p><label>Ton t&eacute;l&eacute;phone:</label> <input type="text" name="tel" id="tel" /></p>
<p><label>Ton Message:</label> <textarea rows="10" name="message" id="message" ></textarea></p>
<p><label></label><input type="submit" value="Envoyer" class="imp1" /></p>
</div>
</form>
