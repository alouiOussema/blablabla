<?php /* Smarty version 2.6.31, created on 2026-06-23 14:55:41
         compiled from managetype_vente/edit.tpl */ ?>

<div id="maincontainer" >    <div id="content">
  
    <div id="content1">  
 <div class="box">
<form id="issue-form" class="tabular" method="post" action="" name="form1">
<input type="hidden" name="action" value="doedit" />
<input type="hidden" name="id" value="<?php echo $this->_tpl_vars['type']->id; ?>
" /><br />
<?php if ($_REQUEST['saved']): ?>
<div class="message">Les modifications ont été sauvgardés</div>
<?php endif; ?>
<div id="erreur" align="center"></div>

<div><p>
		<label for="source_detail">Type de vente : </label>
		<input type="text" name="type_vente" value="<?php echo $this->_tpl_vars['type']->type_vente; ?>
"/></p>
 </div>

 <div><p><input style="width:130px;" type="submit" value="Confirmer" class="trimite"/> </p></div>

</fieldset>
</form>
</div>
</div>

    </div>
  </div>
      <div class="spacer"></div>
      