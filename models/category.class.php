<?php
	class Category extends Model
	{
		/**
		 * Returns all children of current category in objectual form
		 *
		 * @param int $start
		 * @param int $count
		 * @param string $ordby
		 * @return array 
		 */
		function getChildren($start =0, $count = 0, $ordby = null)
		{
			$categ = new Category();
			$categ->parent_id = $this->id;
			$categ->deleted = "0";
			$objs = $categ->findObjects($start, $count, $ordby);
			return $objs;
		}
		
		
		 function getLevel1and21()
		{
			$categories = array();
			$category = new Category();
			$category->parent_id = "0";
			$category->deleted = "0";
			$category->enabled = "1";
			$categories = $category->getArray(0,0,'pos');
			
			return $categories;
		}
		function getLevel1and_Subcategory()
		{
			$categories = array();
			$category = new Category();
			$category->parent_id = $this->id;
			$category->deleted = "0";
			$category->enabled = "1";
			$categories = $category->getArray(0,0,'pos');
			
			return $categories;
		}
		
		
		
		/**
		 * Returns all children of current category in arrays form
		 *
		 * @param int $start
		 * @param int $count
		 * @param string $ordby
		 * @return array
		 */
		function getChildrenArray($start =0, $count = 0, $ordby = null)
		{
			$category = new Category();
			$category->parent_id = $this->id;
			$category->deleted = 0;
			return $category->getArray($start, $count, $ordby);
		}
		
		/**
		 * Returns an array representing the category tree 
		 *
		 * @param int $rootID //id of the category that should be the root (will return the subtree starting from this category, all the whole tree if it's 0)
		 * @param array $exclude - array of ids of catgories to exclude
		 * @param int $level // level count, set by recursion, just leave 0 in the method call
		 * @param array $filterFields // array  of fields  in form:  $field => $value  , to filter by
		 * @return array
		 */
		function getTree($rootID = 0, $exclude = array(), $level = 0, $filterFields = array())
		{
			static $tree;
			if($rootID == 0) $tree = array();
			$parent = new Category();
			$parent->id = $rootID;
			foreach($filterFields as $var)
				$parent->$var = $this->$var;
			$children = $parent->getChildren(0, 0, "name");
			foreach($children as $child) {
				if($child->deleted) continue;
				if(in_array($child->id, $exclude)) continue;
				$tree[] = array("item" => $child, "level" => $level);
				array_merge($tree, $this->getTree($child->id, $exclude, $level + 1, $filterFields));
			}
			return $tree;
		}
		
		/**
		 * Returns the branch of the tree from the root to the current category ($categ1, $subcateg1, $subsubcateg1)
		 *
		 * @param int $id // id of the category to get the path for  , null means it will use the current category
		 * @return array
		 */
		function getPath($id=null) {
			if (!$id) {
				$id = $this->id;
			}
			if (!$id) {
				return array();
			}
			
			$path = array();
			$category = new Category();
			$category->get($id);
			array_push($path, clone($category));
			while ($parent_id = $category->parent_id) {
				$category->reset();
				$category->get($parent_id);
				array_push($path, clone($category));
			}
			return array_reverse($path);
		}
		
		/**
		 * Returns an array with first level categories and second level
		 *
		 */
		function getLevel1and2()
		{
			$categories = array();
			$category = new Category();
			$category->parent_id = "0";
			$category->deleted = "0";
			$category->enabled = "1";
			$categories = $category->getArray(0,0,'pos');
			foreach ($categories as $key => $maincategory)
			{
				$category->reset();
				$category->parent_id = $maincategory['id'];
				$category->deleted = "0";
				$category->enabled = "1";
				$categories[$key]['subcategories'] = $category->getArray(0,0, 'pos');
			}
			return $categories;
		}
		
		/**
		 * Returns the categories in the form of an array of id => name , with spaces padded to the left of the name to 
		 * show the category level (e.g. depth)
		 *
		 * @param int $rootID // where to start from
		 * @param array $exclude //array of ids of categories to exclude
		 * @param array $filterFields // field values to filter by
		 * @return array
		 */
		function getFormattedList($rootID = 0, $exclude = array(), $filterFields = array())
		{
			$list = array();
			foreach($this->getTree($rootID, $exclude, 0, $filterFields) as $arr)
			{
				$list[$arr["item"]->id] = str_repeat("&nbsp;", $arr['level'] * 3)  . $arr['item']->name;
			}
			return $list;
		}
		
		
		function getFormattedListEn($rootID = 0, $exclude = array(), $filterFields = array())
		{
			$list = array();
			foreach($this->getTree($rootID, $exclude, 0, $filterFields) as $arr)
			{
				$list[$arr["item"]->id] = str_repeat("&nbsp;", $arr['level'] * 3)  . $arr['item']->name_en;
			}
			return $list;
		}
		
		/**
		 * Returns the categories and products in the form of an array of id|type => name (where type is c for category and p for product), with spaces padded to the left of the name to 
		 * show the category/product level 
		 *
		 * @param int $rootID // where to start from
		 * @param array $exclude //array of ids of categories to exclude
		 * @param array $filterFields // field values to filter by
		 * @return array
		 */
		function getFormatedListWithProducts($rootID = 0, $exclude = array(), $filterFields = array()) {
			$list = array();
			foreach($this->getTree($rootID, $exclude, 0, $filterFields) as $arr)
			{
				$list[$arr["item"]->id."|c"] = str_repeat("&nbsp;", $arr['level'] * 3)  . $arr['item']->name;
				$products = $arr["item"]->getProducts();
				foreach ($products as $product)
				{
					$list[$product->id."|p"] = str_repeat("&nbsp;", $arr['level'] * 4) . $product->name;
				}
			}
			return $list;
		}
		
		/**
		 * Returns a json encoded string containing the formated list of categories with products
		 *
		 * @param int $rootID // where to start from
		 * @param array $exclude //array of ids of categories to exclude
		 * @param array $filterFields // field values to filter by
		 * @return array
		 */
		function getJSONFormatedList($rootID = 0, $exclude = array(), $filterFields = array()) {
			usingClass('JSON');
			$items = array();
			foreach ($this->getTree($rootID, $exclude, 0, $filterFields) as $arr) 
			{
				$categ = array(
					"id" 		=> $arr['item']->id,
					"name"	=> str_repeat("", $arr['level'] * 3)  . $arr['item']->name,
					"products"  => array(
					
					)
				);
				foreach ($arr['item']->getProducts() as $product) 
				{
					array_push($categ["products"], array(
						"id" => $product->id, 
						"name" => str_repeat("", $arr['level'] * 4) . $product->name
					));
				}
				array_push($items, $categ);
			}
			$jsonencoder = new json();
			return $jsonencoder->encode($items);
		}
		
		/**
		 * Gets an array with the products in the current category (objectsl)
		 *
		 * @return array
		 */
		function getProducts() {
			usingModel("Product");
			if (!$this->id) {
				return array();
			}
			$product = new Product();
			return $product->getByCategory($this->id);
		}
		
		/**
		 * Gets an array with the products in the current category (arrays), repeating for each color
		 *
		 * @return array
		 */
		function getProductsWithColors()
		{
			usingModel("Product");
			if (!$this->id) {
				return array();
			}
			
			$product = new Product();
			return $product->getByCategoryWithColors($this->id);
		}
		
		/**
		 * Gets array with products from this category, with limiting for pagination
		 *
		 * @param int $start
		 * @param int $count
		 * @param string $orderby
		 * @param int $nrel
		 */
		function getPagedProducts($start="0", $count, $orderby, &$nrel)
		{	
			usingModel("Option");
			$option = new Option();
			if (!$start)
				$start = "0";
			if (!$this->id)
			{
				return array();
			}
			$db = DBFactory::getInstance();
			/*if ($option->getValue("autodeactivate"))
			{
				$cond = ' AND stocks.stock_value > 0 ';
			}*/
			$from = '	FROM
					products
				INNER JOIN product_category_maps m ON m.product=products.id AND m.category='.$this->id.'
				
						LEFT JOIN promotions ON promotions.id=products.promotion AND UNIX_TIMESTAMP(NOW()) < UNIX_TIMESTAMP(promotions.expiration_date) AND UNIX_TIMESTAMP(NOW()) >= UNIX_TIMESTAMP(promotions.creation_date) 
				
				LEFT JOIN (
					SELECT product, attribut_value, picture, alt FROM product_images GROUP BY product
				) product_images ON product_images.product=products.id 
			   
				WHERE  products.deleted=0 AND products.enabled=1
				';
			
			/*
			LEFT JOIN product_attributs ON product_attributs.product=products.id
			
			NOT ISNULL(attribut_values.value) 
				AND 
				LEFT JOIN attribut_values ON attribut_values.id=product_attributs.attribut_value AND attribut_values.attribut=2
			
				INNER JOIN (
					SELECT
						stocks.product AS product,
						stock_attributs.attribut_value AS color,
						SUM(stocks.stock_value) AS stock_value
					FROM
						product_stocks stocks
					INNER JOIN stock_attributs ON stock_attributs.stock=stocks.id
					INNER JOIN attribut_values ON stock_attributs.attribut_value=attribut_values.id AND attribut_values.attribut=2
					GROUP BY CONCAT(stocks.product, "_", stock_attributs.attribut_value)
				) stocks ON stocks.product=products.id AND stocks.color=attribut_values.id
			*/
			$sql = 'SELECT
					COUNT(products.id) AS total '
				.$from.$cond;
		//printDebug($sql);exit;
			$db->query($sql);
			$nrel = $db->getScalar();
			
			$sql = '
				SELECT
					products.id AS id,
					products.name AS name,
					products.name_en AS name_en,
					products.description_en AS description_en,
					products.price AS price,
					products.description  AS description ,
					products.ventep AS ventep,
					promotions.value AS promotion,
					product_images.picture AS picture,
					product_images.alt AS alt '.$from	.$cond.'
				ORDER BY '.$orderby.'
				LIMIT '.$start.','.$count.'
			';
//	printDebug($sql);exit;
			$db->query($sql);
			$products = $db->getArray();
			return $products;
		}
		
		/**
		 * Method called by the listing in the banner management module, returns all categories, with padding for each level
		 * [TODO] -- make this more efficient, becouse it is very unefficient -
		 */
		function getListing($start, $count, $orderby, &$nrel, $where)
		{
			$this->deleted = "0";
			$nrel = $this->getCount();
			
			$list = $this->getFormattedList();
			$ret = array();
			$c = 0;
			foreach ($list as $id => $item)
			{
				if ($c >= $start && $c < ($start + $count))
				{
					array_push($ret, array("id" => $id ,"name" => $item));
				}
				else if($c > $start + $count)
				{
					break;
				}
				$c++;
			}
			return $ret;
		}
		
		/**
		 * Gets all the subcategories of the current category. Used for listing
		 *
		 * @param int $start
		 * @param int $count
		 * @param string $orderby
		 * @param int $nrel
		 * @param string $where
		 * @return array
		 */
		function getSubcategoriesList($start, $count, $orderby, &$nrel, $where) {
			$db = DBFactory::getInstance();
			if (!$this->id) {
				$this->id = 0;
			}
			$sql = '
				SELECT COUNT(*) AS total FROM categories '.$where.' AND deleted=0
			';
			$sql .= ' AND parent_id='.$this->id.' ';
			$db->query($sql);
			$nrel = $db->getScalar();
			$sql = '
				SELECT
					categories.id AS id,
					categories.name AS name,
					categories.enabled AS enabled,
					IF(COUNT(subcategories.id)=0, "-", COUNT(subcategories.id)) AS subcategories
				FROM
					categories
				LEFT JOIN categories subcategories ON subcategories.parent_id=categories.id AND subcategories.deleted=0
				
				'.$where.'
				AND categories.parent_id='.$this->id.' 
				AND categories.deleted=0 
				GROUP BY categories.id
				ORDER BY '.$orderby.'
				LIMIT '.$start.','.$count.'
			';
			$db->query($sql);
			return $db->getArray();
		}
		
		/**
		 * If the current category is disabled, enable it, otherwise disable it
		 *
		 */
		function enabledisable() {
			if (!$this->id) {
				return false;
			}
			$this->enabled = $this->enabled ? 0 : 1;
			$this->save();
		}
		
		/**
		 * Move the category up one position
		 *
		 */
		function moveUp() {
			$db = DBFactory::getInstance();
			if($this->pos <= 1) return;
	
			//change pos with the one above
			$sql = "SELECT id, pos FROM categories WHERE parent_id = {$this->parent_id} AND pos < " . ($this->pos) . " AND deleted = 0
					ORDER BY pos DESC
					LIMIT 1";
	
			$db->query($sql);
			$row = $db->getArray();
			$changeID = $row[0]['id'];
			$changePos = $row[0]['pos'];
	
			if($changeID)
			{
				$sql = "UPDATE categories SET pos = {$this->pos} WHERE id=$changeID";
				$db->query($sql);
	
				$this->pos = $changePos;
				$this->save();
			}
		}
		
		/**
		 * Move the category down one position
		 *
		 */
		function moveDown() {
			$db = DBFactory::getInstance();
			$sql = "SELECT max(pos) FROM categories WHERE parent_id = {$this->parent_id} AND deleted=0";
			$db->query($sql);
			$maxPos = $db->getScalar();
			if($this->pos >= $maxPos) return;
	
			//change pos with the one above
			$sql = "SELECT id,pos FROM categories WHERE parent_id = {$this->parent_id} AND pos > " . ($this->pos) . " AND deleted = 0
					ORDER BY pos ASC LIMIT 1";
	
			$db->query($sql);
			$row = $db->getArray();
			$changeID = $row[0]['id'];
			$changePos = $row[0]['pos'];
	
			if($changeID) {
				$sql = "UPDATE categories SET pos = {$this->pos} WHERE id=$changeID";
				$db->query($sql);
	
				$this->pos = $changePos;
				$this->save();
			}
		}
		
		/**
		 * Called on insert , to set the new category position
		 *
		 * @return int
		 */
		function getNextHighestPos() {
			$db = DBFactory::getInstance();
			$sql = 'SELECT IFNULL(MAX(pos),0) AS pos FROM categories WHERE parent_id='.$this->parent_id.' AND deleted=0';
			$db->query($sql);
			$pos = $db->getScalar();
			return (++$pos);
		}
		
		/**
		 * Insert the current category
		 *
		 * @return int //id of the inserted category
		 */
		function insert() {
			$this->pos = $this->getNextHighestPos();
			return parent::insert();
		}
		
		/**
		 * Soft delete the category
		 *
		 * @param int $id
		 */
		function delete($id=null) {
			if (!$id) {
				$id = $this->id;
			}
			if ($id) {
				$this->deleted = 1;
				$this->save();
			}
		}
		
		/**
		 * Gets all labels that 
		 * are found in this category
		 *
		 */
		function getLabels() {
			$db = DBFactory::getInstance();
			if (!$this->id)
			{
				return array();
			}
			$sql = '
				SELECT 
					labels.id,
					labels.name
				FROM
					labels
				INNER JOIN products ON products.label=labels.id
				INNER JOIN product_category_maps m ON m.product=products.id AND m.category='.$this->id.'
				GROUP BY labels.id
			';
			$db->query($sql);
			return $db->getArray();
		}
		
		function getMainCategory()
		{
			if (!$this->id)
			{
				return false;
			}
			$category = new Category();
			$category->get($this->id);
			while ($category->parent_id > 0) {
				$category->get($category->parent_id);
			}
			return $category;
		}
		function getProductscount($start="0", $count, $orderby)
  { 
   
 
   
   if (!$this->id)
   {
    return 0;
   }
   
   
   
   
   $db = DBFactory::getInstance();
   
   $sql = '
    SELECT
    COUNT(products.id) AS total
     
     
    FROM
     products 
   products
				INNER JOIN product_category_maps m ON m.product=products.id AND m.category='.$this->id.'
				
    LEFT JOIN product_attributs ON product_attributs.product=products.id
	LEFT JOIN attribut_values ON attribut_values.id=product_attributs.attribut_value AND attribut_values.attribut=1

	WHERE products.deleted=0 AND products.enabled=1
  
    ORDER BY '.$orderby.'
    
   ';
   
 //var_dump($sql);exit;
   $db->query($sql);
   $products = $db->getScalar();
   //var_dump($products);exit;
   return $products;
  }
	}
?>