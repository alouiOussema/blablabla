<?php /* Smarty version 2.6.31, created on 2025-06-19 18:37:56
         compiled from manageaccounts/listing.tpl */ ?>
<h1>Comptes Admin</h1>
</br>
<a href="<?php echo $this->_reg_objects['dispatcher'][0]->get_url(array('action' => 'add'), $this);?>
"><u>Ajouter nouveau Administrateur</u></a></br>
<hr />
<div class="list">
<?php echo $this->_tpl_vars['list']; ?>

</div>