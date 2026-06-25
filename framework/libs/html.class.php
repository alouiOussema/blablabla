<?php
class HTML extends Object 
{
	/**
	 * Generates javascript date selector
	 *
	 * @param string $name
	 * @param string $value
	 * @return string
	 */
	static public function generateDateSelector($name, $value=null) 
	{
		static $returStr;
		$returStr = '<INPUT type="text" size=12 maxlength="12" name="'.$name.'" id="'.$name.'" value="' . $value .'" style="cursor:pointer;" onmouseover="this.style.background=\'#eaeafa\';" onmouseout="this.style.background=\'#ffffff\';"/>';
		$returStr .= '<SCRIPT language="javascript">'."\n".
					 '<!--'."\n".
						'Calendar.setup({
							inputField     :    "'.$name.'",     // id of the input field
							ifFormat       :    "%d-%m-%Y",      // format of the input field
							button         :    "'.$name.'",  // trigger for the calendar (button ID)
							align          :    "Tl",           // alignment (defaults to "Bl")
							singleClick    :    true
						});'."\n".
					 '//-->'."\n".'</SCRIPT>'."\n";
			
		return $returStr;
	}
	
	static public function generateDateSelectorJS() {
		$str = '
			<!-- main calendar program -->
			<script type="text/javascript" src="js/jscalendar/calendar.js"></script>
			<!-- language for the calendar -->
			<script type="text/javascript" src="js/jscalendar/lang/calendar-fr.js"></script>
			<!-- the following script defines the Calendar.setup helper function, which makes
			     adding a calendar a matter of 1 or 2 lines of code. -->
			<script type="text/javascript" src="js/jscalendar/calendar-setup.js"></script>
			<link rel="stylesheet" type="text/css" media="all" href="js/jscalendar/calendar-blue.css" title="win2k-cold-1" />
		';
		return $str;
	}	
	
	static public function generatePageSelector($start, $perpage, $total, $addpath='', $startVar='start')
	{
		$returStr = "";
	
		$firstText = "&laquo; &laquo;";
		$nextPageText = "&raquo";
		$previousPageText = "&laquo";
		$lastPageText = "&raquo; &raquo;";
		$showingPageText = "Pagina";
		
		$start   = (int)$start;
		$perpage = (int)$perpage;
		/* @var $controlVars TControlVars */
		$totalPages  = (int)($total / $perpage) + ((int)($total / $perpage)<($total / $perpage) ? 1 : 0);
		$currentPage = (int)($start / $perpage) + 1;
		$lastPage    = ($totalPages - 1) * $perpage;
		if ($start - $perpage >= 0)
			$previousPage = $start - $perpage;
		else 
			$previousPage = 0;
		
		if ($start < $total - $perpage)
			$nextPage = $start + $perpage;
		if ($start > $lastPage)
			$start = $lastPage;
			
		$returStr = '';
		if ($start > 0)
			$returStr.=   '<span><a href="'.($_SERVER['PHP_SELF'].'?'.$addpath.'&'.$startVar.'=0').'">'.$firstText.'</a> '.
						'| <a href="'.($_SERVER['PHP_SELF'].'?'.$addpath.'&'.$startVar.'='.$previousPage).'" >'.$previousPageText.'</a> |</span>';
		else 
			$returStr.= '<span><a href="#" style="color:lightgray;">'.$firstText.'</a> | <a href="#" style="color:lightgray;">'.$previousPageText.'</a> |</span>';
	
		$returStr.= ' <span >'.$showingPageText.' <b>'.$currentPage.'</b>/<b>'.$totalPages.'</span></b> ';
			
		if ($start < $total - $perpage) 
			$returStr.= '<span>| <a href="'.($_SERVER['PHP_SELF'].'?'.$addpath.'&'.$startVar.'='.$nextPage).'" >'.$nextPageText.'</a> '.
						'| <a href="'.($_SERVER['PHP_SELF'].'?'.$addpath.'&'.$startVar.'='.$lastPage).'" >'.$lastPageText.'</a></span>';
		else
			$returStr.= '<span>| <a href="#" style="color:lightgray;">'.$nextPageText.'</a> '.
						'| <a href="#" style="color:lightgray;" >'.$lastPageText.'</a></span>';
		return $returStr;
	}
	
	static public function generateJSIncludes($filePath)
	{
		$retStr = '';
		$retStr.= '<script type="text/javascript" src="'.$filePath.'"></script>'."\n";
		return $retStr;
	}
	
	static public function buildJSBody($string)
	{
		return '<SCRIPT language="javascript">'."\n".''."\n".$string."\n".''."\n".'</SCRIPT>'."\n";
	}
	
	static public function addToOnload($onloadField = '', $string)
	{
		$retStr = 'var onloadstr = '.$onloadField.' + "";'."\n";
		$retStr.= 'if (onloadstr=="undefined" || !onloadstr) onloadstr = "";'."\n";
		$retStr.= 'strFirstIndex = onloadstr.indexOf("{");'."\n";
		$retStr.= 'strLastIndex  = onloadstr.lastIndexOf("}");'."\n";
		$retStr.= 'onloadstr   = onloadstr.substring(strFirstIndex+1,strLastIndex);'."\n";
		$retStr.= 'onloadstr  += "'.addcslashes($string, '"').'";'."\n";
		$retStr.= $onloadField.' = new Function(onloadstr);'."\n";
		return $retStr;
	}
	
	static public function generateHTMLArea($id, $width=null, $height=null, $config=null, $css=null)
	{	
		
		$str = HTML::buildJSBody('var _editor_url = "js/htmlarea/";'."\n".'var _editor_lang = "en";'."\n ");
		$str .= HTML::generateJSIncludes("js/htmlarea/htmlarea.js");
		$initStr = '';
		$initStr.= 'function initEditor_'.$id.'() {'."\n";
		$initStr.= "\n".'var editor_'.$id.' = new HTMLArea(\''.$id.'\');'."\n";
		$initStr.= 'var config = editor_'.$id.'.config;'."\n";
		if (!empty($width))
			$initStr.= 'config.width = "'.$width.'";'."\n";
		if (!empty($height))
			$initStr.= 'config.height = "'.$height.'";'."\n";
		if (!empty($css) && is_file($css)) {
			$cssStr = file_get_contents($css);
			$initStr.= 'config.pageStyle = \''.addcslashes($cssStr, '\'').'\';'."\n";
		}
		if (!empty($config) && is_file($config)) {
			$configStr = file_get_contents($config);
			$initStr.= $configStr."\n";
		}
		$initStr.= 'editor_'.$id.'.generate();'."\n";
		$initStr.= '}'."\n";
		$initStr.= HTML::addToOnload('window.onload', 'initEditor_'.$id.'();');
		return $str."\n".HTML::buildJSBody($initStr);
	}
	
	static public function generateTinyMCE($theme = 'advanced')
	{ 
		$str =
			'<!-- TinyMCE -->
			<script language="javascript" type="text/javascript" src="js/tinymce/tiny_mce.js"></script>
			<script language="javascript" type="text/javascript">
			        tinyMCE.init({
			                mode : "textareas",
			                theme : "'.$theme.'",
			                language: "fr",
			                plugins : "table,advhr,advlink,emotions,iespell,insertdatetime,preview,zoom,flash,searchreplace,print,paste,directionality,fullscreen,noneditable,contextmenu",
			                theme_advanced_buttons1_add_before : "save,newdocument,separator",
			                theme_advanced_buttons1_add : "fontselect,fontsizeselect",
			                theme_advanced_buttons2_add : "separator,insertdate,inserttime,preview,zoom,separator,forecolor,backcolor,liststyle",
			                theme_advanced_buttons2_add_before: "cut,copy,paste,pastetext,pasteword,separator,search,replace,separator",
			                theme_advanced_buttons3_add_before : "tablecontrols,separator",
			                theme_advanced_buttons3_add : "emotions,iespell,flash,advhr,separator,print,separator,ltr,rtl,separator,fullscreen",                theme_advanced_toolbar_location : "top",
			                theme_advanced_toolbar_align : "left",
			                theme_advanced_statusbar_location : "bottom",
			                plugin_insertdate_dateFormat : "%Y-%m-%d",
			                plugin_insertdate_timeFormat : "%H:%M:%S",
			                extended_valid_elements : "hr[class|width|size|noshade]",
			                file_browser_callback : "fileBrowserCallBack",
			                paste_use_dialog : false,
			                theme_advanced_resizing : true,
			                theme_advanced_resize_horizontal : false,
			                theme_advanced_link_targets : "_something=My somthing;_something2=My somthing2;_something3=My somthing3;",
			                width: 300,
			                height: 300
			        });
			
			        function fileBrowserCallBack(field_name, url, type, win) {
			                tinyfck_field = field_name;
			                tinyfck = win;
			                window.open("'.C_SERVER_NAME.'/js/tinymce/filemanager/browser.html?Connector=connectors/php/connector.php", "tinyfck", "modal,width=600,height=400");
			        }
			</script>
			<!-- /TinyMCE -->
			';
		return $str;
	}
	
	static function generateMailHeaders($fromname, $fromemail, $html =true)
	{
		$headers  = "MIME-Version: 1.0\n";
		if ($html)
			$headers .= "Content-type: text/html; charset=iso-8859-1\n";
		else 
			$headers .= "Content-type: text/plain; charset=iso-8859-1\n";
		$headers .= "From: ".$fromname."<".$fromemail.">\n";
		return $headers;
	}
	
	
	
	static public function generateTinyMCE1($theme = 'advanced')
	{ 
		$str =
			'<!-- TinyMCE -->
			<script language="javascript" type="text/javascript" src="js/tinymce/tiny_mce.js"></script>
			<script language="javascript" type="text/javascript">
			        tinyMCE.init({
			                mode : "textareas",
			                theme : "'.$theme.'",
			                language: "fr",
			                plugins : "table,advhr,advlink,emotions,iespell,insertdatetime,preview,zoom,flash,searchreplace,print,paste,directionality,fullscreen,noneditable,contextmenu",
			                theme_advanced_buttons1_add_before : "save,newdocument,separator",
			                theme_advanced_buttons1_add : "fontselect,fontsizeselect",
			                theme_advanced_buttons2_add : "separator,insertdate,inserttime,preview,zoom,separator,forecolor,backcolor,liststyle",
			                theme_advanced_buttons2_add_before: "cut,copy,paste,pastetext,pasteword,separator,search,replace,separator",
			                theme_advanced_buttons3_add_before : "tablecontrols,separator",
			                theme_advanced_buttons3_add : "emotions,iespell,flash,advhr,separator,print,separator,ltr,rtl,separator,fullscreen",                theme_advanced_toolbar_location : "top",
			                theme_advanced_toolbar_align : "left",
			                theme_advanced_statusbar_location : "bottom",
			                plugin_insertdate_dateFormat : "%Y-%m-%d",
			                plugin_insertdate_timeFormat : "%H:%M:%S",
			                extended_valid_elements : "hr[class|width|size|noshade]",
			                file_browser_callback : "fileBrowserCallBack",
			                paste_use_dialog : false,
			                theme_advanced_resizing : true,
			                theme_advanced_resize_horizontal : false,
			                theme_advanced_link_targets : "_something=My somthing;_something2=My somthing2;_something3=My somthing3;",
			                width: 780,
			                height: 670
			        });
			
			        function fileBrowserCallBack(field_name, url, type, win) {
			                tinyfck_field = field_name;
			                tinyfck = win;
			                window.open("'.C_SERVER_NAME.'/js/tinymce/filemanager/browser.html?Connector=connectors/php/connector.php", "tinyfck", "modal,width=600,height=400");
			        }
			</script>
			<!-- /TinyMCE -->
			';
		return $str;
	}
		static public function generateTinyMCE2($theme = 'advanced')
	{ 
		$str =
			'<!-- TinyMCE -->
			<script language="javascript" type="text/javascript" src="js/tinymce/tiny_mce.js"></script>
			<script language="javascript" type="text/javascript">
			        tinyMCE.init({
			                mode : "textareas",
			                theme : "'.$theme.'",
			                language: "fr",
			                plugins : "table,advhr,advlink,emotions,iespell,insertdatetime,preview,zoom,flash,searchreplace,print,paste,directionality,fullscreen,noneditable,contextmenu",
			                theme_advanced_buttons1_add_before : "save,newdocument,separator",
			                theme_advanced_buttons1_add : "fontselect,fontsizeselect",
			                theme_advanced_buttons2_add : "separator,insertdate,inserttime,preview,zoom,separator,forecolor,backcolor,liststyle",
			                theme_advanced_buttons2_add_before: "cut,copy,paste,pastetext,pasteword,separator,search,replace,separator",
			                theme_advanced_buttons3_add_before : "tablecontrols,separator",
			                theme_advanced_buttons3_add : "emotions,iespell,flash,advhr,separator,print,separator,ltr,rtl,separator,fullscreen",                theme_advanced_toolbar_location : "top",
			                theme_advanced_toolbar_align : "left",
			                theme_advanced_statusbar_location : "bottom",
			                plugin_insertdate_dateFormat : "%Y-%m-%d",
			                plugin_insertdate_timeFormat : "%H:%M:%S",
			                extended_valid_elements : "hr[class|width|size|noshade]",
			                file_browser_callback : "fileBrowserCallBack",
			                paste_use_dialog : false,
			                theme_advanced_resizing : true,
			                theme_advanced_resize_horizontal : false,
			                theme_advanced_link_targets : "_something=My somthing;_something2=My somthing2;_something3=My somthing3;",
			                width: 600,
			                height: 450
			        });
			
			        function fileBrowserCallBack(field_name, url, type, win) {
			                tinyfck_field = field_name;
			                tinyfck = win;
			                window.open("'.C_SERVER_NAME.'/js/tinymce/filemanager/browser.html?Connector=connectors/php/connector.php", "tinyfck", "modal,width=600,height=400");
			        }
			</script>
			<!-- /TinyMCE -->
			';
		return $str;
	}
	
}
?>