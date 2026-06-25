<h1>{$rendezvou->identite} : {$rendezvou->name_respensable}(  {$rendezvou->mail})</h1>
<form method="post" action=""  enctype="multipart/form-data">
<input type="hidden" name="action" value="doaddinvoice" />
<input type="hidden" name="rdv" value="{$rendezvou->id}" />
<input type="hidden" name="rdvnote" value="{$rdvnote->id}" />

<hr />
<ul>
{$dateselectorjs}
	<li>
		<label>N° facture:</label>
	<input id="nbfacture" name="nbfacture" value="{$rdvnote->nbfacture}" size="80" style="width: 250px;" type="text" >
	</li>
      <br />
    <li>
		<label>Date facture:</label>
	 {$datefacture}
	</li>
    <br />
    <li>
		<label>Montant:</label>
	<input id="montant" name="montant" value="{$rdvnote->montant}" size="80" style="width: 250px;" type="text" ></p>
	</li>

 

	 <label for="subtitle" class="mandatory">Joindre une facture </label>
	 
	   <input type="file" name="file1"><br/>
	
	
	<li>
		<input type="button" value="Retour" onclick="window.location='{$urlretourbtn}'" class="inapoi" /><input type="submit" value="Envoyer" class="trimite" />
	</li>
</ul>
</form>
{$editor}