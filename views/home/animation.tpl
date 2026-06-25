
		
		
		
<div style="border: 1px solid; border-color: #000000; margin: 2px;" id="video_box"></div>

  </div>



<script type="text/javascript">

 {literal} 	
/****************************************************************
 * Most Simple Ajax Chat Script (www.linuxuser.at)		*
 * Version: 3.1							*
 * 								*
 * Author: Chris (chris[at]linuxuser.at)			*
 * Contributors: Derek, BlueScreenJunky (http://forums.linuxuser.at/viewtopic.php?f=6&t=17)
 *								*
 * Licence: GPLv2						*
 ****************************************************************/
 
/* Settings you might want to define */
	var waittime=800;		
       var c1="";	
/* Internal Variables & Stuff */
	//chatmsg.focus()
	//document.getElementById("chatwindow").innerHTML = "loading...";

	var xmlhttp = false;
	var xmlhttp2 = false;


/* Request for Reading the Chat Content */
function ajax_read(url) {
	if(window.XMLHttpRequest){
		xmlhttp=new XMLHttpRequest();
		if(xmlhttp.overrideMimeType){
			xmlhttp.overrideMimeType('text/xml');
		}
	} else if(window.ActiveXObject){
		try{
			xmlhttp=new ActiveXObject("Msxml2.XMLHTTP");
		} catch(e) {
			try{
				xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
			} catch(e){
			}
		}
	}

	if(!xmlhttp) {
		alert('Giving up :( Cannot create an XMLHTTP instance');
		return false;
	}

	xmlhttp.onreadystatechange = function() {
	if (xmlhttp.readyState==4) {
	
	
	  var str=xmlhttp.responseText;
		   /*var i=0;
		while(str[i]!="#") {
		i++;
		}*/
		
		  var i=0;
		 
		while(str.substring(i,i+1)!='#') {
		i++;
		}
		
id=str.substring(0,i);

valeur=str.substring(i+1,str.length-5);

	//alert(valeur);
		//  c1=xmlhttp.responseText;
         //valeur=c.substring(0,c.length-5);
		 
		  if(id!="0")
	  {
		  
	   	  document.getElementById("premierefois").value=0;
	   
	   
	   
	   
	   
	        var so = new SWFObject('flvPlayer.swf?videoPath=documents/'+valeur+'&autoStart=false&autoHide=false&autoHideTime=5&hideLogo=true&volAudio=60&newWidth=500&newHeight=373&disableMiddleButton=false&playSounds=true&soundBarColor=0x0066FF&barColor=0x0066FF&barShadowColor=0x91BBFB&subbarColor=0xffffff"','video_box','850','550','9');                                                                       

                                                               so.addParam('allowfullscreen','true');

                                                               so.addVariable('bufferlength','5');         

                                                               so.write('video_box');

	   
	  /* 
	    var so = new SWFObject('documents/'+valeur,'teaser_video','789','500','8');     
		so.addVariable('file','../images/axesstek/preview.gif');
        so.addParam('allowfullscreen','true');
        so.addVariable('enablejs','true');
        so.addVariable('javascriptid','teaser_video');        
        so.addVariable('showdigits','true');
        so.addVariable('backcolor','0xd5dd2c');
        so.addVariable('overstretch','fit'); 
        so.write('teaser_video_box');
		*/
	 //ajax_write("http://localhost/centech/wanimation.php?m=" + "ID"+id);
	  url="http://72.22.72.29/projects/centech/?op=home&action=writeanimation&m=" + "ID"+id;


new Ajax.Request(url,
	{
		method: 'get',
		onComplete: function(transport) {
			  
		}
	}
	);
	 

	  }
		 
		else if(document.getElementById("premierefois").value=="")
	{
	   //document.getElementById("chatwindow").innerHTML = valeur;
	   document.getElementById("premierefois").value=0;
	   
	   
	   
	        var so = new SWFObject('flvPlayer.swf?videoPath=documents/'+valeur+'&autoStart=false&autoHide=false&autoHideTime=5&hideLogo=true&volAudio=60&newWidth=500&newHeight=373&disableMiddleButton=false&playSounds=true&soundBarColor=0x0066FF&barColor=0x0066FF&barShadowColor=0x91BBFB&subbarColor=0xffffff"','video_box','850','550','9');                                                                       

                                                               so.addParam('allowfullscreen','true');

                                                               so.addVariable('bufferlength','5');         

                                                               so.write('video_box');

/*	    var so = new SWFObject('documents/'+valeur,'teaser_video','789','500','8');     
		 so.addVariable('file','../images/axesstek/preview.gif');
        so.addParam('allowfullscreen','true');
        so.addVariable('enablejs','true');
        so.addVariable('javascriptid','teaser_video');        
        so.addVariable('showdigits','true');
        so.addVariable('backcolor','0xd5dd2c');
        so.addVariable('overstretch','fit'); 
        so.write('teaser_video_box');
	*/   
	  // ajax_write("http://72.22.72.29/projects/centech/wanimation.php?m=" + "ID"+id);
	}
		
	
      
       
       
		zeit = new Date(); 
		ms = (zeit.getHours() * 24 * 60 * 1000) + (zeit.getMinutes() * 60 * 1000) + (zeit.getSeconds() * 1000) + zeit.getMilliseconds(); 
		intUpdate = setTimeout("ajax_read('animation.txt?x=" + ms + "')", waittime)
		}
		

		
     
	}

	xmlhttp.open('GET',url,true);
	xmlhttp.send(null);
	
}

/* Request for Writing the Message */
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
function submit_msg(){
	nick = document.getElementById("chatnick").value;
	msg = document.getElementById("chatmsg").value;

	if (nick == "") { 
		check = prompt("please enter username:"); 
		if (check === null) return 0; 
		if (check == "") check = "anonymous"; 
		document.getElementById("chatnick").value = check;
		nick = check;
	} 

	document.getElementById("chatmsg").value = "";
	ajax_write("w.php?m=" + msg + "&n=" + nick);
}

/* Check if Enter is pressed */
function keyup(arg1) { 
	if (arg1 == 13) submit_msg(); 
}

/* Start the Requests! ;) */
var intUpdate = setTimeout("ajax_read('animation.txt')", waittime);

 {/literal} 	
</script>

			
<!--			<textarea id="chatwindow" rows="19" cols="95" readonly></textarea><br>
-->



                           
			<input id="chatnick" type="hidden" size="9" maxlength="9" >&nbsp;
			<input id="chatmsg" type="hidden" size="60" maxlength="80"  onkeyup="keyup(event.keyCode);"> 
				<input type="hidden" name="premierefois"  id="premierefois" value="" />