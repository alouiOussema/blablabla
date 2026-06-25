<?php /* Smarty version 2.6.31, created on 2026-06-11 13:48:19
         compiled from adminlogin/form.tpl */ ?>
  <div id="login-form">
<form method="post" action="">
<input type="hidden" name="action" value="process" />
	<?php if ($_REQUEST['err'] == 1): ?>
		<div class="error">Utilisateur ou mot de passe erroné</div>
		<?php endif; ?>
<table>
<tbody><tr>
    <td align="right"><label for="username">Identifiant:</label></td>
    <td align="left"><p><input type="text" name="user" /></p></td>
</tr>
<tr>
    <td align="right"><label for="password">Mot de passe:</label></td>
    <td align="left"><input type="password" name="pass" /></td>
</tr>
<tr>
    <td></td>
    <td align="left">
        
    </td>
</tr>
<tr>
    <td align="left">
        
        
    </td>
    <td align="right">
        <input name="login" value="Connexion »" type="submit">
    </td>
</tr>
</tbody></table>
<script type="text/javascript">
//<![CDATA[
Form.Element.focus('user');
//]]>
</script>
</form>




</div>