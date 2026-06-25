<form method="post" action="action">
<input type="hidden" name="op" value="browse" />
<input type="hidden" name="action" value="dosendtofriend" />
<input type="hidden" name="id" value="{$smarty.request.id}" />
<input type="hidden" name="color" value="{$smarty.request.color}" />
<div class="sendmail">
<h2>Envoyer &agrave; un ami</h2>
<p><label>L'email de ton ami:</label> <input type="text" name="email" id="email" /></p>
<p><label>Ton Message:</label> <textarea rows="10" name="message" id="message" ></textarea></p>
<p>*Note: le lien serait ajout&eacute; automatiquement</p>
<p><label></label><input type="submit" value="Envoyer" class="imp1" /></p>
</div>
</form>
