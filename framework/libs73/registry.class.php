<?php
class Registry extends BaseObject 
{
	var $BaseObjects = array();
	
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
	
	function put($reference, &$BaseObject)
	{
		$this->BaseObjects[$reference] = &$BaseObject;
	}
	
	function &get($reference)
	{
		return $this->BaseObjects[$reference];
	}
	
	function BaseObjectExists($reference)
	{
		if ($this->BaseObjects[$reference] != null)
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