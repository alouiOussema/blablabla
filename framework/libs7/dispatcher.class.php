<?
/**
 * This class is responsible with mapping the request to the apropiate controller and
 * output the result. This is the only place where output is made to the browser (at least
 * in theory :) )
 */
/*error_reporting(E_ALL); 
ini_set("display_errors", 1);*/
class Dispatcher extends Object 
{
	//this is set from the framework/config/config.inc.php file. if no param was 
	//found in the request, this is what will be loaded
	var $defaultPage = C_DEFAULT_PAGE;
	
	/**
	 * Constructor
	 *
	 * @return Dispatcher
	 */
	/*function Dispatcher() {
		usingClass("Registry");
		$registry = Registry::getInstance();
		$registry->put("dispatcher", $this); 
	}*/
	 function __construct() {
		usingClass("Registry");
		$registry = Registry::getInstance();
		$registry->put("dispatcher", $this); 
	}
	
	/**
	 * Here is where the magic happens
	 */
	function dispatch()
	{
		//set the apropiate language (not the case in this project though)
		$control = ControlVars::getInstance();
		if ($control->getRequest('lang'))
		{
			$_SESSION['lang'] = strtolower($control->getRequest('lang'));
		}
		if ($_SESSION['lang'])
		{
			$lang = $_SESSION['lang'];
		}
		else 
		{
			$lang = 'en';
		}
		$_SESSION['lang'] = $lang;
		
		//the modules array is defined in the framework/config/modules.inc.php file
		//it is an associative array in which we map controller names to user types 
		//as defined in the C_USER_FLAGS constant in config.inc.php. this is used
		//to set what level the user must be to be able to load this controller. 
		//we get this array from the registry object
		$registry = Registry::getInstance();
		$op = strtolower($control->getRequest(OP));
		$modules = $registry->get("modules");
		//the module is what comes in the REQUEST param from $_REQUEST. the REQUEST 
		//constant is the name of the variable from $_REQUEST that will tell us what controller to load
		//by default it is "op"
		$module = ($control->getRequest(REQUEST) && in_array($control->getRequest(REQUEST), array_keys($modules))) ? $control->getRequest(REQUEST) : C_DEFAULT_PAGE;
		//check if the user has permissions to access this controller, otherwise 
		//send him to the login page. 
		
		if ($this->checkPerms($modules[$module], $_SESSION['category']))
		{
			//if it's an admin page, we need to check also in the database
			//for further credentials
			if ($modules[$module] == "admin")
			{
				if (!$_SESSION['uid'])
				{
					Dispatcher::sendTo(C_ADMIN_LOGIN_PAGE);
				}
				usingModel("Admin");
				$admin = new Admin();
				$admin->get($_SESSION['uid']);
				if (!$admin->hasAccessTo($module))
				{
					Dispatcher::sendTo(C_ADMIN_LOGIN_PAGE);	
				}
				else 
				{//we're good to go 
					$mod = strtolower($module);
				}
			}
			else 
			{//also good to go 
				$mod = strtolower($module);
			}
			
		}
		else 
		{
			if ($modules[$module] == "admin")
			{
				Dispatcher::sendTo(C_ADMIN_LOGIN_PAGE);//defined in config.inc.php
			}
			else 
			{
				Dispatcher::sendTo(C_LOGIN_PAGE); //defined also in config.inc.php
			}
		}
		//if we got here, it means we are ok with permissions
		//so load up the controller, make it sing and output it to screen
		$className = ucfirst(strtolower($mod))."Controller";
		usingController($className);
		$class = new $className($op);
		$result = $class->dispatch();
		echo $result;
	}
	
	/**
	 * This function returns the 
	 * index of the occurence of flagString
	 * in the array obtained by spliting 
	 * the flagsString using the | character.
	 *
	 * @param string$flagsString
	 * @param string $flagText
	 * @return int 
	 */
	 function flagOrder($flagsString,$flagText) 
	 {
                $retVal = "";
                
                $flagsArray = explode('|',$flagsString);
                $contor = 0 ; 
                foreach($flagsArray as $val)
                {
                        if ($val == $flagText)  $retVal = $contor;
                        $contor++;
                }
                
                return $retVal;
        }
      
        /**
         * Checks if the $userCategory is good enough
         * (e.g. small enough -> the smaller a category is, 
         * the more permissions it has) to access the page
         * with the access requirement $pagePermsFl. 
         * @param string $pagePermsFl
         * @param int $userCategory
         * @return bool
         */
        function checkPerms($pagePermsFl, $userCategory)
        {
                $retVal = false;
                if ((isset($userCategory)) &&($userCategory!="") && ($userCategory!=null) && ($userCategory <= $this->flagOrder(C_USER_FLAGS,$pagePermsFl)) )
                {
                        $retVal = true;
                }
                if ($pagePermsFl == 'notlogged')
                {
                        $retVal = true;
                }
                return $retVal;
        }
        
