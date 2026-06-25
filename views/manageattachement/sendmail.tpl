{literal}<script type="text/javascript" src="js/ckeditor/ckeditor.js"></script> {/literal}
<form method="post" action="" name="frmsend" id="frmsend" enctype="multipart/form-data">
<input type="hidden" name="action" value="dosendmail" />
<input type="hidden" name="id" value="{$rendezvou->id}" />
<h1>Email</h1>
<table>
 <tr>
	<td>	<label>De:</label></td>
	<td><input type="text"  name="from" style="width: 80%;" value="{$admin->email}"/></td>
</tr>
 <tr>
	<td>	<label>&Agrave;:</label></td>
	<td><input type="text" name="to" style="width:80%;" value="{if $contact.email}{$contact.email}{else}{$rendezvou->mail}{/if}"/></td>
</tr>
<tr>
	<td>	<label>CC:</label></td>
	<td><input type="text" name="cc" style="width:80%;" value="{$emails}{if $issuper !=1},{$admin->email}{/if}"/></td>
</tr>
   <tr>
	<td>	<label>Objet:</label></td>
	<td><input type="text" name="subject" style="width: 80%;" value="{$template.subject}"/></td>
</tr><tr>
	<td>	<label>Email:</label></td>
	<td><textarea name="mail_cont"  rows="20" cols="50">{$template.content}{$signature->signature}</textarea>
      <script type="text/javascript">
    {literal}CKEDITOR.replace( 'mail_cont'); {/literal}
   </script>
	</td>
</tr>
{if count($files)>0}
<tr><td>Les documents &agrave; joindre:</td><td>

 {foreach from=$files item=item}
 Les documents de {$item.groupe} <br />
 {foreach from=$item.files item=item1}
<input type="checkbox" name="file_{$item1.id}" value="{$item1.id}">{$item1.title}<br>
 {/foreach}
  {/foreach}
</td></tr>
{/if}
<tr><td>Autres documents:</td><td>
  <input type="file" name="my_file[]" multiple="multiple" value="" />
 
</td></tr>
<tr><td></td><td><input type="submit" value="Envoyer" class="trimite" /></td>
	
</tr>
</table>
</form>
</div>
