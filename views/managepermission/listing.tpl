
 <table style=" margin-left: 0.5cm;">
 	<tr valign="top " style="color:red"class="bg_color"><th>Permission</th><th></th><th>Administrateur</th><th>Manager</th><th>Commercial</th><th>Assistant commercial</th></tr>
{foreach from=$res key=id item=cont}

<tr></tr>
 <tr class="bg_color"> 
	<form action="" method="post">
		<input type="hidden" name="action" value="listing">
		<input type="hidden" name="op" value="managepermission">
		<input type="hidden" name="update_controller" value="1">
		<input name="id_controller"type="hidden" value="{$cont.id}">
		<td><strong>{$cont.title}</strong></td>
		<td></td>
		<td><input name="controller_{$cont.id}_1" type="checkbox" value="1"{if $cont.admin==1}checked{/if} onclick="this.form.submit();"></td>
		<td><input name="controller_{$cont.id}_2" type="checkbox" value="1"{if $cont.manager==1}checked{/if} onclick="this.form.submit();"></td>
		<td><input name="controller_{$cont.id}_3" type="checkbox" value="1"{if $cont.commerc==1}checked{/if} onclick="this.form.submit();"></td>
		<td><input name="controller_{$cont.id}_4" type="checkbox" value="1"{if $cont.assiscommerc==1}checked{/if} onclick="this.form.submit();"></td>
	</form>
 </tr>


{foreach from=$cont.func key=key item=list}

<tr>
	<form action="" method="post">
	<input type="hidden" name="action" value="listing">
	<input type="hidden" name="op" value="managepermission">
	<input name="id_controller"type="hidden" value="{$cont.id}">
	<input name="id_funct"type="hidden" value="{$list.id}">
  <td>{$list.role}  </td>
  <td></td>
  <td><input name="check[1][]" type="checkbox" value="1"{if $list.admin==1}checked{/if} onclick="this.form.submit();"></td>
  <td><input name="check[2][]" type="checkbox" value="1"{if $list.manager==1}checked{/if} onclick="this.form.submit();"></td>
  <td><input name="check[3][]" type="checkbox" value="1"{if $list.commerc==1}checked{/if} onclick="this.form.submit();"></td>
    <td><input name="check[4][]" type="checkbox" value="1"{if $list.assiscommerc==1}checked{/if} onclick="this.form.submit();"></td>
</form>
</tr>


		{/foreach}
{if $cont.id==3}
<tr>
	<form action="" method="post">
	<input type="hidden" name="action" value="view_privaterdv">
	<input type="hidden" name="op" value="managepermission">
	<input name="id_controller"type="hidden" value="{$cont.id}">
	<input name="id_funct"type="hidden" value="{$list.id}">
  <td>Voir les clients priv&eacute;s  </td><td></td>
  {foreach from=$private key=key item=prv}
  {if $prv.id_type==1}
  <td>
  <input name="check[1][]" type="checkbox" value="1"{if $prv.has_access==1}checked{/if} onclick="this.form.submit();"></td>
 {elseif $prv.id_type==2}<td><input name="check[2][]" type="checkbox" value="1"{if $prv.has_access==1}checked{/if} onclick="this.form.submit();"></td>{elseif $prv.id_type==3}<td><input name="check[3][]" type="checkbox" value="1"{if $prv.has_access==1}checked{/if} onclick="this.form.submit();">
 </td>
 {elseif $prv.id_type==4}<td><input name="check[4][]" type="checkbox" value="1"{if $prv.has_access==1}checked{/if} onclick="this.form.submit();"></td>
 {/if}
{/foreach}

</form>
</tr>
{/if}
{/foreach}
 </table>