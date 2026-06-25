<?php /* Smarty version 2.6.31, created on 2025-06-19 18:32:33
         compiled from managefactures/add_devis.tpl */ ?>
<h1>Nouveau devis chez <?php echo $this->_tpl_vars['rendezvou']->identite; ?>
 </h1> <a style="float:right" href="<?php echo $this->_reg_objects['dispatcher'][0]->get_url(array('op' => 'managesettings','action' => 'view','id' => $this->_tpl_vars['devis']->prospect_id), $this);?>
"> &laquo;Retour fiche prospect</a>
<?php echo $this->_tpl_vars['js']; ?>

<script type="text/javascript">
<?php echo '
function changeNum()
{
	if(document.getElementById("type_pro").checked == true)
	{
		document.getElementById("type_pro").checked = true;
	document.getElementById("num_fact").value="Proforma";
	}
else if(document.getElementById("type_pro").checked == false)
{
	document.getElementById("type_pro").checked = false;
	document.getElementById("num_fact").value="";
}
}
	function sendadd() 
{
var nom = document.form1.nom.value;
		var prenom = document.form1.prenom.value;
		var tel = document.form1.tel.value;
		var raison_sociale = document.form1.raison_sociale.value;
		var email =encodeURIComponent(document.form1.email.value);
		var id =  document.form1.rdv.value;
		var adresse =encodeURIComponent(document.form1.adresse.value);
		
	var t=document.getElementById("groupe_id");
   var groupe_id="";
 for (var i = 0; i < t.options.length; i++) {
		if(t.options[i].selected ==true){
			groupe_id=t.options[i].value;

  }}
var reg = new RegExp(\'^[a-z0-9]+([_|\\.|-]{1}[a-z0-9]+)*@[a-z0-9]+([_|\\.|-]{1}[a-z0-9]+)*[\\.]{1}[a-z]{2,6}$\', \'i\');
	 var email=document.getElementById("email").value;
	   if(document.getElementById("num_fact").value=="")
	 {
	 document.getElementById(\'erreur\').innerHTML ="Le num&eacutero du facture est obligatoire";
	 return false;
	 }
	 else if(email.trim().length==0)
	 {
	 document.getElementById(\'erreur\').innerHTML ="Le champ email est obligatoire";
	 return false;
	 }
	else if(!reg.test(email))
      {
		document.getElementById(\'erreur\').innerHTML ="Le format de l\'email est invalide";
	return false;
      }
	   else if(document.getElementById("date_fact").value=="")
	 {
	 document.getElementById(\'erreur\').innerHTML ="La date est obligatoire";
	 return false;
	 }
	 else   if(document.getElementById("nom").value=="")
	 {
	 document.getElementById(\'erreur\').innerHTML ="Le nom est obligatoire";
	 return false;
	 }
	
	  else{
	//var url = \''; ?>
<?php echo $this->_tpl_vars['updateur']; ?>
<?php echo '\' + "&nom=" + nom+ "&prenom=" + prenom+ "&raison_sociale=" + raison_sociale+ "&tel=" +tel+ "&rdv=" +id+ "&email="+email+ "&id=" +id +"&groupe_id=" +groupe_id+"&adresse=" +adresse;
	var url = \''; ?>
<?php echo $this->_tpl_vars['updateur']; ?>
<?php echo '\' + "&nom=" + nom+ "&prenom=" + prenom+ "&raison_sociale=" + raison_sociale+ "&tel=" +tel+ "&rdv=" +id+"&id=" +id +"&groupe_id=" +groupe_id;
	new Ajax.Request(url,
	{
		method: \'get\',
		onComplete: function(transport) {
			
			if (transport.responseText ==1) {
				
				document.form1.submit();
				
				
			} else {
				
				document.getElementById(\'erreur\').innerHTML =transport.responseText;
			}
		}
	}
	);
}}
'; ?>

</script>

<form method="post" action="" name="form1">
<input type="hidden" name="action" value="doadd_devis" />
<input type="hidden" name="rdv" value="<?php echo $this->_tpl_vars['rendezvou']->id; ?>
" />
<input type="hidden" name="id" value="<?php echo $this->_tpl_vars['devis']->id; ?>
" />

<div id="erreur" align="center"><?php if ($_REQUEST['err'] == 'num'): ?>Le num&eacutero du facture existe d&eacute;j&agrave; <?php elseif ($_REQUEST['err'] == 'mnt'): ?>Vous devez remplir le montant en lettres avant d'envoyer la facture<?php endif; ?></div>
<hr />
<table>
<tr>  <td>
		<label>Facture proforma</label></td>
		<td><input type="checkbox"  value="1" name="type_pro" id="type_pro" <?php if ($this->_tpl_vars['devis']->type_fact == 1): ?> checked<?php endif; ?> onclick="changeNum();"/></td>

</tr>
	<tr><td>
		<label>Groupe</label></td>
    <td>    <select name="groupe_id" id="groupe_id">
        <?php $_from = $this->_tpl_vars['groupe']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['item']):
?>
        	<option value="<?php echo $this->_tpl_vars['item']['id']; ?>
"><?php echo $this->_tpl_vars['item']['name']; ?>
</option>
        <?php endforeach; endif; unset($_from); ?>
        </select>

	</td>
	</tr>
	 <tr>  <td>
		<label>Numéro Facture</label></td>
		<td><input type="text" name="num_fact" id="num_fact" value="<?php if ($this->_tpl_vars['devis']->type_fact == 1): ?>Proforma<?php else: ?><?php echo $this->_tpl_vars['devis']->num_facture; ?>
<?php endif; ?>"  /></td>

</tr>
     <tr>  <td>
		<label>Bon de commande</label></td>
		<td><input type="text" name="bon_commande" id="bon_commande" value="<?php echo $this->_tpl_vars['devis']->bon_commande; ?>
"  /></td>

</tr>
	 <tr>  <td>
		<label>Date Facture</label></td>
		<td><?php echo $this->_tpl_vars['date_fact']; ?>
</td>
		<!--<td><input name="date_fact" id="date_fact" value="<?php echo $this->_tpl_vars['devis']->date_facturation; ?>
"  /></td>-->

</tr>

	 <tr>  <td>
		<label>TVA</label></td>
		<td><select id="tva" name="tva"> 
     <?php $_from = $this->_tpl_vars['tvas']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['tva']):
?>
	  <option value="<?php echo $this->_tpl_vars['tva']['id']; ?>
" <?php if ($this->_tpl_vars['devis']->tva == $this->_tpl_vars['tva']['id']): ?> selected="selected"<?php endif; ?>><?php echo $this->_tpl_vars['tva']['tva']; ?>
%</option>
    <?php endforeach; endif; unset($_from); ?>
      </select></td>
		<!--<td><input name="date_fact" id="date_fact" value="<?php echo $this->_tpl_vars['devis']->date_facturation; ?>
"  /></td>-->

</tr>
	 <tr>  <td>
		<label>Statut</label></td>
		<td><select id="statut" name="statut"> 
     <?php $_from = $this->_tpl_vars['statuss']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['status']):
?>
	  <option value="<?php echo $this->_tpl_vars['status']['id']; ?>
" <?php if ($this->_tpl_vars['devis']->statut == $this->_tpl_vars['status']['id']): ?> selected="selected"<?php endif; ?>><?php echo $this->_tpl_vars['status']['status']; ?>
</option>
    <?php endforeach; endif; unset($_from); ?>
      </select></td>
		<!--<td><input name="date_fact" id="date_fact" value="<?php echo $this->_tpl_vars['devis']->date_facturation; ?>
"  /></td>-->

</tr>
        <tr>  <td>
		<label>Montant en lettres</label></td>
		<td><textarea   name="montant_lettres" id="montant_lettres"> <?php echo $this->_tpl_vars['devis']->montant_en_lettres; ?>
 </textarea></td>

</tr>
  <tr>  <td>
		<label>Raison sociale</label></td>
		<td><input name="raison_sociale" id="raison_sociale" value="<?php if ($this->_tpl_vars['devis']->raison_sociale): ?><?php echo $this->_tpl_vars['devis']->raison_sociale; ?>
<?php else: ?><?php echo $this->_tpl_vars['rendezvou']->identite; ?>
<?php endif; ?>"  /></td>

</tr>
    
	<tr><td>
		<label>Nom</label></td>
		<td><input name="nom" id="nom" value="<?php if ($this->_tpl_vars['devis']->nom): ?><?php echo $this->_tpl_vars['devis']->nom; ?>
 <?php elseif ($this->_tpl_vars['contact']['nom']): ?><?php echo $this->_tpl_vars['contact']['nom']; ?>
<?php else: ?><?php echo $this->_tpl_vars['rendezvou']->name_respensable; ?>
<?php endif; ?>"></td>

	</tr>
	<tr><td>
		<label>Prenom</label></td>
		<td><input name="prenom" id="prenom" value="<?php if ($this->_tpl_vars['devis']->prenom): ?><?php echo $this->_tpl_vars['devis']->prenom; ?>
 <?php elseif ($this->_tpl_vars['contact']['prenom']): ?><?php echo $this->_tpl_vars['contact']['prenom']; ?>
<?php else: ?><?php endif; ?>"></td>
</tr>
	<tr><td>
		<label>Téléphone</label></td>
		<td><input name="tel" id="tel" value="<?php if ($this->_tpl_vars['devis']->tel): ?><?php echo $this->_tpl_vars['devis']->tel; ?>
 <?php elseif ($this->_tpl_vars['contact']['tel']): ?><?php echo $this->_tpl_vars['contact']['tel']; ?>
<?php else: ?><?php echo $this->_tpl_vars['rendezvou']->telephone; ?>
<?php endif; ?>"></td>

	</tr>
		<tr>
		<td>
		<label>Email</label></td>
		<td><input name="email" id="email" value="<?php if ($this->_tpl_vars['devis']->email): ?><?php echo $this->_tpl_vars['devis']->email; ?>
<?php elseif ($this->_tpl_vars['contact']['email']): ?><?php echo $this->_tpl_vars['contact']['email']; ?>
<?php else: ?><?php echo $this->_tpl_vars['rendezvou']->mail; ?>
<?php endif; ?>" required>

	</td></tr>
	<tr>
		<td><label>Adresse</label></td>
		<td><input name="adresse"  id="adresse" value="<?php if ($this->_tpl_vars['devis']->adresse): ?><?php echo $this->_tpl_vars['devis']->adresse; ?>
<?php else: ?><?php echo $this->_tpl_vars['rendezvou']->address; ?>
<?php endif; ?>"></td>

	</tr>
	<tr>
		<td><label>Matricule Fiscale</label></td>
		<td><input name="matriculef"  id="matriculef" value="<?php if ($this->_tpl_vars['devis']->id): ?><?php echo $this->_tpl_vars['devis']->mf; ?>
<?php else: ?><?php echo $this->_tpl_vars['rendezvou']->tva; ?>
<?php endif; ?>"></td>

	</tr>
<tr><td></td><td><input type="button" style="min-width: 100px !important;" value="Retour" onclick="window.location='<?php echo $this->_tpl_vars['urlretourbtn']; ?>
'" class="trimite" />
    <input type="button" style="min-width: 100px !important;"value="Envoyer" class="trimite" onclick="sendadd();" /></td>
    </tr>
    </table>
</form>