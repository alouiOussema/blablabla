<?php
class Registry extends Object 
{
	public $objects = array();
	
	/**
	 * @return  Registry
	 */
	static function &getInstance()
	{
		static $registry = null;
		if (!$registry)
		{
			$registry = new Registry;
		}
		return $registry;
	}
	
	function put($reference, &$object)
	{
		$this->objects[$reference] = &$object;
	}
	
	function &get($reference)
	{
		return $this->objects[$reference];
	}
	
	function objectExists($reference)
	{
		if ($this->objects[$reference] != null)
		{
			return true;
		}
		else 
		{
			return false;
		}
	}
}

?>