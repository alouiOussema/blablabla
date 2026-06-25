<div>
  <div id="maincontainer">    <div id="content">

    <h1 class="bid_1110 icon">Image Carrousel 3D</h1>

    <div id="content1">
	<form method="post" enctype="multipart/form-data">
	<input type="hidden" name="action" value="addimagecarrousel" />
	<input type="hidden" name="product_id" value="{$product->id}" />
	   {if $smarty.request.saved eq 1}<div class="message">Les modifications ont &eacute;t&eacute; sauvgard&eacute;es avec succ&egrave;s.</div>{/if}
      <fieldset>
      <div class="tip">Seulement les fichiers de type  Jpeg, Gif et Png de moins de 1024 ko.</div>
	  
	  <ul style="margin-top: 0px; width: 200px; padding: 2px;overflow: hidden; ">
	{foreach from=$images item=item}
		<li style="width: 180px; float: left; margin-top: 2px;">
			<img src="{$smarty.const.C_URL_THUMBS_SMALL}/{$item.img_carrousel}" style="float: left; border: solid 1px #ccc;" /> <a href="{dispatcher->get_url action='deleteimage' id=$item.id}" title="Supprimer"><img src="images/delete.png" border="0" style="float: left" /></a>
		</li>
		  <div>
      
      <label for="title">Légende:</label>
      {$item.legende}
     
      </div>
	{/foreach}
	</ul>
      <div>
      <label class="mandatory" for="media">Sélectionner une Image</label>
      <input type="file" id="media" name="file" />
      </div>

      <div>
      <label class="mandatory" for="media">Légende</label>
      <input name="legende" id="legende" type="text">
      <span>(facultatif)</span>
      </div>

      </fieldset>    <div id="action">
  
    <input value="Télécharger l'images" type="submit">
    </div>
    </form>
    </div>
      </div>
    </div>
</div>
 {$editor}