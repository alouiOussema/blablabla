<?php
class Option extends Model 
{
	function getValue($name)
	{
		$option = new Option();
		$option->name = $name;
		$option->findFirst();
		return $option->value;
	}
	
	function setValue($name, $value)
	{
		$option = new Option();
		$option->name = $name;
		$option->findFirst();
		$option->value = $value;
		$option->save();
	}
}
?>