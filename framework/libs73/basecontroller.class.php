<?php
//abstract class for building controllers

class BaseController extends BaseObject 
{
	var $op;//current action (method name)
	var $default_op; //default action
	var $mastertemplate; //path to master template
	var $supress_defaults = false; //if this is true , the defaults() method will not be called. otherwise it will
	var $master_vars = array();//internal array to hold variables
	/**
	 * @var  Controlvars $control
	 */
	var $control;//ControlVars variable to access the params
		
	/**
	 * Constructor
	 *
	 * @param string $op -> what method to call . if nothing is provided , will call the $default_op method
	 * @return BaseController
	 */
	function BaseController($op)
	{
		if ($op && method_exists($this, $op))
		{
			$this->op = $op;
		}
		else 
		{
			$this->op = $this->default_op;
		}
		$this->control = new ControlVars();
		//push current controller and action to stack, for the view class to know what to do for default values
		usingClass('Stack');
		$stack = &Stack::getInstace();
		$stack->push(array("op" => $this->op, "controller" => str_replace('controller', '',strtolower(get_class($this)))));
	}
	 function __construct($op)
	{
		if ($op && method_exists($this, $op))
		{
			$this->op = $op;
		}
		else 
		{
			$this->op = $this->default_op;
		}
		$this->control = new ControlVars();
		//push current controller and action to stack, for the view class to know what to do for default values
		usingClass('Stack');
		$stack = &Stack::getInstace();
		$stack->push(array("op" => $this->op, "controller" => str_replace('controller', '',strtolower(get_class($this)))));
	}
	/**
	 * Set the master template path
	 *
	 * @param string $mastertemplate
	 */
	function setMasterTemplate($mastertemplate)
	{
		$this->mastertemplate = $mastertemplate;
	}
	
	/**
	 * will load the master template, set all the vars into it,
	 * and set the $result param in the "content" variable
	 * from the master template and return the result
	 *
	 * @param string $result
	 * @return string
	 */
	function compileTemplates($result)
	{
		if (!$this->supress_defaults)
		{
			$this->defaults();
		}
		
		if ($this->mastertemplate)
		{
			$template = new View($this->mastertemplate);
			
			if (!empty($this->master_vars))
			{
				foreach ($this->master_vars as $var => $value)
				{
					$template->assign($var, $value);
				}
				
			}
			$template->assign("content", $result);
			$retStr = $template->getString();
		}
		else 
		{
			$retStr = $result;
		}
		return $retStr;
	}
	
	/**
	 * Sets a temlpate var in the master template
	 *
	 * @param mixed $var
	 * @param mixed $value
	 */
	function setMasterVar($var, $value)
	{
		$this->master_vars[$var] = $value;
	}
	
	/**
	 * Deprecated - was used 
	 * to put the output of another controller
	 * in a template var $varName from the masterTemplate
	 *
	 * @param string $varName
	 * @param string $module
	 * @param string $op
	 */
	function attachController($varName, $module, $op=null)
	{
		$controller = $module."Controller";
		if (!is_file(C_PATH_CONTROLLERS.strtolower($controller).".class.php"))
			trigger_error("Error: unable to load controller ".$controller);
		require_once(C_PATH_CONTROLLERS.strtolower($controller).".class.php");
		$c = new $controller($op);
		$this->setMasterVar($varName, $c->dispatch());
	}
	
	/**
	 * The actions in this method will be called
	 * everytime the controller is called (if the surpress_defaults() function 
	 * is not called). This is usualy overriden in the Controller
	 */
	function defaults()
	{
	}
	
	/**
	 * If this function is called, the defaults() method will not be
	 * called when the controller is run
	 *
	 */
	function supress_defaults()
	{
		$this->supress_defaults = true;
	}
	
	//do the do 
	function dispatch()
	{
		
		$op = strtolower($this->op);
		$result = $this->$op();
		//pop from the stack
		usingClass("Stack");
		$stack = &Stack::getInstace();
		$stack->pop();
		
		return $this->compileTemplates($result);
	}
	
	/**
	 * Shortcut for $this->control->getRequest($var)
	 * Retrieves a variable value from request array of current controller
	 * @param string $var
	 * @return string
	 */
	function getRequest($var)
	{
		return $this->control->getRequest($var);
	}
	
	/**
	 * Shortcur for $this->control->getBase64Return()
	 * Returns a base64 encoded string representing $_SERVER['QUERY_STRING'] in order to pass to a form/url to be able to return to current page
	 *  [TODO] - to include POST params too by calling something similar to ReproduceFormInput()
	 * @return string
	 */
	function getReturn()
	{
		return $this->control->getBase64return();
	}
	
	
	/**
	 * Shortcut for $this->control->redirectToReturn()
	 *
	 * @param string$param name of request param that holds base64 encoded return url
	 */
	function redirectToReturn($param='return')
	{
		$this->control->redirectToReturn($param);
	}
}
?>
