<?php

	class Rendezvou extends Model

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

		{	usingModel("Admin");
			$admin = new Admin();
			$admin->get($_SESSION['uid']);
		
			
			$parts = explode(" ",$orderby);
	if(!isset($_POST['ref']))
	{$where.=" and rendezvous.deleted=0";
	}
	
			switch (trim($parts[0]))

			{

				case "dateadded":

					$o = 'rendezvous.dateadded';

					break;

				case "id":

					$o = 'rendezvous.id';

					break;

					case "daterelance":

					$o = 'rendezvous.daterelance';

					break;

					case "dateupdate":

					$o = 'rendezvous.dateupdate';

					break;

					case "identite":

					$o = 'rendezvous.identite';

					break;

							case "status":

					$o = 'rendezvous.status';

					break;			

				default:

					$o = 'rendezvous.dateupdate ';

					break;

			}

			

			$o .= ' '.$parts[1];

			$join = "LEFT JOIN rdv_groupes ON rdv_groupes.id_rdv=rendezvous.id";
			if($_POST["group"])
			{
				$cond = 'and rdv_groupes.id_groupe = "'.$_POST["group"].'"';
			}
			else
			{
				usingModel("Groupe");
				usingModel("Admins_groupe");
				$groupe = new Groupe();
				$admins_groupe = new Admins_groupe();
				$groupes = $groupe->getArray();
				$cond = "";
				foreach ($groupes as $gr)
				{ 
					if($admins_groupe->hasGroup($_SESSION["uid"],$gr["id"]))
					{
						if($cond)
						$cond .= ' or rdv_groupes.id_groupe = "'.$gr["id"].'" ';
						else
						$cond .= ' and ( rdv_groupes.id_groupe = "'.$gr["id"].'"';
					}
				}
				$cond .= ")";
			}
			
			$db = DBFactory::getInstance();

			

			$sql = '

				SELECT

					rendezvous.id AS id,

					rendezvous.identite AS identite,

					rendezvous.dateadded AS  dateadded, 

					rendezvous.but_visit AS but_visit,

					rendezvous.name_respensable AS name_respensable,

					rendezvous.telephone AS telephone,

					rendezvous.mail AS mail, 

					rendezvous.commentaires,
					rendezvous.deleted as deleted,
					
					

					rendezvous.note AS note,

					rendezvous.daterelance AS daterelance,
					

				rendezvous.dateupdate AS dateupdate,

					etats.name AS status
					
										

			';
			
			$from = '

				FROM

					rendezvous

					LEFT JOIN etats ON etats.id=rendezvous.status
					LEFT JOIN groupes ON groupes.id=rendezvous.group

					'.$join." ".$where." ".$cond.' 

				';

			
			
		

			$from .= '

			

				GROUP BY rendezvous.id

				order by

				

			'.$o;

			$limit = ' LIMIT '.$start.', '.$count.'';
			$db->query($sql.$from);

	//		print $sql.$from.$limit;exit;

			$nrel = $db->getNumRows();
			$db->query($sql.$from.$limit);

			$rdvs = $db->getArray();
			
			usingModel("Groupe");
			$group = new Groupe();
			$groupes = $group->getarray();
			foreach ($rdvs as &$rdv)
			{
				foreach ($groupes as $gr)
				{
					if($this->hasGroupe($rdv["id"],$gr["id"]))
					{
						if($rdv["groupe"])
						$rdv["groupe"] .= ",".$gr["name"];
						else
						$rdv["groupe"] = $gr["name"];
					}
				}
			}
			return $rdvs;

		}
		
		
		function getListDeplacementXDay($datedeplacement,$datedeplacementX)
		{
			
			
				$db = DBFactory::getInstance();

			

			$sql = '

				SELECT

					rendezvous.id AS id,

					rendezvous.identite AS identite,
					rendezvous.name_respensable AS name_respensable,

					rendezvous.telephone AS telephone,
					rendezvous.telephone1 AS telephone1,
					rendezvous.mail AS mail,
					rendezvous.address AS address,
					rendezvous.datedeplacement AS datedeplacement,
					rendezvous.heuredeplacement AS heuredeplacement,
					rendezvous.objectifdeplacement AS objectifdeplacement,

					admins.prenom  AS coursier 
					from 
					rendezvous
					LEFT JOIN admins on admins.id=rendezvous.id_coursier
					where rendezvous.deleted=0 and rendezvous.depla_isdone=0 and rendezvous.datedeplacement BETWEEN "'.$datedeplacement.'" and "'.$datedeplacementX.'"
					ORDER BY rendezvous.datedeplacement ASC
										

			';
			

			$db->query($sql);

			return  $db->getArray();
			
		}
		function getListDeplacementToDay($datedeplacement)
		{
			
			
				$db = DBFactory::getInstance();

			

			$sql = '

				SELECT

					rendezvous.id AS id,

					rendezvous.identite AS identite,
					rendezvous.name_respensable AS name_respensable,

					rendezvous.telephone AS telephone,
					rendezvous.telephone1 AS telephone1,
					rendezvous.mail AS mail,
					rendezvous.address AS address,
					rendezvous.datedeplacement AS datedeplacement,
					rendezvous.heuredeplacement AS heuredeplacement,
					rendezvous.objectifdeplacement AS objectifdeplacement,

					admins.prenom  AS coursier 
					from 
					rendezvous
					LEFT JOIN admins on admins.id=rendezvous.id_coursier
					where rendezvous.deleted=0 and rendezvous.depla_isdone=0 and rendezvous.datedeplacement="'.$datedeplacement.'"
					ORDER BY rendezvous.datedeplacement ASC
										

			';
			

			$db->query($sql);

			return  $db->getArray();
			
		}
