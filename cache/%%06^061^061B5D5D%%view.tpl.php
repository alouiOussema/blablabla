<?php /* Smarty version 2.6.31, created on 2026-06-09 09:30:48
         compiled from managesettings/view.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'count_characters', 'managesettings/view.tpl', 404, false),)), $this); ?>

<h1>Client Numéro <?php echo $this->_tpl_vars['client']->id; ?>
 : <?php echo $this->_tpl_vars['client']->identite; ?>
 </h1>
<?php if ($this->_tpl_vars['client']->deleted == 1): ?>
<table style="float:right;color:red"><td><span><b>Ce client a eté supprimé.Voulez-vous l'activer?<b></td><td><input type="button" value="Activer" class="trimite" onclick="window.location='<?php echo $this->_reg_objects['dispatcher'][0]->get_url(array('op' => 'managesettings','action' => 'ActivateRdv','id' => $this->_tpl_vars['client']->id), $this);?>
'" /> </span></td></table>
<?php endif; ?>
<hr />
<?php if ($_REQUEST['savednote'] == 1): ?>
Votre commentaire a été ajouté avec succés.
<hr />
<?php endif; ?>
<?php if ($_REQUEST['saveddeletenote'] == 1): ?>
Votre commentaire a été supprimé avec succés.
<hr />
<?php endif; ?>
<?php if ($_REQUEST['savedcontact'] == 1): ?>
Votre contact a été mis àjours avec succés.
<hr />
<?php endif; ?>
<?php if ($_REQUEST['saveddeletecontact'] == 1): ?>
Votre contact a été supprimé avec succés.
<hr />
<?php endif; ?>
<?php if ($_REQUEST['savedsendmail'] == 1): ?>
Votre email a été envoyé avec succés.
<hr />
<?php endif; ?>
<?php if ($_REQUEST['savedaddtolist'] == 1): ?>
CV ajouté à la liste avec succés.
<hr />
<?php endif; ?>
<?php if ($_REQUEST['saveddeletefromlist'] == 1): ?>
CV supprimé de la liste avec succés .
<hr />
<?php endif; ?>
<table width="100%" border="0" cellpadding="0" cellspacing="0">

  <tr valign="top">
   <td>
<ul class="detailcv" >

<table width="100%"><tr>
<td width="11%" valign="top"> 
<?php if ($this->_tpl_vars['client']->file5): ?>
  <img src="user_files/<?php echo $this->_tpl_vars['client']->file5; ?>
"  style="width:120px; height:120px" alt="" />
 <?php endif; ?>
  
  </td>
  
  <td>
 
    	<li class="bg_color">
		<label>Client :</label>
		<span class="box2"><?php echo $this->_tpl_vars['client']->identite; ?>
</span>
		</li>
  
		<li>
		<label>Responsable :</label>
		<span class="box2"><?php echo $this->_tpl_vars['client']->name_respensable; ?>
</span>
		</li>


		<li class="bg_color">
		<label>Email :</label>
		<span class="box2"><?php echo $this->_tpl_vars['client']->mail; ?>
</span>
		</li>
   
    	<li>
		<label>Tél :</label>
		<span class="box2"><?php echo $this->_tpl_vars['client']->telephone; ?>
 <?php if ($this->_tpl_vars['client']->telephone1): ?>-<?php echo $this->_tpl_vars['client']->telephone1; ?>
<?php endif; ?></span>
		</li>

		<li class="bg_color">
		<label>Adresse :</label>
		<span class="box2"><?php echo $this->_tpl_vars['client']->address; ?>
</span>
		</li>
		
        <li>
		<label>Registre de commerce :</label>
		<span class="box2"><?php echo $this->_tpl_vars['client']->registrecom; ?>
</span>
		</li>
        
        <li class="bg_color">
		<label>Code TVA :</label>
		<span class="box2"><?php echo $this->_tpl_vars['client']->tva; ?>
</span>
		</li>
        
        
		<li>
		<label>Type de vente :</label>
		<span class="box2">
		<?php if ($this->_tpl_vars['client']->but_visit == 0): ?> - <?php else: ?><?php echo $this->_tpl_vars['client']->but_visit; ?>
<?php endif; ?><br>
		<?php $_from = $this->_tpl_vars['but_visit']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['key'] => $this->_tpl_vars['cat']):
?>
		    
		       <?php echo $this->_tpl_vars['cat']['type_vente']; ?>
 &nbsp;&nbsp; 
		 <?php endforeach; endif; unset($_from); ?>

		</span>
		</li>
        
        
         <li class="bg_color">
		<label>Groupe :</label>
		<span class="box2"><?php echo $this->_tpl_vars['group']; ?>
</span>
		</li>
		<?php if ($this->_tpl_vars['admin']->user_type == 1): ?>
     <li >
		<label>G&eacute;r&eacute; par :</label>
		<span class="box2"><?php echo $this->_tpl_vars['gerant']->prenom; ?>
</span>
		</li>
		<?php endif; ?>

<br>	
<br/>

	


	
</ul>

</td>

<td width="11%" valign="top"> 

  <img src="images/groupes_logos/<?php echo $this->_tpl_vars['entreprise']->logo; ?>
"  style="width:200px; height:150px" alt="" />

  
  </td>



</tr></table>
<?php if (count ( $this->_tpl_vars['contacts'] )): ?>

<ul>
	<?php $_from = $this->_tpl_vars['contacts']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['id'] => $this->_tpl_vars['contact']):
?>
	<li>
    <div class="adpcomment">
    <b><?php echo $this->_tpl_vars['contact']['nom']; ?>
  <?php echo $this->_tpl_vars['contact']['prenom']; ?>
 <?php if ($this->_tpl_vars['contact']['principale']): ?> <span style="color:#F00">(Principale)<?php endif; ?></span> </b><br>
	<b><?php echo $this->_tpl_vars['contact']['fonction']; ?>
  </b><br>
 <?php echo $this->_tpl_vars['contact']['email']; ?>
<br>
	<?php echo $this->_tpl_vars['contact']['tel']; ?>
<br>
	<?php echo $this->_tpl_vars['contact']['mobile']; ?>

    </div>
		  <img src="images/edit.png" width="16" height="16"  border="0" onclick="window.location='<?php echo $this->_reg_objects['dispatcher'][0]->get_url(array('op' => 'managesettings','action' => 'addcontact','id' => $this->_tpl_vars['contact']['id']), $this);?>
'" align="right" style="cursor:pointer" alt="modifier contact"/> 
      
	
        <img src="images/removecomment.png" width="16" height="16"  border="0" onclick="window.location='<?php echo $this->_reg_objects['dispatcher'][0]->get_url(array('op' => 'managesettings','action' => 'deletecontact','id' => $this->_tpl_vars['contact']['id']), $this);?>
'" align="right" style="cursor:pointer" alt="Supprimer contact"/> 
        
			 		
					 
				<br><br>	
				 
	
	</li>
		<?php endforeach; endif; unset($_from); ?>
</ul>
<?php endif; ?>


</td>
<td width="20%">
<table>


				  
               <tr>
                <td class="whiteborders" colspan="2" width="59%" align="center"><br>
               	
                <input type="button" value="Modifier la fiche client" class="trimite" onclick="window.location='<?php echo $this->_reg_objects['dispatcher'][0]->get_url(array('op' => 'managesettings','action' => 'edit','id' => $this->_tpl_vars['client']->id), $this);?>
'" />
                <br>
                <input type="button" value="Ajouter commentaire" class="trimite" onclick="window.location='<?php echo $this->_reg_objects['dispatcher'][0]->get_url(array('op' => 'managesettings','action' => 'addnote','id' => $this->_tpl_vars['client']->id), $this);?>
'" />
                <br>
                 <input type="button" value="Ajouter à une liste" class="trimite" onclick="window.location='<?php echo $this->_reg_objects['dispatcher'][0]->get_url(array('op' => 'managesettings','action' => 'addtolist','id' => $this->_tpl_vars['client']->id), $this);?>
'" />
                <br>
                <input type="button" value="Envoyer Email" class="trimite" onclick="window.location='<?php echo $this->_reg_objects['dispatcher'][0]->get_url(array('op' => 'managesettings','action' => 'sendmail','id' => $this->_tpl_vars['client']->id), $this);?>
'" />
                <br>
                <input type="button" value="Email de renouvellement" class="trimite" onclick="window.location='<?php echo $this->_reg_objects['dispatcher'][0]->get_url(array('op' => 'managesettings','action' => 'sendmailRenew','id' => $this->_tpl_vars['client']->id), $this);?>
'" />
				<br>
				<input type="button" value="Email d'activation produit" class="trimite" onclick="window.location='<?php echo $this->_reg_objects['dispatcher'][0]->get_url(array('op' => 'managesettings','action' => 'sendmailisRenew','id' => $this->_tpl_vars['client']->id), $this);?>
'" />
				<br>
                <input type="button" value="Ajouter contact" class="trimite" onclick="window.location='<?php echo $this->_reg_objects['dispatcher'][0]->get_url(array('op' => 'managesettings','action' => 'addcontact','rdv' => $this->_tpl_vars['client']->id), $this);?>
'" />
                <br>
                <input type="button" value="Ajouter des documents" class="trimite" onclick="window.location='<?php echo $this->_reg_objects['dispatcher'][0]->get_url(array('op' => 'managesettings','action' => 'addfiles','id' => $this->_tpl_vars['client']->id), $this);?>
'" />
                <br>
       <!--  <input type="button" value="Générer un devis" class="trimite" onclick="window.location='<?php echo $this->_reg_objects['dispatcher'][0]->get_url(array('op' => 'managedevis','action' => 'add_devis','rdv' => $this->_tpl_vars['client']->id), $this);?>
'" />  -->
                <br />
				<input type="button" value="Générer une facture" class="trimite" onclick="window.location='<?php echo $this->_reg_objects['dispatcher'][0]->get_url(array('op' => 'managefactures','action' => 'add_devis','rdv' => $this->_tpl_vars['client']->id), $this);?>
'" />
                <br />
                 <input type="button" value="Envoyer des documents" class="trimite" onclick="window.location='<?php echo $this->_reg_objects['dispatcher'][0]->get_url(array('op' => 'manageattachement','action' => 'sendmail','rdv' => $this->_tpl_vars['client']->id), $this);?>
'" />
                 <br>
                 <input type="button" value="Générer un PV" class="trimite" onclick="window.location='<?php echo $this->_reg_objects['dispatcher'][0]->get_url(array('op' => 'managepv','action' => 'add_pv','rdv' => $this->_tpl_vars['client']->id), $this);?>
'" />
                <br />
         <input type="button" value="Ajouter un déplacement" class="trimite" onclick="window.location='<?php echo $this->_reg_objects['dispatcher'][0]->get_url(array('op' => 'managesettings','action' => 'edit_deplacement','id' => $this->_tpl_vars['client']->id), $this);?>
'" />
                <br />
                </td>
               </tr>
                            
               <tr>
<td>
<h2>Date de relance</h2>


<?php if ($this->_tpl_vars['client']->daterelance && $this->_tpl_vars['client']->daterelance != "0000-00-00"): ?>
<img src="images/edit.png" width="16" height="16"  border="0" onclick="window.location='<?php echo $this->_reg_objects['dispatcher'][0]->get_url(array('op' => 'managesettings','action' => 'editrelance','id' => $this->_tpl_vars['client']->id), $this);?>
'" align="right" style="margin-right:15px;" style="cursor:pointer" alt="modifier la relance"/> 
      
        <br />
<div  style="color:red" class="adprelance">
         Relance 1: <br>       
        <div align="center"><strong>
        	R&eacute;lanc&eacute;  le: <?php echo $this->_tpl_vars['client']->daterelance; ?>

       
        <br />
       R&eacute;lanc&eacute; Par  : <?php echo $this->_tpl_vars['client']->relanced_by1; ?>
 <br>
	   </strong></div>
      <div align="center"><strong><?php echo $this->_tpl_vars['client']->objectifrelance; ?>
</strong> </div>
                 
</div>
<br>
<?php endif; ?>



<?php if ($this->_tpl_vars['client']->date_relance1 && $this->_tpl_vars['client']->date_relance1 != "0000-00-00"): ?>
<img src="images/edit.png" width="16" height="16"  border="0" onclick="window.location='<?php echo $this->_reg_objects['dispatcher'][0]->get_url(array('op' => 'managesettings','action' => 'editrelance','id' => $this->_tpl_vars['client']->id), $this);?>
'" align="right" style="margin-right:15px;" style="cursor:pointer" alt="modifier la relance"/> 
      
        <br />
<div style="color:green" class="adprelance">
         Relance 2: <br>    
        <div align="center"><strong>
		R&eacute;lanc&eacute;  le:<?php echo $this->_tpl_vars['client']->date_relance1; ?>

		<br />
       R&eacute;lanc&eacute; Par  : <?php echo $this->_tpl_vars['client']->relanced_by2; ?>
 <br>
		</strong></div>
       
        <br />
       
      <div align="center"><strong><?php echo $this->_tpl_vars['client']->objectifrelance1; ?>
</strong> </div>
                 
</div>
<br>

<?php endif; ?>


      
       
<?php if ($this->_tpl_vars['client']->date_relance2 && $this->_tpl_vars['client']->date_relance2 != "0000-00-00"): ?>

<img src="images/edit.png" width="16" height="16"  border="0" onclick="window.location='<?php echo $this->_reg_objects['dispatcher'][0]->get_url(array('op' => 'managesettings','action' => 'editrelance','id' => $this->_tpl_vars['client']->id), $this);?>
'" align="right" style="margin-right:15px;" style="cursor:pointer" alt="modifier la relance"/> 
 <br />
<div style="color:blue" class="adprelance">
        Relance 3: <br>         
        <div align="center"><strong>R&eacute;lanc&eacute;  le:<?php echo $this->_tpl_vars['client']->date_relance2; ?>

		<br />
       R&eacute;lanc&eacute; Par  : <?php echo $this->_tpl_vars['client']->relanced_by3; ?>
 <br>
		</strong></div>
       
        <br />
       
      <div align="center"><strong><?php echo $this->_tpl_vars['client']->objectifrelance2; ?>
</strong> </div>
                 
</div>
<?php endif; ?>




</td>
</tr>





<?php if ($this->_tpl_vars['client']->datedeplacement && $this->_tpl_vars['client']->datedeplacement != "0000-00-00"): ?>

<tr>
<td>
<h2>Déplacement</h2>
<img src="images/edit.png" width="16" height="16"  border="0" onclick="window.location='<?php echo $this->_reg_objects['dispatcher'][0]->get_url(array('op' => 'managesettings','action' => 'edit_deplacement','id' => $this->_tpl_vars['client']->id), $this);?>
'" align="right" style="margin-right:15px;" style="cursor:pointer" alt="modifier le d&eacute;placement"/> 
      
        <br />
<div  style="color:red" class="adprelance">
         Date déplacement: <img <?php if ($this->_tpl_vars['client']->depla_isdone == 1): ?> src="images/tick.png" <?php else: ?> src="images/publish_x.png" <?php endif; ?> align="middle" border="0" style="float:right;display:inline"><br>�       �       
        <div align="center"><strong> Le : <?php echo $this->_tpl_vars['client']->datedeplacement; ?>

		<br />
		<?php if ($this->_tpl_vars['client']->heuredeplacement): ?>
			Heure déplacement:
			<?php echo $this->_tpl_vars['client']->heuredeplacement; ?>

			          
			<?php endif; ?>
       
        <br />
       Affect&eacute;  &agrave; : <?php echo $this->_tpl_vars['client']->coursier; ?>
 <br>
	   </strong></div>
      <div align="center"><strong><?php echo $this->_tpl_vars['client']->objectifdeplacement; ?>
</strong> </div>
                 
</div>
</td>
</tr>
<?php endif; ?>






<?php if (count ( $this->_tpl_vars['invoices'] )): ?>
<tr>
<td>
        <br />
<h2>Liste des factures</h2>
<div class="adprelance">
       
       <?php $_from = $this->_tpl_vars['invoices']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['id'] => $this->_tpl_vars['invoice']):
?>   
        <div align="center"><a href="user_files/<?php echo $this->_tpl_vars['invoice']['file1']; ?>
" target="_blank"><strong>Facture n&deg;:<?php echo $this->_tpl_vars['invoice']['nbfacture']; ?>
</strong></a></div>
       
        <br />
       <?php endforeach; endif; unset($_from); ?>
      
                 
</div>
</td>
</tr>
<?php endif; ?>





<?php if (count ( $this->_tpl_vars['deviss'] )): ?>
<tr>
<td>
        <br />
<h2>Liste des devis</h2>
<div class="adprelance">
       
       <?php $_from = $this->_tpl_vars['deviss']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['id'] => $this->_tpl_vars['devis']):
?>   
        <div align="center"><a href="<?php echo $this->_reg_objects['dispatcher'][0]->get_url(array('op' => 'managedevis','action' => 'view','id' => $this->_tpl_vars['devis']['id']), $this);?>
" target="_blank"><strong>Devis n&deg;:<?php echo $this->_tpl_vars['devis']['ref']; ?>
</strong></a></div>
       
        <br />
       <?php endforeach; endif; unset($_from); ?>
      
                 
</div>
</td>
</tr>
<?php endif; ?>
<?php if (count ( $this->_tpl_vars['factures'] )): ?>
<tr>
<td>
        <br />
<h2>Liste des factures</h2>
<div class="adprelance">
       
       <?php $_from = $this->_tpl_vars['factures']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['id'] => $this->_tpl_vars['facture']):
?>   
        <div align="center"><a href="<?php echo $this->_reg_objects['dispatcher'][0]->get_url(array('op' => 'managefactures','action' => 'view','id' => $this->_tpl_vars['facture']['id']), $this);?>
" target="_blank"><strong>Facture <?php echo $this->_tpl_vars['facture']['ref']; ?>
</strong></a></div>
       
        <br />
       <?php endforeach; endif; unset($_from); ?>
      
                 
</div>
</td>
</tr>
<?php endif; ?>
<?php if (count ( $this->_tpl_vars['pvs'] )): ?>
<tr>
<td>
        <br />
<h2>Liste des Pvs</h2>
<div class="adprelance">
       
       <?php $_from = $this->_tpl_vars['pvs']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['id'] => $this->_tpl_vars['pv']):
?>   
        <div align="center"><a href="<?php echo $this->_reg_objects['dispatcher'][0]->get_url(array('op' => 'managepv','action' => 'view','id' => $this->_tpl_vars['pv']['id']), $this);?>
" target="_blank"><strong>PV n&deg;:<?php echo $this->_tpl_vars['pv']['id']; ?>
</strong></a></div>
       
        <br />
       <?php endforeach; endif; unset($_from); ?>
      
                 
</div>
</td>
</tr>
<?php endif; ?>
      
				  <tr>
				  <td>
	<?php if ($this->_tpl_vars['client']->file1): ?><a href="download.php?f=<?php echo $this->_tpl_vars['client']->file1; ?>
" target="_blank">Télécharger Devis</a> <?php endif; ?><br/>
    <?php if ($this->_tpl_vars['client']->file2): ?><a href="download.php?f=<?php echo $this->_tpl_vars['client']->file1; ?>
" target="_blank">Télécharger Facture</a> <?php endif; ?><br/>
    <?php if ($this->_tpl_vars['client']->file3): ?><a href="download.php?f=<?php echo $this->_tpl_vars['client']->file1; ?>
" target="_blank">Télécharger Contrat</a> <?php endif; ?> <br/>
   	<?php if ($this->_tpl_vars['client']->file4): ?><a href="download.php?f=<?php echo $this->_tpl_vars['client']->file1; ?>
" target="_blank">Télécharger Document divers</a> <?php endif; ?><br/></p>
				  
				  </td>
				  </tr>
				   </table>
</td>
</tr>
</table>
<h2>Note</h2>

<br/>
<ul>
<?php if (((is_array($_tmp=$this->_tpl_vars['client']->note)) ? $this->_run_mod_handler('count_characters', true, $_tmp) : smarty_modifier_count_characters($_tmp)) > 0): ?><li>
 <div class="adpdetail">
<p>  

			<?php echo $this->_tpl_vars['client']->note; ?>
 
				 
</p>
<img src="images/removecomment.png" width="16" height="16"  border="0" onclick="window.location='<?php echo $this->_reg_objects['dispatcher'][0]->get_url(array('op' => 'managesettings','action' => 'deleterdvnote','id' => $this->_tpl_vars['client']->id), $this);?>
'" align="right" style="cursor:pointer" alt="Supprimer note"/> 
</div>
<?php endif; ?>
</li>

</ul>
<br>
<h2>Documents et Emails</h2>
<?php if ($this->_tpl_vars['devisnotes']): ?>
<?php $_from = $this->_tpl_vars['devisnotes']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['item']):
?>
<li>
<div class="adpdetail">
<?php if ($this->_tpl_vars['item']['ismail'] == 1): ?>
<p>
Le <?php echo $this->_tpl_vars['item']['datecrea']; ?>
 <?php echo $this->_tpl_vars['item']['username']; ?>
 <?php echo $this->_tpl_vars['item']['content']; ?>
 

</p>
<?php else: ?>
<p>
<?php echo $this->_tpl_vars['item']['username']; ?>
 <?php echo $this->_tpl_vars['item']['content']; ?>
 le devis <a href="<?php echo $this->_reg_objects['dispatcher'][0]->get_url(array('op' => 'managedevis','action' => 'view','id' => $this->_tpl_vars['item']['id_devis']), $this);?>
" target="_blank"><?php echo $this->_tpl_vars['item']['ref']; ?>
</a> le <?php echo $this->_tpl_vars['item']['datecrea']; ?>
.
</p>
<?php endif; ?>
<img src="images/removecomment.png" width="16" height="16"  border="0" onclick="window.location='<?php echo $this->_reg_objects['dispatcher'][0]->get_url(array('op' => 'managesettings','action' => 'deletedevisnote','id' => $this->_tpl_vars['item']['id'],'rdv' => $this->_tpl_vars['client']->id), $this);?>
'" align="right" style="cursor:pointer" alt="Supprimer note"/> 
</div>
<br />
<?php endforeach; endif; unset($_from); ?>

<?php endif; ?>


<?php if ($this->_tpl_vars['facturenotes']): ?>
<?php $_from = $this->_tpl_vars['facturenotes']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['item']):
?>
<li>
<div class="adpdetail">
<?php if ($this->_tpl_vars['item']['ismail'] == 1): ?>
<p>
Le <?php echo $this->_tpl_vars['item']['datecrea']; ?>
 <?php echo $this->_tpl_vars['item']['username']; ?>
 <?php echo $this->_tpl_vars['item']['content']; ?>
 

</p>
<?php else: ?>
<p>
<?php echo $this->_tpl_vars['item']['username']; ?>
 <?php echo $this->_tpl_vars['item']['content']; ?>
 la facture <a href="<?php echo $this->_reg_objects['dispatcher'][0]->get_url(array('op' => 'managefactures','action' => 'view','id' => $this->_tpl_vars['item']['id_devis']), $this);?>
" target="_blank"><?php echo $this->_tpl_vars['item']['ref']; ?>
</a> le <?php echo $this->_tpl_vars['item']['datecrea']; ?>
.
</p>
<?php endif; ?>
<img src="images/removecomment.png" width="16" height="16"  border="0" onclick="window.location='<?php echo $this->_reg_objects['dispatcher'][0]->get_url(array('op' => 'managesettings','action' => 'deletefacturenote','id' => $this->_tpl_vars['item']['id'],'rdv' => $this->_tpl_vars['client']->id), $this);?>
'" align="right" style="cursor:pointer" alt="Supprimer note"/> 
</div>
<br />
<?php endforeach; endif; unset($_from); ?>

<?php endif; ?>
</li>

</ul>
<h2>PVs</h2>
<?php if ($this->_tpl_vars['pvnotes']): ?>
<?php $_from = $this->_tpl_vars['pvnotes']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['item']):
?>
<li>
<div class="adpdetail">
<?php if ($this->_tpl_vars['item']['ismail'] == 1): ?>
<p>
Le <?php echo $this->_tpl_vars['item']['datecrea']; ?>
 <?php echo $this->_tpl_vars['item']['username']; ?>
 <?php echo $this->_tpl_vars['item']['content']; ?>
 

</p>
<?php else: ?>
<p>
<?php echo $this->_tpl_vars['item']['username']; ?>
 <?php echo $this->_tpl_vars['item']['content']; ?>
 le PV <a href="<?php echo $this->_reg_objects['dispatcher'][0]->get_url(array('op' => 'managepv','action' => 'view','id' => $this->_tpl_vars['item']['id_pv']), $this);?>
" target="_blank"><?php echo $this->_tpl_vars['item']['id']; ?>
</a> le <?php echo $this->_tpl_vars['item']['datecrea']; ?>
.
</p>
<?php endif; ?>
<img src="images/removecomment.png" width="16" height="16"  border="0" onclick="window.location='<?php echo $this->_reg_objects['dispatcher'][0]->get_url(array('op' => 'managesettings','action' => 'deletepvnote','id' => $this->_tpl_vars['item']['id'],'rdv' => $this->_tpl_vars['client']->id), $this);?>
'" align="right" style="cursor:pointer" alt="Supprimer note"/> 
</div>
<br />
<?php endforeach; endif; unset($_from); ?>

<?php endif; ?>



</li>

</ul>
<br/>
<?php if ($this->_tpl_vars['client']->commentaires): ?>
<h2>Commentaires</h2>

<br/>
<ul>
	<?php $_from = $this->_tpl_vars['notes']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['id'] => $this->_tpl_vars['note']):
?>
	<li>
    <div class="adpcomment">
   
	<?php echo $this->_tpl_vars['note']['content']; ?>

    </div>
		<span class="adpdate">Le <?php echo $this->_tpl_vars['note']['datecrea']; ?>
</span><span class="adpdate"> par <?php echo $this->_tpl_vars['note']['admin']; ?>
</span>
	
        <img src="images/removecomment.png" width="16" height="16"  border="0" onclick="window.location='<?php echo $this->_reg_objects['dispatcher'][0]->get_url(array('op' => 'managesettings','action' => 'deletenote','id' => $this->_tpl_vars['note']['id']), $this);?>
'" align="right" style="cursor:pointer" alt="Supprimer commentaire"/> 
        
			 		
					 
				<br><br>	
				 
	
	</li>
		<?php endforeach; endif; unset($_from); ?>
</ul>
<?php endif; ?>
<br/>

