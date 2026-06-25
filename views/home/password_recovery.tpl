
{if $ln eq fr}
<form method="post">
<input type="hidden" name="op" value="home" />
<input type="hidden" name="action" value="dopassrecovery" />
{if $smarty.request.err eq 1}<div style="colro:#cc0000">L'adresse email est invalide</div>{/if}
<table width="400" border="0" cellpadding="5" cellspacing="0" style="margin-left: 190px;">
  <tr>
    <td colspan="2" align="center"><h1>Mot de passe oublie ? </h1></td>
    </tr>
  <tr>
    <td colspan="2"><span><strong>&nbsp;</strong></span></td>
    </tr>
  <tr>
    <td><span>Adresse email : :</span></td>
    <td>  <input type="text" name="email" class="imp3" /></td>
  </tr>   <tr><td>&nbsp;</td></tr>
 
  
    <tr><td>&nbsp;</td></tr>
   <tr>
    <td><span>&nbsp;</span></td>
    <td><input type="submit" name="Submit" value="Envoyer" title="Envoyer" class="butt" style="width: 90px;" /></td>
  </tr> 
   
  </table>

</form>
{else}
<form method="post">
<input type="hidden" name="op" value="home" />
<input type="hidden" name="action" value="dopassrecovery" />
{if $smarty.request.err eq 1}<div style="colro:#cc0000">The address email is a disabled person</div>{/if}
<table width="400" border="0" cellpadding="5" cellspacing="0" style="margin-left: 190px;">
  <tr>
    <td colspan="2" align="center"><h1>Forgotten password  ? </h1></td>
    </tr>
  <tr>
    <td colspan="2"><span><strong>&nbsp;</strong></span></td>
    </tr>
  <tr>
    <td><span>&nbsp; &nbsp; email : </span></td>
    <td>  <input type="text" name="email" class="imp3" /></td>
  </tr>   <tr><td>&nbsp;</td></tr>
 
  
    <tr><td>&nbsp;</td></tr>
   <tr>
    <td><span>&nbsp;</span></td>
    <td><input type="submit" name="Submit" value="Send" title="Send" class="butt" style="width: 90px;" /></td>
  </tr> 
   
  </table>

</form>
{/if}