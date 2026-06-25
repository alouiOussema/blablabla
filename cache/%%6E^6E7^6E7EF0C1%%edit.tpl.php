<?php /* Smarty version 2.6.31, created on 2026-06-09 11:07:10
         compiled from managemails/edit.tpl */ ?>
<script type="text/javascript" src="js/ckeditor/ckeditor.js"></script>
<h1>Les templates des emails automatiques</h1>
<h3>Editer template</h3>
<hr/>
<form method="post"  action="">
<input type="hidden" name="action" value="doedit" />
<input type="hidden" name="id" value="<?php echo $this->_tpl_vars['mailtpl']->id; ?>
" />
<?php if ($_REQUEST['saved'] == 1): ?><div class="message">Les modifications ont été sauvgardées avec succès.</div><?php endif; ?>
<div>

</div>
<ul>
	<li>
		<label>Titre</label>
		<input type="text" name="title" style="width: 20%;" value="<?php echo $this->_tpl_vars['mailtpl']->title; ?>
" />
	</li>
	<li>
		<label>Sujet</label>
		<input type="text" name="subject"  style="width: 20%;"  value="<?php echo $this->_tpl_vars['mailtpl']->subject; ?>
" />
	</li>
	<li>
		<label>Template</label>
		</br>
		<br />
		<textarea name="content1"><?php echo $this->_tpl_vars['mailtpl']->content; ?>
</textarea>
		 <script type="text/javascript">
          <?php echo 'CKEDITOR.replace( \'content1\'); '; ?>

		  </script>
		
	</li>	
	<li >
     <label for="subtitle" class="mandatory">Groupe </label>
        <select id="group" name="groupe" >
		 
     <?php $_from = $this->_tpl_vars['groupes']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['group']):
?>
	 <?php if ($this->_tpl_vars['group']['selected']): ?>
	  <option value="<?php echo $this->_tpl_vars['group']['id']; ?>
" <?php if ($this->_tpl_vars['group']['id'] == $this->_tpl_vars['mailtpl']->groupe): ?> selected="selected"<?php endif; ?>><?php echo $this->_tpl_vars['group']['name']; ?>
</option>
	  <?php endif; ?>
    <?php endforeach; endif; unset($_from); ?>
      </select>
     
	</li>
	<li >
     <label for="subtitle" class="mandatory">Type </label>
        <select id="type" name="type" >
		 
     <?php $_from = $this->_tpl_vars['types']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['type']):
?>
	  <option value="<?php echo $this->_tpl_vars['type']['id']; ?>
" <?php if ($this->_tpl_vars['type']['id'] == $this->_tpl_vars['mailtpl']->type): ?> selected="selected"<?php endif; ?>><?php echo $this->_tpl_vars['type']['name']; ?>
</option>
    <?php endforeach; endif; unset($_from); ?>
      </select>
     
	</li>
	<li>
		<input type="button" value="Retour" class="inapoi" onclick="window.location='<?php echo $this->_reg_objects['dispatcher'][0]->get_url(array('action' => 'listing'), $this);?>
'" /><input type="submit" value="Envoyer" class="trimite" />
	</li>
</ul>
</form>