<?php
class ControlVars extends BaseObject 
{
	/**
	 * @return  ControlVars
	 */
	static function &getInstance()
	{
		static $control;
		if (!$control)
		{
			$control = new ControlVars();
		}
		return $control;
	}
	 function __construct($varPath=null, $encoded = false)
	{
		$this->varArray = array();
		$this->encoded = $encoded;
		
		if ($encoded) {
			$mainVar = $_GET[C_MAIN_REQUEST_VAR];
			unset($_REQUEST[C_MAIN_REQUEST_VAR]);
			$mainVarDecoded = urldecode(base64_decode($mainVar));
			$items = preg_split('/[?&]/' ,$mainVarDecoded, null, PREG_SPLIT_NO_EMPTY);
			foreach ($items as $item) {
				$itemExploded = explode("=", $item);
				if(count($itemExploded) == 2)
					$_REQUEST[$itemExploded[0]] = $itemExploded[1];
			}
		}
		// processing $varPath
		if (!empty($varPath)) {
			$varArray = preg_split('/[?&]/', $varPath, null, PREG_SPLIT_NO_EMPTY);
			
			foreach ($varArray AS $varItem) {
				$varItemExploded = explode('=', $varItem);
				if (count($varItemExploded)==2) {
					$this->varArray[$varItemExploded[0]] = $varItemExploded[1];
				}
			}
		}
	}
	
	/*function ControlVars($varPath=null, $encoded = false)
	{
		$this->varArray = array();
		$this->encoded = $encoded;
		
		if ($encoded) {
			$mainVar = $_GET[C_MAIN_REQUEST_VAR];
			unset($_REQUEST[C_MAIN_REQUEST_VAR]);
			$mainVarDecoded = urldecode(base64_decode($mainVar));
			$items = preg_split('/[?&]/' ,$mainVarDecoded, null, PREG_SPLIT_NO_EMPTY);
			foreach ($items as $item) {
				$itemExploded = explode("=", $item);
				if(count($itemExploded) == 2)
					$_REQUEST[$itemExploded[0]] = $itemExploded[1];
			}
		}
		// processing $varPath
		if (!empty($varPath)) {
			$varArray = preg_split('/[?&]/', $varPath, null, PREG_SPLIT_NO_EMPTY);
			
			foreach ($varArray AS $varItem) {
				$varItemExploded = explode('=', $varItem);
				if (count($varItemExploded)==2) {
					$this->varArray[$varItemExploded[0]] = $varItemExploded[1];
				}
			}
		}
	}*/
	
	function add($varName, $varValue)
	{
		$this->varArray[$varName] = $varValue;
	}
	
	function remove($varName)
	{
		if (isset($this->varArray[$varName]))
			unset($this->varArray[$varName]);
	}
	
	function addExclude($varName)
	{
		$this->excludeArray[$varName] = true;
	}
	
	function removeExclude($varName)
	{
		if (isset($this->excludeArray[$varName]))
			unset($this->excludeArray[$varName]);
	}
	
	function _checkRequest($varName)
	{
		$post = 0; $get = 0; $cookie = 0; $session = 0;
		
		if (isset($_POST[$varName]))    $post = 1;
		if (isset($_GET[$varName]))     $get  = 1;
		if (isset($_COOKIE[$varName]))  $cookie = 1;
		if (isset($_SESSION[$varName])) $session = 1;
		
		if ($get + $post + $cookie + $session > 1) {
			return false;
		}
		else 
			return true;
	}
	
	function addRequest($varName)
	{
		$varValue = $this->getRequest($varName, true);
		if ($varValue !== false)
			$this->add($varName, $varValue);
	}
	
	function getRequest($varName, $request=false, $secure=false)
	{
			
		if (!$this->_checkRequest($varName) && $secure) {
			trigger_error('Attempt for injection on variable '.$varName, E_USER_ERROR);
		}

		if (isset($this->varArray[$varName]) && !$request)
			return $this->varArray[$varName];
		else 
		if (isset($_REQUEST[$varName]))
			return $_REQUEST[$varName];
		else 
			return false;
	}
	
	function returnRequestArray()
	{
		$retArray = array();
		foreach ($_REQUEST AS $k=>$v) {
			$retArray[$k] = $this->getRequest($k);
		}
		return $retArray;
	}
	
