<script type="text/javascript">
{literal}
var attribut_values = new Array();
{/literal}
{foreach from=$imag_menu key=id item=image}
attribut_values[{$image.id}] = '{$image.big}';
{/foreach}
{literal}

function changeImage(value_id)
{
	$('bigimage').src = attribut_values[value_id];
}

function validate()
{
	return true;
	if ($('quantity').value > {/literal}{$product->stock|default:'0'}{literal})
	{
		alert("Desole mais cette quantite n'est pas disponible");
		return false;
	}
	return true;
}


   	
	var displayWaitMessage=true;	// Display a please wait message while imag_menu are loading?
  	
   		
	var activeImage = false;
	var imageGalleryLeftPos = false;
	var imageGalleryWidth = false;
	var imageGalleryObj = false;
	var maxGalleryXPos = false;
	var slideSpeed = 0;
	var imageGalleryCaptions = new Array();
	function startSlide(e)
	{
		if(document.all)e = event;
		var id = this.id;
		this.getElementsByTagName('IMG')[0].src = 'images/' + this.id + '_over.png';	
		if(this.id=='arrow_right'){
			slideSpeedMultiply = Math.floor((e.clientX - this.offsetLeft) / 5);
			slideSpeed = -1*slideSpeedMultiply;
			slideSpeed = Math.max(-10,slideSpeed);
		}else{			
			slideSpeedMultiply = 10 - Math.floor((e.clientX - this.offsetLeft) / 5);
			slideSpeed = 1*slideSpeedMultiply;
			slideSpeed = Math.min(10,slideSpeed);
			if(slideSpeed<0)slideSpeed=10;
		}
	}
	
	function releaseSlide()
	{
		var id = this.id;
		this.getElementsByTagName('IMG')[0].src = 'images/' + this.id + '.png';
		slideSpeed=0;
	}
		
	function gallerySlide()
	{
		if(slideSpeed!=0){
			var leftPos = imageGalleryObj.offsetLeft;
			leftPos = leftPos/1 + slideSpeed;
			if(leftPos>maxGalleryXPos){
				leftPos = maxGalleryXPos;
				slideSpeed = 0;
				
			}
			if(leftPos<minGalleryXPos){
				leftPos = minGalleryXPos;
				slideSpeed=0;
			}
			
			imageGalleryObj.style.left = leftPos + 'px';
		}
		setTimeout('gallerySlide()',20);
		
	}
	
	function showImage()
	{
		if(activeImage){
			activeImage.style.filter = 'alpha(opacity=50)';	
			activeImage.style.opacity = 0.5;
		}	
		this.style.filter = 'alpha(opacity=100)';
		this.style.opacity = 1;	
		activeImage = this;	
	}
	
	function initSlideShow()
	{
		document.getElementById('arrow_left').onmousemove = startSlide;
		document.getElementById('arrow_left').onmouseout = releaseSlide;
		document.getElementById('arrow_right').onmousemove = startSlide;
		document.getElementById('arrow_right').onmouseout = releaseSlide;
		
		imageGalleryObj = document.getElementById('theImages');
		imageGalleryLeftPos = imageGalleryObj.offsetLeft;
		imageGalleryWidth = document.getElementById('galleryContainer').offsetWidth - 80;
		maxGalleryXPos = imageGalleryObj.offsetLeft; 
		minGalleryXPos = imageGalleryWidth - document.getElementById('slideEnd').offsetLeft;
		var slideshowImages = imageGalleryObj.getElementsByTagName('IMG');
		for(var no=0;no<slideshowImages.length;no++){
			slideshowImages[no].onmouseover = showImage;
		}
		
		var divs = imageGalleryObj.getElementsByTagName('DIV');
		for(var no=0;no<divs.length;no++){
			if(divs[no].className=='imageCaption')imageGalleryCaptions[imageGalleryCaptions.length] = divs[no].innerHTML;
		}
		gallerySlide();
	}
	
	function showPreview(imagePath,imagezoomPath,imageIndex){
	
		var subImages = document.getElementById('previewPane').getElementsByTagName('IMG');
		if(subImages.length==0){
			var img = document.createElement('IMG');
			document.getElementById('previewPane').appendChild(img);
		}else img = subImages[0];
		
		
		
		img.onload = function() {  };
		img.src = imagePath;
		
		var subImages_zoom = document.getElementById('div_img_zoom').getElementsByTagName('IMG');
		var  img_big = subImages_zoom[0];
		
		
		
		img_big.onload = function() {  };
		img_big.src = imagezoomPath;
		
	}
	function hideWaitMessageAndShowCaption(imageIndex)
	{
		document.getElementById('waitMessage').style.display='none';	
		document.getElementById('largeImageCaption').innerHTML = imageGalleryCaptions[imageIndex];
		document.getElementById('largeImageCaption').style.display='block';
		
	}
	window.onload = initSlideShow;

	