function getListprospects($start, $count, $orderby, &$nrel, $where)

		{	
			
			$parts = explode(" ",$orderby);
	if(!isset($_POST['ref']))
	{$where.=" and rendezvous.deleted=0";
	}
	
			switch (trim($parts[0]))

			{

				case "dateadded":

					$o = 'rendezvous.dateadded';

					break;

				case "id":

					$o = 'rendezvous.id';

					break;

					case "daterelance":

					$o = 'rendezvous.daterelance';

					break;

					case "dateupdate":

					$o = 'rendezvous.dateupdate';

					break;

					case "identite":

					$o = 'rendezvous.identite';

					break;

							case "status":

					$o = 'rendezvous.status';

					break;			

				default:

					$o = 'rendezvous.dateupdate ';

					break;

			}

			

			$o .= ' '.$parts[1];

			$join = "LEFT JOIN rdv_groupes ON rdv_groupes.id_rdv=rendezvous.id";
			/*if($_POST["group"])
			{
				$cond = 'and rdv_groupes.id_groupe = "'.$_POST["group"].'"';
			}
			else
			{
				usingModel("Groupe");
				usingModel("Admins_groupe");
				$groupe = new Groupe();
				$admins_groupe = new Admins_groupe();
				$groupes = $groupe->getArray();
				$cond = "";
				foreach ($groupes as $gr)
				{ 
					if($admins_groupe->hasGroup($_SESSION["uid"],$gr["id"]))
					{
						if($cond)
						$cond .= ' or rdv_groupes.id_groupe = "'.$gr["id"].'" ';
						else
						$cond .= ' and ( rdv_groupes.id_groupe = "'.$gr["id"].'"';
					}
				}
				$cond .= ")";
			}*/
			
			$db = DBFactory::getInstance();

			

			$sql = '

				SELECT

					rendezvous.id AS id,

					rendezvous.identite AS identite,

					rendezvous.dateadded AS  dateadded, 

					rendezvous.but_visit AS but_visit,

					rendezvous.name_respensable AS name_respensable,

					rendezvous.telephone AS telephone,

					rendezvous.mail AS mail, 

					rendezvous.commentaires,
					rendezvous.deleted as deleted,
					
					

					rendezvous.note AS note,

					rendezvous.daterelance AS daterelance,
					

				rendezvous.dateupdate AS dateupdate,

					etats.name AS status
					
										

			';
			
			$from = '

				FROM

					rendezvous

					LEFT JOIN etats ON etats.id=rendezvous.status
					LEFT JOIN groupes ON groupes.id=rendezvous.group

					'.$join." ".$where." ".$cond.' 

				';

			
			
		

			$from .= '

			

				GROUP BY rendezvous.id

				order by

				

			'.$o;
		//print $sql.$from;exit;
			$limit = ' LIMIT '.$start.', '.$count.'';
			$db->query($sql.$from);

	//		print $sql.$from.$limit;exit;

			$nrel = $db->getNumRows();
			$db->query($sql.$from.$limit);

			$rdvs = $db->getArray();
			
			usingModel("Groupe");
			$group = new Groupe();
			$groupes = $group->getarray();
			foreach ($rdvs as &$rdv)
			{
				foreach ($groupes as $gr)
				{
					if($this->hasGroupe($rdv["id"],$gr["id"]))
					{
						if($rdv["groupe"])
						$rdv["groupe"] .= ",".$gr["name"];
						else
						$rdv["groupe"] = $gr["name"];
					}
				}
			}
			return $rdvs;

		}

				function getListcv($start, $count, $orderby, &$nrel, $where)

		{

			

			$parts = explode(" ",$orderby);

			switch (trim($parts[0]))

			{

				case "id":

					$o = ' rendezvous.id';

					break;

				case "identité":

					$o = 'rendezvous.identite';

					break;			

				default:

					$o = 'rendezvous.identite';

					break;

			}

			$o .= ' '.$parts[1];

			$db = DBFactory::getInstance();

			

			$sql = '

				SELECT

					rendezvous.id AS id,

					rendezvous.identite AS identite,

					rendezvous.dateadded AS  date, 

					rendezvous.but_visit AS but_visit,

					rendezvous.name_respensable AS name_respensable,

					rendezvous.telephone AS telephone,

					rendezvous.mail AS mail, 

					rendezvous.commentaires,

					rendezvous.note AS note,

				

					etats.name AS status						

										

			';

			$from = '

				FROM

					rendezvous

					LEFT JOIN etats ON etats.id=rendezvous.status

					LEFT JOIN rdv_list_maps ON rdv_list_maps.rdv=rendezvous.id

					'.$where.' 

				';

			

			$from .= '

			

				GROUP BY rendezvous.id

				ORDER BY rendezvous.dateadded DESC, rendezvous.id DESC

				

			';

			

			$limit = ' LIMIT '.$start.', '.$count.'';

				

			$db->query($sql.$from);

			

			$nrel = $db->getNumRows();

			$db->query($sql.$from.$limit);

			

			return $db->getArray();

		}

		

			function getListdocrdv($start, $count, $orderby, &$nrel, $where)

		{

			

			$parts = explode(" ",$orderby);

			switch (trim($parts[0]))

			{

				default:

					$o = ' docrdvs.id';

					break;

				

			}

			$o .= ' '.$parts[1];

			$db = DBFactory::getInstance();

			

			$sql = '

				SELECT

					docrdvs.id AS id,

					docrdvs.id_rdv AS id_rdv,

					docrdvs.name AS  name, 

					docrdvs.title AS title,

					docrdvs.dateadded AS dateadded

			';

			$from = '

				FROM

					docrdvs

					WHERE docrdvs.id_rdv ='.$_GET['id'].'';

			

			$from .= '

			

				

				ORDER BY docrdvs.id DESC

				

			';

			

			$limit = ' LIMIT '.$start.', '.$count.'';

				

			$db->query($sql.$from);

			

			$nrel = $db->getNumRows();

			$db->query($sql.$from.$limit);

			

			return $db->getArray();

		}

		

		function getdocrdvbyid()

		{

			

			$db = DBFactory::getInstance();

	

			$sql = '

				SELECT

					docrdvs.* 

				FROM

					docrdvs 

						WHERE id='.$_GET['id'].'

				

			';



			$db->query($sql);

			$prods = array();

			$prods=$db->getArray();

			

			return $prods;

		}

		function savedocrdv($file)

		{

			

			$db = DBFactory::getInstance();

		if($file)

			$sql = "

			UPDATE docrdvs SET  name = '".$_POST['name']."', title = '".$file."' WHERE id = '".$_POST['id']."'";

		else

			$sql = "

			UPDATE docrdvs SET  name = '".$_POST['name']."'  WHERE id = '".$_POST['id']."'";	

			

			$db->query($sql);

			$prods = array();

			$prods=$db->getArray();

			

			return $prods;

		}

	function savenewdocrdv($file)

		{

			

			$db = DBFactory::getInstance();

	if($file)

			$sql = "

			INSERT INTO docrdvs (id, name, id_rdv, title) VALUES(NULL, '".$_POST['name']."', '".$_GET['id_rdv']."', '".$file."');";

		else

		$sql = "

			INSERT INTO docrdvs (id, name, id_rdv) VALUES(NULL, '".$_POST['name']."', '".$_GET['id_rdv']."');";

			



			$db->query($sql);

			$prods = array();

			$prods=$db->getArray();

			

			return $prods;

		}

		function deletedocrdvbyid($file)

		{

			

			$db = DBFactory::getInstance();

	

			$sql = "

			DELETE FROM docrdvs  WHERE id = '".$_GET['id']."'";

				

			$db->query($sql);

			$prods = array();

			$prods=$db->getArray();

			

			return $prods;

		}
	function getListIdentite($groupes)

		{
			$db = DBFactory::getInstance();
			$condition="";
						if(!empty($groupes)){
							foreach ($groupes as  $value) {
								if($condition=="") 
								$condition.=' where ( rdv_groupes.id_groupe = "'.$value[1].'" ';
							else 
								$condition.=' or rdv_groupes.id_groupe = "'.$value[1].'" ';
						}
						if($condition!="") $condition.=')';
			}
			$sql = '

				SELECT

					rendezvous.identite AS identite
			
				FROM

					rendezvous 
					LEFT JOIN rdv_groupes ON rdv_groupes.id_rdv=rendezvous.id

					'.$condition.' 

				';
			$db->query($sql);
		
			return $db->getArray();

		}

