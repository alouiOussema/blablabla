<?php
/**
 * Wrapper class for the smarty template system
 */
class View extends Smarty 
{
	var $template;//template name to process
	/**
	 * Constructor
	 *
	 * @param string $template
	 * @return View
	 */
	 
	 function __construct($template=null)
	{
	parent::__construct();
		//parent::register_Object("dispatcher", Dispatcher::getInstance());
		$dispatcher = new Dispatcher();
		parent::register_Object("dispatcher", $dispatcher);
		$this->template_dir = C_PATH_TEMPLATES;//set in config.inc.php
		$this->compile_dir = C_PATH_TEMPLATES_COMPILED;//idem
		if ($template) 
		{//try to load the template received as param
			$this->template = $template;
		}
		else 
		{//otherwise try to load the template in the directory as the same name as the current controller and the filename the same as the current method
			usingClass("Stack");
			$stack = Stack::getInstace();
			$item = $stack->getLastItem();
			$filename = strtolower($item['controller']."/".$item["op"].".tpl");
			if (file_exists(C_PATH_TEMPLATES.$filename)) {
				$this->template = $filename;
			} else {
				trigger_error("Error: could not load template ".C_PATH_TEMPLATES.$filename);
			}
		}
	}
	/*function View($template=null)
	{
		parent::Smarty();
		parent::register_Object("dispatcher", Dispatcher::getInstance());
		$this->template_dir = C_PATH_TEMPLATES;//set in config.inc.php
		$this->compile_dir = C_PATH_TEMPLATES_COMPILED;//idem
		if ($template) 
		{//try to load the template received as param
			$this->template = $template;
		}
		else 
		{//otherwise try to load the template in the directory as the same name as the current controller and the filename the same as the current method
			usingClass("Stack");
			$stack = Stack::getInstace();
			$item = $stack->getLastItem();
			$filename = strtolower($item['controller']."/".$item["op"].".tpl");
			if (file_exists(C_PATH_TEMPLATES.$filename)) {
				$this->template = $filename;
			} else {
				trigger_error("Error: could not load template ".C_PATH_TEMPLATES.$filename);
			}
		}
	}*/
	
	/**
	 * Return the result of parsing the template
	 *
	 * @return string
	 */
	function getString() 
	{
		return $this->fetch($this->template);
	}
	
	/**
	 * Assign a variable in the template. 
	 * I don't know why I have written this
	 * method as it is identical to the one
	 * in Smarty
	 *
	 * @param string $var //name of the var in smarty
	 * @param mixed $val// value
	 */
	function assign($tpl_var, $value=null)
	{
		parent::assign($tpl_var, $value);
	}
}
?>