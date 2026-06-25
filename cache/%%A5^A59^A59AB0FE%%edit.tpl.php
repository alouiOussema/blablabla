<?php /* Smarty version 2.6.31, created on 2026-06-09 14:56:18
         compiled from managesettings/edit.tpl */ ?>
<script type="text/javascript">
<?php echo '

	function sendadd() 
{
		
				document.f1.submit();
				
				

}
	
	
'; ?>

</script>
<?php echo $this->_tpl_vars['dateselectorjs']; ?>

<div>
  <div id="maincontainer">    <div id="content">
<div id="erreur" align="center" style="color:#FF0000; font-size:18px"></div>
    <h1 class="bid_1110 icon">&nbsp;</h1>

    <div id="content1">

<?php if ($_REQUEST['saved'] == 1): ?><div class="message">Les modifications ont été sauvgardées avec succès.</div><?php endif; ?>
    <form method="post"   class="tabular" enctype="multipart/form-data" action=""  id="f1" name="f1">
<input type="hidden" name="action" value="doedit" />
<input type="hidden" name="id" value="<?php echo $this->_tpl_vars['rendezvous']->id; ?>
" />

<input type="hidden" name="commercial_id" value="1" />
   
    <fieldset class="long">
    
	      
	
	<div>
    
    <p>
    <label for="title" class="mandatory">Date prochaine relance 1</label>
   
    
  <?php echo $this->_tpl_vars['daterelance']; ?>

  
  
	
	</div>
  <div >
     <p><label for="subtitle" class="mandatory">Relanc&eacute; par </label>
    
        <select id="admin" name="admin[]" multiple>
         <option value="0" disabled>Tout le monde</option>	 
     <?php $_from = $this->_tpl_vars['admins']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['admin']):
?>
	  <option value="<?php echo $this->_tpl_vars['admin']['id']; ?>
" <?php if ($this->_tpl_vars['admin']['selected']): ?> selected="selected"<?php endif; ?>><?php echo $this->_tpl_vars['admin']['prenom']; ?>
</option>
    <?php endforeach; endif; unset($_from); ?>
      </select>
     </p>
         </div>
	<div>
	<p>
    <label for="subtitle" class="mandatory">Objectif de la relance 1</label>
    <input id="objectifrelance" name="objectifrelance" value="<?php echo $this->_tpl_vars['rendezvous']->objectifrelance; ?>
" size="80" style="width: 250px;" type="text" ></p>
    </div>

<div>
    
    <p>
    <label for="title" class="mandatory">Date prochaine relance 2</label>
   
    
  <?php echo $this->_tpl_vars['daterelance1']; ?>

  
  
    
    </div>
    <div>
     <p><label for="subtitle" class="mandatory">Relanc&eacute; par </label>
 <select id="admin2" name="admin2[]" multiple>
         <option value="0" disabled="disabled">Tout le monde</option>	 
     <?php $_from = $this->_tpl_vars['admins2']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['admin']):
?>
	  <option value="<?php echo $this->_tpl_vars['admin']['id']; ?>
" <?php if ($this->_tpl_vars['admin']['selected']): ?> selected="selected"<?php endif; ?>><?php echo $this->_tpl_vars['admin']['prenom']; ?>
</option>
    <?php endforeach; endif; unset($_from); ?>
      </select>
     </p>
         </div>
    <div>
    <p>
    <label for="subtitle" class="mandatory">Objectif de la relance 2</label>
    <input id="objectifrelance" name="objectifrelance1" value="<?php echo $this->_tpl_vars['rendezvous']->objectifrelance1; ?>
" size="80" style="width: 250px;" type="text" ></p>
    </div>
<div>
    
    <p>
    <label for="title" class="mandatory">Date prochaine relance 3</label>
   
    
  <?php echo $this->_tpl_vars['daterelance2']; ?>

  
  
    
    </div>
    <div>
     <p><label for="subtitle" class="mandatory">Relanc&eacute; par </label>
 <select id="admin3" name="admin3[]" multiple  >
         <option value="0" disabled>Tout le monde</option>	 
     <?php $_from = $this->_tpl_vars['admins3']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['admin']):
