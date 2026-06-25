{if $admin_logged}
&nbsp;



<table width="90%">
<tr>
			<td ><h3>Bienvenue {$admin->username} </h3></td>
			<td  align="right"> <a href="#" onfocus="this.blur();" title="Gestion des D'où nous connaissez" onclick="window.location='{dispatcher->get_url op='adminlogin' action='logout'}'" style="color:#000033; text-align:right">Déconnexion</a></td>
		</tr>
		</table>





{/if}