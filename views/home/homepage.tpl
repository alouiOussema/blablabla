  <div style="margin-left:250px; ">
  <div><span>Incubation </span></div> 
<!-- Start Carrousel -->
            <div id="carrousel2"><a href="http://www.macromedia.com/go/getflashplayer">Télécharger  Flash Player</a> pour visualiser cette animation .  		<br />
            <a href="http://www.ordiax.ca">Ordiax</a><br />
            <script type="text/javascript"> {literal} 				var s1 = new SWFObject("fla/main.swf","single","300","170","8");  				s1.addParam("scale", "noscale");  				s1.addParam("bgcolor", "#cccccc");  
				s1.addParam("wmode", "transparent"); 
				
				
								s1.addParam("quality", "high");  				s1.addParam("FlashVars", "xmlFile=xml/content_incubation.xml");  				s1.write("carrousel2");  {/literal}
			</script></div>
            <!-- End Carrousel -->

</div>

 <!--right--> 
 <div class="right1">

 <div  style="margin-left:0px;">
				<span>Post - Incubation </span>
				</div>
<!-- Start Carrousel -->
            <div id="carrousel3"><a href="http://www.macromedia.com/go/getflashplayer">Télécharger  Flash Player</a> pour visualiser cette animation .  		<br />
            <a href="http://www.ordiax.ca">Ordiax</a><br />
            <script type="text/javascript"> {literal} 				var s1 = new SWFObject("fla/main.swf","single","270","170","8");  				s1.addParam("scale", "noscale");  
				s1.addParam("wmode", "transparent"); 
								s1.addParam("bgcolor", "#cccccc");  				s1.addParam("quality", "high");  				s1.addParam("FlashVars", "xmlFile=xml/content_postincubation.xml");  				s1.write("carrousel3");  {/literal}
			</script></div>
            <!-- End Carrousel -->

 


 

 </div> 
<!--left-->
 <div class="left1">

 <div  style="margin-left:0px;"><span>Pré-incubation</span></div>
<!-- Start Carrousel -->
            <div id="carrousel"><a href="http://www.macromedia.com/go/getflashplayer">Télécharger  Flash Player</a> pour visualiser cette animation .  		<br />
            <a href="http://www.ordiax.ca">Ordiax</a><br />
            <script type="text/javascript"> {literal} 				var s1 = new SWFObject("fla/main.swf","single","300","170","8");  				s1.addParam("scale", "noscale");  
				s1.addParam("wmode", "transparent"); 				s1.addParam("bgcolor", "#cccccc");  				s1.addParam("quality", "high");  				s1.addParam("FlashVars", "xmlFile=xml/content_preincubation.xml");  				s1.write("carrousel");  {/literal}
			</script></div>
            <!-- End Carrousel -->

  </div>
  
  
  <script type="text/javascript">

 {literal} 	

function ajax_write(url){



	if(window.XMLHttpRequest){	
		xmlhttp2=new XMLHttpRequest();
		if(xmlhttp2.overrideMimeType){
			xmlhttp2.overrideMimeType('text/xml');
		}
	} else if(window.ActiveXObject){
		try{
			xmlhttp2=new ActiveXObject("Msxml2.XMLHTTP");
		} catch(e) {
			try{
				xmlhttp2=new ActiveXObject("Microsoft.XMLHTTP");
			} catch(e){
			}
		}
	}

	if(!xmlhttp2) {
		alert('Giving up :( Cannot create an XMLHTTP instance');
		return false;
	}

	xmlhttp2.open('GET',url,true);
	xmlhttp2.send(null);
	

	
	
	
	
	
	
}

/* Submit the Message */
function load_product(id){

	

//ajax_write("http://localhost/centech/w.php?m=" + "ID"+id);

url="http://72.22.72.29/projects/centech/?op=home&action=write&m=" + "ID"+id;


new Ajax.Request(url,
	{
		method: 'get',
		onComplete: function(transport) {
			
			
		  
		}
	}
	);

}


 {/literal} 	
</script>
