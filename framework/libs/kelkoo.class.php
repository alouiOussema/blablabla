<?php
usingClass("Export");
class Kelkoo extends Export 
{
	function Kelkoo($model)
	{
		parent::Export($model);
		$this->line_separator = "\r\n";
		$this->format = array("url", "name", "description", "price", "id", "picture", "availability", "shipping");
		$this->separator = "\t";
		$this->precontent = '#country=fr'.$this->line_separator.'#type=basic'.$this->line_separator.'#currency=EUR'.$this->line_separator;
		$this->precontent.= 'url'.$this->separator.'title'.$this->separator.'description'.$this->separator.'price'.$this->separator.'offerid'.$this->separator.'image'.$this->separator.'availability'.$this->separator.'deliverycost'.$this->line_separator;
	}
}
?>