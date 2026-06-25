<?php /* Smarty version 2.6.31, created on 2025-06-19 17:42:07
         compiled from adminlogin/postlogin.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'count', 'adminlogin/postlogin.tpl', 35, false),)), $this); ?>
<?php echo $this->_tpl_vars['dateselectorjs']; ?>

<h1>Ma page</h1><div style="float:right;color:red"><b><?php if ($this->_tpl_vars['next']->next_number): ?>Le num&eacute;ro de la prochaine facture est : <?php echo $this->_tpl_vars['next']->next_number; ?>
<?php endif; ?></b></div>
<hr />

<?php if ($this->_tpl_vars['admin']->user_type == 1): ?>
<div style="float:right">
<form name="recherche2" action="" method="post">
 <input type="hidden" name="op" value="adminlogin" />
 <input type="hidden" name="action" value="postlogin" />
<label for="subtitle" class="mandatory">Acc&eacute;der en tant que</label>
    
        <select id="gerant_now" name="gerant_now" onchange="this.form.submit()" >
         <option value="-1">--s&eacute;lectionner--</option>	 
     <?php $_from = $this->_tpl_vars['admins']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['admin1']):
?>
	  <option value="<?php echo $this->_tpl_vars['admin1']['id']; ?>
" <?php if ($this->_tpl_vars['admin1']['id'] == $this->_tpl_vars['gerant_now']): ?> selected="selected"<?php endif; ?>><?php echo $this->_tpl_vars['admin1']['prenom']; ?>
</option>
    <?php endforeach; endif; unset($_from); ?>
      </select>
	  </form>
	  </div>
	   
	  
	 <?php endif; ?> 
	  <input type="button" value="Nouveau prospect" class="trimite" onclick="window.location='<?php echo $this->_reg_objects['dispatcher'][0]->get_url(array('op' => 'managesettings','action' => 'edit'), $this);?>
'" />
                <br>
				<hr/>
<table width="100%" border="0">
  <tr>
  	<td width="25%" align="left"><h2>Statistiques de ce  mois</h2></td>
    <td width="25%" align="left"><h2>Statistiques d'ajourd'hui</h2></td>
    <td width="25%" align="left"><h2>Statistiques de cette semaine</h2></td>
   <!-- <td width="25%" align="left"><h2>Relance dans 30 jours</h2></td>-->
  </tr>
  <tr>
  <td valign="top">
<span style="color:red"><?php echo count($this->_tpl_vars['NotrelancedRdv']); ?>
</span> prospect(s) ajout&eacute;(s)
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['editedrdvMonth']); ?>
 </span>prospect(s) trait&eacute;(s)
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['commentedrdvMonth']); ?>
 </span>commentaire(s) ajout&eacute;(s)
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['createddevisMonth']); ?>
 </span>devis cr&eacute;e(s)
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['updateddevisMonth']); ?>
 </span>devis mis &agrave; jours
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['deleteddevisMonth']); ?>
 </span>devis supprim&eacute;(s)
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['createdinvoiceMonth']); ?>
 </span>factures cr&eacute;e(s)
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['updatedinvoiceMonth']); ?>
 </span>factures mis &agrave; jours
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['deletedinvoiceMonth']); ?>
 </span>factures supprim&eacute;e(s)
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['sendedfilesMonth']); ?>
 </span>emails envoie documents envoy&eacute;(s)
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['editrelancerdvMonth']); ?>
 </span>date r&eacute;lance chang&eacute; sans traitement
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['addcontactrdvMonth']); ?>
 </span>contact(s) ajout&eacute;(s)
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['sendfactureMonth']); ?>
 </span>facture(s) envoy&eacute;e(s)
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['senddevisMonth']); ?>
 </span>devi(s) envoy&eacute;(s)
<br />
</td>
    <td valign="top">
	<span style="color:red"><?php echo count($this->_tpl_vars['relancesRdvToday']); ?>
</span> prospect(s) ajout&eacute;(s)
	<br />
	<span style="color:red"><?php echo count($this->_tpl_vars['editedrdvToday']); ?>
 </span>prospect(s) trait&eacute;(s)
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['commentedrdvToday']); ?>
 </span>commentaire(s) ajout&eacute;(s)
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['createddevisToday']); ?>
 </span>devis cr&eacute;e(s)
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['updateddevisToday']); ?>
 </span>devis mis &agrave; jours
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['deleteddevisToday']); ?>
 </span>devis supprim&eacute;(s)
<br />

<span style="color:red"><?php echo count($this->_tpl_vars['createdinvoiceToday']); ?>
 </span>factures cr&eacute;e(s)
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['updatedinvoiceToday']); ?>
 </span>factures mis &agrave; jours
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['deletedinvoiceToday']); ?>
 </span>factures supprim&eacute;e(s)
<br />

<span style="color:red"><?php echo count($this->_tpl_vars['sendedfilesToday']); ?>
 </span>emails envoie documents envoy&eacute;(s)
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['editrelancerdvToday']); ?>
 </span>date r&eacute;lance chang&eacute; sans traitement
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['addcontactrdvToday']); ?>
 </span>contact(s) ajout&eacute;(s)
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['sendfactureToday']); ?>
 </span>facture(s) envoy&eacute;(s)
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['senddevisToday']); ?>
 </span>devi(s) envoy&eacute;(s)
<br />
</td>
   <td valign="top">
<span style="color:red"><?php echo count($this->_tpl_vars['relancesRdvWeek']); ?>
 </span>prospect(s) ajout&eacute;(s)
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['editedrdvWeek']); ?>
 </span>prospect(s) trait&eacute;(s)
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['commentedrdvWeek']); ?>
 </span>commentaire(s) ajout&eacute;(s)
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['createddevisWeek']); ?>
 </span>devis cr&eacute;e(s)
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['updateddevisWeek']); ?>
 </span>devis mis &agrave; jours
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['deleteddevisWeek']); ?>
 </span>devis supprim&eacute;(s)
<br />

<span style="color:red"><?php echo count($this->_tpl_vars['createdinvoiceWeek']); ?>
 </span>factures cr&eacute;e(s)
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['updatedinvoiceWeek']); ?>
 </span>factures mis &agrave; jours
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['deletedinvoiceWeek']); ?>
 </span>factures supprim&eacute;e(s)
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['sendedfilesWeek']); ?>
 </span>emails envoie documents envoy&eacute;(s)
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['editrelancerdvWeek']); ?>
 </span>date r&eacute;lance chang&eacute; sans traitement
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['addcontactrdvWeek']); ?>
 </span>contact(s) ajout&eacute;(s)
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['sendfactureWeek']); ?>
 </span>facture(s) envoy&eacute;(s)
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['senddevisWeek']); ?>
 </span>devi(s) envoy&eacute;(s)
<br />
</td>
</tr>
</table>
<br /><br />


 <h1>Liste de d√©placements</h1>
   <hr>
<?php if (count($this->_tpl_vars['deplacementTOday']) > 0): ?>
 <form name="recherche" action="" method="post">
 <input type="hidden" name="op" value="managesettings" />
 <input type="hidden" name="action" value="deplacement_pdf" />
<?php $_from = $this->_tpl_vars['deplacementTOday']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['deplaToday']):
?>
<div class="row">

<div class="title">
<input type="checkbox" name="dep_<?php echo $this->_tpl_vars['deplaToday']['id']; ?>
" value="1" id="dep_<?php echo $this->_tpl_vars['deplaToday']['id']; ?>
" checked><a href="index.php?op=managesettings&action=view&id=<?php echo $this->_tpl_vars['deplaToday']['id']; ?>
"><strong><?php echo $this->_tpl_vars['deplaToday']['identite']; ?>
</strong></a><img src="images/edit.png" width="16" height="16"  border="0" onclick="window.location='<?php echo $this->_reg_objects['dispatcher'][0]->get_url(array('op' => 'managesettings','action' => 'edit_deplacement','id' => $this->_tpl_vars['deplaToday']['id']), $this);?>
'"  style="margin-left:15px;" style="cursor:pointer" alt="modifier le d&eacute;placement"/><img src="images/delete_ico.jpg" width="16" height="16"  border="0" onclick="window.location='<?php echo $this->_reg_objects['dispatcher'][0]->get_url(array('op' => 'managesettings','action' => 'delete_deplacement','id' => $this->_tpl_vars['deplaToday']['id']), $this);?>
'"  style="margin-left:15px;" style="cursor:pointer" alt="Supprimer le d&eacute;placement"/>
</div>

<!--<div>
<div>
<span><strong>Adresse :</strong></span>
<?php echo $this->_tpl_vars['relancesToday']['address']; ?>

</div>
<?php if ($this->_tpl_vars['relancesToday']['heuredeplacement']): ?>
<div>
<span><strong>Heure dÈplacement: </strong></span>
<?php echo $this->_tpl_vars['relancesToday']['heuredeplacement']; ?>

</div>           
<?php endif; ?>

<span><strong>Responsable: </strong></span>
<?php echo $this->_tpl_vars['relancesToday']['name_respensable']; ?>

</div>
<div>
<span><strong>Email :</strong></span>
†<?php echo $this->_tpl_vars['relancesToday']['mail']; ?>

</div>
<div>
<span><strong>TÈl :</strong></span>
<?php echo $this->_tpl_vars['relancesToday']['telephone']; ?>
 <?php if ($this->_tpl_vars['relancesToday']['telephone1']): ?>-<?php echo $this->_tpl_vars['relancesToday']['telephone1']; ?>
<?php endif; ?>
</div>

<div>
<span><strong>Objectif: </strong></span>
<?php echo $this->_tpl_vars['relancesToday']['objectifdeplacement']; ?>

</div>
<div>
<span><strong>AffectÈ ‡: </strong></span>
<?php echo $this->_tpl_vars['relancesToday']['coursier']; ?>

</div>-->
</div>
<br />

<?php endforeach; endif; unset($_from); ?>
<input type="submit" value="G√©n√©rer Rapport" class="trimite" style="float:right;" />
</form>   
   <?php else: ?>
  <h5>Aucun d√©placement pour aujourd'hui</h5> 
  <?php endif; ?>
<br><br>
<h1>Liste de r&eacute;lances</h1>
<hr />
<div align="center">
 <form name="recherche" action="" method="post">
 <input type="hidden" name="op" value="managesettings" />
 <input type="hidden" name="action" value="listing" />
<table cellpadding="2" cellspacing="4" width="100%">
	<tr>
		<td><strong>Recherche</strong>
 
		</td>
		<td>
			R√©f
<div style="position:relative">
 <input type="text" name="ref"  value=""   list="mylist2"  autocomplete="off" onkeyup="numerique()"/>
<datalist size="10" id="mylist2"  >
<?php $_from = $this->_tpl_vars['refs']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['key'] => $this->_tpl_vars['cat']):
?>
<option <?php if ($this->_tpl_vars['cat'] == 0): ?>"selected" <?php endif; ?> value="<?php echo $this->_tpl_vars['cat']['id']; ?>
"><?php echo $this->_tpl_vars['cat']['id']; ?>
</option>
       
 <?php endforeach; endif; unset($_from); ?>
</datalist>   

 </div> 
		</td>
		<td>
			Date
  <?php echo $this->_tpl_vars['date']; ?>

  
		</td>
		<TD>
			Client
 <div style="position:relative">
      <input type="text" name="client" list="mylist1"  autocomplete="off"  />
<datalist size="10" id="mylist1"  >
<?php $_from = $this->_tpl_vars['clients']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['key'] => $this->_tpl_vars['cat']):
?>
<option <?php if ($this->_tpl_vars['cat'] == 0): ?>"selected" <?php endif; ?> value="<?php echo $this->_tpl_vars['cat']['identite']; ?>
"><?php echo $this->_tpl_vars['cat']['identite']; ?>
</option>
    
         
 <?php endforeach; endif; unset($_from); ?>
</datalist>   

 </div>
 
		</TD>
        
        <TD>
			Groupe
   <select id="group" name="group">
		<option value="">--S√©lectionner--</option>  
     <?php $_from = $this->_tpl_vars['groups']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['group']):
?>
     <?php if ($this->_tpl_vars['group']['selected']): ?> 
    <option value="<?php echo $this->_tpl_vars['group']['id']; ?>
" <?php if ($this->_tpl_vars['rendezvous']->group == $this->_tpl_vars['group']['id']): ?> selected="selected"<?php endif; ?>><?php echo $this->_tpl_vars['group']['name']; ?>
</option>
    <?php endif; ?>
	  <!--<option value="<?php echo $this->_tpl_vars['group']['id']; ?>
" <?php if ($this->_tpl_vars['rendezvous']->group == $this->_tpl_vars['group']['id']): ?> selected="selected"<?php endif; ?>><?php echo $this->_tpl_vars['group']['name']; ?>
</option>-->
    <?php endforeach; endif; unset($_from); ?>
      </select>
 
		</TD>
        
        
        
		<TD>
			 <input type="submit" value="   OK   " />

		</TD>
	</tr>
</table> 
</form>
 </div>
 <hr />



<table width="100%" border="0">
  <tr>
  	<td width="25%" align="left"><h2>Non Relanc√©</h2></td>
    <td width="25%" align="left"><h2>Relance ajourd'hui</h2></td>
    <td width="25%" align="left"><h2>Relance dans 7 jours</h2></td>
   <!-- <td width="25%" align="left"><h2>Relance dans 30 jours</h2></td>-->
  </tr>
  <tr>
  <td valign="top">

<?php if ($this->_tpl_vars['countnotrelanced'] > 0): ?>

   <table style=" border-collapse:collapse;">
 
    <tr style="background-color:#EEEEEE;">
    <th width="25%" align="center">R.Sociale</th>
    <th width="25%" align="center">Responsable</th>
    <th width="25%" align="center">Date</th>
    <th width="25%" align="center">Objectif</th>
     <th width="25%" align="center">Relanc√© par</th>
    </tr>

<?php if (! $this->_tpl_vars['private']): ?>
<?php $_from = $this->_tpl_vars['Notrelanced']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['Notrelanced']):
?>
<?php if ($this->_tpl_vars['Notrelanced']['private'] == 0): ?>
<tr class="bg_color">

<td>
<a href="index.php?op=managesettings&action=view&id=<?php echo $this->_tpl_vars['Notrelanced']['id']; ?>
"><?php echo $this->_tpl_vars['Notrelanced']['identite']; ?>
</a>
</td>

<td>
<?php echo $this->_tpl_vars['Notrelanced']['name_respensable']; ?>

</td>

<td>
<?php echo $this->_tpl_vars['Notrelanced']['daterelance']; ?>

</td>

<td>
<?php echo $this->_tpl_vars['Notrelanced']['objectifrelance']; ?>

</td>
<td>
<?php echo $this->_tpl_vars['Notrelanced']['relanced_by1']; ?>

</td>
</tr>
<?php endif; ?>

<?php endforeach; endif; unset($_from); ?>
<?php else: ?>
<?php $_from = $this->_tpl_vars['Notrelanced']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['Notrelanced']):
?>
<tr class="bg_color">

<td>
<a href="index.php?op=managesettings&action=view&id=<?php echo $this->_tpl_vars['Notrelanced']['id']; ?>
"><?php echo $this->_tpl_vars['Notrelanced']['identite']; ?>
</a>
</td>

<td>
<?php echo $this->_tpl_vars['Notrelanced']['name_respensable']; ?>

</td>

<td>
<?php echo $this->_tpl_vars['Notrelanced']['daterelance']; ?>

</td>

<td>
<?php echo $this->_tpl_vars['Notrelanced']['objectifrelance']; ?>

</td>
<td>
<?php echo $this->_tpl_vars['Notrelanced']['relanced_by1']; ?>


</td>
</tr>


<?php endforeach; endif; unset($_from); ?>
<?php endif; ?>
</table>
<?php else: ?>
<h5>Aucune relance</h5>
<?php endif; ?>

  
  </td>
    <td valign="top">
<?php if ($this->_tpl_vars['countrelancetoday'] > 0): ?>
    <table style=" border-collapse:collapse;">
   
   <tr style="background-color:#EEEEEE;">
    <th width="25%" align="center">R.Sociale</th>
    <th width="25%" align="center">Responsable</th>
    <th width="25%" align="center">Groupe</th>
    <th width="25%" align="center">Objectif</th>
     <th width="25%" align="center">Relanc√© par</th>
    </tr>
<?php if (! $this->_tpl_vars['private']): ?>
<?php $_from = $this->_tpl_vars['relancesToday']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['relancesToday']):
?>
<?php if ($this->_tpl_vars['relancesToday']['private'] == 0): ?>


<tr class="bg_color">

<td>
<a href="index.php?op=managesettings&action=view&id=<?php echo $this->_tpl_vars['relancesToday']['id']; ?>
"><?php echo $this->_tpl_vars['relancesToday']['identite']; ?>
</a>
</td>

<td>
<?php echo $this->_tpl_vars['relancesToday']['name_respensable']; ?>

</td>

<td>
<?php if ($this->_tpl_vars['relancesToday']['groupe']): ?>
<?php echo $this->_tpl_vars['relancesToday']['groupe']; ?>

<?php else: ?>
Non assign√©
<?php endif; ?>
</td>
<td>
<?php echo $this->_tpl_vars['relancesToday']['objectifrelance']; ?>

</td>
<td>
<?php echo $this->_tpl_vars['relancesToday']['relanced_by1']; ?>

</td>
</tr>
<?php endif; ?>

<?php endforeach; endif; unset($_from); ?>
<?php else: ?>
<?php $_from = $this->_tpl_vars['relancesToday']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['relancesToday']):
?>



<tr class="bg_color">

<td>
<a href="index.php?op=managesettings&action=view&id=<?php echo $this->_tpl_vars['relancesToday']['id']; ?>
"><?php echo $this->_tpl_vars['relancesToday']['identite']; ?>
</a>
</td>

<td>
<?php echo $this->_tpl_vars['relancesToday']['name_respensable']; ?>

</td>

<td>
<?php if ($this->_tpl_vars['relancesToday']['groupe']): ?>
<?php echo $this->_tpl_vars['relancesToday']['groupe']; ?>

<?php else: ?>
Non assign√©
<?php endif; ?>
</td>
<td>
<?php echo $this->_tpl_vars['relancesToday']['objectifrelance']; ?>

</td>
<td>
<?php echo $this->_tpl_vars['relancesToday']['relanced_by1']; ?>

</td>
</tr>


<?php endforeach; endif; unset($_from); ?>
<?php endif; ?>
</table>
    <?php else: ?>
  <h5>Aucune relance pour aujourd'hui</h5> 
  <?php endif; ?>
    
    
    
    </td>
   <td valign="top">

<?php if ($this->_tpl_vars['countrelanceweek'] > 0): ?>
    <table style=" border-collapse:collapse;">
   
   <tr style="background-color:#EEEEEE;">
    <th width="25%" align="center">R.Sociale</th>
    <th width="20%" align="center">Responsable</th>
    <th width="10%" align="center">Groupe</th>
    <th width="10%" align="center">Date</th>
    <th width="25%" align="center">Objectif</th>
     <th width="10%" align="center">Relanc√© par</th>
    </tr>
    <?php if (! $this->_tpl_vars['private']): ?>
<?php $_from = $this->_tpl_vars['relancesWeek']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['relancesWeek']):
?>
<?php if ($this->_tpl_vars['relancesWeek']['private'] == 0): ?>
<tr class="bg_color">

<td>
<a href="index.php?op=managesettings&action=view&id=<?php echo $this->_tpl_vars['relancesWeek']['id']; ?>
"><?php echo $this->_tpl_vars['relancesWeek']['identite']; ?>
</a>
</td>

<td>
<?php echo $this->_tpl_vars['relancesWeek']['name_respensable']; ?>

</td>
<td>
<?php echo $this->_tpl_vars['relancesWeek']['groupe']; ?>

</td>
<td>
<?php echo $this->_tpl_vars['relancesWeek']['daterelance']; ?>

</td>

<td>
<?php echo $this->_tpl_vars['relancesWeek']['objectifrelance']; ?>

</td>
<td>
<?php echo $this->_tpl_vars['relancesWeek']['relanced_by1']; ?>

</td>

</tr>

<?php endif; ?>
<?php endforeach; endif; unset($_from); ?>
<?php else: ?>
<?php $_from = $this->_tpl_vars['relancesWeek']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['relancesWeek']):
?>
<tr class="bg_color">

<td>
<a href="index.php?op=managesettings&action=view&id=<?php echo $this->_tpl_vars['relancesWeek']['id']; ?>
"><?php echo $this->_tpl_vars['relancesWeek']['identite']; ?>
</a>
</td>

<td>
<?php echo $this->_tpl_vars['relancesWeek']['name_respensable']; ?>

</td>
<td>
<?php echo $this->_tpl_vars['relancesWeek']['groupe']; ?>

</td>
<td>
<?php echo $this->_tpl_vars['relancesWeek']['daterelance']; ?>

</td>

<td>
<?php echo $this->_tpl_vars['relancesWeek']['objectifrelance']; ?>

</td>
<td>
<?php echo $this->_tpl_vars['relancesWeek']['relanced_by1']; ?>

</td>
</tr>

<?php endforeach; endif; unset($_from); ?>
<?php endif; ?>
</table>
    
    <?php else: ?>
  <h5>Aucune relance</h5> 
  <?php endif; ?> 
</td>

  </tr>
</table>

 <!--
<table width="100%" border="0">
  <tr>
  	<td width="25%" align="left"><h2>‡ faire ce mois</h2></td>
    <td width="25%" align="left"><h2>‡ faire ajourd'hui</h2></td>
    <td width="25%" align="left"><h2>‡ faire dans 7 jours    <input type="button" value="GÈnÈrer Rapport" class="trimite" style="float:right;margin-top:-12px"onclick="window.location='<?php echo $this->_reg_objects['dispatcher'][0]->get_url(array('op' => 'managesettings','action' => 'deplacement_pdf'), $this);?>
'" /></h2></td>

  </tr>
  <tr>
  <td valign="top">

<?php if (count($this->_tpl_vars['deplacementMonth']) > 0): ?>

   <table style=" border-collapse:collapse;">
 
    <tr style="background-color:#EEEEEE;">
    <th width="25%" align="center">R.Sociale</th>
    <th width="25%" align="center">Responsable</th>
    <th width="25%" align="center">Date</th>
    <th width="25%" align="center">Objectif</th>
     <th width="25%" align="center">AffectÈ ‡</th>
    </tr>

<?php $_from = $this->_tpl_vars['deplacementMonth']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['Notrelanced']):
?>
<tr class="bg_color">

<td>
<a href="index.php?op=managesettings&action=view&id=<?php echo $this->_tpl_vars['Notrelanced']['id']; ?>
"><?php echo $this->_tpl_vars['Notrelanced']['identite']; ?>
</a>
</td>

<td>
<?php echo $this->_tpl_vars['Notrelanced']['name_respensable']; ?>

</td>

<td>
<?php echo $this->_tpl_vars['Notrelanced']['datedeplacement']; ?>

</td>

<td>
<?php echo $this->_tpl_vars['Notrelanced']['objectifdeplacement']; ?>

</td>
<td>
<?php echo $this->_tpl_vars['Notrelanced']['coursier']; ?>


</td>
</tr>


<?php endforeach; endif; unset($_from); ?>
</table>
<?php else: ?>
<h5>Aucun dÈplacement pour ce mois</h5>
<?php endif; ?>

  
  </td>
    <td valign="top">
<?php if (count($this->_tpl_vars['deplacementTOday']) > 0): ?>
    <table style=" border-collapse:collapse;">
   
   <tr style="background-color:#EEEEEE;">
    <th width="25%" align="center">R.Sociale</th>
    <th width="25%" align="center">Responsable</th>
    <th width="25%" align="center">Objectif</th>
     <th width="25%" align="center">AffectÈ ‡</th>
    </tr>

<?php $_from = $this->_tpl_vars['deplacementTOday']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['relancesToday']):
?>



<tr class="bg_color">

<td>
<a href="index.php?op=managesettings&action=view&id=<?php echo $this->_tpl_vars['relancesToday']['id']; ?>
"><?php echo $this->_tpl_vars['relancesToday']['identite']; ?>
</a>
</td>

<td>
<?php echo $this->_tpl_vars['relancesToday']['name_respensable']; ?>

</td>

<td>
<?php echo $this->_tpl_vars['relancesToday']['objectifdeplacement']; ?>

</td>
<td>
<?php echo $this->_tpl_vars['relancesToday']['coursier']; ?>

</td>
</tr>


<?php endforeach; endif; unset($_from); ?>
</table>
    <?php else: ?>
  <h5>Aucun dÈplacement pour aujourd'hui</h5> 
  <?php endif; ?>
    
    
    
    </td>
   <td valign="top">

<?php if (count($this->_tpl_vars['deplacementWeek']) > 0): ?>
    <table style=" border-collapse:collapse;">
   
   <tr style="background-color:#EEEEEE;">
    <th width="25%" align="center">R.Sociale</th>
    <th width="20%" align="center">Responsable</th>
    <th width="10%" align="center">Date</th>
    <th width="25%" align="center">Objectif</th>
     <th width="10%" align="center">AffectÈ ‡</th>
    </tr>
   
<?php $_from = $this->_tpl_vars['deplacementWeek']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['relancesWeek']):
?>
<tr class="bg_color">

<td>
<a href="index.php?op=managesettings&action=view&id=<?php echo $this->_tpl_vars['relancesWeek']['id']; ?>
"><?php echo $this->_tpl_vars['relancesWeek']['identite']; ?>
</a>
</td>

<td>
<?php echo $this->_tpl_vars['relancesWeek']['name_respensable']; ?>

</td>
<td>
<?php echo $this->_tpl_vars['relancesWeek']['datedeplacement']; ?>

</td>

<td>
<?php echo $this->_tpl_vars['relancesWeek']['objectifdeplacement']; ?>

</td>
<td>
<?php echo $this->_tpl_vars['relancesWeek']['coursier']; ?>

</td>
</tr>

<?php endforeach; endif; unset($_from); ?>
</table>
    
    <?php else: ?>
  <h5>Aucun dÈplacement pour cette semaine</h5> 
  <?php endif; ?> 
</td>

  </tr>
</table>-->
<br /><br />
 <h1>Liste de prospects</h1>
<hr />
<?php if ($this->_tpl_vars['admin']->user_type == 1): ?> 
<div align="center">
 <form name="recherche" action="" method="post">
 <input type="hidden" name="op" value="adminlogin" />
 <input type="hidden" name="action" value="postlogin" />
<table cellpadding="2" cellspacing="4" width="100%">
	<tr>
		<td><strong>Recherche</strong>
 
		</td>

		<TD>
		<label for="subtitle" class="mandatory">G&eacute;r&eacute; par </label>
    
        <select id="gerant" name="gerant" >
         <option value="0">G&eacute;r&eacute; par</option>	 
     <?php $_from = $this->_tpl_vars['admins']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['admin1']):
?>
	  <option value="<?php echo $this->_tpl_vars['admin1']['id']; ?>
" <?php if ($this->_tpl_vars['admin1']['id'] == $this->_tpl_vars['gerant']): ?> selected="selected"<?php endif; ?>><?php echo $this->_tpl_vars['admin1']['prenom']; ?>
</option>
    <?php endforeach; endif; unset($_from); ?>
      </select>
        </TD>
  <!--      <TD>
			Groupe
   <select id="group1" name="group1">
		<option value="">--SÈlectionner--</option>  
     <?php $_from = $this->_tpl_vars['groups']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['group']):
?>
     <?php if ($this->_tpl_vars['group']['selected']): ?> 
    <option value="<?php echo $this->_tpl_vars['group']['id']; ?>
" <?php if ($this->_tpl_vars['rendezvous']->group == $this->_tpl_vars['group']['id']): ?> selected="selected"<?php endif; ?>><?php echo $this->_tpl_vars['group']['name']; ?>
</option>
    <?php endif; ?>
	 
    <?php endforeach; endif; unset($_from); ?>
      </select>
 
		</TD>-->
        
        
        
		<TD>
			 <input type="submit" value="   OK   " />

		</TD>
	</tr>
</table> 
</form>
 </div>
 <hr />
 <?php endif; ?>
<table width="100%" border="0">
  <tr>
  	<td width="25%" align="left"><h2>Ajout√© durant ce  mois</h2></td>
    <td width="25%" align="left"><h2>Ajout√© ajourd'hui</h2></td>
    <td width="25%" align="left"><h2>Ajout√© durant cette semaine</h2></td>
   <!-- <td width="25%" align="left"><h2>Relance dans 30 jours</h2></td>-->
  </tr>
  <tr>
  <td valign="top">
<span style="color:red"><?php echo count($this->_tpl_vars['NotrelancedRdv']); ?>
</span> prospect(s) ajout&eacute;(s)
<br />
<!--<span style="color:red"><?php echo count($this->_tpl_vars['editedrdvMonth']); ?>
 </span>prospect(s) trait&eacute;(s)
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['commentedrdvMonth']); ?>
 </span>commentaire(s) ajout&eacute;(s)
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['createddevisMonth']); ?>
 </span>devis cr&eacute;e(s)
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['updateddevisMonth']); ?>
 </span>devis mis &agrave; jours
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['createdinvoiceMonth']); ?>
 </span>factures cr&eacute;e(s)
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['updatedinvoiceMonth']); ?>
 </span>factures mis &agrave; jours
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['sendedfilesMonth']); ?>
 </span>emails envoie documents envoy&eacute;(s)
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['editrelancerdvMonth']); ?>
 </span>date r&eacute;lance chang&eacute; sans traitement
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['addcontactrdvMonth']); ?>
 </span>contact(s) ajout&eacute;(s)
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['sendfactureMonth']); ?>
 </span>facture(s) envoy&eacute;(s)
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['senddevisMonth']); ?>
 </span>devi(s) envoy&eacute;(s)
<br />-->

<?php if (count($this->_tpl_vars['NotrelancedRdv']) > 0): ?>

   <table style=" border-collapse:collapse;">
 
    <tr style="background-color:#EEEEEE;">
    <th width="25%" align="center">R.Sociale</th>
    <th width="25%" align="center">Responsable</th>
	<?php if ($this->_tpl_vars['admin']->user_type == 1): ?> <th width="25%" align="center">Ajout√© le</th>
	<th width="25%" align="center">Ajout√© par</th><?php endif; ?>
    <th width="25%" align="center">Date r√©lance</th>
    <th width="25%" align="center">Objectif</th>
     <th width="25%" align="center">Relanc√© par</th>
    </tr>


<?php $_from = $this->_tpl_vars['NotrelancedRdv']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['Notrelanced']):
?>
<tr class="bg_color">

<td>
<a href="index.php?op=managesettings&action=view&id=<?php echo $this->_tpl_vars['Notrelanced']['id']; ?>
"><?php echo $this->_tpl_vars['Notrelanced']['identite']; ?>
</a>
</td>

<td>
<?php echo $this->_tpl_vars['Notrelanced']['name_respensable']; ?>

</td>
<?php if ($this->_tpl_vars['admin']->user_type == 1): ?>
<td>
<?php echo $this->_tpl_vars['Notrelanced']['dateadded']; ?>

</td>
<td>
<?php echo $this->_tpl_vars['Notrelanced']['gerant']; ?>

</td>
<?php endif; ?>
<td>
<?php echo $this->_tpl_vars['Notrelanced']['daterelance']; ?>

</td>

<td>
<?php echo $this->_tpl_vars['Notrelanced']['objectifrelance']; ?>

</td>
<td>
<?php echo $this->_tpl_vars['Notrelanced']['relanced_by1']; ?>

</td>
</tr>


<?php endforeach; endif; unset($_from); ?>
</table>
<?php else: ?>
<h5>Aucun prospect</h5>
<?php endif; ?>

  
  </td>
    <td valign="top">
	<span style="color:red"><?php echo count($this->_tpl_vars['relancesRdvToday']); ?>
</span> prospect(s) ajout&eacute;(s)
	<br />
	<!--<span style="color:red"><?php echo count($this->_tpl_vars['editedrdvToday']); ?>
 </span>prospect(s) trait&eacute;(s)
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['commentedrdvToday']); ?>
 </span>commentaire(s) ajout&eacute;(s)
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['createddevisToday']); ?>
 </span>devis cr&eacute;e(s)
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['updateddevisToday']); ?>
 </span>devis mis &agrave; jours
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['createdinvoiceToday']); ?>
 </span>factures cr&eacute;e(s)
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['updatedinvoiceToday']); ?>
 </span>factures mis &agrave; jours
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['sendedfilesToday']); ?>
 </span>emails envoie documents envoy&eacute;(s)
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['editrelancerdvToday']); ?>
 </span>date r&eacute;lance chang&eacute; sans traitement
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['addcontactrdvToday']); ?>
 </span>contact(s) ajout&eacute;(s)
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['sendfactureToday']); ?>
 </span>facture(s) envoy&eacute;(s)
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['senddevisToday']); ?>
 </span>devi(s) envoy&eacute;(s)
<br />-->
<?php if (count($this->_tpl_vars['relancesRdvToday']) > 0): ?>

    <table style=" border-collapse:collapse;">
   
   <tr style="background-color:#EEEEEE;">
    <th width="25%" align="center">R.Sociale</th>
    <th width="25%" align="center">Responsable</th>
		<?php if ($this->_tpl_vars['admin']->user_type == 1): ?> <th width="25%" align="center">Ajout√© le</th>
	 <th width="25%" align="center">Ajout√© par</th><?php endif; ?>
    <th width="25%" align="center">Groupe</th>
    <th width="25%" align="center">Objectif</th>
     <th width="25%" align="center">Relanc√© par</th>
    </tr>

<?php $_from = $this->_tpl_vars['relancesRdvToday']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['relancesToday']):
?>



<tr class="bg_color">

<td>
<a href="index.php?op=managesettings&action=view&id=<?php echo $this->_tpl_vars['relancesToday']['id']; ?>
"><?php echo $this->_tpl_vars['relancesToday']['identite']; ?>
</a>
</td>

<td>
<?php echo $this->_tpl_vars['relancesToday']['name_respensable']; ?>

</td>
<?php if ($this->_tpl_vars['admin']->user_type == 1): ?>
<td>
<?php echo $this->_tpl_vars['relancesToday']['dateadded']; ?>

</td>
<td>
<?php echo $this->_tpl_vars['relancesToday']['gerant']; ?>

</td>
<?php endif; ?>
<td>
<?php if ($this->_tpl_vars['relancesToday']['groupe']): ?>
<?php echo $this->_tpl_vars['relancesToday']['groupe']; ?>

<?php else: ?>
Non assign√©
<?php endif; ?>
</td>
<td>
<?php echo $this->_tpl_vars['relancesToday']['objectifrelance']; ?>

</td>
<td>
<?php echo $this->_tpl_vars['relancesToday']['relanced_by1']; ?>

</td>
</tr>

<?php endforeach; endif; unset($_from); ?>

</table>
    <?php else: ?>
  <h5>Aucun prospect pour aujourd'hui</h5> 
  <?php endif; ?>
    
    
    
    </td>
   <td valign="top">
<span style="color:red"><?php echo count($this->_tpl_vars['relancesRdvWeek']); ?>
 </span>prospect(s) ajout&eacute;(s)
<br />
<!--<span style="color:red"><?php echo count($this->_tpl_vars['editedrdvWeek']); ?>
 </span>prospect(s) trait&eacute;(s)
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['commentedrdvWeek']); ?>
 </span>commentaire(s) ajout&eacute;(s)
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['createddevisWeek']); ?>
 </span>devis cr&eacute;e(s)
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['updateddevisWeek']); ?>
 </span>devis mis &agrave; jours
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['createdinvoiceWeek']); ?>
 </span>factures cr&eacute;e(s)
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['updatedinvoiceWeek']); ?>
 </span>factures mis &agrave; jours
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['sendedfilesWeek']); ?>
 </span>emails envoie documents envoy&eacute;(s)
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['editrelancerdvWeek']); ?>
 </span>date r&eacute;lance chang&eacute; sans traitement
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['addcontactrdvWeek']); ?>
 </span>contact(s) ajout&eacute;(s)
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['sendfactureWeek']); ?>
 </span>facture(s) envoy&eacute;(s)
<br />
<span style="color:red"><?php echo count($this->_tpl_vars['senddevisWeek']); ?>
 </span>devi(s) envoy&eacute;(s)
<br />-->
<?php if (count($this->_tpl_vars['relancesRdvWeek']) > 0): ?>

    <table style=" border-collapse:collapse;">
   
   <tr style="background-color:#EEEEEE;">
    <th width="25%" align="center">R.Sociale</th>
    <th width="20%" align="center">Responsable</th>
	 <?php if ($this->_tpl_vars['admin']->user_type == 1): ?><th width="25%" align="center">Ajout√© le</th>
	 <th width="25%" align="center">Ajout√© par</th><?php endif; ?>
    <th width="10%" align="center">Groupe</th>
    <th width="10%" align="center">Date</th>
    <th width="25%" align="center">Objectif</th>
     <th width="10%" align="center">Relanc√© par</th>
    </tr>

<?php $_from = $this->_tpl_vars['relancesRdvWeek']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['relancesWeek']):
?>

<tr class="bg_color">

<td>
<a href="index.php?op=managesettings&action=view&id=<?php echo $this->_tpl_vars['relancesWeek']['id']; ?>
"><?php echo $this->_tpl_vars['relancesWeek']['identite']; ?>
</a>
</td>

<td>
<?php echo $this->_tpl_vars['relancesWeek']['name_respensable']; ?>

</td>
<?php if ($this->_tpl_vars['admin']->user_type == 1): ?><td>
<?php echo $this->_tpl_vars['Notrelanced']['dateadded']; ?>

</td>
<td>
<?php echo $this->_tpl_vars['Notrelanced']['gerant']; ?>

</td>
<?php endif; ?>
<td>
<?php echo $this->_tpl_vars['relancesWeek']['groupe']; ?>

</td>
<td>
<?php echo $this->_tpl_vars['relancesWeek']['daterelance']; ?>

</td>

<td>
<?php echo $this->_tpl_vars['relancesWeek']['objectifrelance']; ?>

</td>
<td>
<?php echo $this->_tpl_vars['relancesWeek']['relanced_by1']; ?>

</td>

</tr>


<?php endforeach; endif; unset($_from); ?>

</table>
    
    <?php else: ?>
  <h5>Aucun prospect</h5> 
  <?php endif; ?> 
</td>

  </tr>
</table>




























