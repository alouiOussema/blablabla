<?php
class Export extends BaseObject 
{
	//model class which returns products
	var $model;
	//array with model fields 
	var $format;
	//field separator. default is "|"
	var $separator;
	//line separator ("\n")
	var $line_separator;
	//delegate function to call in model
	var $delegate;
	//stuff to put in the head of the file
	var $precontent = '';
	
	function Export($model)
	{
		$this->model = $model;
		$this->format = array();
		$this->separator = "|";
		$this->line_separator = "\n";
	}
	
	function setDelegate($delegate)
	{
		$this->delegate = $delegate;
	}
	
	function getResult()
	{
		if ($this->delegate)
		{
			$function = $this->delegate;
		}
		else 
		{
			$function = "getArray";
		}
		$products = $this->model->$function();
		$result = $this->precontent;
		foreach ($products as $product)
		{
			$arr = array();
			foreach ($this->format as $field)
			{
				array_push($arr, $product[$field]);
			}
			$result .= implode($this->separator, $arr).$line_separator;
		}
		return $result;
	}
}
?>