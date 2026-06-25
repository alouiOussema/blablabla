
<script language="javascript">
{literal}

	function changeMedia(sel)
{
	document.ajoutermedia.file1.disabled = false;
	
	document.ajoutermedia.file.disabled = true;
}
function changeMediafile2(sel)
{
	document.ajoutermedia.file.disabled = false;
	
	document.ajoutermedia.file1.disabled = true;
}
	{/literal}
	</script>
<div>
  <div id="maincontainer">    <div id="content">

    <h1 class="bid_1110 icon">Animations</h1>

    <div id="content1">
	<form method="post" enctype="multipart/form-data" name="ajoutermedia">
	<input type="hidden" name="action" value="ajoutermedia" />
	<input type="hidden" name="id" value="{$product->id}" />
	   {if $smarty.request.saved eq 1}<div class="message">Les modifications ont &eacute;t&eacute; sauvgard&eacute;es avec succ&egrave;s.</div>{/if}
      <fieldset>
	  
     <div>	
	<input name="media" id="media"  value="1" type="radio"  onclick="changeMedia(this);" {if $product->type_media ==1} checked="checked" {/if} >
      <label class="mandatory" for="media">Vid&eacute;o (flv) </label>
      <input type="file" id="media" name="file1" {if $product->type_media ==2} disabled="disabled" {/if}/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
	  {if ($product->type_media ==1)}{if $product->media}
	  
	  <a href="#" onfocus="this.blur();" onclick="window.open('documents/{$product->media}', '',
		'width=1024,height=700,scrollbars=0,left=' +0 + ',top=' + 0+', resizable='+1)"  ><img src="images/logo-flash.jpg" width="25" height="25" />T&eacute;l&eacute;charger
		
		
		</a>{/if}{/if}
      </div>
	
	<div>
	  <input name="media" id="media"  value="2" type="radio"  onclick="changeMediafile2(this);" {if $product->type_media ==2} checked="checked" {/if} >
      <label class="mandatory" for="media">PowerPoint (pps) </label>
      <input type="file" id="media" name="file" {if $product->type_media ==1} disabled="disabled" {/if}/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
	  {if ($product->type_media ==2)}{if $product->media}
	  
	  <a href="#" onfocus="this.blur();" onclick="window.open('documents/{$product->media}', '',
		'width=1024,height=700,scrollbars=0,left=' +0 + ',top=' + 0+', resizable='+1)"  ><img src="images/powerpoint_logo.jpg" width="25" height="25" />T&eacute;l&eacute;charger</a>
		
	  
	  {/if}{/if}
      </div>

      </fieldset>    <div id="action">
  
    <input value="Uploader" type="submit">
    </div>
    </form>
    </div>
      </div>
  </div>
</div>
 {$editor}