function getListRefs($groupes)

		{
			$db = DBFactory::getInstance();
			$condition="";
						if(!empty($groupes)){
							foreach ($groupes as  $value) {
								if($condition=="") 
								$condition.=' where ( rendezvous.group = "'.$value[1].'" ';
							else 
								$condition.=' or rendezvous.group = "'.$value[1].'" ';
						}
						if($condition!="") $condition.=')';
			}
			$sql = '

				SELECT

					rendezvous.id AS id
			
				FROM

					rendezvous 

					'.$condition.' 

				';
			$db->query($sql);
		
			return $db->getArray();

		}
	/*function getImagesByAttributs($product_id)

	{

		$db = DBFactory::getInstance();

		if (!$product_id)

		{

			return array();

		}

		$sql = '

			SELECT id, img_carrousel,legende FROM products WHERE id='.$product_id.'

		';

		$db->query($sql);

		$arr = $db->getArray();

		

	

		return $arr;

	}*/

		/**

		 * Returns the list of products, optionally filtered by category,

		 * used for exporting to a file

		 *

		 * @param array $categories - array of category ids to look in (if empty, will return for all categories)

		 * @return array

		 */

		/*function getExportList($categories = array()) {

			$db = DBFactory::getInstance();

			$sql = '

				SELECT

					products.id AS id,

					products.name AS name, 

					products.ref AS ref,

					products.sku AS sku,

					products.weight AS weight,

					products.price AS price,

					products.description AS description,

					categories.name AS category,

					dim.value AS taille,

					colors.value AS color,

					colors.id AS color_id,

					labels.name AS label

				FROM

					products

				LEFT JOIN product_category_maps ON product_category_maps.product=products.id

				LEFT JOIN categories ON categories.id=product_category_maps.category

				LEFT JOIN labels ON labels.id=products.label

		

				LEFT JOIN product_attributs map2 ON map2.product=products.id

				LEFT JOIN attribut_values colors ON colors.attribut=2 AND colors.id=map2.attribut_value

				WHERE products.deleted=0 AND categories.deleted=0 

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

		}*/

		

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

					products.name LIKE "%'.$k.'%"

					OR

					products.description LIKE "%'.$k.'%"

					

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

				$cond .= ' AND  products.label='.intval($label).'   ';

			}

			if ($min!=0)

			{

				$cond .= ' AND  products.price >'.intval($min).'   ';

			}

			if ($max!=0)

			{

				$cond .= ' AND  products.price <'.intval($max).'   ';

			}

			$from = '

				FROM 

					products

						LEFT JOIN product_category_maps ON product_category_maps.product=products.id

								LEFT JOIN categories ON categories.id=product_category_maps.category

				LEFT JOIN promotions ON promotions.id=products.promotion AND UNIX_TIMESTAMP(NOW()) < UNIX_TIMESTAMP(promotions.expiration_date) AND UNIX_TIMESTAMP(NOW()) >= UNIX_TIMESTAMP(promotions.creation_date)

				LEFT JOIN (

					SELECT product, attribut_value, picture, alt FROM product_images GROUP BY  product

				) product_images ON product_images.product=products.id 

				

				WHERE products.deleted=0 AND products.enabled=1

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

				) stocks ON stocks.product=products.id AND stocks.color=attribut_values.id

		*/

			$sql = 'SELECT COUNT(products.id) AS total '.$from;

			//printDebug($sql);exit;	

			$db->query($sql);

			$total = $db->getScalar();

			$sql = '

				SELECT

					products.id AS id,

					products.name AS name_en,

					products.description AS description_en,

					products.name AS name,

					products.description AS description,

					products.price AS price,

					products.ventep AS ventep,

				

					promotions.value AS promotion,

					product_images.picture AS picture,

					product_images.alt AS alt

					'.$from.' 

					ORDER BY '.$orderby.'

					LIMIT '.$start.','.$count.'

			';

	

			$db->query($sql);

			$products = $db->getArray();

			return $products;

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

					products

							LEFT JOIN (

					SELECT product, attribut_value, picture, alt FROM product_images GROUP BY product

				) product_images ON product_images.product=products.id 

				

				WHERE products.deleted=0 AND products.enabled=1

			

				AND	products.ventep=1

			';

			$sql = 'SELECT COUNT(products.id) AS total '.$from;

			$db->query($sql);

			$total = $db->getScalar();

			$sql = '

				SELECT

					products.id AS id,

					products.name AS name,

					products.name AS name_en,

				

						products.description_en AS description_en,

					products.description AS description,

					products.price AS price,

					products.ventep AS ventep,

					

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

				) stocks ON stocks.product=products.id AND stocks.color=attribut_values.id

			*/

		

			$db->query($sql);

			$products = $db->getArray();

			return $products;

		}

		function getHomeProduct()

		{

			$db = DBFactory::getInstance();

			

			

			$from = '

				FROM 

					products

			LEFT JOIN (

					SELECT product, attribut_value, picture, alt FROM product_images GROUP BY product

				) product_images ON product_images.product=products.id 

				

				WHERE products.deleted=0 AND products.enabled=1 

			

				AND	products.home=1

			';

			$sql = 'SELECT COUNT(products.id) AS total '.$from;

			$db->query($sql);

			$total = $db->getScalar();

			$sql = '

				SELECT

					products.id AS id,

					products.name AS name,

					products.name_en AS name_en,

					products.description AS description,

					products.price AS price,

					products.ventep AS ventep,

					products.label  AS label,

					product_images.picture AS picture,

					product_images.alt AS alt

					'.$from.' 

					

			';

			

	

			$db->query($sql);

			$products = $db->getArray();

			return $products;

		}	

		

		/**

		 * Returns array of products that are in promotion

		 *

		 */

		function getPromoProducts()

		{

			usingModel("Option");

		

			$db = DBFactory::getInstance();

			$sql = '

				SELECT

					products.id AS id,

					products.name AS name,

					products.name AS name_en,

					products.description AS description,

						products.description_en AS description_en,

					products.price AS price,

					products.ventep AS ventep,

					

					promotions.value AS promotion,

					product_images.picture AS picture,

					product_images.alt AS alt

					 

				FROM

				products

					

				INNER JOIN promotions ON promotions.id=products.promotion

			

				LEFT JOIN (

					SELECT product, attribut_value, picture, alt FROM product_images GROUP BY product

				) product_images ON product_images.product=products.id 

				

				WHERE products.deleted=0 AND products.enabled=1

				GROUP BY products.id

				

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

					products.* 

				FROM

					products 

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

					products.id AS id,

					products.name AS name,

					attribut_values.value AS color,

					attribut_values.id AS color_id,

					products.stock AS stock

				FROM

					products 

				INNER JOIN product_category_maps m ON m.product=products.id 

				LEFT JOIN product_attributs ON product_attributs.product=products.id

				LEFT JOIN attribut_values ON attribut_values.id=product_attributs.attribut_value AND attribut_values.attribut=2

				INNER JOIN product_stocks stocks ON stocks.product=products.id

				WHERE m.category="'.$category.'"

				AND NOT ISNULL(attribut_values.value)

				AND products.deleted=0

				GROUP BY products.id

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

		 * Get the top of most saled products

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

					products.id AS id,

					products.name AS name,

					attribut_values.value AS color

				FROM

					products

							LEFT JOIN order_items ON order_items.product=products.id

				LEFT JOIN orders ON orders.id=order_items.order_id

				

				WHERE NOT ISNULL(orders.status) AND orders.status > 0

				AND products.deleted=0

				'.$cond.'

				GROUP BY products.id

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

		function addAssociation($product_id)

		{

			if (!$this->id || !$product_id)

			{

				return false;

			}

			$db= DBFactory::getInstance();

			$sql = '

				SELECT COUNT(*) AS total FROM product_associations WHERE (product1='.$this->id.' AND product2='.$product_id.') OR (product1='.$product_id.' AND product2='.$this->id.')

			';

			$db->query($sql);

			if ($db->getScalar() == 0)

			{

				$sql = 'INSERT INTO product_associations(product1, product2) VALUES('.$this->id.', '.$product_id.')';

				$db->query($sql);

			}

		}

		

		//gets first picture and first color found, 

		//used when showing associated products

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

				$product_attribut = new Product_attribut();

				$product_attribut->product = $this->id;

				$product_attribut->attribut_value = $attribut_value->id;

				$product_attribut->findFirst();

				$product_attribut->save();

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

					products.id AS id,

					products.titre AS titre,

					products.price AS price, 

					products.vue AS vue, 

					DATE_FORMAT(products.datecreation, "%d.%m.%Y") AS datecreation,

					GROUP_CONCAT(categories.name) AS categories,

					products.statut AS statut,

					product_images.picture AS picture,

					locations.produit AS location

					

			';

			$from = '

				FROM

					products

				INNER JOIN product_category_maps ON product_category_maps.product=products.id

				INNER JOIN categories ON categories.id=product_category_maps.category

				LEFT JOIN (

					SELECT product, picture FROM product_images GROUP BY  product

				) product_images ON product_images.product=products.id 

				

				LEFT JOIN (

					SELECT produit FROM locations 

				) locations ON locations.produit=products.id 
				
					where

				 products.deleted=0

				 AND categories.deleted=0

			';
			$from .= '
				GROUP BY products.id
			';
			$db->query($sql.$from);
			return $db->getArray();

		}
		
		function clearGroupe($id) 
		{
			if (!$id)
			return false;
			$db = DBFactory::getInstance();
			$db->query('DELETE FROM rdv_groupes WHERE id_rdv='.$id);
		}
		function addRdvGroupe($id,$groupe) 
		{
			$db = DBFactory::getInstance();
			if (!$id || !$groupe)
			return false;
			$db->query('INSERT INTO rdv_groupes(id_rdv,id_groupe) VALUES('.$id.', '.$db->escape($groupe).')');
		}
		function hasGroupe($id_rdv,$groupe) 
		{
			if (!$id_rdv || !$groupe)
			return false;
			$db = DBFactory::getInstance();
			$sql = 'SELECT COUNT(id_groupe) AS total FROM rdv_groupes WHERE id_rdv='.$db->escape($id_rdv).' AND id_groupe='.$db->escape($groupe);
			$db->query($sql);
			return $db->getScalar();
		}
		
		public static function getGroups($id)
		{
			$db = DBFactory::getInstance();
			$sql = '
				SELECT
					groupes.id AS id,
					groupes.abreviation AS abreviation
					
				FROM
					rdv_groupes
				left join groupes on groupes.id = rdv_groupes.id_groupe
				where rdv_groupes.id_rdv="'.$id.'"
			';
			$db->query($sql);
			return $db->getArray();
		}
		function addRdvRelancedby1($id,$admins) 
		{
			$db = DBFactory::getInstance();
			if (!$id || count($admins)==0)
			return false;
			
			$sql = '
				SELECT relanced_bies.id as id
					
				FROM
					relanced_bies 
				where relanced_bies.rdv="'.$id.'" and relanced_by1!=0
			';
			$db->query($sql);
			$total=$db->getArray();
			
			foreach ($total as  $res)
			{
			$db->query("delete from  relanced_bies WHERE id=".$res["id"]);
			}
foreach ($admins as $admin)
			{
			$db->query('INSERT INTO relanced_bies(rdv,relanced_by1) VALUES('.$id.', '.$db->escape($admin).')');
			}
		}
	function addRdvRelancedby2($id,$admins) 
		{
			$db = DBFactory::getInstance();
			if (!$id || count($admins)==0)
			return false;
			
			$sql = '
				SELECT relanced_bies.id as id
					
				FROM
					relanced_bies 
				where relanced_bies.rdv="'.$id.'" and  relanced_by2!=0
			';
			$db->query($sql);
			$total=$db->getArray();
			foreach ($total as  $res)
			{
			$db->query('delete from  relanced_bies WHERE id='.$res["id"]);
			}
			foreach ($admins as $admin)
			{
		$db->query('INSERT INTO relanced_bies(rdv,relanced_by2) VALUES('.$id.', '.$db->escape($admin).')');
			}
			
		}
			function addRdvRelancedby3($id,$admins) 
		{
			$db = DBFactory::getInstance();
			if (!$id || count($admins)==0)
			return false;
			$sql = '
				SELECT relanced_bies.id as id
					
				FROM
					relanced_bies 
				where relanced_bies.rdv="'.$id.'" and relanced_by3!=0
			';
			$db->query($sql);
			$total=$db->getArray();
			foreach ($total as  $res)
			{
			$db->query('delete from  relanced_bies WHERE id='.$res["id"]);
			}
			foreach ($admins as $admin)
			{
		$db->query('INSERT INTO relanced_bies(rdv,relanced_by3) VALUES('.$id.', '.$db->escape($admin).')');
			}
			
		}
		
		function delete($id) 
		{
			if (!$id)
			return false;
			$db = DBFactory::getInstance();
			$id1=$db->query('update rendezvous set deleted=1 WHERE id='.$id);
			return true;
		}
		
		function Activate($id) 
		{
			if (!$id)
			return false;
			$db = DBFactory::getInstance();
			$id1=$db->query('update rendezvous set deleted=0 WHERE id='.$id);
			return true;
		}
	}

?>