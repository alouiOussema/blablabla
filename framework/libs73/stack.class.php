<?php
/**
 * Simulates a stack
 *
 */
class Stack extends BaseObject 
{
	var $items;//the holder
	
	/**
	 * Constructor
	 *
	 * @return Stack
	 */
	/*function Stack() {
		$this->items = array();
	}*/
	function __construct()
	{
	$this->items = array();
	}
	/**
	 * Push an item in the stack
	 *
	 * @param mixed $item
	 */
	function push($item)
	{
		array_push($this->items, $item);
	}
	
	/**
	 * get last item and delete it from the list
	 *
	 * @return mixed
	 */
	function pop()
	{
		return array_pop($this->items);
	}
	
	//without popping it
	function getLastItem()
	{
		return $this->items[count($this->items) - 1];
	}
	
	/**
	 * Get singleton instance of this class
	 *
	 * @return Stack
	 */
	static function &getInstace()
	{
		static $stack;
		if (!$stack)
		{
			$stack = new Stack();
		}
		return $stack;
	}
}
?>