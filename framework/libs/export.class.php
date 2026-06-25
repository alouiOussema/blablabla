<?php
class Export extends Object 
{
	//model class which returns products
	public $model;
	//array with model fields 
	public $format;
	//field separator. default is "|"
	public $separator;
	//line separator ("\n")
	public $line_separator;
	public  $delegate;
	//stuff to put in the head of the file
	public $precontent;
	
	public function Export($model)
	{
		$this->model = $model;
		$this->format = array();
		$this->separator = "|";
		$this->line_separator = "\n";
	}
	
	public function setDelegate($delegate)
	{
		$this->delegate = $delegate;
	}
	
	public function getResult()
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