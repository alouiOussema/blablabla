<script type="text/javascript" src="js/jquery-1.2.2.pack.js"></script>
<script type="text/javascript" src="js/featuredcontentglider.js"></script>
<link href="css/featuredcontentglider.css" rel="stylesheet" type="text/css" />




			<div id="chatwindow"> 
			
			
			</div>		
			
			
		
<!--			<textarea id="chatwindow" rows="19" cols="95" readonly></textarea><br>
-->
			<input id="chatnick" type="hidden" size="9" maxlength="9" >&nbsp;
			<input id="chatmsg" type="hidden" size="60" maxlength="80"  onkeyup="keyup(event.keyCode);"> 
				<input type="hidden" name="premierefois"  id="premierefois" value="" />
			
	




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
	var chaine1=" ";		

/* Internal Variables & Stuff */
	//chatmsg.focus()
	document.getElementById("chatwindow").innerHTML = "loading...";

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
		/*   var i=0;
		while(str[i]!="#") {
		i++;
		}*/
		 var i=0;
		 
		while(str.substring(i,i+1)!='#') {
		i++;
		}
id=str.substring(0,i);

valeur=str.substring(i+1,str.length);


	//alert(id);
	
	 if(id!="0")
	    {
		  document.getElementById("chatwindow").innerHTML = valeur;
       
	  // ajax_write("http://localhost/centech/wgalery.php?m=" + "ID"+id);
	   url="http://72.22.72.29/projects/centech/?op=home&action=writegalery&m=" + "ID"+id;


new Ajax.Request(url,
	{
		method: 'get',
		onComplete: function(transport) {
			
			
		  
		}
	}
	);
	   
	   
	   
	   
			
	featuredcontentglider.init({

	gliderid: "canadaprovinces",	
	contentclass: "glidecontent", //Shared CSS class name of each glider content
	togglerid: "p-select", //ID of toggler container
	selected: 0, //Default selected content index (0=1st)
	persiststate: false, //Remember last content shown within browser session (true/false)?
	speed: 0, //Glide animation duration (in milliseconds)
	direction: "downup", //set direction of glide: "updown", "downup", "leftright", or "rightleft"
	autorotate: true, //Auto rotate contents (true/false)?
	autorotateconfig: [3000,0] //if auto rotate enabled, set [milliseconds_btw_rotations, cycles_before_stopping]
})
		

	    }
				 else if(document.getElementById("premierefois").value=="")
	{
	   document.getElementById("chatwindow").innerHTML = valeur;
	   document.getElementById("premierefois").value=0;
	   	
	featuredcontentglider.init({

	gliderid: "canadaprovinces",	
	contentclass: "glidecontent", //Shared CSS class name of each glider content
	togglerid: "p-select", //ID of toggler container
	selected: 0, //Default selected content index (0=1st)
	persiststate: false, //Remember last content shown within browser session (true/false)?
	speed: 0, //Glide animation duration (in milliseconds)
	direction: "downup", //set direction of glide: "updown", "downup", "leftright", or "rightleft"
	autorotate: true, //Auto rotate contents (true/false)?
	autorotateconfig: [3000,0] //if auto rotate enabled, set [milliseconds_btw_rotations, cycles_before_stopping]
})
		
	   
	}
	
	
	
	


		zeit = new Date(); 
		ms = (zeit.getHours() * 24 * 60 * 1000) + (zeit.getMinutes() * 60 * 1000) + (zeit.getSeconds() * 1000) + zeit.getMilliseconds(); 
		
		
	
		
		
		intUpdate = setTimeout("ajax_read('galerie.txt?x=" + ms + "')", waittime)
		
		//ajax_read('chat.txt?x=0' );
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
var intUpdate = setTimeout("ajax_read('galerie.txt')", waittime);
 {/literal} 	
</script>