?>
	  <option value="<?php echo $this->_tpl_vars['admin']['id']; ?>
" <?php if ($this->_tpl_vars['admin']['selected']): ?> selected="selected"<?php endif; ?>><?php echo $this->_tpl_vars['admin']['prenom']; ?>
</option>
    <?php endforeach; endif; unset($_from); ?>
      </select>
     </p>
         </div>
    <div>
    <p>
    <label for="subtitle" class="mandatory">Objectif de la relance 3</label>
    <input id="objectifrelance" name="objectifrelance2" value="<?php echo $this->_tpl_vars['rendezvous']->objectifrelance2; ?>
" size="80" style="width: 250px;" type="text" ></p>
    </div>
    <div>
    
	
	<!--
	<div>
    
    <p>
    <label for="title" class="mandatory">Date déplacement</label>
   

	
	</div>
	 <div>
 
   <p>
    <label for="subtitle" class="mandatory">Heure d&eacute;placement</label>
    <input id="heuredeplacement" name="heuredeplacement" value="<?php echo $this->_tpl_vars['rendezvous']->heuredeplacement; ?>
" size="80" style="width: 250px;" type="text" ></p>
    </div>
  <div >
     <p><label for="subtitle" class="mandatory">Affecté &agrave;: </label>
    
        <select id="admin" name="id_coursier">
         <option value="0">Tout le monde</option>	 
     <?php $_from = $this->_tpl_vars['admins4']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['admin']):
?>
	  <option value="<?php echo $this->_tpl_vars['admin']['id']; ?>
" <?php if ($this->_tpl_vars['admin']['id'] == $this->_tpl_vars['rendezvous']->id_coursier): ?> selected="selected"<?php endif; ?>><?php echo $this->_tpl_vars['admin']['prenom']; ?>
</option>
    <?php endforeach; endif; unset($_from); ?>
      </select>
     </p>
         </div>
	<div>
	<p>
    <label for="subtitle" class="mandatory">Objectif déplacement</label>
    <input id="objectifdeplacement" name="objectifdeplacement" value="<?php echo $this->_tpl_vars['rendezvous']->objectifdeplacement; ?>
" size="80" style="width: 250px;" type="text" ></p>
    </div>
	-->
    <p>
    <label for="title" class="mandatory">Raison social</label>
   
    
    <input id="identite" name="identite" value="<?php echo $this->_tpl_vars['rendezvous']->identite; ?>
" size="64" maxlength="64" style="width: 450px;"  type="text" <?php if ($this->_tpl_vars['rendezvous']->identite): ?><?php if ($this->_tpl_vars['type'] != 1 && $this->_tpl_vars['type'] != 2): ?> disabled<?php endif; ?><?php endif; ?>></p>
  
  
	
	</div>


	
		<div>
		<p>
     <label for="subtitle" class="mandatory">Nom du responsable</label>
    <input id="name_respensable" name="name_respensable" value="<?php echo $this->_tpl_vars['rendezvous']->name_respensable; ?>
" size="80" style="width: 250px;" type="text" ></p>
    </div> 
    
   <div>
   <p>
     <label for="subtitle" class="mandatory">Téléphone mobile</label>
    <input id="telephone" name="telephone" value="<?php echo $this->_tpl_vars['rendezvous']->telephone; ?>
" size="80" style="width: 250px;" type="text" ></p>
    </div> 
	   <div>
   <p>
     <label for="subtitle" class="mandatory">Téléphone fixe </label>
    <input id="telephone1" name="telephone1" value="<?php echo $this->_tpl_vars['rendezvous']->telephone1; ?>
" size="80" style="width: 250px;" type="text" ></p>
    </div> 
	 <div>
	 <p>
     <label for="subtitle" class="mandatory">E-mail</label>
    <input id="mail" name="mail" value="<?php echo $this->_tpl_vars['rendezvous']->mail; ?>
