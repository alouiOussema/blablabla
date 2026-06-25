<link href="uploadify/uploadify.css" type="text/css" rel="stylesheet" />
<script type="text/javascript" src="uploadify/jquery-1.4.2.min.js"></script>
<script type="text/javascript" src="uploadify/jquery.validate.js"></script> 
<script type="text/javascript" src="uploadify/swfobject.js"></script>
<script type="text/javascript" src="uploadify/jquery.uploadify.v2.1.4.js"></script>
{literal}
<script type="text/javascript" >
	$(document).ready(function() {

		//uploadify
		  $('#file_upload').uploadify({
			'uploader'  : 'uploadify/uploadify.swf',
			'script'    : '', //script to upload our images
			'cancelImg' : 'uploadify/cancel.png',
  			'queueSizeLimit' : 7,
  			'buttonText' : 'Choisir les fichiers',
			'multi'    : true,
			'scriptAccess': 'always',
			'auto'      : true,
			'sizeLimit'   : 5102400,
			'scriptData': { 'op':'managesettings',
							'action':'uploadFiles',
							'rdv': '{/literal}{$rendezvou->id}{literal}'
						},
			//update hidden field to indicate a file has been selected
			'onSelect': function(event,ID,fileObj) {
				$("#selected").val('Yes');
			},
	        'onError'      : function(errorType) {
	            console.log(errorType);
	        },
	        'onComplete' : function(event,data, file, response) {
	        	response = parseInt(response);
	        	
	            var text='<div  id="doc_'+response+'" class="uploadifyQueueItem">';

	            text += '<a href="#" onClick="window.open(\'user_files/rdvfiles/{/literal}{$rendezvou->id}{literal}/'+file.name+'\',\'_blank\',\'toolbar=0, location=0, directories=0, status=0, scrollbars=1, resizable=1, copyhistory=0, menuBar=0, width=1000, height=650, left=100, top=100\');return(false)" class="badge badge-light">'+file.name+'</a>';
	            text += '<a class="deletedocument" href="javascript:void(0)" id_doc="'+response+'" rdv="{/literal}{$rendezvou->id}{literal}" ><img src="images/delete.png"></a>';
	            text +="</div>";
	            $("#documents").append(text);
	        }

		  });
		/////

		function createObject_hed() {
 
		   var request_type;
		   var browser = navigator.appName;
		   if(browser == "Microsoft Internet Explorer"){
		   request_type = new ActiveXObject("Microsoft.XMLHTTP");
		   }else{
		    request_type = new XMLHttpRequest();
		   }
		    return request_type;
		}

		$(".deletedocument").click(function(e){
			var xhr = createObject_hed();

			xhr.onreadystatechange = function(e) {


				if ( 4 == this.readyState && this.status == 200 ) {
					$("#doc_"+parseInt(this.responseText)).remove();
				}
			};
			url =  'index.php?op=managesettings&action=deletefile&id='+$(this).attr("id_doc")+'&rdv='+$(this).attr("curent_rdv")+"&isAjax=1";

			xhr.open('post', url, true);
			xhr.send(null);
		})
		
	});
</script>
{/literal}<!--{$js}-->
<h1>{$rendezvou->identite} : {$rendezvou->name_respensable}(  {$rendezvou->mail})</h1>
<form method="post" action="action" name="form1"  enctype="multipart/form-data">
<input type="hidden" name="action" value="doaddfiles" />
<input type="hidden" name="rdv" value="{$rendezvou->id}" />

<hr />
<ul>

		<li class="champ">
		<label>Ajouter un fichier </label>
		<input type="file" name="file_upload" id="file_upload"/>
 		<br />		
		<input name="selected" type="hidden" id="selected" value="No" />
		<!--<input name="eid" type="hidden" id="eid" />-->
		<div>
  <object type="application/x-shockwave-flash" width="0" height="0">
    <a href="http://www.adobe.com/go/getflashplayer" target="_blank"><img src="http://www.adobe.com/images/shared/download_buttons/get_flash_player.gif" alt="Get Adobe Flash player" /></a>
  </object>
</div>

	</li>
      <label>Documents joints:	</label>
		<li id="documents" class="uploadifyQueue">
			{if $rdvfiles|@count >0}
			{foreach from=$rdvfiles key=id item=item}
				<div id="doc_{$item.id}" class="uploadifyQueueItem">
					<a href="#" onClick="window.open('user_files/rdvfiles/{$rendezvou->id}/{$item.filename}','_blank','toolbar=0, location=0, directories=0, status=0, scrollbars=1, resizable=1, copyhistory=0, menuBar=0, width=1000, height=650, left=100, top=100');return(false)" class="badge badge-light">{$item.filename}</a>
					<a href="javascript:void(0)" class="deletedocument" id_doc="{$item.id}" curent_rdv="{$rendezvou->id}"><img src="images/delete.png"></a>
				</div>
			<br>
			{/foreach}
			{/if}
		</li>
  

	 
	<br/><br/>
	
	<li>
		<input type="button" value="Retour" onclick="window.location='{$urlretourbtn}'" class="inapoi" /><!--<input type="submit" value="Envoyer" class="trimite" />-->
	</li>
</ul>
</form>
