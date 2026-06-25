
 <table style=" margin-left: 0.5cm;">
 	<tr valign="top " style="color:red"class="bg_color"><th>Permission</th><th></th><th>Administrateur</th><th>Manager</th><th>Commercial</th></tr>
{foreach from=$res key=id item=cont}

<tr></tr>
 <tr class="bg_color">  <td><strong>{$cont.title}</strong></td></td></tr>


{foreach from=$cont.func key=key item=list}

<tr>
	<form action="" method="post">
	<input type="hidden" name="action" value="listing">
	<input type="hidden" name="op" value="managepermission">
	<input name="id_controller"type="hidden" value="{$cont.id}">
	<input name="id_funct"type="hidden" value="{$list.id}">
  <td>{$list.role}  </td><td></td><td><input name="check[1][]" type="checkbox" value="1"{if $list.admin==1}checked{/if} onclick="this.form.submit();"></td><td><input name="check[2][]" type="checkbox" value="1"{if $list.manager==1}checked{/if} onclick="this.form.submit();"></td><td><input name="check[3][]" type="checkbox" value="1"{if $list.commerc==1}checked{/if} onclick="this.form.submit();"></td><!--<td>  <input class="role-3" name="permissions[3][]" type="checkbox" value="edit_project" {if $list.has_access} checked {/if}/></td><td><input class="role-3" name="permissions[3][]" type="checkbox" value="edit_project" /></td><td><input class="role-3" name="permissions[3][]" type="checkbox" value="edit_project" /></td>-->
</form>
</tr>



		{/foreach}


{/foreach}
 </table>