function document_onmousemove(event) 
{
          
			var zoom=3;
			var carre=100;
			
			var navigateur=navigator.appName ;
			var ie = false; 
			if(navigateur == "Microsoft Internet Explorer") 
			{
			 ie = true; /*@cc_on ie = true; @*/
			 
			}
			var scrOfX = 0, scrOfY = 0; 
		   if (typeof(window.pageYOffset) == 'number' ) { 
			  //Netscape compliant 
			  scrOfY = window.pageYOffset; 
			  scrOfX = window.pageXOffset; 
		   } else if (document.body && (document.body.scrollLeft || document.body.scrollTop)) { 
			  //DOM compliant 
			  scrOfY = document.body.scrollTop; 
			  scrOfX = document.body.scrollLeft; 
		   } else if ( (document.documentElement.scrollLeft || document.documentElement.scrollTop)) { 
			  //IE6 standards compliant mode 
			  scrOfY = document.documentElement.scrollTop; 
			  scrOfX = document.documentElement.scrollLeft; 
		   } 

			   if (ie) 
			   {
						  var x1=350;
						  var x2=0;
						  var y1= 300;
						   var y2=0;
						   x=event.x+document.body.scrollLeft;
         y=event.y+document.body.scrollTop;
				}
				else    
					{
								  var x1=560;
							      var x2=210;
							       var y1= 610;
							       var y2=310;
								   
							 		x=event.pageX;
									  y=event.pageY;
					 }

if( x >x1 || x<x2 || y>y1||y<y2)
{

   
   document.getElementById("div_zom_text").style.visibility='';
   document.getElementById("div_img_zoom").style.visibility='hidden';
   document.getElementById("div_carre").style.display='none';
}
else
{
	document.getElementById("div_img_zoom").style.visibility='';
	document.getElementById("div_carre").style.display=''; 
	document.getElementById("div_zom_text").style.visibility='hidden';
	document.getElementById("div_img_zoom").style.left=590+'px';
    document.getElementById("div_img_zoom").style.top=283+'px';
	  if (ie) 
	 {
    document.getElementById("div_carre").style.left=(x)-(carre/2)+'px';
    document.getElementById("div_carre").style.top=(y)-(carre/2)+'px';
		document.getElementById("imgage_big").style.top=(-(y)*zoom)+(300/2)+'px';
    document.getElementById("imgage_big").style.left=(-(x)*zoom)+(350/2)+'px';
 }
	else
	{
	 document.getElementById("div_carre").style.left=(x-x2)-(carre/2)+'px';
    document.getElementById("div_carre").style.top=(y-y2)-(carre/2)+'px';
		document.getElementById("imgage_big").style.top=(-(y-y2)*zoom)+(300/2)+'px';
    document.getElementById("imgage_big").style.left=(-(x-x2)*zoom)+(350/2)+'px';
	
	}
	//document.getElementById("imgage_big").style.top=(-(y)*zoom)+(300/2)+'px';
   // document.getElementById("imgage_big").style.left=(-(x)*zoom)+(350/2)+'px';


}




}
{/literal}
	</script>
<form action="action" method="post" onsubmit="return validate()">
<input type="hidden" name="op" value="browse" />
<input type="hidden" name="action" value="addtocart" />
<input type="hidden" name="id" value="{$product->id}" />
<input type="hidden" name="color" value="{$color_value}" />
<input type="hidden" name="color_id" value="{$color_id}" />
<input type="hidden" name="quantity" value="1" />
	
<div id="div_img_zoom"   style="width:350px;height:300px;overflow:hidden;position:absolute; top:0px;left:0px;  visibility:hidden;border-style: solid;
	border-color: #444;
	border-width: 1px; " >
<img id="imgage_big"   src="{$lastseenimagezoom}" style="position:absolute" width="1050px" height="900px" >
</div>
<div  onmousemove="javascript:document_onmousemove(event);">
{if $ln eq fr}
<table width="774" border="0" cellpadding="5" cellspacing="0" style="margin-left: 6px;" >
  <tr>
    <td>{foreach from=$path item=category}
<a href="{dispatcher->get_friendly_url type='category' id=$category->id}">{$category->name}</a> :
{/foreach} &raquo; <span>{$product->name}</span></td>
	</tr>
</table>


