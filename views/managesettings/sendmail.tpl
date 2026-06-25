<script type="text/javascript" src="js/ckeditor/ckeditor.js"></script>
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
<script type="text/javascript">
function changetypemail(a)
{ 
var x = a.selectedIndex;
var opt=a.options[a.selectedIndex];

var url = "{/literal}{$updateurl}{literal}&typemail="+ document.getElementById('frmsend').typemail.value +"&rdv="+ document.getElementById('frmsend').rdv.value;
var requeteHttp;
   if (window.XMLHttpRequest)
   {         
    requeteHttp=new XMLHttpRequest();
     }
	 else
	 {
	   requeteHttp=new ActiveXObject("Microsoft.XMLHTTP");
	    }


if (requeteHttp==null)
{
alert("Impossible d'utiliser Ajax sur ce navigateur");
}
else
{
requeteHttp.open('POST',url,false);
requeteHttp.send(null);
if (requeteHttp.readyState==4   )
{ 
if (requeteHttp.status==200)
{ 
 
  var myName = document.getElementById("divtype_mail");

 myName.innerHTML = "<pre>" + requeteHttp.responseText + "</pre>";
 var hed=CKEDITOR.instances['content_'+opt.value];
 if(hed)
 {
	CKEDITOR.remove(hed); 
 }
CKEDITOR.replace( 'content_'+opt.value);
	//myName.innerHTML = requeteHttp.responseText;

}
else
{
alert("La requête ne s'est pas correctement exécutée");
}
}
}
return;
}

function writedivtype_mail(texte)
	{
		document.getElementById('divtype_mail').innerHTML = '';

		document.getElementById('divtype_mail').innerHTML = texte;
		
	}

</script>
{/literal}

<h1>{$rendezvou->identite} : {$rendezvou->name_respensable}(  {$rendezvou->mail})</h1>
<form method="post" action="" name="frmsend" id="frmsend">
<input type="hidden" name="action" value="dosendmail" />
<input type="hidden" name="rdv" value="{$rendezvou->id}" />


<hr />
<ul>
        <li>
		<label>Type mail</label>
	              <select name="typemail" id="typemail" style="border: 1px solid rgb(153, 153, 153); background-color: rgb(255, 255, 255); font-size: 11px; width: 200px;" onchange="changetypemail(this);">
                      <option value="0">Sélectionnez un type de mail</option>
                        {foreach from=$mail_templates key=id item=mail_templates}
                       
                        <option value="{$mail_templates.id}" {if $mail_templates eq  $id}selected{/if}>{$mail_templates.title}</option>
                        
                        {/foreach}                       
                      
                      
                    
                    </select>
	</li>
 <div id="divtype_mail">
 
	 </div>
	<li>
		<input type="button" value="Retour" onclick="window.location='{$urlretourbtn}'" class="inapoi" /><input type="submit" value="Envoyer" class="trimite" />
	</li>
   
</ul>
</form>