" size="80" style="width: 250px;" type="text" ></p>
    </div> 
	
	 
	<div>
	<p>
     <label for="subtitle" class="mandatory">Adresse </label>
	  <input id="address" name="address" value="<?php echo $this->_tpl_vars['rendezvous']->address; ?>
" size="80" style="width: 250px;" type="text" ></p>
 
    </div>
    
    <div>
	<!--
	<p>
     <label for="subtitle" class="mandatory">R.C </label>
	  <input id="registrecom" name="registrecom" value="<?php echo $this->_tpl_vars['rendezvous']->registrecom; ?>
" size="80" style="width: 250px;" type="text" ></p>
 
    </div>
    
    -->
    <div>
	<p>
     <label for="subtitle" class="mandatory">Matricule Fiscale</label>
	  <input id="tva" name="tva" value="<?php echo $this->_tpl_vars['rendezvous']->tva; ?>
" size="80" style="width: 250px;" type="text" ></p>
 
    </div>
    
    
    <div >
     <p><label for="subtitle" class="mandatory">Facturation </label><br/>
        <select id="entreprise" name="entreprise">
		     <?php $_from = $this->_tpl_vars['entreprises']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['entreprise']):
?>
	  <option value="<?php echo $this->_tpl_vars['entreprise']['id']; ?>
" <?php if ($this->_tpl_vars['rendezvous']->entreprise == $this->_tpl_vars['entreprise']['id']): ?> selected="selected"<?php endif; ?>><?php echo $this->_tpl_vars['entreprise']['name']; ?>
</option>
    <?php endforeach; endif; unset($_from); ?>
      </select>
     </p>
         </div>
    
<!--	
	 
<div >
     <p><label for="subtitle" class="mandatory">Etat d'Avancement </label><br/>
        <select id="status" name="status">
		  <option value="0" >------------</option>
     <?php $_from = $this->_tpl_vars['etats']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['etat']):
?>
	  <option value="<?php echo $this->_tpl_vars['etat']['id']; ?>
" <?php if ($this->_tpl_vars['rendezvous']->status == $this->_tpl_vars['etat']['id']): ?> selected="selected"<?php endif; ?>><?php echo $this->_tpl_vars['etat']['name']; ?>
</option>
    <?php endforeach; endif; unset($_from); ?>
      </select>
     </p>
         </div>
         
        --> 
         <div >
     <p><label for="subtitle" class="mandatory">Groupe </label><br/>
        <select id="group" name="groupes[]" multiple>
		 
     <?php $_from = $this->_tpl_vars['groups']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['group']):
?>
	  <option value="<?php echo $this->_tpl_vars['group']['id']; ?>
" <?php if ($this->_tpl_vars['group']['selected']): ?> selected="selected"<?php endif; ?>><?php echo $this->_tpl_vars['group']['name']; ?>
</option>
    <?php endforeach; endif; unset($_from); ?>
      </select>
     </p>
         </div>
		 <?php if ($this->_tpl_vars['type'] == 1 || $this->_tpl_vars['type'] == 2): ?>
	 <div >
     <p><label for="subtitle" class="mandatory">G&eacute;r&eacute; par </label>
    
        <select id="gerant" name="gerant" >
         <option value="0">G&eacute;r&eacute; par</option>	 
     <?php $_from = $this->_tpl_vars['admins4']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['admin']):
?>
	  <option value="<?php echo $this->_tpl_vars['admin']['id']; ?>
" <?php if ($this->_tpl_vars['admin']['id'] == $this->_tpl_vars['rendezvous']->admin): ?> selected="selected"<?php endif; ?>><?php echo $this->_tpl_vars['admin']['prenom']; ?>
</option>
    <?php endforeach; endif; unset($_from); ?>
      </select>
     </p>
         </div>
		 
		 <?php endif; ?>
		     
<!--	
	<div>
	<p>
      <label class="mandatory" for="media">Type de vente</label>
   
   <select id="but_visit" name="but_visit[]" multiple>
         
     <?php $_from = $this->_tpl_vars['type_ventes']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['type']):