	function getURL($url)
	{
		$tmpArray = array();
		$urlParts = parse_url($url);
		// processing $url
		if (!empty($urlParts['query'])) {
			preg_match_all('/(?<=[?&]|^)(?:([^=&?]+)=([^=&?]+))(?=&|$)/', $urlParts['query'], $matches);
			if (isset($matches[1])) 
				for ($loop=0; $loop<count($matches[1]); $loop++) {
					if (isset($matches[2][$loop]) && $matches[2][$loop]!='') {
						$tmpArray[$matches[1][$loop]] = $matches[2][$loop];
					}
				}
		}
		// building the url
		$urlQuery = '';
		foreach ($tmpArray AS $varName=>$varValue)
			if (!isset($this->excludeArray[$varName]))
				$urlQuery.= '&'.$varName.'='.$varValue;
		foreach ($this->varArray AS $varName=>$varValue)
			if (!isset($this->excludeArray[$varName]) && !isset($tmpArray[$varName]))
				$urlQuery.= '&'.$varName.'='.$varValue;
		if (strlen($urlQuery))
			$urlQuery = substr($urlQuery, 1);
				
		$urlRetur = (!empty($urlParts['scheme']) ? $urlParts['scheme'].'://' : '').
					(!empty($urlParts['user']) ? $urlParts['user'] : '').
					(!empty($urlParts['pass']) && isset($urlParts['user']) ? ':'.$urlParts['pass'] : '').
					(!empty($urlParts['user']) ? '@' : '').
					(!empty($urlParts['host']) ? $urlParts['host'] : '').
					(!empty($urlParts['host']) && !empty($urlParts['port']) ? ':'.$urlParts['port'] : '').
					(!empty($urlParts['path']) ? (!empty($urlParts['host']) && substr($urlParts['path'],0,1)!='/' ? '/' : '').$urlParts['path'] : '').
					($urlQuery ? '?'.$urlQuery : '').
					(!empty($urlParts['fragment']) ? '#'.$urlParts['fragment'] : '');

		return $urlRetur;
	}
	
	function getQueryString($exceptions = array())
	{
		$ret = "";
		foreach ($_GET as $key=> $val)
		{
			if (!in_array($key, $exceptions))
				$ret .= "&".$key.'='.$val;
		}
		foreach ($_POST as $key=> $val)
		{
			if (!in_array($key, $exceptions))
				$ret .= "&".$key.'='.$val;
		}
		return $ret;
	}
	
	function getHiddenFields($url=null, $addPath=null)
	{
		$tmpArray = array();
		if (isset($url) && $url) 
		{
			$urlParts = parse_url($url);
			// processing $url
			if (!empty($urlParts['query'])) 
			{
				preg_match_all('/(?<=[?&]|^)(?:([^=&?]+)=([^=&?]+))(?=&|$)/', $urlParts['query'], $matches);
				if (isset($matches[1])) 
					for ($loop=0; $loop<count($matches[1]); $loop++) 
					{
						if (isset($matches[2][$loop]) && $matches[2][$loop]) 
						{
							$tmpArray[$matches[1][$loop]] = $matches[2][$loop];
						}
					}
			}
		}
		
		// building the url
		$formStr = '';
		foreach ($tmpArray AS $varName=>$varValue)
			if (!isset($this->excludeArray[$varName])) {
				$varValue = addslashes($varValue);
				$formStr.= '<INPUT name="'.$varName.'" type="hidden" value="'.htmlspecialchars($varValue, ENT_COMPAT).'">'."\n";
			}
		foreach ($this->varArray AS $varName=>$varValue)
			if (!isset($this->excludeArray[$varName])) {
				$varValue = addslashes($varValue);
				$formStr.= '<INPUT name="'.$varName.'" type="hidden" value="'.htmlspecialchars($varValue, ENT_COMPAT).'">'."\n";
			}
				

		return $formStr;
	}
	
	function matchRequest(&$obj, $fields= array())
	{
		foreach ($fields as $field)
		{
			$obj->$field = $this->getRequest($field);
		}
	}
	
	function getBase64return()
	{
		return base64_encode(C_URL_MAINPAGE.'?'.$this->getQueryString());
	}
	
	function getReturnUrl($param='return')
	{
		return base64_decode($this->getRequest("param"));
	}
	
	function redirectToReturn($param='return') {
		Redirect(base64_decode($this->getRequest($param)));
	}
}
?>