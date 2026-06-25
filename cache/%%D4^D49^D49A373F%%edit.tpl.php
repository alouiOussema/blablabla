<?php /* Smarty version 2.6.31, created on 2026-06-09 09:50:33
         compiled from managerdvlists/edit.tpl */ ?>
<h1>Les listes </h1>
<h3>Editer Liste</h3>
<hr/>
<form method="post"  action="">
<input type="hidden" name="action" value="doedit" />
<input type="hidden" name="id" value="<?php echo $this->_tpl_vars['userlist']->id; ?>
" />
<?php if ($_REQUEST['saved'] == 1): ?><div class="message">Les modifications ont été sauvgardées avec succès.</div><?php endif; ?>
<ul>
	<li>
		<label>Nom</label>
		<input name="name" id="name" value="<?php echo $this->_tpl_vars['userlist']->name; ?>
" type="text" />
	</li>	
	<li>
		<input type="button" value="Retour" onclick="window.location='<?php echo $this->_tpl_vars['urlretourbtn']; ?>
'" class="inapoi" /><input type="submit" value="Envoyer" class="trimite" />
	</li>
</ul>
</form>