        /**
         * This is the basic function for url building (no rewritten urls though - for that there will be different functions)
         *
         * @param string $module // the name of the controller
         * @param string $addpath // other parameters such as the action , and others, in the form of param1=1&param2=2
         * @return string
         */
        function getPageUrl($module, $addpath="")
	{
		/*$retVal = C_URL_MAINPAGE."?".REQUEST."=".$module;
		if ($addpath)
		{
			$retVal .= "&".$addpath;
		}
		return $retVal;*/
		$retVal = C_SERVER_NAME.'/'.C_URL_MAINPAGE."?".REQUEST."=".$module;
		if ($addpath)
		{
			$retVal .= "&".$addpath;
		}
		return $retVal;
	}
		   function getPageUrl1($module, $addpath="")
	{
	
	
		$retVal = C_SERVER_NAME.'/'.C_URL_MAINPAGE."?".REQUEST."=".$module;
		if ($addpath)
		{
			$retVal .= "&".$addpath;
			
		}
		
		return $retVal;
	}
	
	/**
	 * Builds an url using getPageUrl and redirects to it 
	 *
	 * @param string $module
	 * @param string $addPath
	 */
	function sendTo($module, $addPath = "")
	{
		Redirect(Dispatcher::getPageUrl($module, $addPath));
	}
		function sendTo1($module, $addPath = "")
	{
	
		Redirect(Dispatcher::getPageUrl1($module, $addPath));
	}
	function get_url1($params = array(), &$smarty_obj)
	{
		usingClass("Stack");
		$stack = Stack::getInstace();
		$item = $stack->getLastItem();
		$op =  strtolower($params['op'] ? $params['op'] : $item['controller']);
		unset($params['op']);
		$addpath = '';
		foreach ($params as $key => $value)
		{
			 if (strlen($addpath)) $addpath .= '&';
                		$addpath .= ($key) . '=' . ($value);
		}
		return Dispatcher::getPageUrl1($op, $addpath);
	}
	/**
	 * checks if the current user belongs to the given category
	 *
	 * @param string $userType
	 * @param bool $strict - if true checks if user is exactly that category, otherwise if it is that category or greater
	 * @return bool
	 */
	static function isUserType($userType="admin", $strict=false) {
		if (isset($_SESSION['category']) && is_numeric($_SESSION['category']))
		{
			$dispatcher = Dispatcher::getInstance();
			if (!$strict) 
			{
				if ($_SESSION['category'] <= $dispatcher->flagOrder(C_USER_FLAGS, $userType))
				{
					return true;
				}
				else 
				{
					return false;
				}
			}
			else 
			{
				if ($_SESSION['category'] == $dispatcher->flagOrder(C_USER_FLAGS, $userType))
				{
					return true;
				}
				else 
				{
					return false;
				}				
			}
		}
		else 
		{
			if ($userType == "notlogged")
			{
				return true;
			}
			else 
			{
				return false;
			}
		}
	}
	
	/**
	 * Gets singleton instance of the Dispatcher object
	 *
	 * @return Dispatcher
	 * 
	  */
	 function &getInstance()
	{
		static $dispatcher;
		if (!$dispatcher)
		{
			$dispatcher = new Dispatcher();
		}
		return $dispatcher;
	}
	
	function get_url($params = array(), &$smarty_obj)
	{
		usingClass("Stack");
		$stack = Stack::getInstace();
		$item = $stack->getLastItem();
		$op =  strtolower($params['op'] ? $params['op'] : $item['controller']);
		unset($params['op']);
		$addpath = '';
		foreach ($params as $key => $value)
		{
			 if (strlen($addpath)) $addpath .= '&';
                		$addpath .= ($key) . '=' . ($value);
		}
		return Dispatcher::getPageUrl($op, $addpath);
	}
	
	function getFriendlyUrl($object_id , $type="annonce", $page=0, $orderby=null)
	{
	
		usingModel("URL");
		$url = new URL();
		$return = '';
		
		//$url->is_category = ($type == "annonce" ? 0 : ($type == "stade" ? 1 : $type == "news"?3:2));
	
		if($type == "service")
		$url->is_category = 2 ;
		else if($type == "formation")
		$url->is_category = 1 ;
		else
		$url->is_category =3 ;

		$url->object_id = $object_id;
		if ($url->findFirst())
		{
			$return = $url->page;
		}
		else 
		{
			$page_name = $url->generateNewPageName($object_id, $type);
			$url->page = $page_name;
			$url->save();
			$return = $page_name;
		}
		
		if ($page)
		{
			$return.= '-'.$page;
		}
		if ($orderby)
		{
			$return .= clean('_'.$orderby);
		}
		return $return;
	}
	
	/**
	 * Adaptation for smarty
	 */
	function get_friendly_url($params = array(), &$smarty_obj)
	{
		return $this->getFriendlyUrl($params['id'], $params['type'], $params['page'], $params['orderby']);
	}
	static function get_friendly_url2($params = array())
	{
		return Dispatcher::getFriendlyUrl($params['id'], $params['type'], $params['page'], $params['orderby']);
	}
}
?>
