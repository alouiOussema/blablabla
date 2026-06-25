<h1>Nouveau contact chez {$rendezvou->identite} </h1>
<script type="text/javascript">
{literal}
function change(){
var val=document.getElementById("principale").value;
if(val==1)
{
document.getElementById("principale").value=0;
document.getElementById("principale").removeAttribute("checked");;
}
else 

{
document.getElementById("principale").value=1;
document.getElementById("principale").setAttribute("checked", "checked");
}
}
{/literal}
</script>
<form method="post" action="">
<input type="hidden" name="action" value="doaddcontact" />
<input type="hidden" name="rdv" value="{$rendezvou->id}" />
<input type="hidden" name="id" value="{$contact->id}" />
<hr />
<ul>
	<li>
		<label>Nom</label>
		<input name="nom" id="nom" value="{$contact->nom}">

	</li>
	<li>
		<label>Prenom</label>
		<input name="prenom" id="prenom" value="{$contact->prenom}">

	</li>
		<li>
		<label>Fonction</label>
		<input name="fonction" id="fonction" value="{$contact->fonction}">

	</li>
		<li>
		<label>Téléphone</label>
		<input name="tel" id="tel" value="{$contact->tel}">

	</li>
		</li>
		<li>
		<label>Email</label>
		<input name="email" id="tel" value="{$contact->email}">

	</li>
	
		<li>
		<label>Mobile</label>
		<input name="mobile" id="mobile" value="{$contact->mobile}">

	</li>
	</li>
	
		<li>
		<label>Principale</label>
		<input type="checkbox" name="principale" id="principale"  onclick="change();" {if $contact->principale eq 1}  value="1" checked {else} value="0"{/if} />

	</li>
	<li>
		<input type="button" value="Retour" onclick="window.location='{$urlretourbtn}'" class="inapoi" /><input type="submit" value="Envoyer" class="trimite" />
	</li>
</ul>
</form>
{$editor}