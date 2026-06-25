<?php /* Smarty version 2.6.31, created on 2025-06-19 18:39:23
         compiled from managefactures/add_nextNumber.tpl */ ?>
<div id="maincontainer" >   
 <div id="content">
  
    <div id="content1">  
 <div class="box">
<form id="issue-form" class="tabular" method="post" action="" name="form1">
<input type="hidden" name="action" value="doadd_nextNumber" />
<input type="hidden" name="id" value="<?php echo $this->_tpl_vars['next']->id; ?>
" /><br />
<?php if ($_REQUEST['saved']): ?>
<div class="message">Les modifications ont &eacute;t&eacute; sauvgard&eacute;s</div>
<?php endif; ?>
<div id="erreur" align="center"></div>
<div>
  <p><label for="subtitle" class="mandatory">Num&eacute;ro de la facture prochaine: </label>
    <input type="number" min="1" step="1" value="<?php echo $this->_tpl_vars['next']->next_number; ?>
" name="next_numb" id="next_numb"/>

     </p>
	 </div>

 <div><p><input style="width:130px;" type="submit" value="Confirmer" class="trimite"/> </p></div>

</fieldset>
</form>
</div>
</div>

    </div>
  </div>
      <div class="spacer"></div>
      