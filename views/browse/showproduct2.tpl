<script type="text/javascript">
{literal}
var attribut_values = new Array();
{/literal}
{foreach from=$images key=id item=image}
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

{/literal}
</script>
<script type="text/javascript">
{literal}
function document_onmousemove(event) 
{
          
			var zoom=4;
			var carre=100;
			var x; 
			var y;
			var navigateur=navigator.appName ;
			var ie = false; 
			if(navigateur == "Microsoft Internet Explorer") 
			{
			 ie = true; /*@cc_on ie = true; @*/
			}
       if (ie) 
	   {
	      var x1=560;
		  var x2=210;
		  var y1= 385;
		 var y2=85;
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
   document.getElementById("div_carre").style.visibility='hidden';
}
else
{
	document.getElementById("div_img_zoom").style.visibility='';
	
	document.getElementById("div_zom_text").style.visibility='hidden';
	document.getElementById("div_img_zoom").style.left=650+'px';
    document.getElementById("div_img_zoom").style.top=310+'px';
	
	document.getElementById("div_carre").style.visibility=''; 
  document.getElementById("div_carre").style.left=x-(carre/2)+'px';
   document.getElementById("div_carre").style.top=y-(carre/2)+'px';

   
	document.getElementById("imgage_big").style.top=(-(y)*zoom)+(350/2)+'px';
    document.getElementById("imgage_big").style.left=(-(x)*zoom)+(350/2)+'px';

}




}
{/literal}
</script>



<div  onmousemove="javascript:document_onmousemove(event);">
<div id="div_carre"   style=" width:100px;height:100px;overflow:hidden;position:absolute; visibility:hidden;top:0px;left:0px; border-style: solid;	border-color: #444;	border-width: 1px" >

</div>
<div id="div_img_zoom"   style="width:350px;height:350px;overflow:hidden;position:absolute; top:0px;left:0px;visibility:hidden;" >
<img id="imgage_big"   src="user_files/42167028L720.jpg" style="position:absolute" width="1400px" height="1400px" >
</div>
<table width="774" border="0" cellpadding="5" cellspacing="0" style="margin-left: 6px;">
<tr>
<td>
{foreach from=$path item=category}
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
<div class="detail_small">
{foreach from=$images key=id item=image}
<a href="javascript:void(0);" onclick="popup('{$smarty.const.C_URL_PHOTOS}{$image.picture}', '{$image.size[0]}', '{$image.size[1]}')" onmouseover="changeImage('{$image.id}')"><img src="{$smarty.const.C_URL_THUMBS_SMALL}/{$image.picture}" title="{if $image.alt}{$image.alt}{else}{$product->name}{/if}" border="0" /></a>
{/foreach}
</div></td>
</tr>
<tr>
<td>
<div class="detail_big">
<img src="{if count($images)}{$images[0].big}{else}images/noimagebig.jpg{/if}"  title="{$images[0].alt}" id="bigimage" style="vertical-align:middle; margin:0px; padding:0px;" />

</div>

</td>
<td valign="top">
<div id="div_zom_text"    >
<form action="action" method="post" onsubmit="return validate()">
<input type="hidden" name="op" value="browse" />
<input type="hidden" name="action" value="addtocart" />
<input type="hidden" name="id" value="{$product->id}" />
<input type="hidden" name="color" value="{$color_value}" />
<input type="hidden" name="color_id" value="{$color_id}" />
<input type="hidden" name="quantity" value="1" />


<table border="0" cellspacing="0" cellpadding="6" style="border: #bbb solid 1px;">
<tr>
<td><h2>Couleur</h2></td>
</tr>
<tr>
<td><input type="submit" name="Submit2232" value="" title="Vert" class="couleur_vert" /><input type="submit" name="Submit2232" value="" title="Brun" class="couleur_brun" /><input type="submit" name="Submit2232" value="" title="Noir" class="couleur_noir" /></td>
</tr>
<tr>
<td><h2>Taille</h2></td>
</tr>
<tr>
<td>
{foreach from=$attributs key=attribut item=value_ar}
{foreach from=$value_ar item=value}
<input type="submit" name="{$attribut|lower}" value="{$value.value}" title="{$value.id}" class="taille" />
{/foreach}
{/foreach}
</td>
</tr>
<tr>
<td>{$product->description}</td>
</tr>
<tr>
<td>
{if $product->promoprice}<span style="text-decoration:line-through;">{$product->price} &euro;</span> <span>{$product->promoprice} &euro;</span>{else}<span>{$product->price} &euro;{/if}</span>	
</td>
</tr>
<tr>
<td><input type="submit" name="Submit223" value="Ajouter au panier" title="Ajouter au panier" class="butt" style="width: 125px;" /></td>
</tr>
</table>

</form>
</div>
</td>
</tr>
<tr>
<td><span><strong>Deja vu</strong></span></td>
<td>&nbsp;</td>
</tr>
<tr>
<td colspan="2" align="center"><div id="deja_vu"><img src="images/produits/deja_vu.jpg" alt="deja_vu" /></div></td>
</tr>
</table>
</div>

