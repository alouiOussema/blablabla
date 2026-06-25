{literal}

<script type="text/javascript">
function getRequeteHttp()
{
var requeteHttp;
if (window.XMLHttpRequest)
{ // Mozilla
requeteHttp=new XMLHttpRequest();
if (requeteHttp.overrideMimeType)
{ // problème firefox
requeteHttp.overrideMimeType('text/xml');
}
}
else
{
if (window.ActiveXObject)
{ // C'est Internet explorer < IE7
try
{
requeteHttp=new ActiveXObject("Msxml2.XMLHTTP");
}
catch(e)
{
try
{
requeteHttp=new ActiveXObject("Microsoft.XMLHTTP");
}
catch(e)
{
requeteHttp=null;
}
}

}
}
return requeteHttp;
}
</script>

{/literal}

<h1>Liste Numéro {$user->id} : {$user->name} </h1>
<form method="post" action="" name="frmsend" id="frmsend">
<input type="hidden" name="action" value="dosendwithmail" />
<input type="hidden" name="user" value="{$user->id}" />


<hr />
<ul>
        <li>
		<label>Email</label>
		<input type="text" name="email"   />
	      
	</li>
 <div id="divtype_mail" >
  <li>
		<label>Objet</label>
	<input type="text" name="subject"   />
	</li>
  
	<li>
		<label>Votre Email</label>
	<textarea name="content" cols="50" rows="20"></textarea>
	</li>
	 </div>
	<li>
		<input type="button" value="Retour" class="inapoi" onclick="window.location='{dispatcher->get_url action='view' id=$user->id}'" /><input type="submit" value="Envoyer" class="trimite" />
	</li>
   
</ul>
</form>
{$editor}