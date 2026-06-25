<?php
usingClass("Export");

class Leguide extends Export 
{
	function Leguide($model)
	{
		parent::Export($model);
		$this->format = array("category", "id", "name", "price", "url", "picture", "description", "shipping", "availability", "label");
		$this->separator = "|";
		$this->line_separator = "\r\n";
	}
}
?>