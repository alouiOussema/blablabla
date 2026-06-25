<?php
	class Commercial extends Model
	{
		var $search;
		
		/**
		 * Get the product list for the listing, optionally filtering by $this->search
		 *  used in admin
		 * @param int $start
		 * @param int $count
		 * @param string $orderby
		 * @param int $nrel
		 * @param string $where
		 * @return array
		 */
		function getList($start, $count, $orderby, &$nrel, $where)
		{
			
			$parts = explode(" ",$orderby);
			switch (trim($parts[0]))
			{
				case "id":
					$o = 'commercials.id';
					break;
				case "name":
					$o = 'commercials.name';
					break;			
				default:
					$o = 'commercials.id';
					break;
			}
			$o .= ' '.$parts[1];
			$db = DBFactory::getInstance();
			
			$sql = '
				SELECT
					commercials.id AS id,
					commercials.logo AS logo,
					commercials.name AS name, 
					commercials.des_court AS des_court, 
					commercials.des_long AS des_long,
					commercials.couriel AS couriel,
					commercials.status AS status, 
					commercials.region AS region, 
					commercials.parrain_technique AS parrain_technique,
					commercials.parrain_affaire AS parrain_affaire,
					commercials.site_web AS site_web, 
					commercials.telephone AS telephone, 
					commercials.cellulaire AS cellulaire,
					commercials.membre_actif AS membre_actif,
					commercials.intervalle AS intervalle,
					commercials.media AS media, 
					commercials.img_carrousel AS img_carrousel, 
					commercials.legende AS legende,
					commercials.dateadded AS dateadded
					
			';
			$from = '
				FROM
					commercials
				';
			
			$from .= '
			
				GROUP BY commercials.id
				ORDER BY '.$o.'
				
			';
			
			$limit = ' LIMIT '.$start.', '.$count.'';
				
			$db->query($sql.$from);
			
			$nrel = $db->getNumRows();
			$db->query($sql.$from.$limit);
			return $db->getArray();
		}
		
		
	function getImagesByAttributs($commercial_id)
	{
		$db = DBFactory::getInstance();
		if (!$commercial_id)
		{
			return array();
		}
		$sql = '
			SELECT id, img_carrousel,legende FROM commercials WHERE id='.$commercial_id.'
		';
		$db->query($sql);
		$arr = $db->getArray();
		
	
		return $arr;
	}
		/**
		 * Returns the list of commercials, optionally filtered by category,
		 * used for exporting to a file
		 *
		 * @param array $categories - array of category ids to look in (if empty, will return for all categories)
		 * @return array
		 */
		function getExportList($categories = array()) {
			$db = DBFactory::getInstance();
			$sql = '
				SELECT
					commercials.id AS id,
					commercials.name AS name, 
					commercials.ref AS ref,
					commercials.sku AS sku,
					commercials.weight AS weight,
					commercials.price AS price,
					commercials.description AS description,
					categories.name AS category,
					dim.value AS taille,
					colors.value AS color,
					colors.id AS color_id,
					labels.name AS label
				FROM
					commercials
				LEFT JOIN product_category_maps ON product_category_maps.product=commercials.id
				LEFT JOIN categories ON categories.id=product_category_maps.category
				LEFT JOIN labels ON labels.id=commercials.label
		
				LEFT JOIN product_attributs map2 ON map2.product=commercials.id
				LEFT JOIN attribut_values colors ON colors.attribut=2 AND colors.id=map2.attribut_value
				WHERE commercials.deleted=0 AND categories.deleted=0 
				 AND NOT ISNULL(colors.value) AND NOT ISNULL(dim.value) 
			';
			if (is_array($categories) && count($categories) > 0)
			{
				$sql .= ' AND categories.id IN ('.(implode(",", $categories)).') ';
			}
			$db->query($sql);
			$arr = $db->getArray();
			foreach ($arr as $key =>  $prod)
			{
				if ($prod['color_id'])
				{
					$sql = '
						SELECT 
							IF(product_images.picture <> "", CONCAT("'.C_SERVER_NAME.'", product_images.picture), "-") AS picture
						FROM
							product_images
						WHERE
							product='.$prod['id'].' AND attribut_value='.$prod['color_id'].'
						LIMIT 1
					';
					$db->query($sql);
					$arr[$key]['picture'] = $db->getScalar();
				}
				$arr[$key]['url'] = C_SERVER_NAME.Dispatcher::getFriendlyUrl($prod['id'], "product", "0", $prod['color']);
			}
			
			return $arr;
		}
		
		/**
		 * Search by keywork
		 */
		function search($start, $count, $orderby, &$total, $keyword,$category=0,$label=0,$min=0,$max=0)
		{
			$db = DBFactory::getInstance();
			$k = $db->escape($keyword);
				
			if($k!='')
			{
			$cond_search='  AND (
					commercials.name LIKE "%'.$k.'%"
					OR
					commercials.description LIKE "%'.$k.'%"
					
				)   ';
			}
			usingModel("Option");
			$option = new Option();
			/*if ($option->getValue("autodeactivate"))
			{
				$cond = ' AND stocks.stock_value > 0 ';
			}*/
			if ($category!=0)
			{
				$cond .= ' AND categories.id='.intval($category).' ';
			}
			if ($label!=0)
			{
				$cond .= ' AND  commercials.label='.intval($label).'   ';
			}
			if ($min!=0)
			{
				$cond .= ' AND  commercials.price >'.intval($min).'   ';
			}
			if ($max!=0)
			{
				$cond .= ' AND  commercials.price <'.intval($max).'   ';
			}
			$from = '
				FROM 
					commercials
						LEFT JOIN product_category_maps ON product_category_maps.product=commercials.id
								LEFT JOIN categories ON categories.id=product_category_maps.category
				LEFT JOIN promotions ON promotions.id=commercials.promotion AND UNIX_TIMESTAMP(NOW()) < UNIX_TIMESTAMP(promotions.expiration_date) AND UNIX_TIMESTAMP(NOW()) >= UNIX_TIMESTAMP(promotions.creation_date)
				LEFT JOIN (
					SELECT product, attribut_value, picture, alt FROM product_images GROUP BY  product
				) product_images ON product_images.product=commercials.id 
				
				WHERE commercials.deleted=0 AND commercials.enabled=1
				'.$cond.'
				'.$cond_search.'
				
			';	
		
		/*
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
				) stocks ON stocks.product=commercials.id AND stocks.color=attribut_values.id
		*/
			$sql = 'SELECT COUNT(commercials.id) AS total '.$from;
			//printDebug($sql);exit;	
			$db->query($sql);
			$total = $db->getScalar();
			$sql = '
				SELECT
					commercials.id AS id,
					commercials.name AS name_en,
					commercials.description AS description_en,
					commercials.name AS name,
					commercials.description AS description,
					commercials.price AS price,
					commercials.ventep AS ventep,
				
					promotions.value AS promotion,
					product_images.picture AS picture,
					product_images.alt AS alt
					'.$from.' 
					ORDER BY '.$orderby.'
					LIMIT '.$start.','.$count.'
			';
	
			$db->query($sql);
			$commercials = $db->getArray();
			return $commercials;
		}
		
		
		/**
		 * Search by privilege
		 */
		function getPrivilege($start, $count, $orderby, &$total)
		{
			$db = DBFactory::getInstance();
			usingModel("Option");
			
			$from = '
				FROM 
					commercials
							LEFT JOIN (
					SELECT product, attribut_value, picture, alt FROM product_images GROUP BY product
				) product_images ON product_images.product=commercials.id 
				
				WHERE commercials.deleted=0 AND commercials.enabled=1
			
				AND	commercials.ventep=1
			';
			$sql = 'SELECT COUNT(commercials.id) AS total '.$from;
			$db->query($sql);
			$total = $db->getScalar();
			$sql = '
				SELECT
					commercials.id AS id,
					commercials.name AS name,
					commercials.name AS name_en,
				
						commercials.description_en AS description_en,
					commercials.description AS description,
					commercials.price AS price,
					commercials.ventep AS ventep,
					
					product_images.picture AS picture,
					product_images.alt AS alt
					'.$from.' 
					ORDER BY '.$orderby.'
					LIMIT '.$start.','.$count.'
			';
			/*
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
				) stocks ON stocks.product=commercials.id AND stocks.color=attribut_values.id
			*/
		
			$db->query($sql);
			$commercials = $db->getArray();
			return $commercials;
		}
		function getHomeProduct()
		{
			$db = DBFactory::getInstance();
			
			
			$from = '
				FROM 
					commercials
			LEFT JOIN (
					SELECT product, attribut_value, picture, alt FROM product_images GROUP BY product
				) product_images ON product_images.product=commercials.id 
				
				WHERE commercials.deleted=0 AND commercials.enabled=1 
			
				AND	commercials.home=1
			';
			$sql = 'SELECT COUNT(commercials.id) AS total '.$from;
			$db->query($sql);
			$total = $db->getScalar();
			$sql = '
				SELECT
					commercials.id AS id,
					commercials.name AS name,
					commercials.name_en AS name_en,
					commercials.description AS description,
					commercials.price AS price,
					commercials.ventep AS ventep,
					commercials.label  AS label,
					product_images.picture AS picture,
					product_images.alt AS alt
					'.$from.' 
					
			';
			
	
			$db->query($sql);
			$commercials = $db->getArray();
			return $commercials;
		}	
		
		/**
		 * Returns array of commercials that are in promotion
		 *
		 */
		function getPromoProducts()
		{
			usingModel("Option");
		
			$db = DBFactory::getInstance();
			$sql = '
				SELECT
					commercials.id AS id,
					commercials.name AS name,
					commercials.name AS name_en,
					commercials.description AS description,
						commercials.description_en AS description_en,
					commercials.price AS price,
					commercials.ventep AS ventep,
					
					promotions.value AS promotion,
					product_images.picture AS picture,
					product_images.alt AS alt
					 
				FROM
				commercials
					
				INNER JOIN promotions ON promotions.id=commercials.promotion
			
				LEFT JOIN (
					SELECT product, attribut_value, picture, alt FROM product_images GROUP BY product
				) product_images ON product_images.product=commercials.id 
				
				WHERE commercials.deleted=0 AND commercials.enabled=1
				GROUP BY commercials.id
				
			';
		
			$db->query($sql);
			return $db->getArray();
		}
		
		/**
		 * Returns an array of Product objects from the category with the $category id
		 *
		 * @param int $category
		 * @return Product
		 */
		function getByCategory($category) {
			$db = DBFactory::getInstance();
	
			$sql = '
				SELECT
					* 
				FROM
					commercials 
						WHERE category="'.$category.'" AND id!=1
				
			';
	
			$db->query($sql);
			$prods = array();
			$prods=$db->getArray();
			
			return $prods;
		}
		
		/**
		 * Returns an array of Product (arrays) from the category with the $category id, repeating for each color
		 *
		 * @param int $category
		 * @return Product
		 */
		function getByCategoryWithColors($category) 
		{
			usingModel("Option");
			$option = new Option();
			if ($option->getValue("autodeactivate"))
			{
				$cond = ' HAVING stock > 0';
			}
			$db = DBFactory::getInstance();
			$sql = '
				SELECT
					commercials.id AS id,
					commercials.name AS name,
					attribut_values.value AS color,
					attribut_values.id AS color_id,
					commercials.stock AS stock
				FROM
					commercials 
				INNER JOIN product_category_maps m ON m.product=commercials.id 
				LEFT JOIN product_attributs ON product_attributs.product=commercials.id
				LEFT JOIN attribut_values ON attribut_values.id=product_attributs.attribut_value AND attribut_values.attribut=2
				INNER JOIN product_stocks stocks ON stocks.product=commercials.id
				WHERE m.category="'.$category.'"
				AND NOT ISNULL(attribut_values.value)
				AND commercials.deleted=0
				GROUP BY commercials.id
				'.$cond.'
			';
			$db->query($sql);
			return $db->getArray();
		}
		
		
		/**
		 * Checks if the current product has the attribute value 
		 *
		 * @param int $attribut_value
		 * @return bool
		 */
		function hasAttributValue($attribut_value) {
			$db = DBFactory::getInstance();
			if (!$this->id || !$attribut_value)
				return false;
			$sql = 'SELECT COUNT(id) AS total FROM product_attributs WHERE product='.$db->escape($this->id).' AND attribut_value='.$db->escape($attribut_value);
			$db->query($sql);
			return (bool)$db->getScalar();
		}
		
		
		/**
		 * Checks if current product is in specified category
		 *
		 * @param int $category
		 * @return bool
		 */
		function hasCategory($category) {
			$db = DBFactory::getInstance();
			if (!$this->id || !$category)
				return false;
			$sql = 'SELECT COUNT(id) AS total FROM product_category_maps WHERE product='.$db->escape($this->id).' AND category='.$db->escape($category);
			$db->query($sql);
			return (bool)$db->getScalar();
		}
		
		/**
		 * Deletes all category associations for current product
		 */
		function clearCategories() {
			if (!$this->id) {
				return false;
			}
			$db = DBFactory::getInstance();
			$db->query('DELETE FROM product_category_maps WHERE product='.$this->id);
		}
		
		/**
		 * Puts current product in specified category
		 *
		 * @param int $category // id of the category
		 */
		function addCategory($category) {
			$db = DBFactory::getInstance();
			if (!$this->id || !$category)
				return false;
			$db->query('INSERT INTO product_category_maps(product, category) VALUES('.$this->id.', '.$db->escape($category).')');
		}
		
		/**
		 * Clears all attributes for current product
		 */
		function clearAttributs() {
			if (!$this->id) {
				return false;
			}
			$db = DBFactory::getInstance();
			$db->query('DELETE FROM product_attributs WHERE product='.$this->id);
		}
		
		/**
		 * Adds an attribute value for this product
		 *
		 * @param int $value // id of the attribute value
		 */
		function addAttributValue($value) {
			$db = DBFactory::getInstance();
			if (!$this->id || !$value)
				return false;
			$db->query('INSERT INTO product_attributs(product, attribut_value) VALUES('.$this->id.', '.$db->escape($value).')');
		}
		
		/**
		 * OBSOLETE
		 */
		function addPicture($picture)
		{//obsolete
			if (!$this->id)
			{
				return false;
			}
			$db = DBFactory::getInstance();
			$sql = 'INSERT INTO product_images(product, picture) VALUES('.$this->id.', "'.$picture.'")';
			$db->query($sql);
		}
		
		/**
		 * Get the top of most saled commercials
		 */
		function getBestSeller()
		{
			usingModel("Option");
			$option = new Option();
			if ($option->getValue("autodeactivate"))
			{
				$cond = ' AND stocks.stock_value > 0 ';
			}
			$db = DBFactory::getInstance();
			$sql = '
				SELECT
					commercials.id AS id,
					commercials.name AS name,
					attribut_values.value AS color
				FROM
					commercials
							LEFT JOIN order_items ON order_items.product=commercials.id
				LEFT JOIN orders ON orders.id=order_items.order_id
				
				WHERE NOT ISNULL(orders.status) AND orders.status > 0
				AND commercials.deleted=0
				'.$cond.'
				GROUP BY commercials.id
				ORDER BY COUNT(order_items.id) DESC
				LIMIT 10
			';
			$db->query($sql);
			return $db->getArray();
		}
		
		
		/**
		 * Get an array with attribut values for current product,
		 * @param int $attribut_id // if supplied, will return only attribut values for this attribut, otherwise for all attributs
		 * @return array
		 */
		function getAttributs($attribut_id=null)
		{
			if (!$this->id)
			{
				return array();
			}
			usingModel("Option");
			$option = new Option();
			if ($option->getValue("autodeactivate"))
			{
				$cond = ' AND stocks.stock_value > 0 ';
			}
			$db = DBFactory::getInstance();
			$sql = '
				SELECT
					attribut_values.id AS id,
					attribut_values.value AS value,
					attributs.name AS attribut
				FROM
					product_attributs
				INNER JOIN attribut_values ON attribut_values.id=product_attributs.attribut_value
				INNER JOIN attributs ON attributs.id=attribut_values.attribut
			
				
				WHERE product_attributs.product='.$this->id.'
			
			';
			if ($attribut_id)
			{
				$sql .= ' AND attributs.id='.$attribut_id;
			}
			$sql .= ' GROUP BY attribut_values.id';
			
			$db->query($sql);
			$attributs = $db->getArray();
			$ret = array();
			foreach ($attributs as $attribut)
			{
				if (!is_array($ret[$attribut['attribut']]))
				{
					$ret[$attribut['attribut']] = array();
				}
				array_push($ret[$attribut['attribut']], array("id" => $attribut['id'], "value" => $attribut['value']));
			}
			foreach ($ret as $key => $tmp)
			{
				$ret[$key] = array_reverse($tmp);
			}
			if ($attribut_id) {
				return array_pop($ret);
			} else {
				return $ret;
			}
		}
		
		function getAttributesByColor($color_id)
		{
			if (!$this->id || !$color_id)
			{
				return array();
			}
			usingModel("Option");
			$option = new Option();
			if ($option->getValue("autodeactivate"))
			{
				$cond = ' AND stocks.stock_value > 0 ';
			}
			$db = DBFactory::getInstance();
			$sql = '
				SELECT
					attribut_values.id AS id,
					attribut_values.value AS value,
					attributs.name AS attribut
				FROM
					product_attributs
				INNER JOIN attribut_values ON attribut_values.id=product_attributs.attribut_value
				INNER JOIN attributs ON attributs.id=attribut_values.attribut
				INNER JOIN product_stocks stocks ON stocks.product='.$this->id.'
				INNER JOIN stock_attributs ON stock_attributs.stock=stocks.id AND stock_attributs.attribut_value=attribut_values.id
				INNER JOIN stock_attributs stock_color ON stock_color.stock=stocks.id AND stock_color.attribut_value='.$color_id.'
				WHERE product_attributs.product='.$this->id.'
				'.$cond.'
			';
			$sql .= ' GROUP BY attribut_values.id';
			
			$db->query($sql);
			$attributs = $db->getArray();
			$ret = array();
			foreach ($attributs as $attribut)
			{
				if (!is_array($ret[$attribut['attribut']]))
				{
					$ret[$attribut['attribut']] = array();
				}
				array_push($ret[$attribut['attribut']], array("id" => $attribut['id'], "value" => $attribut['value']));
			}
			foreach ($ret as $key => $tmp)
			{
				$ret[$key] = array_reverse($tmp);
			}
			
			return $ret;
		}
		
		/**
		 * Gets all categories that a product is found in
		 */
		function getCategories()
		{
			if (!$this->id)
			{
				return array();
			}
			$db = DBFactory::getInstance();
			$sql = '
				SELECT category FROM product_category_maps WHERE product='.$this->id.'
			';
			$db->query($sql);
			return $db->getArray();
		}
		
		/**
		 * Deletes all associations of a product
		 */
		function emptyAssociations()
		{
			if (!$this->id)
			{
				return false;
			}
			$db = DBFactory::getInstance();
			$sql = '
				DELETE FROM product_associations WHERE product1='.$this->id.' OR product2='.$this->id.'
			';
			$db->query($sql);
		}
		
		/**
		 * Adds an association between this product and another product
		 *
		 * @param  int product_id
		 */
		function addAssociation($commercial_id)
		{
			if (!$this->id || !$commercial_id)
			{
				return false;
			}
			$db= DBFactory::getInstance();
			$sql = '
				SELECT COUNT(*) AS total FROM product_associations WHERE (product1='.$this->id.' AND product2='.$commercial_id.') OR (product1='.$commercial_id.' AND product2='.$this->id.')
			';
			$db->query($sql);
			if ($db->getScalar() == 0)
			{
				$sql = 'INSERT INTO product_associations(product1, product2) VALUES('.$this->id.', '.$commercial_id.')';
				$db->query($sql);
			}
		}
		
		//gets first picture and first color found, 
		//used when showing associated commercials
		function getAssociationData($prod_id)
		{
			$db = DBFactory::getInstance();
			if (!$prod_id)
			{
				return array();
			}
			
			$arr = array();
			$sql = '
				SELECT 
					attribut_values.id AS id,
					attribut_values.value AS color
				FROM
					product_attributs 
				INNER JOIN attribut_values ON attribut_values.id=product_attributs.attribut_value
				WHERE product_attributs.product='.$prod_id.'
				AND attribut_values.attribut=2
				LIMIT 1
			';
			$db->query($sql);
			$attribut = $db->nextRecord();		

			$arr['color'] = $attribut['color'];
			
			$sql = '
				SELECT picture FROM product_images WHERE product='.$prod_id.' AND attribut_value="'.$attribut['id'].'" LIMIT 1			
			';
			$db->query($sql);
			$arr['picture'] = $db->getScalar();

			
			return $arr;
		}
		
		/**
		 * This method checks if the product has a color set , and if not, sets the default color;
		 *
		 */
		function defaultColor()
		{
			if (!$this->id)
			{
				return false;
			}
			$db = DBFactory::getInstance();
			$sql = '
				SELECT 
					COUNT(*) AS total
				FROM
					product_attributs
				INNER JOIN attribut_values ON attribut_values.id=product_attributs.attribut_value 
				WHERE attribut_values.attribut=2
				AND product_attributs.product='.$this->id.'
			';
			$db->query($sql);
			if ($db->getScalar() == 0)
			{
				usingModel("Product_attribut");
				usingModel("Attribut_value");
				$attribut_value = new Attribut_value();
				$attribut_value->attribut = "2";
				$attribut_value->value = "";
				$attribut_value->findFirst();
				$commercial_attribut = new Product_attribut();
				$commercial_attribut->product = $this->id;
				$commercial_attribut->attribut_value = $attribut_value->id;
				$commercial_attribut->findFirst();
				$commercial_attribut->save();
			}
		}
		
		/**
		 * Gets the promotional price of a product
		 */
		function getPromotionPrice()
		{
			if (!$this->id || !$this->promotion)
			{
				return false;
			}
			$db = DBFactory::getInstance();
			$sql= '
				SELECT value FROM promotions WHERE id='.$this->promotion.' AND UNIX_TIMESTAMP(promotions.expiration_date) > UNIX_TIMESTAMP(NOW()) AND UNIX_TIMESTAMP(NOW()) >= UNIX_TIMESTAMP(promotions.creation_date)
			';
			$db->query($sql);
			if ($value = $db->getScalar())
			{
				return (round($this->price - $this->price * $value/100 ,2));
			}
			else 
			{
				return false;
			}
		}
		
		//finds first color and returns it's picture and color name
		function getFirstPictureAndColor()
		{
			if (!$this->id)
			{
				return false;
			}
			$sql = '
				SELECT
					attribut_values.value AS color, picture 
				FROM
					product_images 
				LEFT JOIN attribut_values ON attribut_values.id=product_images.attribut_value
				WHERE
					product='.$this->id.'
				LIMIT 1
			';	
			$db = DBFactory::getInstance();
			$db->query($sql);
			return $db->nextRecord();
		}
		
		/**
		 * Returns the first category of a product
		 *
		 * @return Category
		 */
		function getFirstCategory()
		{
			usingModel("Category");
			if (!$this->id)
			{
				return false;
			}
			$db = DBFactory::getInstance();
			$sql = '
				SELECT category FROM product_category_maps WHERE product='.$this->id.' LIMIT 1
			';
			$db->query($sql);
			$id = $db->getScalar();
			$category = new Category();
			$category->get($id);
			return $category;
		}
		
		/**
		 * Rebuilds the stock combinations
		 */
		function rebuildStock()
		{
		
		  
			if (!$this->id)
			{
				return ;
			} 
			usingModel("Stock_attribut");
			$stock_attribut = new Stock_Attribut();
			$stock_attribut->generateCombinations($this->id);
		}
		
		function haspaiement($paiement) {
			$db = DBFactory::getInstance();
			if (!$this->id || !$paiement)
				return false;
			$sql = 'SELECT COUNT(id) AS total FROM product_paiements WHERE product='.$db->escape($this->id).' AND paiement='.$db->escape($paiement);
			$db->query($sql);
			return (bool)$db->getScalar();
		}
		
	function clearPaiements() {
			if (!$this->id) {
				return false;
			}
			$db = DBFactory::getInstance();
			$db->query('DELETE FROM product_paiements WHERE product='.$this->id);
		}	
		function addPaiement($paiement) {
			$db = DBFactory::getInstance();
			if (!$this->id || !$paiement)
				return false;
			$db->query('INSERT INTO product_paiements(product, paiement) VALUES('.$this->id.', '.$db->escape($paiement).')');
		}
		
		
		
		
		function getListpproduct()
		{
			
			
			
			
			$db = DBFactory::getInstance();
			
			$sql = '
				SELECT
					commercials.id AS id,
					
					commercials.titre AS titre,
					commercials.price AS price, 
					commercials.vue AS vue, 
					DATE_FORMAT(commercials.datecreation, "%d.%m.%Y") AS datecreation,
					GROUP_CONCAT(categories.name) AS categories,
					commercials.statut AS statut,
					product_images.picture AS picture,
					locations.produit AS location
					
			';
			$from = '
				FROM
					commercials
				INNER JOIN product_category_maps ON product_category_maps.product=commercials.id
				INNER JOIN categories ON categories.id=product_category_maps.category
				LEFT JOIN (
					SELECT product, picture FROM product_images GROUP BY  product
				) product_images ON product_images.product=commercials.id 
				
				LEFT JOIN (
					SELECT produit FROM locations 
				) locations ON locations.produit=commercials.id 
				
				
				
					where
				 commercials.deleted=0
				 AND categories.deleted=0
			';
			
			$from .= '
				GROUP BY commercials.id
				
				
			';
			
			
				
			$db->query($sql.$from);
			
			
			
			
			return $db->getArray();
		}
	}
?>