<script type="text/javascript">
{literal}

	function sendadd() 
{
		var name = document.f1.name.value;
		
		var des_long = document.f1.des_long.value;
		var file =  document.f1.file.value;
		
		var couriel =  document.f1.couriel.value;
		var telephone =  document.f1.telephone.value;
		var cellulaire =  document.f1.cellulaire.value;
		
		var username =  document.f1.username.value;
		var pass =  document.f1.pass.value;
		var id =  document.f1.id.value;
		if(id)
	var url = '{/literal}{$updateur4}{literal}' + "&name=" + name+  "&des_long=" + des_long+ "&file=" +file+ "&couriel=" +couriel+ "&telephone=" +telephone+ "&cellulaire=" +cellulaire+ "&username=" +username+ "&pass=" +pass+ "&id=" +id;
else
var url = '{/literal}{$updateur5}{literal}' + "&name=" + name+  "&des_long=" + des_long+ "&file=" +file+ "&couriel=" +couriel+ "&telephone=" +telephone+ "&cellulaire=" +cellulaire+ "&username=" +username+ "&pass=" +pass;
	new Ajax.Request(url,
	{
		method: 'get',
		onComplete: function(transport)
		 {
			if (transport.responseText ==1) 
			{
				document.f1.submit();
				
				
			} 
			else 
			{
		
				document.getElementById('erreur').innerHTML =transport.responseText;
				document.location='#erreur';
			}
		}
	}
	);
}
	
	
{/literal}
</script>
{$dateselectorjs}
<div>
  <div id="maincontainer">    <div id="content">
<div id="erreur" align="center" ></div>
    <h1 class="bid_1110 icon">Vendeur </h1>

    <div id="content1">

{if $smarty.request.saved eq 1}<div class="message">Les modifications ont été sauvgardées avec succès.</div>{/if}
    <form method="post" enctype="multipart/form-data" action=""  id="f1" name="f1">
<input type="hidden" name="action" value="doedit" />
<input type="hidden" name="id" value="{$product->id}" />
   
    <fieldset class="long">
    
   


   

    <div>
    
    <label for="title" class="mandatory">Raison Social</label><span><br>
    
    <input id="name" name="name" value="{$product->name}" size="64"  style="width: 450px;"  type="text">
    
    </span>
	
	</div>


   
<div>
    <label for="subtitle" class="mandatory">E-mail</label>
    <input id="couriel" name="couriel" value="{$product->couriel}" size="80" style="width: 250px;" type="text" >
    </div> 
    
    
	<div>
	{ if $product->logo }
	<img src="user_files/thumbs_s/{$product->logo}" style="float: left; border: solid 1px #ccc;" /><br />
	{ /if }
      </div>

	<div>
      <label class="mandatory" for="media">Logo</label>
      <input type="file" id="media" name="file" />
      </div>
	
	<div>
    <label for="subtitle" class="mandatory">Téléphone</label>

    <input id="telephone" name="telephone" value="{$product->telephone}" size="80" style="width: 250px;" type="text" >
    </div>
	<div>
    <label for="subtitle" class="mandatory">Fax</label>
    <input id="cellulaire" name="cellulaire" value="{$product->cellulaire}" size="80" style="width: 250px;" type="text" >
    </div> 
     
   
	
		<div>
    
    <label for="description" class="mandatory">Adresse</label>
  <textarea name="des_long" >{$product->des_long}</textarea>
    </div>   
	
	 <div>
		<label for="source_detail" class="mandatory">login: </label>
		<input type="text" name="username" value="{$admin->username}" />
 </div>
	 <div>
		<label for="source_detail" class="mandatory">Mot de passe: </label>
		<input type="password" name="pass" value="{$admin->pass}" />
	 </div>

	
	
	
	
	
	
        <br />

    
    <div id="action">
    <input name="publish" value="Enregistrer et publier" class="main" type="button" onclick="sendadd();">

    <input value="Retour" onclick="window.location='{dispatcher->get_url action='listing'}'" type="button">
    </div>
	
	</form>
    </div>
      </div>
    </div>
</div>
 {$editor}