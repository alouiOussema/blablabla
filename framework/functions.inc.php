<?php
/**
 * General redirect function
 *
 * @param string $url
 * @param bool $die
 * @param bool $onlyJScript
 */
function Redirect($url, $die=true, $onlyJScript=false)
{
	if (!headers_sent() && !$onlyJScript) {
		ob_end_clean();
		header("Location: ".$url);
	}
	if (!defined('C_SYSTEM_DEBUG'))
		printf('<HTML><HEAD><META http-equiv="Refresh" content="0;url=%s"></HEAD><BODY onload="try {self.location.href=\'%s\' } catch(e) {}">
			    <A HREF="%s"> - </A></BODY></HTML>', $url, $url, $url);
	if ($die) die();
}


/**
 * Get singleton db instance
 *
 * @return DBMysql
 */
function &getDbInstance() 
{
	static $db;
	if (!$db)
	{
		$db = new DBMysql(C_DB_SERVER, C_DB_USER, C_DB_PASS);
		$db->selectDB(C_DB_DATABASE);
	}
	return $db;
}

/**
 * Load a class from the framework LIBS 
 *
 * @param string $className
 */
function usingClass($className)
{
	static $classes;
	
	if (!isset($classes))
		$classes = array();
		
	$classNameLow = strtolower($className);
	if (!isset($classes[$classNameLow])) {
		if (is_file(C_PATH_LIBS.$classNameLow.'.class.php'))
			require_once(C_PATH_LIBS.$classNameLow.'.class.php');
			
		if (!class_exists($className) || !is_file(C_PATH_LIBS.$classNameLow.'.class.php')) {
			trigger_error('Unable to load class '.$className.' in file '.C_PATH_LIBS.$classNameLow.'.class.php', E_USER_ERROR);
		}
		else 
			$classes[$classNameLow] = true;
	}
}

/**
 * Load a class from the models 
 *
 * @param string $className
 */
function usingModel($className) 
{
	static $classes;
	
	if (!isset($classes))
		$classes = array();
		
	$classNameLow = strtolower($className);
	if (!isset($classes[$classNameLow])) {
		if (is_file(C_PATH_MODELS.$classNameLow.'.class.php'))
			require_once(C_PATH_MODELS.$classNameLow.'.class.php');
			
		if (!class_exists($className) || !is_file(C_PATH_MODELS.$classNameLow.'.class.php')) {
			trigger_error('Unable to load class '.$className.' in file '.C_PATH_MODELS.$classNameLow.'.class.php', E_USER_ERROR);
		}
		else 
			$classes[$classNameLow] = true;
	}	
}

/**
 * Load a class from the controllers
 *
 * @param string $className
 */
function usingController($className) 
{
	static $classes;
	
	if (!isset($classes))
		$classes = array();
		
	$classNameLow = strtolower($className);
	if (!isset($classes[$classNameLow])) {
		if (is_file(C_PATH_CONTROLLERS.$classNameLow.'.class.php'))
			require_once(C_PATH_CONTROLLERS.$classNameLow.'.class.php');
			
		if (!class_exists($className) || !is_file(C_PATH_CONTROLLERS.$classNameLow.'.class.php')) {
			trigger_error('Unable to load class '.$className.' in file '.C_PATH_CONTROLLERS.$classNameLow.'.class.php', E_USER_ERROR);
		}
		else 
			$classes[$classNameLow] = true;
	}	
}

/**
 * Overrides the default php error handler (if set from framework.php)
 * Currently disabled - needs some work
 * @param int $errno
 * @param string $errstr
 * @param string $errfile
 * @param int $errline
 */
function FrameworkErrorHandler($errno, $errstr, $errfile, $errline)
{
	switch (C_DEBUG_MODE) 
	{
		case '1':
			$errorStr = ''; 
			switch ($errno) 
			{
				case E_USER_ERROR:
					$errorStr = '<div align="center" style="background-color:#EEEEEE"><span style="color:#CC0000;text-family:verdana;font-size:12px;"><B>Fatal Error: </B></span>'.
		   					    '<span style="text-family:verdana;font-size:12px;">'.
		   					    nl2br($errstr).'<BR/>'.
						 		'Fatal error in line <B style="color:#CC0000">'.$errline.'</B> of file <B style="color:#CC0000">'.$errfile.'</B>, PHP '.PHP_VERSION.' ('.PHP_OS.')'.
						 		'</span></div>'.
						 		'<BR/>';
						 
					break;
				case E_USER_WARNING:
					$errorStr = '<div align="center" style="background-color:#EEEEEE"><span style="color:#CC0000;text-family:verdana;font-size:12px;"><B>Warning: </B></span>'.
		   					    '<span style="text-family:verdana;font-size:12px;">'.
		   					    nl2br($errstr).'<BR/>'.
						 		'Warning in line <B style="color:#CC0000">'.$errline.'</B> of file <B style="color:#CC0000">'.$errfile.'</B>, PHP '.PHP_VERSION.' ('.PHP_OS.')'.
						 		'</span></div>'.
						 		'<BR/>';
					break;
				default:
					$errorStr = '<div align="center" style="background-color:#EEEEEE"><span style="color:#CC0000;text-family:verdana;font-size:12px;"><B>Notice: </B></span>'.
		   					    '<span style="text-family:verdana;font-size:12px;">'.
		   					    nl2br($errstr).'<BR/>'.
						 		'Notice in line <B style="color:#CC0000">'.$errline.'</B> of file <B style="color:#CC0000">'.$errfile.'</B>, PHP '.PHP_VERSION.' ('.PHP_OS.')'.
						 		'</span></div>'.
						 		'<BR/>';
					break;
			}
			
			ob_end_flush();
			if (C_SHOW_NOTICES == 1 || $errno != E_NOTICE) echo $errorStr;
			ob_start();
			if ($errno == E_USER_ERROR) die('');
		break;
		
		case '0':
			global $page;
			if ($page == "error") {
				ob_end_flush();
				die('<div align="center" style="background-color:#EEEEEE"><span style="color:#CC0000;text-family:verdana;font-size:12px;"><b>This is a horrbile horrible death caused by so many bad things</b></span></div>');
			}
			$errtype = "";
			switch ($errno) {
				case E_USER_ERROR:
					$errtype = "E_USER_ERROR";
					break;
				case E_USER_WARNING:
					$errtype = "E_USER_WARNING";
					break;
				default:
					$errtype = "NOTICE";
					break;
			}
			
			$errorStr = "Site error occured: \n";
			$errorStr .= "Page: ".$page."\n";
			$errorStr .= "Request URI: ". $_SERVER['REQUEST_URI']."\n";
			$errorStr .= "Error Level: ".$errtype."\n";
			$errorStr .= "Error Message: ".$errstr."\n";
			$errorStr .= "File: ".$errfile."\n";
			$errorStr .= "Line: ".$errline."\n";
			if (C_LOG_NOTICES == '1' || $errtype != "NOTICE") {
				TSiteSystem::writeToLog($errorStr);
				TSiteSystem::setErrorFlag();
			}
			ob_clean();
			ob_start();
			if ($errtype != "NOTICE") TSiteControl::loadPage(C_ERROR_PAGE);
		break;
	}
}


/**
 * Delete the session cookie from the browser
 *
 */
function deleteSessionCookie() 
{
  $sessionName = session_name();
  $sessionCookie = session_get_cookie_params();
  session_destroy();
  setcookie($sessionName, false, $sessionCookie['lifetime'], $sessionCookie['path'], $sessionCookie['domain'], $sessionCookie['secure']);	
}

/**
 * Define the ob_get_clean function if it is not defined
 */
if (!function_exists("ob_get_clean")) 
{
	 function ob_get_clean()
	 {
	     $ob_contents = ob_get_contents();
	     ob_end_clean();
	     return $ob_contents;
	 }
}
/**
 * Date formatting
 * 12.12.2004 -> 2004-12-12 00:00:00
 * @param string $date
 * @param bool $prependora
 * @return string
 */
function datenormal2mysql($date, $prependora=true)
{
	if (preg_match('/^([^\.]+)[\.]([^\.]+)[\.]([^\.]+)$/', $date, $matches))
	{
		$str= $matches[3]."-".$matches[2]."-".$matches[1];
		if ($prependora)
			$str .= " 00:00:00";
		return $str;	 
	}
	else if (preg_match('/^([^\.]+)[\.]([^\.]+)$/', $date, $matches))
	{
		$str= date("Y")."-".$matches[2]."-".$matches[1];
		if ($prependora)
			$str .= " 00:00:00";
		return $str;	
	}
	else 
	{
		die("error matching ".$date ." in function datenormal2mysql");
	}
	
	
}

/**
 * Date formatting
 *12.11.2005 11:02 -> 2005-11-12 11:02:00
 * @param string $date
 * @param string $time
 * @param char $separator
 * @param char $time_separator
 * @return string
 */
function dateandtime2mysql($date, $time, $separator=".", $time_separator=":")
{
	$date_parts = explode($separator, $date);
	$time_parts = explode($time_separator, $time);
	 return $date_parts[2]."-".$date_parts[1]."-".$date_parts[0]." ".$time_parts[0].":".$time_parts[1].":00";
}

/**
 * Date formatting
 * 2006-02-03 12:22:33 -> 03.02.2006 12:22
 * @param string $date
 * @return string
 */
function datemysql2normal($date)
{
	preg_match('/^([0-9]{4,4})[\-]([0-9]{2,2})[\-]([0-9]{2,2})[\s]{1}([0-9]{2,2})[\:]([0-9]{2,2})[\:]([0-9]{2,2})$/', $date, $matches);
	return $matches[3].".".$matches[2].".".$matches[1]." ".$matches[4].":".$matches[5];
}

/**
 * Gets the normalized date from a mysql datetime value
 * 2003-02-03 00:00:00 -> 03-02-2003
 * @param unknown_type $dataora
 * @return unknown
 */
function getData($dataora)
{
	preg_match('/^([0-9]{4,4})[\-]([0-9]{2,2})[\-]([0-9]{2,2})[\s]{1}([0-9]{2,2})[\:]([0-9]{2,2})[\:]([0-9]{2,2})$/', $date, $matches);
	return $matches[1]."-".$matches[2]."-".$matches[3];
}

/**
 * Gets the time from a mysql datetime
 * 2005-02-24 12:03:00 -> 12:03
 * @param unknown_type $dataora
 * @return unknown
 */
function getOra($dataora)
{
	preg_match('/^([0-9]{4,4})[\-]([0-9]{2,2})[\-]([0-9]{2,2})[\s]{1}([0-9]{2,2})[\:]([0-9]{2,2})[\:]([0-9]{2,2})$/', $date, $matches);
	return $matches[4].":".$matches[5];
}

/**
 * prints the request array to output
 *
 * @param bool $return
 * @return string
 */
function printRequest($return = false) {
	$retval = '<pre>'.print_r($_REQUEST, true).'</pre>';
	if ($return)
	{
		return $retval;
	}
	else 
	{
		echo $retval;
	}
}

/**
 * print_r with <pre></pre>
 *
 * @param mixed $val
 */
function printDebug($val) {
	echo '<pre>'.print_r($val, true).'</pre>';
}

function printMessage($message)
{
	echo "<hr><strong>".$message."</strong><br>";
}

function formatdate($id, $date)
{
	return implode(".", array_reverse(explode("-", $date)));
}

function unformatdate($date, $separator="-")
{
	return implode("-", array_reverse(explode($separator, $date)));
}

function resolve_file_exists($filename)
{
	if (file_exists($filename))
	{
		$parts = explode('.',$filename);
		$ext = $parts[count($parts)-1];
		$filepart = substr($filename, 0, strlen($filename) - strlen($ext)-1);
		$filepart .= rand(100,999);
		$filename = $filepart.'.'.$ext;
		return resolve_file_exists($filename);
	}
	else
	{
		return $filename;
	}
}

function createThumb($IMAGE_SOURCE, $IMAGE_DEST_FILE, $THUMB_X, $THUMB_Y, $thumbType = "fixed")
	{
		if(!$thumbType) $thumbType = "fixed";

		$BACKUP_FILE = $IMAGE_SOURCE;
		//copy($IMAGE_SOURCE, $BACKUP_FILE);
		$IMAGE_PROPERTIES = GetImageSize($BACKUP_FILE);
		//get mimetype
		$type = split("/", $IMAGE_PROPERTIES['mime']);
		$type = $type[1];

		if(($type != 'jpeg')&&($type != 'gif') && ($type != 'png')&& ($type != 'pmb')) {
			return (0);
		}

		if (!$IMAGE_PROPERTIES[2] == 2) {
			return(0);
		} else {
			if($type == 'jpeg')
			$SRC_IMAGE = ImageCreateFromJPEG($BACKUP_FILE);
             else if($type == 'gif')
{
$SRC_IMAGE = ImageCreateFromGif($BACKUP_FILE);
}
  else if($type == 'png')
{
$SRC_IMAGE = imagecreatefrompng($BACKUP_FILE);
}
else if($type == 'pmb')
{
$SRC_IMAGE = imagecreatefromwbmp($BACKUP_FILE);
}
			if (!$IMAGE_PROPERTIES[2] == 2) {
				return(0);
			} else {
				 if($SRC_IMAGE = ImageCreateFromJPEG($BACKUP_FILE))
   {
   $SRC_IMAGE = ImageCreateFromJPEG($BACKUP_FILE);
   }
   elseif($SRC_IMAGE = ImageCreateFromGif($BACKUP_FILE))
   {    $SRC_IMAGE = ImageCreateFromGif($BACKUP_FILE);}
   elseif($SRC_IMAGE = imagecreatefrompng($BACKUP_FILE))
   {  //var_dump("s");exit;
  
     $SRC_IMAGE = imagecreatefrompng($BACKUP_FILE);
  
   }
   else 
{
$SRC_IMAGE = imagecreatefromwbmp($BACKUP_FILE);
}
   
   
   
   
   
   
				$SRC_X = ImageSX($SRC_IMAGE);
				$SRC_Y = ImageSY($SRC_IMAGE);
				
				switch($thumbType)
				{
					case "fixed":
						if (($THUMB_Y == "0") && ($THUMB_X == "0")) {
							return(0);
						} elseif ($THUMB_Y == "0") {
							$SCALEX = $THUMB_X/($SRC_X-1);
							$THUMB_Y = $SRC_Y*$SCALEX;
						} elseif ($THUMB_X == "0") {
							$SCALEY = $THUMB_Y/($SRC_Y-1);
							$THUMB_X = $SRC_X*$SCALEY;
						}
						$THUMB_X = (int)($THUMB_X);
						$THUMB_Y = (int)($THUMB_Y);
					break;

					case "dynamic":
						if (($THUMB_Y == "0") && ($THUMB_X == "0")) {
							return(0);
						} elseif ($THUMB_Y == "0") {
							$SCALEX = $THUMB_X/($SRC_X-1);
							$THUMB_Y = $SRC_Y*$SCALEX;
						} elseif ($THUMB_X == "0") {
							$SCALEY = $THUMB_Y/($SRC_Y-1);
							$THUMB_X = $SRC_X*$SCALEY;
						} else
						{
							$scaleX = $THUMB_X/($SRC_X-1);
							$scaleY = $THUMB_Y/($SRC_Y-1);

							$scale = $scaleX < $scaleY ? $scaleX : $scaleY;

							$THUMB_X = $SRC_X * $scale;
							$THUMB_Y = $SRC_Y * $scale;
						}

						$THUMB_X = (int)($THUMB_X);
						$THUMB_Y = (int)($THUMB_Y);
					break;
				}

				$DEST_IMAGE = imagecreatetruecolor($THUMB_X, $THUMB_Y);
				//unlink($BACKUP_FILE);
				if (!imagecopyresampled($DEST_IMAGE, $SRC_IMAGE, 0, 0, 0, 0, $THUMB_X, $THUMB_Y, $SRC_X, $SRC_Y)) {
					imagedestroy($SRC_IMAGE);
					imagedestroy($DEST_IMAGE);
					return(0);
				} else {
				  imagedestroy($SRC_IMAGE);
				  if(imageJPEG($DEST_IMAGE, $IMAGE_DEST_FILE)) {
				      imagedestroy($DEST_IMAGE);
				      return(1);
				      }
				  }
				  imagedestroy($DEST_IMAGE);
			}

			return(0);
		}
	}	
/**
 *@desc strips extension from file (not to be confused with php function basename)
 *@param string $name
 *@return string
 */
function getFileBaseName($name) {
	$expl = explode('.',$name);
	return $expl[count($expl)-2];	
}	

/**
 *@desc returns extension of file
 *@param string $name
 *@return string
 */
function getFileExtension($name) {
	if (!strpos($name, '.')) return '';
	$expl = explode('.',$name);
	return strtolower($expl[count($expl)-1]);	
}

function clean($str)
{
	$str =  str_replace(array("Á", "á", "Â", "â", "À", "à", "Ç", "ç", "É", "é", "Ê", "ê", "È", "è", "Í", "í", "Î", "î", "Ì", "ì", "Ó", "Ó", "Ô", "ô", "Ò", "ò", "Ú", "ú", "Ù", "ù", ' '),

			array("A", "a", "A", "a", "A", "a", "C", "c", "E", "e", "E", "e", "E", "e", "I", "i", "I", "i", "I", "i", "O", "O", "O", "o", "O", "o", "U", "u", "U", "u", '_'), 

			$str);
	$str = preg_replace('/[^A-Za-z0-9_\-\.]/', '', $str);
	return $str;

}

function uploadFile($input_name, $path, $thumbs = array())
{
	if (is_uploaded_file($_FILES[$input_name]['tmp_name']))
	{
		$filename = resolve_file_exists($path.(clean(getFileBaseName($_FILES[$input_name]['name']))).'.'.getFileExtension($_FILES[$input_name]['name']));
		move_uploaded_file($_FILES[$input_name]['tmp_name'] ,$filename);
		if (is_array($thumbs) && count($thumbs))
		{
			foreach ($thumbs as $t)
			{
				if (!createThumb($filename, $t['path'].(basename($filename)), $t['width'], $t['height'], $t['type']))
				{
					copy($filename, $t['path'].(basename($filename)));
				}
			}
			
		}
		return basename($filename);
	}
	else 
	{
		return false;
	}
}

function makeYesNo($id, $val) {
	return ($val ? "Oui" : "Non");
}

function addPercent($id, $val) {
	return ($val ? ($val.'%') : 'Non');
}

function displayzero($id, $val) {
	if (!$val) {
		return " 0";
	} else return $val;
}

function serialize_attributs($attributs)
{
	return implode(' / ', $attributs);
}

if (PHP4) {
	//returns a copy of the object 
	include(dirname(__FILE__).'/clone_php4.inc.php');
}
/*
function pagination($start, $count, $total, $url, $title = "", $add="")
{
	$str = '';
	$current_page = $start/$count + 1;
	$total_pages = ceil($total / $count);
	$str .= '<strong>Page</strong> <span>'.$current_page.'</span> &agrave; '.$total_pages.' &nbsp;&nbsp; [ ';
	for($i=1 ; $i <= $total_pages; $i++)
	{
		if ($i == $current_page)
		{
			$str .= $i.' ';
		}
		else 
		{
			$str .= '<a href="'.$url.'-'.$i.$add.'" title="'.$title.'"  onfocus="this.blur()">'.$i.'</a> ';
		}
		
	}
	if ($total_pages > $current_page) {
		$str .= '<a href="'.$url.'-'.($current_page+1).$add.'" title="'.$title.'">Suivant </a>';
	}
	$str .= ' ] ';
	return $str;
}
*/
/*function pagination($start, $count, $total, $url, $title = "", $add="")
{
	

	$str = '<table   width="774" border="0" cellpadding="5" cellspacing="0" style="margin-left: 6px; float:left" ><tr>';
	
	$current_page = $start/$count + 1;
	$total_pages = ceil($total / $count);
	
	if ($total_pages <= 1)
	{
		return ;
	}
	//$str .= ' page '.$current_page.' à '. $total_pages.'<td align="center" nowrap>';
		$str .='<td align="center" width="30%">&nbsp;';
	if ($current_page> 1)
	{
		
		$str .= '<a href="'.$url.'-'.($current_page-1).'" onfocus="this.blur();">&lt;&lt; pr&eacute;c.</a>';
	}
	$str .= '</td>';
	$str .= '<td align="center"  width="40%">';

	for($i=$current_page ; $i <= $total_pages; $i++)
	{
		if ($i == $current_page)
		{
			$str .= '['.$i.'] ';
		}
		else 
		{
			$str .='<a href="'.$url.'-'.$i.$add.'" title="'.$title.'"  onfocus="this.blur()">'.$i.'</a> ';
		}
		
	}

	if ($total_pages > $current_page)
	
	$str .= '</td><td  align="center"  width="30%">';
	if ($total_pages > $current_page)
	 {
	 
	 	
	 	
		$str .= '<a href="'.$url.'-'.($current_page+1).$add.'" title="'.$title.'">suiv. &gt;&gt; </a>';
	}
	$str .= ' </td></tr></table> ';
	return $str;
}

*/




function paginationlistcategories($start, $count, $total, $url, $title = "", $add="")
{
 
 
 $current_page = $start/$count + 1;
 $total_pages = ceil($total / $count);
 if ($total_pages <= 1)
 {
  return ;
 }



 	if ($current_page> 1)
	{
		
		$str .= '<a href="'.$url.'-'.($current_page-1).'" onfocus="this.blur();">&lt;&lt; pr&eacute;c.</a>';
	}

	
 
 for($i=1 ; $i <= $total_pages; $i++)
 {
  if ($i == $current_page)
  {
   $str .='<a class="active"  >'.$i.'</a>';
  }
  else 
  {
   $str .= '<a href="'.$url.'-'.$i.$add.'" title="'.$title.'"  onfocus="this.blur()">['.$i.']</a> ';
  }
  
 }

	
		

	if ($total_pages > $current_page)
	 {
	 
	 	
	 	
		$str .= '<a href="'.$url.'-'.($current_page+1).$add.'" title="'.$title.'">suiv. &gt;&gt; </a>';
	}

	return $str;
}









function pagination($start, $count, $total, $url, $title = "", $add="")
{
 $str = '<table   width="774" border="0" cellpadding="5" cellspacing="0"  ><tr>';
 
 $current_page = $start/$count + 1;
 $total_pages = ceil($total / $count);
 if ($total_pages <= 1)
 {
  return ;
 }

 $str .= '</td>';
 $str .= '<td align="center" width="100">';
 	if ($current_page> 1)
	{
		
		$str .= '<a href="'.$url.'-'.($current_page-1).'" onfocus="this.blur();">&lt;&lt; pr&eacute;c.</a>';
	}
	$str .= '</td>';
	$str .= '<td align="center"  width="40%">';
 
 for($i=1 ; $i <= $total_pages; $i++)
 {
  if ($i == $current_page)
  {
   $str .= $i.' ';
  }
  else 
  {
   $str .= '<a href="'.$url.'-'.$i.$add.'" title="'.$title.'"  onfocus="this.blur()">['.$i.']</a> ';
  }
  
 }

	
		$str .= '</td><td  align="center"  width="30%">';

	if ($total_pages > $current_page)
	 {
	 
	 	
	 	
		$str .= '<a href="'.$url.'-'.($current_page+1).$add.'" title="'.$title.'">suiv. &gt;&gt; </a>';
	}
	$str .= ' </td></tr></table> ';
	return $str;
}







function addEuro($id, $value)
{
	return $value."&euro;";
}

function translateStatus($id, $value)
{
	usingClass("Registry");
	$reg = Registry::getInstance();
	$statuses = $reg->get("statuses");
	return $statuses[$value];
}

function getHT($ttc, $tva_value="19.6")
{
	return sprintf("%.2f", ($ttc / ($tva_value/100 + 1)));
}

function getTVA($ttc, $tva_value="19.6")
{
	return sprintf("%.2f", ($ttc * ($tva_value/100) / ($tva_value/100 + 1)));
}

function arrayPermute($arr1, $arr2)
{
	$arrPerm = array();

	foreach($arr1 as $val)
	{
	  if(!is_array($val)) $arrTmp = array($val);
	  else $arrTmp = $val;
	  foreach($arr2 as $val2) {
	    $arrPerm[] = array_merge($arrTmp, array($val2));
	  }
	}
	
	return $arrPerm;
}

function mysqldate2unixtimestamp($date)
{
	preg_match('/^([0-9]{4,4})[\-]([0-9]{2,2})[\-]([0-9]{2,2})[\s]{1}([0-9]{2,2})[\:]([0-9]{2,2})[\:]([0-9]{2,2})$/', $date, $matches);
	return mktime($matches[4], $matches[5], $matches[6], $matches[2], $matches[3], $matches[1]);
}

/**
 * Truncates text.
 *
 * Cuts a string to the length of $length and replaces the last characters
 * with the ending if the text is longer than length.
 *
 * @param string  $text	String to truncate.
 * @param integer $length Length of returned string, including ellipsis.
 * @param string  $ending Ending to be appended to the trimmed string.
 * @param boolean $exact If false, $text will not be cut mid-word
 * @param boolean $considerHtml If true, HTML tags would be handled correctly
 * @return string Trimmed string.
 */
function truncate($text, $length = 100, $ending = '...', $exact = true, $considerHtml = false) 
{
	if ($considerHtml) 
	{
		// if the plain text is shorter than the maximum length, return the whole text
		if (strlen(preg_replace('/<.*?>/', '', $text)) <= $length) 
		{
			return $text;
		}
	
		// splits all html-tags to scanable lines
		preg_match_all('/(<.+?>)?([^<>]*)/s', $text, $lines, PREG_SET_ORDER);
		
		$total_length = strlen($ending);
		$open_tags = array();
		$truncate = '';
		
		foreach ($lines as $line_matchings) 
		{
			// if there is any html-tag in this line, handle it and add it (uncounted) to the output
			if (!empty($line_matchings[1])) 
			{
				// if it's an "empty element" with or without xhtml-conform closing slash (f.e. <br/>)
				if (preg_match('/^<(\s*.+?\/\s*|\s*(img|br|input|hr|area|base|basefont|col|frame|isindex|link|meta|param)(\s.+?)?)>$/is', $line_matchings[1])) 
				{
					// do nothing
					// if tag is a closing tag (f.e. </b>)
				} else if (preg_match('/^<\s*\/([^\s]+?)\s*>$/s', $line_matchings[1], $tag_matchings)) 
				{
					// delete tag from $open_tags list
					$pos = array_search($tag_matchings[1], $open_tags);
					if ($pos !== false) 
					{
						unset($open_tags[$pos]);
					}
					// if tag is an opening tag (f.e. <b>)
				} else if (preg_match('/^<\s*([^\s>!]+).*?>$/s', $line_matchings[1], $tag_matchings)) 
				{
					// add tag to the beginning of $open_tags list
					array_unshift($open_tags, strtolower($tag_matchings[1]));
				}
				// add html-tag to $truncate'd text
				$truncate .= $line_matchings[1];
			}
			
			// calculate the length of the plain text part of the line; handle entities as one character
			$content_length = strlen(preg_replace('/&[0-9a-z]{2,8};|&#[0-9]{1,7};|&#x[0-9a-f]{1,6};/i', ' ', $line_matchings[2]));
			if ($total_length+$content_length > $length) 
			{
				// the number of characters which are left
				$left = $length - $total_length;
				$entities_length = 0;
				// search for html entities
				if (preg_match_all('/&[0-9a-z]{2,8};|&#[0-9]{1,7};|&#x[0-9a-f]{1,6};/i', $line_matchings[2], $entities, PREG_OFFSET_CAPTURE)) 
				{
					// calculate the real length of all entities in the legal range
					foreach ($entities[0] as $entity) 
					{
						if ($entity[1]+1-$entities_length <= $left) 
						{
							$left--;
							$entities_length += strlen($entity[0]);
						} 
						else 
						{
							// no more characters left
							break;
						}
					}
				}
				$truncate .= substr($line_matchings[2], 0, $left+$entities_length);
				// maximum lenght is reached, so get off the loop
				break;
			} 
			else 
			{
				$truncate .= $line_matchings[2];
				$total_length += $content_length;
			}
			
			// if the maximum length is reached, get off the loop
			if($total_length >= $length) 
			{
				break;
			}
		}
	} 
	else 
	{
		if (strlen($text) <= $length) {
			return $text;
		} else {
			$truncate = substr($text, 0, $length - strlen($ending));
		}
	}
	
	// if the words shouldn't be cut in the middle...
	if (!$exact) 
	{
		// ...search the last occurance of a space...
			$spacepos = strrpos($truncate, ' ');
		if (isset($spacepos)) {
			// ...and cut the text in this position
			$truncate = substr($truncate, 0, $spacepos);
		}
	}
	
	// add the defined ending to the text
	$truncate .= $ending;
	
	if($considerHtml) 
	{
		// close all unclosed html-tags
		foreach ($open_tags as $tag) {
			$truncate .= '</' . $tag . '>';
		}
	}
	
	return $truncate;


}





function afficherstatutlu_nonlu($id, $field)
{


 if ($field == 0)
 {
    return '<span style="color: red">'."non lu".'</span>';

 }
else
{
return '<span style="color: green">'."lu".'</span>';
}
}








function afficherStautTemoignage($id, $field)
{


 if ($field == 0)
 {
    return '<span style="color: red">'."non Affiché".'</span>';

 }
else
{
return '<span style="color: green">'."Affiché".'</span>';
}
}
function afficherstatutdefacture($id, $field)
{


 if ($field == 0)
 {
    return '<span style="color: red">'."en cours".'</span>';

 }
else
{
return '<span style="color: green">'."payée".'</span>';
}
}




function accepterounon($id, $field)
{


 if ($field == 0)
 {
    return '<span >'."en attent d acceptation ".'</span>';

 }
elseif($field == 1)
{
return '<span style="color: green">'."accepté".'</span>';
}
elseif($field == 2)
{
return '<span style="color: green">'."non accepté".'</span>';
}

}

function afficherstatutdossier($id, $field)
{


 if ($field == 0)
 {
    return '<span style="color: red">'."En attente".'</span>';

 }
else if($field == 1)

{
return '<span style="color: green">'."En cours de réalisation".'</span>';
}
}
function afficherstatut($id, $field)
{


 if ($field == 1)
 {
    return '<span style="color: red">'."En attente de réponse".'</span>';

 }
else if($field == 2)

{
return '<span style="color: green">'."Rappeler".'</span>';
}

else if($field == 3)

{
return '<span style="color: green">'."A contacter".'</span>';
}
else if($field == 4)

{
return '<span style="color: green">'."RDV confirmé".'</span>';
}
else if($field == 5)

{
return '<span style="color: green">'."Refus".'</span>';
}
else if($field == 6)

{
return '<span style="color: green">'."Vente".'</span>';
}
}
function affichertype($id, $field)
{


 if ($field == 0 )
 {
    return '<span >'."particulier".'</span>';

 }
else
{
return '<span >'."societé".'</span>';
}
}




function afficherimageuser($id, $field)
{


 if ($field)
 {
$image=C_URL_THUMBS_SMALL.$field;
    return '<span ><img src='."{$image}".' title=""  width="50"/></span>';

 }
else
{
$im="user_t.png";
$image1=C_URL_THUMBS_SMALL.$im;

return '<span ><img src='."{$image1}".' title=""  width="50"/></span>';
}
}

function afficherimage($id, $field)
{


 if ($field)
 {
$image='user_files/thumbs_s/'.$field;
//var_dump($image);exit;

    return '<span ><img src='."{$image}".' title=""  width="50"/></span>';

 }
else
{
$im="noimage105.jpg";
$image1=C_URL_THUMBS_SMALL.$im;

return '<span ><img src='."{$image1}".' title=""  width="50"/></span>';
}
}
function decouper($id, $field)
{

//$lien=Dispatcher::getPageUrl("elementenvoyes", "action=contenumessage&id=".$id);

$x=$field;

			if (strlen ($x) > 20) 
			{
						$x = substr($x,0,20) . "...";
			}

 return '<span >'.$x.'</span>';

}


function affichernbrlocation($id, $field)
{
usingModel("Location");
$location = new Location();
$nbre=$location->getCount($id);

 if ($field == 0 )
 {
    return '<span >'."0".'</span>';

 }
else
{
 return $nbre;
}
}


function affichernbrobjetPasssif($id, $field)
{
usingModel("User");
$user = new User();
$user->get($id);
$nbre=$user->getCountnbrepassif();

 if ($nbre == 0 )
 {
    return '<span >'."0".'</span>';

 }
else
{
 return $nbre;
}
}

function afficherProprietaire($id, $field)
{
usingModel("User");
$user = new User();
$user->get($id);
$proprietaire=$user->pseudo;


 return $proprietaire;

}



function afficherimage_produit($id, $field)
{
usingModel("Product_image");
$product_image = new Product_image();
$product_image->product=$field;
$product_image->findFirst();
 if ($product_image->findFirst())
 {
 
 
$image=C_URL_THUMBS_SMALL.$product_image->picture;
    return '<span ><img src='."{$image}".' title=""  width="50"/></span>';

 }
else
{
$im="noimage105.jpg";
$image1=C_URL_THUMBS_SMALL.$im;

return '<span ><img src='."{$image1}".' title=""  width="50"/></span>';
}
}




function afficherimage_client($id, $field)
{
usingModel("Users_image");
$users_image = new Users_image();
$users_image->user=$field;
$users_image->findFirst();
 if ($users_image->findFirst())
 {
 
 
    $image=C_URL_THUMBS_SMALL.$users_image->picture;
    return '<span ><img src='."{$image}".' title=""  width="50"/></span>';

 }
else
{
$im="user_t.png";
$image1=C_URL_THUMBS_SMALL.$im;

return '<span ><img src='."{$image1}".' title=""  width="50"/></span>';
}
}


function afficherzero($id, $field)
{


 if ($field == 0 )
 {
    return '<span >'."0".'</span>';

 }
else
{
 return $field;
}
}



			function tep_encrypt_password($plain) 
{


 $password = '';
 for ($i=0; $i<10; $i++) 
 {

  $password .= tep_rand();
 }
 
 $salt = substr(md5($password), 0, 2);
 $password = md5($salt . $plain) . ':' . $salt;
 return $password;
}
function encode_string ( $instr ,$encode_data="") 
{ 
	//global $offsets;
	$offsets = array ( 73, 56, 31, 58, 77, 75 );
	//echo "<P>ENCODE<BR>";
	$ret = "";
	//var_dump($instr);exit;
	for ( $i = 0; $i < strlen ( $instr ); $i++ ) 
	{
		//echo "<P>";
		$ch1 = substr ( $instr, $i, 1 );
		$val = ord ( $ch1 );
		//echo "val = $val for \"$ch1\" <br>\n";
		$j = $i % count ( $offsets );
		//echo "Using offsets $j = $offsets[$j]<br>";
		$newval = $val + $offsets[$j];
		$newval %= 256;
		//echo "newval = $newval for \"$ch1\" <br>\n";
		$ret .= bin2hex ( chr ( $newval ) );
	}
	return $ret;
}
function makeYesNoMessage($id, $val) {
	return ($val ? '<span style="color:#006600">message validé</span>' : '<span style="color:#FF0000">n\'est pas validé</span>');
}

?>