<table width="774" border="0" cellpadding="5" cellspacing="0" style="margin: 10px 0px 0px 6px;">
  <tr>
    <td colspan="2"><h1>{$product->name} {if $color}- {$color}{/if}</h1></td>
    </tr>
  <tr>
    <td colspan="2">
	<div class="detail_small"> {foreach from=$images key=id item=image} <img src="{$smarty.const.C_URL_THUMBS_SMALL}/{$image.picture}" title="{if $image.alt}{$image.alt}{else}{$product->name}{/if}" border="0" onMouseMove="showPreview('{$image.big}','{$image.big_zoom}','1');return false" />{/foreach} </div>	  </td>
    </tr>
  <tr>
    <td width="433" >

	<div class="detail_big" >
	 <div id="dhtmlgoodies_slideshow" >
        <div id="previewPane"  >
		<div id="div_carre"   style="width:100px;height:100px;overflow:hidden;position:absolute; display:none; border-style: solid;
	border-color: #444;
	border-width: 1px;" >

</div>
		<img src="{$lastseenimagebig}" />
     </div>
	 </div>
	</div> 

</td>
	
    <td width="321" valign="top">
<div id="div_zom_text"   style="width:350px;height:350px;"  >
<table border="0" cellspacing="0" cellpadding="6" style="border: #bbb solid 1px;">
{foreach from=$attributs key=attribut item=value_ar}

    {if count($value_ar)}
      <tr>
        <td><h2>{$value_ar.name}</h2></td>
      </tr>
      <tr>
        <td>
		{if $value_ar.name neq Couleurs}
		      {foreach from=$value_ar.values  item=value}
			  {if $value.selected}
			  
	<input type="button" name="Submit22322" value="{$value.value}" title="{$value.value}" class="taille" />

	{/if}
			    {/foreach}
				{else}		
						  {foreach from=$value_ar.values  item=value}
						   {if $value.selected}
<input  type="button" name="Submit2232"  onclick="document.location='{$urlhome}{dispatcher->get_friendly_url type='product' id=$product->id  orderby=$value.id}';" title="{$value.value}" style="margin: 0px 6px 0px 0px;	padding: 0px;	width: 20px;	height: 20px;	background:#{$value.value};	border: 0px;	cursor: pointer;	float: left"/>	{/if}
	  {/foreach}
			{/if}	
		
		</td>
      </tr>
	  {/if}
     {/foreach}
 
    
      <tr>
        <td>
		
		{$product->description}		  </td>
      </tr>
      <tr>
        <td>{if $product->promoprice}<span style="text-decoration:line-through;">{$product->price} &euro;</span> <span>{$product->promoprice} &euro;</span>{else}<span>{$product->price} &euro;{/if}</span></td>
      </tr>
      <tr>
        <td><input type="submit" name="Submit223" value="Ajouter au panier" title="Ajouter au panier" class="butt" style="width: 125px;" /></td>
      </tr>
    </table>
	
	
	
	</div>
	
	
	
	</td>
  </tr>
  <tr>
    <td><span><strong>Deja vu</strong></span></td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td colspan="2" align="center"><div id="deja_vu">
	<table width="659">
	<tr height="87">
	<td width="100%" valign="top">
	
	
        <div id="galleryContainer" >
          <div id="arrow_left"><img src="images/arrow_left.png" /></div>
          <div id="arrow_right"> <img src="images/arrow_right.png" /></div>
          <div id="theImages" >
            <!-- Thumbnails -->
            {foreach from=$lastseens key=id item=lastseen}
			
			
			<a href="{dispatcher->get_friendly_url type='product' id=$lastseen.id }" title="{$lastseen.name}" onfocus="this.blur()">
			
			<img src="{$lastseen.image}"  style=" margin: 1px;	padding: 0px;	border-style: solid;	border-color: #bbb;	border-width: 1px;	width: 87px;	height: 87px"/> </a>
			
			{/foreach}
            <!-- End thumbnails -->
            <!-- Image captions -->
           {foreach from=$lastseens key=id item=lastseen}
            
			<div class="imageCaption">&nbsp; &nbsp; &nbsp;</div>
            {/foreach}
            <!-- End image captions -->
            <div id="slideEnd">&nbsp; &nbsp;</div>
			</div>	
			
			
			
			
			</td>
	</tr>
	</table>	</td>
    </tr>
</table>


{else}
<table width="774" border="0" cellpadding="5" cellspacing="0" style="margin-left: 6px;" >
  <tr>
    <td>{foreach from=$path item=category}
