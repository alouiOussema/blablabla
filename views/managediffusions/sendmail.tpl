{literal}
<script>
	function change(a)
	{
		var x = a.selectedIndex;
		{/literal}
			{foreach from=$mails key=i item=mail}
		{literal}
		var index = {/literal}{$i}{literal} + 1;
		document.getElementById("mail_"+index).style.display="none";
		{/literal}
			{/foreach}
		{literal}
		document.getElementById("mail_"+x).style.display="block";
	}
</script>{/literal}
<script type="text/javascript" src="js/ckeditor/ckeditor.js"></script>
<h1> {if $allsend == 1}Clients: {$emails} {else}Client: {$diffusion->nom} -  {$diffusion->company} :  {$diffusion->email}{/if}</h1>
{if $mails|@count>1}<br><br>
<label for="mail" style="width: 70px;">Email </label>
        <select id="mail" name="mail" onchange="change(this)" >
		 <option value="0" >Selectionner un email </option>
     {foreach from=$mails key=i item=mail}
	  <option value="{$i+1}" >{$mail.subject}</option>
    {/foreach}
      </select>{/if}
	  <hr /><br><br>
<div id="mail_0" >
</div>
{assign var='i' value=0}
{foreach from=$mails  item=mail}
 {assign var='i' value=$i+1}
<div id="mail_{$i}" {if $mails|@count>1} style="display:none;"{/if}>
<form method="post" action="" name="frmsend" id="frmsend">
<input type="hidden" name="action" value="dosendmail" />
<input type="hidden" name="id" value="{$diffusion->id}" />
<input type="hidden" name="usrs" value="{$usrs}" />
<input type="hidden" name="groupe" value="{$mail.groupe}" />
<input type="hidden" name="tpl" value="{$mail.id}" />
<ul>
   <li>
		<label>Objet</label>
	<input type="text" name="subject" style="width: 20%;" value="{$mail.subject}"/>
	</li>
  
	<li>
		<label>Votre Email</label>
</br>
		<br />
	<textarea name="content_{$mail.id}">{$mail.content}</textarea>
		 <script type="text/javascript">
          {literal}CKEDITOR.replace( 'content_{/literal}{$mail.id}{literal}'); {/literal}
		  </script>
	</li>
	<li>
	<input type="submit" value="Envoyer" class="trimite" />
	</li>
   
</ul>
</form>
</div>
{/foreach}
