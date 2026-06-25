
<form action="action" method="post">
<input type="hidden" name="op" value="home" />
<input type="hidden" name="action" value="dologin" />
{if $smarty.request.err eq 1}<div style="color:#cc0000">Email ou mot de passe erron&eacute;</div>{/if}
<table width="399" border="0" cellpadding="5" cellspacing="0" style="margin-left: 225px;">
  <tr>
    <td colspan="2" align="center"><h1>Identifiez vous</h1></td>
    </tr>
  <tr>
    <td width="93" class="authentification" align="right">E-mail : </td>
    <td width="286"><input type="text" name="email" class="inp1" /></td>
  </tr>
  <tr>
    <td width="93" class="authentification" align="right">Mot de passe : </td>
    <td width="286"><input type="password" name="pass" class="inp1" /></td>
  </tr>
  <tr>
    <td width="93">&nbsp;</td>
    <td><span style="border-bottom: #ccc solid 1px;">
      <input type="submit" name="submit" value="OK" title="OK" class="butt" style="width: 35px;" />
    </span></td>
  </tr>
  <tr>
    <td colspan="2"><span class="authentification">
	<input name="radiobutton" type="radio" value="radiobutton" checked="checked" /> 
	M&eacute;moriser mon adresse de messagerie et mon mot de passe<br />
    <input name="radiobutton" type="radio" value="radiobutton" /> M&eacute;moriser uniquement mon adresse de messagerie<br />
	<input name="radiobutton" type="radio" value="radiobutton" /> Toujours me demander mon adresse et mon mot de passe<br /></span></td>
    </tr>
  <tr>
    <td colspan="2"><a href="motdepasseoublie.html" title="Mot de passe oublie ? " onfocus="this.blur()" class="lienlogin">Mot de passe oublie ?</a></td>
    </tr>
  <tr>
    <td colspan="2"><a href="enregistrer.html" title="Inscription" onfocus="this.blur()" class="lienlogin">Inscription</a></td>
    </tr>
</table>
</form>