?>
      <option value="<?php echo $this->_tpl_vars['type']['id']; ?>
" <?php if ($this->_tpl_vars['type']['selected']): ?> selected="selected"<?php endif; ?>><?php echo $this->_tpl_vars['type']['type_vente']; ?>
</option>
    <?php endforeach; endif; unset($_from); ?>
      </select></p>
	  </p>
      </div>
	  
	
	<div>
    <p>
      <label class="mandatory" for="media">Client priv&eacute;:</label>
    
  <input id="private" name="private" value="1"type="radio" <?php if ($this->_tpl_vars['rendezvous']->private == 1): ?> checked <?php endif; ?> >Oui
<input id="private" name="private" value="0" type="radio" <?php if ($this->_tpl_vars['rendezvous']->private == 0): ?> checked <?php endif; ?>  >Non
</p>
 
      </p>
      </div>
	  -->
	<div>
	<p>
     <label for="subtitle" class="mandatory">Note </label>
     <textarea name="note"   class="wiki-edit"><?php echo $this->_tpl_vars['rendezvous']->note; ?>
</textarea></p>
    </div>
	<div>
	<p>
     <label for="subtitle" class="mandatory">Upload fichiers</label>
     <br/><br/><br/>
     
	 <!---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
     
      <label for="subtitle" class="mandatory">Devis </label>
	   <input type="file" name="file1">    <?php if ($this->_tpl_vars['rendezvous']->file1): ?><a href="download.php?f=<?php echo $this->_tpl_vars['rendezvous']->file1; ?>
" target="_blank">Télécharger Devis</a> <?php endif; ?><br/>
	    <label for="subtitle" class="mandatory">Facture </label>
     <input type="file" name="file2">      <?php if ($this->_tpl_vars['rendezvous']->file2): ?><a href="download.php?f=<?php echo $this->_tpl_vars['rendezvous']->file1; ?>
" target="_blank">Télécharger Facture</a> <?php endif; ?><br/>
	  <label for="subtitle" class="mandatory">Contrat </label>
     <input type="file" name="file3">      <?php if ($this->_tpl_vars['rendezvous']->file3): ?><a href="download.php?f=<?php echo $this->_tpl_vars['rendezvous']->file1; ?>
" target="_blank">Télécharger Contrat</a> <?php endif; ?> <br/>
     
     ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------->
	
    <label for="subtitle" class="mandatory">Logo </label>
    <input type="file" name="file5"><?php if ($this->_tpl_vars['rendezvous']->file5): ?><a href="user_files/<?php echo $this->_tpl_vars['rendezvous']->file5; ?>
" target="_blank">Voir logo</a> <?php endif; ?><br/>
    
    <br /><br />
    <img src="<?php if ($this->_tpl_vars['rendezvous']->file5): ?>user_files/<?php echo $this->_tpl_vars['rendezvous']->file5; ?>
<?php else: ?>images/noimage.jpg<?php endif; ?>"  style="width:120px; height:120px" alt="" />
    
    
    <br/><br/><br/>
         
	<label for="subtitle" class="mandatory">Titre du document </label>
    <input id="titlefile4" name="titlefile4" value="<?php echo $this->_tpl_vars['rendezvous']->titlefile4; ?>
" size="80" style="width: 250px;" type="text" >
        
    <input type="file" name="file4">      <?php if ($this->_tpl_vars['rendezvous']->file4): ?><a href="download.php?f=<?php echo $this->_tpl_vars['rendezvous']->file1; ?>
" target="_blank">Télécharger Document</a> <?php endif; ?><br/></p>

    </div>
	
    
    
    
    <div id="action">
    <input name="publish"  style="width:130px;" value="Enregistrer" class="main" type="button"  onClick="sendadd();">


    </div>

	</form>
	
   
	</div>
      </div>
    </div>
</div>
 <?php echo $this->_tpl_vars['editor']; ?>