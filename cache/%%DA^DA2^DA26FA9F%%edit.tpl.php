<?php /* Smarty version 2.6.31, created on 2026-06-10 11:29:14
         compiled from manageaccounts/edit.tpl */ ?>
<h1>Mon Compte</h1>
<script type="text/javascript">
<?php echo '

	function sendadd() 
{
var nom = document.form1.nom.value;
		var prenom = document.form1.prenom.value;
		var username = document.form1.username.value;
		var pass =  document.form1.pass.value;
		var confpass =  document.form1.confpass.value;
		var email =  document.form1.email.value;
		var id =  document.form1.id.value;
		var groupes=new Array();

 var x=document.getElementById("groupes");
 for (var i = 0; i < x.options.length; i++) {
		if(x.options[i].selected ==true){
   
      groupes.push(x.options[i].value);
  }}
   var t=document.getElementById("type");
   var type="";
 for (var i = 0; i < t.options.length; i++) {
		if(t.options[i].selected ==true){
			type=t.options[i].value;

  }}
 // alert(groupes);
	var url = \''; ?>
<?php echo $this->_tpl_vars['updateurl']; ?>
<?php echo '\' + "&nom=" + nom+ "&prenom=" + prenom+ "&username=" + username+ "&pass=" +pass+ "&confpass=" +confpass+ "&email=" +email+ "&id=" +id +"&groupes=" +groupes+"&type=" +type;
	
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
}
	
	
'; ?>

</script>
<div id="maincontainer" >    <div id="content">
  
    <div id="content1">  
 <div class="box">
<form id="issue-form" class="tabular" method="post" action="" name="form1">
<input type="hidden" name="action" value="process" />
<input type="hidden" name="id" value="<?php echo $this->_tpl_vars['admin']->id; ?>
" /><br />
<?php if ($_REQUEST['saved']): ?>
<div class="message">Les modifications ont été sauvgardés</div>
<?php endif; ?>
<div id="erreur" align="center"></div>

<div><p>
		<label for="source_detail">Nom : </label>
		<input type="text" name="nom" value="<?php echo $this->_tpl_vars['admin']->nom; ?>
" <?php if ($this->_tpl_vars['disabled'] == 1): ?> disabled="disabled" <?php endif; ?>/></p>
 </div>
 <div><p>
		<label for="source_detail">Prénom : </label>
		<input type="text" name="prenom" value="<?php echo $this->_tpl_vars['admin']->prenom; ?>
" <?php if ($this->_tpl_vars['disabled'] == 1): ?> disabled="disabled" <?php endif; ?>/></p>
 </div>
 <div><p>
		<label for="source_detail">login: </label>
		<input type="text" name="username" value="<?php echo $this->_tpl_vars['admin']->username; ?>
"<?php if ($this->_tpl_vars['disabled'] == 1): ?> disabled="disabled" <?php endif; ?> /></p>
 </div>
	 <div><p>
		<label for="source_detail">Mot de passe: </label>
		<input type="password" name="pass" value="<?php echo $this->_tpl_vars['admin']->pass; ?>
" <?php if ($this->_tpl_vars['disabled'] == 1): ?> disabled="disabled" <?php endif; ?>/></p>
	 </div>
	 
	 <div><p>
		<label for="source_detail">Confirmation Mot de passe: </label>
		<input type="password" name="confpass" value="<?php echo $this->_tpl_vars['admin']->pass; ?>
"  <?php if ($this->_tpl_vars['disabled'] == 1): ?> disabled="disabled" <?php endif; ?>/></p>
	 </div>
	 
 <div>
		<p><label for="source_detail">Email: </label>
		<input type="text" name="email" value="<?php echo $this->_tpl_vars['admin']->email; ?>
" <?php if ($this->_tpl_vars['disabled'] == 1): ?> disabled="disabled" <?php endif; ?>/></p>
	 </div>
<div>
		<p><label for="source_detail">Type de compte: </label>
	
		<select id="type" name="type" style="width:175px" <?php if ($this->_tpl_vars['disabled'] == 1): ?> disabled="disabled" <?php endif; ?>>

           <?php $_from = $this->_tpl_vars['typeList']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['id'] => $this->_tpl_vars['list']):
?>
		<option value="<?php echo $this->_tpl_vars['list']['id']; ?>
" <?php if ($this->_tpl_vars['list']['selected']): ?> selected <?php endif; ?> <?php if ($this->_tpl_vars['list']['id'] == 1): ?> disabled <?php endif; ?>><?php echo $this->_tpl_vars['list']['type']; ?>
</option>
		<?php endforeach; endif; unset($_from); ?>
                        </select>
                        </p>
	 </div>
	  <div>
		<p><label for="source_detail">Groupes: </label>
	
		<select id="groupes" name="groupes[]" style="width:175px" multiple <?php if ($this->_tpl_vars['disabled'] == 1): ?> disabled="disabled" <?php endif; ?>>

           <?php $_from = $this->_tpl_vars['groupes']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['id'] => $this->_tpl_vars['list']):
?>
		<option value="<?php echo $this->_tpl_vars['list']['id']; ?>
" <?php if ($this->_tpl_vars['list']['selected']): ?> selected <?php endif; ?>><?php echo $this->_tpl_vars['list']['name']; ?>
</option>
		<?php endforeach; endif; unset($_from); ?>
                        </select>
                        </p>
	 </div>
  <div>
		
		<p><label for="source_detail">Il peut g&eacute;rer les cat&eacute;gories suivantes: </label>
			<ul class="tab">
				<?php $_from = $this->_tpl_vars['controllers']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['key'] => $this->_tpl_vars['controller']):
?><li><input type="checkbox" name = "c<?php echo $this->_tpl_vars['controller']['id']; ?>
" value="1" <?php if ($this->_tpl_vars['controller']['checked'] || $this->_tpl_vars['admin']->id == 1): ?>checked<?php endif; ?> <?php if ($this->_tpl_vars['admin']->id == 1): ?>disabled<?php endif; ?> /><?php echo $this->_tpl_vars['controller']['name']; ?>
</li>
				<?php endforeach; endif; unset($_from); ?>
			</ul>
		 </p>
	</div>
 <div><p><input style="width:130px;" type="button" value="   Confirmer" class="trimite" onclick="sendadd();" <?php if ($this->_tpl_vars['disabled'] == 1): ?> disabled="disabled" <?php endif; ?>/> </p></div>

</fieldset>
</form>
</div>
</div>

    </div>
  </div>
      <div class="spacer"></div>
      