<a href="{dispatcher->get_friendly_url type='category' id=$category->id}">{$category->name_en}</a> :
{/foreach} &raquo; <span>{$product->name_en}</span></td>
	</tr>
</table>


<table width="774" border="0" cellpadding="5" cellspacing="0" style="margin: 10px 0px 0px 6px;">
  <tr>
    <td colspan="2"><h1>{$product->name_en} {if $color}- {$color}{/if}</h1></td>
    </tr>
  <tr>
    <td colspan="2">
	<div class="detail_small"> {foreach from=$images key=id item=image} <img src="{$smarty.const.C_URL_THUMBS_SMALL}/{$image.picture}" title="{if $image.alt}{$image.alt}{else}{$product->name}{/if}" border="0" onMouseMove="showPreview('{$image.big}','{$image.big_zoom}','1');return false" />{/foreach} </div>	  </td>
    </tr>
  <tr>
    <td width="433" >

	<div class="detail_big" >
	 <div id="dhtmlgoodies_slideshow" >
        <div id="previewPane"  >
		<div id="div_carre"   style="width:100px;height:100px;overflow:hidden;position:absolute; display:none; border-style: solid;
	border-color: #444;
	border-width: 1px;" >

</div>
		<img src="{$lastseenimagebig}" />
     </div>
	 </div>
	</div> 

</td>
	
    <td width="321" valign="top">
<div id="div_zom_text"   style="width:350px;height:350px;"  >
<table border="0" cellspacing="0" cellpadding="6" style="border: #bbb solid 1px;">
{foreach from=$attributs key=attribut item=value_ar}

    {if count($value_ar)}
      <tr>
        <td><h2>{if $value_ar.name eq Tailles}Sizes {else} Colors{/if}</h2></td>
      </tr>
      <tr>
        <td>
		{if $value_ar.name neq Couleurs}
		      {foreach from=$value_ar.values  item=value}
			  {if $value.selected}
			  
	<input type="button" name="Submit22322" value="{$value.value}" title="{$value.value}" class="taille" />

	{/if}
			    {/foreach}
				{else}		
						  {foreach from=$value_ar.values  item=value}
						   {if $value.selected}
<input  type="button" name="Submit2232"  onclick="document.location='{$urlhome}{dispatcher->get_friendly_url type='product' id=$product->id  orderby=$value.id}';" title="{$value.value}" style="margin: 0px 6px 0px 0px;	padding: 0px;	width: 20px;	height: 20px;	background:#{$value.value};	border: 0px;	cursor: pointer;	float: left"/>	{/if}
	  {/foreach}
			{/if}	
		
		</td>
      </tr>
	  {/if}
     {/foreach}
 
    
      <tr>
        <td>
		
		{$product->description_en}		  </td>
      </tr>
      <tr>
        <td>{if $product->promoprice}<span style="text-decoration:line-through;">{$product->price} &euro;</span> <span>{$product->promoprice} &euro;</span>{else}<span>{$product->price} &euro;{/if}</span></td>
      </tr>
      <tr>
        <td><input type="submit" name="Submit223" value="Add to the basket" title="Add to the basket" class="butt" style="width: 125px;" /></td>
      </tr>
    </table>
	
	
	
	</div>
	
	
	
	</td>
  </tr>
  <tr>
    <td><span><strong>Already seen</strong></span></td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td colspan="2" align="center"><div id="deja_vu">
	<table width="659">
	<tr height="87">
	<td width="100%" valign="top">
	
	
        <div id="galleryContainer" >
          <div id="arrow_left"><img src="images/arrow_left.png" /></div>
          <div id="arrow_right"> <img src="images/arrow_right.png" /></div>
          <div id="theImages" >
            <!-- Thumbnails -->
            {foreach from=$lastseens key=id item=lastseen}
			
			
			<a href="{dispatcher->get_friendly_url type='product' id=$lastseen.id }" title="{$lastseen.name}" onfocus="this.blur()">
			
			<img src="{$lastseen.image}"  style=" margin: 1px;	padding: 0px;	border-style: solid;	border-color: #bbb;	border-width: 1px;	width: 87px;	height: 87px"/> </a>
			
			{/foreach}
            <!-- End thumbnails -->
            <!-- Image captions -->
           {foreach from=$lastseens key=id item=lastseen}
            
			<div class="imageCaption">&nbsp; &nbsp; &nbsp;</div>
            {/foreach}
            <!-- End image captions -->
            <div id="slideEnd">&nbsp; &nbsp;</div>
			</div>	
			
			
			
			
			</td>
	</tr>
	</table>	</td>
    </tr>
</table>

{/if}
</div>
</form>