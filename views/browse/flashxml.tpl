<?xml version="1.0"?>
<root>
<product1>
	<name>{$product1->name}</name>
	<image>{$smarty.const.C_URL_THUMBS_MEDIUM}/{$product1->picture}</image>
	<oldprice>{$product1->price}</oldprice>
	<newprice>{$product1->promoprice}</newprice>
	<url>{dispatcher->get_friendly_url type='product' id=$product1->id orderby=$product1->color}</url>
</product1>

<product2>
	<name>{$product2->name}</name>
	<url>{dispatcher->get_friendly_url type='product' id=$product2->id orderby=$product2->color}</url>
</product2>
	
<product3>
	<name>{$product3->name}</name>
	<url>{dispatcher->get_friendly_url type='product' id=$product3->id orderby=$product3->color}</url>
</product3>


<product4>
	<name>{$product4->name}</name>
	<url>{dispatcher->get_friendly_url type='product' id=$product4->id orderby=$product4->color}</url>
</product4>
</root>