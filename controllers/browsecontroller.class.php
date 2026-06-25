<?php

/**
 * This controller is responsible for the listing of products, viewing a product, list and view labels, and make operations on the cart
 *
 */
class BrowseController extends BaseController 
{
	var $default_op = 'listcategories';//default method that will be called if no parameter was specified
	var $mastertemplate = 'index.tpl';//mastertemplate used
	
	/**
	 * common operations for all actions of the controller should be put here (it is called automaticaly)
	 */
	function defaults()
	{//here we load the left panel (left menu with the categories, top des ventes etc), the right panel (mon compte, nos marques etc) and top menu. also set the meta tags and the top banners from the categories
		usingController("PanelsController");
		usingController("BannersController");
		usingController("MenuController");
		usingController("SearchController");
		
		$fastsearch = new SearchController("fastsearch");
		$this->setMasterVar("fastsearch", $fastsearch->dispatch());
		
		$mainmenu = new MenuController("mainmenu");
		$this->setMasterVar("mainmenu", $mainmenu->dispatch());

		$leftpanel = new PanelsController("leftpanel");
		$this->setMasterVar("leftpanel" ,$leftpanel->dispatch());
		
		$pied_panel = new PanelsController("pied_panel");
		$this->setMasterVar("pied_panel" ,$pied_panel->dispatch());
		$marquepanel = new PanelsController("marquepanel");
		
		$this->setMasterVar("marquepanel" ,$marquepanel->dispatch());
		$toppanel = new PanelsController("toppanel");
		$this->setMasterVar("toppanel", $toppanel->dispatch());
		
		$banner = new BannersController("banner");
		if ($this->op == "listcategories")
		{
			$banner->control->add("category", $this->control->getRequest("id"));
			$this->setMasterVar("banner1", $banner->dispatch());
		}
		
		
		$rightpanel = new PanelsController("rightpanel");
		$this->setMasterVar("rightpanel", $rightpanel->dispatch());
		$topmenu = new MenuController("publicmenu");
		$this->setMasterVar("topmenu", $topmenu->dispatch());
		
		$metapanel = new PanelsController("metapanel");
		$metapanel->control->add("url", $this->control->getRequest("url"));
		$this->setMasterVar("metapanel", $metapanel->dispatch());
		
		$categbannerpanel = new PanelsController("categbannerpanel");
		$categbannerpanel->control->add("url", $this->control->getRequest("url"));
		$this->setMasterVar("categbannerpanel", $categbannerpanel->dispatch());
		
		
		$ln=$_SESSION['langue']? $_SESSION['langue']:'fr';
		$this->setMasterVar("ln", $ln);
	
		
	}
	
	/**
	 * Class Contructor
	 * @param string $op - what action will be executed
	 */
	function BrowseController($op)
	{
		parent::BaseController($op);
	}
	
	/**
	 * This is the category page where the subcategories and the products from that category are displayed
	 */
	function listcategories()
	{
		usingModel("Category");
		usingModel("Label");
		usingModel("Product");
		
		usingModel("Product_attribut");
	
		//how many products to display per page
		$per_page = 9;
		//load the category
		$category = new Category();
		$category->get($this->control->getRequest("id"));
		//get the main category from which this category is (if this is a subcategory)
		$maincategory = $category->getMainCategory();
		//retain this category in the session  - we need this in the product view, becouse a product can be found in more than one category
		$_SESSION['lastcategory'] = $category->id;
		//get all subcategories of this category
		$subcategories = $category->getChildren();
		//get all labels that have products in this category
		$labels = $category->getLabels();
		$dispatcher = Dispatcher::getInstance();
		//determine how to order the products
	//var_dump($this->getRequest('ordby'));exit;
	
			switch ($this->getRequest('ordby')) {
			case "par_taille_desc":
					$orderby = 'products.name';
				break;
				
			case 'par_prix_asc':
				$orderby = 'products.price ASC ';
				break;
			case 'par_prix_desc':
				$orderby = 'products.price DESC ';
				break;
				
			case 'par_taille_asc':
				$orderby = 'products.name';
				break;
			default:
				$orderby = 'products.name';
				$add = $this->control->getRequest("orderby") ? "_nom" : "";
				break;
		}
	//var_dump($orderby);exit;
		$start = $this->control->getRequest("page") ? (($this->control->getRequest("page")-1) * 9) : 0 ; 
		$total=$category->getProductscount($start, 9, $orderby);
		//load the products
		$products = $category->getPagedProducts($start, 9, $orderby, $total);
		//determine the promotional price for each product
		//var_dump($total);exit;
		$attributes = array();
		foreach ($products as $key => $product)
		{
			if ($product['promotion'])
			$products[$key]['promoprice'] = sprintf("%.2f", ($product['price'] - $product['price'] * $product['promotion']/100));
			$description=$product["description"];
			if (strlen ($description) > 100) 
			{
						$description = substr($description,0,100) . "...";
			}
			$products[$key]['description']=$description;
			
			$product1 = new Product();
		    $product1->get($product['id']);
			//load the rest of the attribs
			$attributs = $product1->getAttributs();
				
		
			$products[$key]['attributs']=$attributs;
		}
         
		
		//load the pagination
		$pagination = pagination($start, 9, $total, $dispatcher->getFriendlyUrl($this->control->getRequest("id"),"category"), $category->name, $add);
		//var_dump($total);exit;
		//load the bread-crump  ( Category > Subcategory > Current Category..)
		$path = $category->getPath();
		//load the view
		$view = new View();
		$view->assign("subcategories", $subcategories);
		$view->assign("labels", $labels);
		$view->assign("products", $products);
		$view->assign("pagination", $pagination);
		$view->assign("show_pagination", (bool)($total > 9));
		
		$view->assign("path", $path);
		$view->assign("ordby", $this->getRequest('ordby'));
		$view->assign("current_category", $category);
		//$view->assign("showpagination", (bool)($total > $products_per_page));
		$view->assign("page", $this->control->getRequest("page"));
		if (in_array(strtolower($maincategory->name), array("sportswear", "surf", "vtt", "windsurf")))
		{
			$view->assign("sufix", "_".strtolower($maincategory->name));
		}
		else 
		{
			$view->assign("sufix", "");
		}
      
		// Traitement de la langue 
		$ln=$_SESSION['langue']? $_SESSION['langue']:'fr';
		$view->assign("ln", $ln);
		
		return $view->getString();
	}
	
	/**
	 * This is the label page - show label information and all products from that label
	 */
	function listbylabels()
	{
		usingModel("Category");
		usingModel("Label");
		usingModel("Product");

		$products_per_page = 9;//how many products to show per page
		//load the label
		$label = new Label();
		$label->get($this->control->getRequest("id"));
		//determine how to order the products
		$dispatcher = Dispatcher::getInstance();
			switch ($this->getRequest('ordby')) {
			case "par_taille_desc":
			$orderby = 'products.name';
				break;
			case 'par_prix_asc':
				$orderby = 'products.price ASC';
				break;
			case 'par_prix_desc':
				$orderby = 'products.price DESC';
				break;
				
			case 'par_taille_asc':
					$orderby = 'products.name';
				break;
			default:
				$orderby = 'products.name';
				$add = $this->control->getRequest("ordby") ? "_nom" : "";
				break;
		}
		
		$start = $this->control->getRequest("page") ? (($this->control->getRequest("page")-1) * 9) : 0 ; 
		//load the products
		$products = $label->getPagedProducts($start, $products_per_page, $orderby, $total);
		//determine promotional price for each product
			foreach ($products as $key => $product)
		{
			if ($product['promotion'])
			$products[$key]['promoprice'] = sprintf("%.2f", ($product['price'] - $product['price'] * $product['promotion']/100));
			$description=$product["description"];
			if (strlen ($description) > 100) 
			{
						$description = substr($description,0,100) . "...";
			}
			$products[$key]['description']=$description;
			
			$product1 = new Product();
		    $product1->get($product['id']);
			//load the rest of the attribs
			$attributs = $product1->getAttributs();
				
		
			$products[$key]['attributs']=$attributs;
		}
		//load the pagination
		$pagination = pagination($start, 9, $total, $dispatcher->getFriendlyUrl($this->control->getRequest("id"),"label"), $category->name, $add);
		//load the view
		$view = new View();
		$view->assign("subcategories", $subcategories);
		$view->assign("labels", $labels);
		$view->assign("products", $products);
		$view->assign("pagination", $pagination);
		
				$view->assign("ordby", $this->getRequest('ordby'));
		$view->assign("current_label", $label);
		$view->assign("showpagination", (bool)($total > 9));
		$view->assign("page", $this->control->getRequest("page"));
		// Traitement de la langue 
		$ln=$_SESSION['langue']? $_SESSION['langue']:'fr';
		$view->assign("ln", $ln);
		return $view->getString();
	}
	
	/**
	 * Lists the results of a search
	 */
	function search()
	{
		usingModel("Product");
		$perpage = 9;//how many results per page
		$product = new Product();
		$start = $this->control->getRequest("page") ? (($this->control->getRequest("page")-1) * $perpage) : 0 ; 
		//how to order products
		
			switch ($this->getRequest('ordby')) {
			case "par_taille_desc":
					$orderby = 'products.name';
				break;
			case 'par_prix_asc':
				$orderby = 'products.price ASC';
				break;
			case 'par_prix_desc':
				$orderby = 'products.price DESC';
				break;
				
			case 'par_taille_asc':
					$orderby = 'products.name';
				break;
			default:
				$orderby = 'products.name';
				$add = $this->control->getRequest("orderby") ? "_nom" : "";
				break;
		}
		//load the products
	
			
			$products = $product->search($start, 	$perpage, $orderby, $total, $this->control->getRequest("recherche"), $this->getRequest('category'), $this->getRequest('label'), $this->getRequest('min'), $this->getRequest('max'));
		//show pagination
		$pagination = pagination($start, $perpage, $total, "recherche.html", "Recherche", "?recherche=".$this->control->getRequest("recherche"));
		
		foreach ($products as $key => $product)
		{
			$description=$product["description"];
			if (strlen ($description) > 100) 
			{
				$description = substr($description,0,100) . "...";
			}
			$products[$key]['description']=$description;
				
			$product1 = new Product();
		  $product1->get($product['id']);
			//load the rest of the attribs
			$attributs = $product1->getAttributs();
			$products[$key]['attributs']=$attributs;

		}
		
		//load the view
		$view = new View();
		$view->assign("show_pagination", (bool)($total > $perpage));
		$view->assign("products", $products);
		$view->assign("pagination", $pagination);
		// Traitement de la langue 
		$ln=$_SESSION['langue']? $_SESSION['langue']:'fr';
		$view->assign("ln", $ln);
		return $view->getString();
	}
	

	/**
	 * View the product
	 */
	function showproduct()
	{
		usingModel("Attribut");
		usingModel("Product");
		usingModel("Category");
		usingModel("Label");
		usingModel("Product_image");
		usingModel("Product_attribut");
		usingModel("Product_association");
		//load the product
		$product = new Product();
		$product->get($this->control->getRequest("id"));
		
		
	$color_id=$this->control->getRequest("color")?$this->control->getRequest("color"):0;

	   $product_image_seen = new Product_image(); 
	   $product_image_seen->product =  $product->id; 
	   $colorssen=$this->control->getRequest("color")?$this->control->getRequest("color"):0;
		$imagesseen = $product_image_seen->getImagesByColor($product->id, $colorssen);
		$lastseenimage=C_URL_THUMBS_SMALL.$imagesseen[0]['picture'];
        $lastseenimagebig=C_URL_THUMBS_MEDIUM.$imagesseen[0]['picture'];
		$lastseenimagezoom=C_URL_THUMBS_ZOOM.$imagesseen[0]['picture'];
		
		//put in last 10 seen products
		if (!is_array($_SESSION['lastseen']))
		{
			$_SESSION['lastseen'] = array();
		}
		$lastseen=array();
		$lastseen=$_SESSION['lastseen'];
		
		$existe=false;
		foreach($_SESSION['lastseen'] as $key =>$pro)
		{
		    if($pro['id']==$product->id)
			{
			    $existe=true;
			}
		}
		if (!$existe)
			array_push($_SESSION['lastseen'], array("id" => $product->id,"image" => $lastseenimage,  "name" => $product->name, "color" => $this->control->getRequest("color")));
		while (count($_SESSION['lastseen']) > 20) {
			array_shift($_SESSION['lastseen']);
		}
		
		//load color
		$product_attribut = new Product_attribut();
		$product_attribut->product = $product->id;
		$color = $product_attribut->getColorId($this->control->getRequest("color"));
		$product_attribut->attribut_value = $color_id;
		$product_attribut->findFirst();
		//$color_id = $color['id']	;
		//$color_name = $color['value'];
		//load the rest of the attribs
		$attribut = new Attribut();
			$attributs = $attribut->getList();
		//$attributs = $product->getAttributesByColor($color_id);
	//	unset($attributs['Couleurs']);// we already have this 
	
		foreach ($attributs as $key => $at)
			 {
				foreach ($at['values'] as $at_key => $attribut_value) 
				{
					$attributs[$key]['values'][$at_key]['selected'] = $product->hasAttributValue($attribut_value['id']);
				}
			}
		//if we are coming from a category - show that category, otherwise show the first category found for this product
		$category = new Category();
		if ($_SESSION['lastcategory'])
			$category->get($_SESSION['lastcategory']);
		else 
		{
			$categories = $product->getCategories();
			$category->get($categories[0]['category']);
		}
		//load product images
		$product_image = new Product_image();
		$product_image->product = $product->id;

		$images = $product_image->getImagesByColor($product->id, $color_id);
		
		
		foreach ($images as $key => $image)
		{
			$images[$key]['small'] =C_URL_THUMBS.$image['picture'];
			$images[$key]['big'] = C_URL_THUMBS_MEDIUM.$image['picture'];
			$images[$key]['big_zoom'] = C_URL_THUMBS_ZOOM.$image['picture'];
			$size = @getimagesize(C_PATH_PHOTOS.$image['picture']);
			$images[$key]['size'] = $size;
		}
		
		//get category bread crump
		$path = $category->getPath();
		//load the label for this category
		$label = new Label();
		$label->get($product->label);
		//setup an array with numbers from 1 to 10 to use for quantity
		//[LATER EDIT] - might have used the range smarty function for this
		$numbers = range(1,10);
		//load associated products
		$product_association = new Product_association();
		$associations = $product_association->getAssociations($product->id);
		foreach ($associations as $key => $association)
		{
			$data = $product->getAssociationData($association['id']);
			$associations[$key]['color'] = $data['color'];
			$associations[$key]['picture'] = $data['picture'];
		}
		//load promotional price - if any
		if ($promoprice = $product->getPromotionPrice())
		{
			$product->promoprice = sprintf("%.2f",$promoprice);
		}
	
		//load view and display
		$view = new View();
		$view->assign("path", $path);
		$view->assign("product", $product);
		$view->assign("images", $images);
		$view->assign("lastseens",$lastseen);
		$view->assign("numbers", $numbers);
		$view->assign("attributs", $attributs);
		$view->assign("color", $color_name);
     	$view->assign("lastseenimagebig", $lastseenimagebig);
		     	$view->assign("lastseenimagezoom", $lastseenimagezoom);
		$view->assign("bigimage", $bigimage);
		$view->assign("added", $_SESSION['added']);
		$view->assign("color_value", $this->control->getRequest("color"));
		$view->assign("color_id", $color_id);
		$view->assign("associations", $associations);
		$view->assign("logged", (bool)Dispatcher::isUserType("user", true));
		$view->assign("label", $label);
		$view->assign("urlhome",C_SERVER_NAME);
		unset($_SESSION['added']);
		$_SESSION['lastcolor'] = $this->control->getRequest("color");
		// Traitement de la langue 
		$ln=$_SESSION['langue']? $_SESSION['langue']:'fr';
		$view->assign("ln", $ln);
		return $view->getString();
	}
	
	/**
	 * Adds a product to favorite products list of a user
	 */
	function addtofavorites()
	{
		usingModel("Favorite_product");
		$fav = new Favorite_product();
		$fav->user = $_SESSION['uid'];
		$fav->product = $this->control->getRequest("id");
		$fav->color = $this->control->getRequest("color");
		$fav->findFirst();
		$fav->save();
		$d = Dispatcher::getInstance();
		Redirect($d->getFriendlyUrl($this->control->getRequest("id"), "product").($fav->color ? "_".$fav->color : "")."?ajoute=1");
	}
	
	/**
	 * Show the form to send product link to a friend
	 */
	function sendtofriend()
	{
		$view = new View();
		// Traitement de la langue 
		$ln=$_SESSION['langue']? $_SESSION['langue']:'fr';
		$view->assign("ln", $ln);
		return $view->getString();
	}
	
	/**
	 * Process the send to friend form
	 */
	function dosendtofriend()
	{
		usingClass("HTML");
		$dispatcher = Dispatcher::getInstance();
		$url = C_SERVER_NAME.$dispatcher->getFriendlyUrl($this->control->getRequest("id"), "product").($this->control->getRequest("color") ? "_".$this->control->getRequest("color") : "");
		$content =  $this->control->getRequest("message")."<br/>".$url;
		mail($this->control->getRequest("email"), "Raftim.fr", $content, HTML::generateMailHeaders(C_MAIL_FROM, C_MAIL_REPLY_TO, true));
		Redirect("email_envoye.html");
	}
	
	
	
	/**
	 * This method maps urls like product1.html or category1.html to appropiate method call (to display a category or a product)
	 *
	 */
	function loadfromurl()
	{
		usingModel("URL");
		$url = new URL();
		$url->page = $this->control->getRequest("url");
		$this->setMasterTemplate("empty.tpl");
		$this->supress_defaults();
		if($url->findFirst())
		{
			if ($url->is_category == "1")
			{
				usingController("BrowseController");
				$browseController = new BrowseController("listcategories");
				$browseController->control->add("page", $this->control->getRequest("page"));
				$browseController->control->add("id", $url->object_id);
				$browseController->control->add("orderby", $this->control->getRequest("orderby"));
				return $browseController->dispatch();
			}
			else if ($url->is_category == "2")//(label)
			{
				usingController("BrowseController");
				$browseController = new BrowseController("listbylabels");
				$browseController->control->add("page", $this->control->getRequest("page"));
				$browseController->control->add("id", $url->object_id);
				$browseController->control->add("orderby", $this->control->getRequest("orderby"));
				return $browseController->dispatch();
			}
			else 
			{
				usingController("BrowseController");
				$browseController = new BrowseController("showproduct");
				$browseController->control->add("id", $url->object_id);
				$browseController->control->add("category_id", $this->control->getRequest("category_id"));
				$browseController->control->add("color", $this->control->getRequest("orderby"));//this is a small dirty hack in which
				//i have transmited the color of the product using the same notation as the orderby param in the listing .. 
				return $browseController->dispatch();
			}
		}
		else 
		{
			$view = new View();
			// Traitement de la langue 
		$ln=$_SESSION['langue']? $_SESSION['langue']:'fr';
		$view->assign("ln", $ln);
			return $view->getString();
		}
	}
	
	/**
	 * Display the cart
	 */
	function cart()
	{
		usingModel("Order");
		usingModel("Discount_code");
		usingModel("Transport_price");
		usingModel("Product_image");
		usingModel("Product");
		usingModel("User");
		//load the current user
		$user = new User();
		$user->get($_SESSION['uid']);
		//get the minimum value for which transport price is 0 
		//var_dump($this->getRequest('ordby'));exit;
		$transport_price = new Transport_price();
		$minvalue = $transport_price->getMinValueForFree($user->country);
		//load cart
		$tab=Array();
		//var_dump($tab);exit;
		$cart = Order::getCart();
		$cart1 = Order::getCart();
		if ($cart->discount_code)
		{
			$discount_code = new Discount_code();
			$discount_code->get($cart->discount_code);
		}
		$product = new Product();
		foreach ($cart1->items as $key => $item)
			{
			
			foreach ($cart->items as $key => $item)
			{
			
			
			
			}
			
			}
		foreach ($cart->items as $key => $item)
		{    
		      
			$product->reset();
			$product->get($item->product);
		
			
			$cart->items[$key]->product_name = $product->name;
			$cart->items[$key]->product_name_en = $product->name_en;
			//$asso=$product->getAssociationData($product->id);
			
			 $product_image = new Product_image(); 
	   $product_image->product =  $product->id; 
	  
		$imagesitem = $product_image->getImagesByColor($product->id, 0);
		
			
			
		$cart->items[$key]->picture = $imagesitem[0]['picture'];
		}
			
		/////var_dump($cart);exit;
		//load view
		
		$view = new View();
		$view->assign("cart", $cart);
		$view->assign("lastcategory", $_SESSION['lastcategory'] ? $_SESSION['lastcategory'] : 1);
		$view->assign("discount_code", $discount_code);
		if ($minvalue - $cart->price > 0)
		{
			$view->assign("minvalue", $minvalue - $cart->price);
		}
		else 
		{
			$view->assign("minvalue", 0);
		}
		// Traitement de la langue 
		$ln=$_SESSION['langue']? $_SESSION['langue']:'fr';
		$view->assign("ln", $ln);
		return $view->getString();
	}
	
	/**
	 * adds an item to the cart , and redirects back to the product
	 */
	function addtocart()
	{
		usingModel("Product");
		usingModel("Order");
		$product = new Product();
		if ($product->get($this->control->getRequest("id")))
		{
			
			$cart = Order::getCart();
			$attributs = $product->getAttributs();
			$item_attributs = array();
			foreach ($attributs as $attribut => $value)
			{
				if ($attribut != "Couleurs") {
					array_push($item_attributs, $this->control->getRequest(strtolower($attribut)));
				}
			}
			
			$cart->addItem($this->control->getRequest("id"), $item_attributs, 1, $this->control->getRequest("stock_id"));

		
		}
		$dispatcher = Dispatcher::getInstance();
		$_SESSION['added'] = 1; //difficult to pass around params when rewriting urls.. we need to use the session
	/*	$color = $_SESSION['lastcolor'];
		unset($_SESSION['lastcolor']);	*/
		if (($last_page = $this->control->getRequest("lastpage")))
			Redirect($last_page);
		else
	
			Redirect($dispatcher->getFriendlyUrl($product->id, "product")."_".$color);
	}
	
	/**
	 * Process the event of entering a discound code in the cart
	 */
	function discountcode()
	{
		usingModel("Order");
		usingModel("Discount_code");
		//load cart
		$order = Order::getCart();
		//load discount code
		$discount_code = new Discount_code();
		if ($code_id = $discount_code->getCode($this->control->getRequest("code")))
		{//valid code - process it. NOTE: discount_code->getCode will do all verifications such as if the code is expired or the max number of uses has been reached
			$discount_code->get($code_id);
			$order->discount_code = $code_id;
			if ($discount_code->is_gift)
			{//discount is gift - show the user a page with the gift product so he can select attributes such as size
				Redirect("utilisercodeavantage-".$discount_code->code.".html");
			}
			else if (!$discount_code->is_percentage && $discount_code->value > $order->price)
			{//if the discount is an absolute value ( x euros ) and the value is bigger then the total cart price, trigger an error
				Redirect("panier.html?err=2");
			}
			else 
			{//discount the cart value
				if ($discount_code->is_percentage)
				{
					$order->price -= $order->price * $discount_code->value / 100;
					$order->discounted_price = $order->price * $discount_code->value / 100;
				}
				else 
				{
					$order->price -= $discount_code->value;
					$order->discounted_price = $discount_code->value;
				}
				$order->discount_code = $discount_code->id;
			}
			$order->save();
			
			$discount_code->nruses++;
			$discount_code->save();
			Redirect("panier.html");
		}
		else 
		{//invalid code
			Redirect("panier.html?err=1");
		}
	}
	
	/**
	 * If user has entered a gift discount code, show him the gift product, so he can select desired attributes(size)
	 */
	function discountcode_product()
	{
		usingModel("Order");
		usingModel("Discount_code");
		usingModel("Product");
		usingModel("Product_image");
		usingModel("Attribut_value");
		usingModel("Product_attribut");
		usingModel("Product_association");
		//load discount code
		$discount_code = new Discount_code();
		if ($code = $discount_code->getCode($this->control->getRequest("code")))
		{
			$discount_code->get($code);
			//show product
			$product = new Product();
			$product->get($discount_code->gift_product_id);
			$product_image = new Product_image();
			$product_image->product = $product->id;
			$images = $product_image->getImagesByColor($product->id, $discount_code->color_id);
			foreach ($images as $key => $image)
			{
				$images[$key]['small'] = C_URL_THUMBS.$image['picture'];
				$images[$key]['big'] = C_URL_THUMBS_MEDIUM.$image['picture'];
				$size = @getimagesize(C_PATH_PHOTOS.$image['picture']);
				$images[$key]['size'] = $size;
			}
			$attributs = $product->getAttributs();
			unset($attributs['Couleurs']);// we already have this 
			$color = new Attribut_value();
			$color->get($discount_code->color_id);
			$product_attribut = new Product_attribut();
			$product_attribut->product = $product->id;
			$product_attribut->attribut_value = $discount_code->color_id ? $discount_code->color_id : "0";
			$product_attribut->findFirst();
			$product->stock = $product_attribut->stock;
			$product_association = new Product_association();
			$associations = $product_association->getAssociations($product->id);
			foreach ($associations as $key => $association)
			{
				$data = $product->getAssociationData($association['id']);
				$associations[$key]['color'] = $data['color'];
				$associations[$key]['picture'] = $data['picture'];
			}
			$view = new View();
			$view->assign("product", $product);
			$view->assign("images", $images);
			$view->assign("color", $color->value);
			$view->assign("stock_id", $product_attribut->id);
			$view->assign("associations", $associations);
			$view->assign("attributs", $attributs);
			return $view->getString();
		}
		else 
		{
			Redirect("panier.html?err=1");
		}
		
	}
	
	/**
	 * Process the selection of gift product attributes
	 */
	function dodiscountproduct()
	{
		usingModel("Product");
		usingModel("Order");
		usingModel("Discount_code");
		$discount_code = new Discount_code();
		if ($code = $discount_code->getCode($this->control->getRequest("code")))
		{
			$discount_code->get($code);
			$product = new Product();
			if ($product->get($discount_code->gift_product_id))
			{
				$cart = Order::getCart();
				$attributs = $product->getAttributs();
				$item_attributs = array($this->control->getRequest("color"));
				foreach ($attributs as $attribut => $value)
				{
					if ($attribut != "Couleurs")
						array_push($item_attributs, $this->control->getRequest(strtolower($attribut)));
				}
				$cart->addItem($discount_code->gift_product_id, $item_attributs, 1, $this->control->getRequest("stock_id"), true);
				$cart->discount_code = $discount_code->id;
				$cart->save();
				$discount_code->nruses++;
				$discount_code->save();
				Redirect("panier.html");
			}
		}
		else 
		{
			Redirect("panier.html?err=1");
		}
		
	}
	
	/**
	 * Increase quantity of an item from the cart by 1 unit
	 *
	 */
	function increase_item()
	{
		usingModel("Order");
		usingModel("Order_item");
		$item = new Order_Item();
		$item->get($this->control->getRequest("id"));
		if (!$item->is_gift)
			$item->quantity++;
		$item->save();
		$cart = Order::getCart();
		$cart->recalculate();
		Redirect("panier.html");
	}
	
	/**
	 * Decrease quantity of an item from the cart by 1 unit
	 *
	 */
	function decrease_item()
	{
		usingModel("Order");
		usingModel("Order_item");
		$item = new Order_Item();
		$item->get($this->control->getRequest("id"));
		if (!$item->is_gift)
			$item->quantity--;
		$item->save();
		$cart = Order::getCart();
		$cart->recalculate();
		Redirect("panier.html");
	}
	
	/**
	 * Delete an item from the cart
	 *
	 */
	function deleteitem()
	{
		usingModel("Order");
		usingModel("Order_item");
		$item = new Order_Item();
		$item->delete($this->control->getRequest("id"));
		$cart = Order::getCart();
		$cart->recalculate();
		Redirect("panier.html");
	}
	
	/**
	 * Delete all items from the cart
	 *
	 */
	function emptycart()
	{
		usingModel("Order");
		$cart = Order::getCart();
		$cart->emptycart();
		$cart->recalculate();
		Redirect("panier.html");
	}
	
	/**
	 * Generates xml data for the flash banner
	 */
	function flashxml()
	{
		header("Content-Type: text/xml; charset=utf-8");
		usingModel("Option");
		usingModel("Product");
		usingModel("Promotion");
		
		$option = new Option();
		$this->setMasterTemplate("empty.tpl");
		$this->supress_defaults();
		$product1 = new Product();
		$product1->get($option->getValue("flash1"));

		$promotion = new Promotion();
		$promotion->get($product1->promotion);
		$product1->promoprice = sprintf("%.2f", $product1->price - $product1->price*$promotion->value / 100);
		$color_pic = $product1->getFirstPictureAndColor();
		$product1->picture = $color_pic['picture'];
		$product1->color = utf8_encode($color_pic['color']);
		
		$product2 = new Product();
		$product2->get($option->getValue("flash2"));
		$color_pic = $product2->getFirstPictureAndColor();
		$product2->picture = $color_pic['picture'];
		$product2->color = utf8_encode($color_pic['color']);
		
		$product3 = new Product();
		$product3->get($option->getValue("flash3"));
		$color_pic = $product3->getFirstPictureAndColor();
		$product3->picture = $color_pic['picture'];
		$product3->color = utf8_encode($color_pic['color']);
		
		$product4 = new Product();
		$product4->get($option->getValue("flash4"));
		$color_pic = $product4->getFirstPictureAndColor();
		$product4->picture = $color_pic['picture'];
		$product4->color = utf8_encode($color_pic['color']);
		
		$product1->name = utf8_encode($product1->name);
		$product2->name = utf8_encode($product2->name);
		$product3->name = utf8_encode($product3->name);
		$product4->name = utf8_encode($product4->name);
		
		$view = new View();
		$view->assign("product1", $product1);
		$view->assign("product2", $product2);
		$view->assign("product3", $product3);
		$view->assign("product4", $product4);
		// Traitement de la langue 
		$ln=$_SESSION['langue']? $_SESSION['langue']:'fr';
		$view->assign("ln", $ln);
		return $view->getString();
	}
	
	function privilege() {
		usingModel("Product");
		$perpage = 6;//how many results per page
		$product = new Product();
		$start = $this->control->getRequest("page") ? (($this->control->getRequest("page")-1) * $perpage) : 0 ; 
		//how to order products
		//var_dump($this->getRequest('ordby'));exit;
		
		switch ($this->getRequest('ordby')) {
			case "par_taille_desc":
					$orderby = 'products.name';
				break;
				var_dump($orderby);exit;
			case 'par_prix_asc':
				$orderby = 'products.price ASC ';
				break;
			case 'par_prix_desc':
				$orderby = 'products.price DESC ';
				break;
				
			case 'par_taille_asc':
				$orderby = 'products.name';
				break;
			default:
				$orderby = 'products.name';
				$add = $this->control->getRequest("orderby") ? "_nom" : "";
				break;
		}
	///var_dump($orderby);exit;
		//load the products
		$products = $product->getPrivilege($start, $perpage, $orderby, $total);

		//show pagination
		$pagination = pagination($start, $perpage, $total, "privileges.html", "Ventes privil&egrave;ge", "");
			
		foreach ($products as $key => $product)
		{
			$description=$product["description"];
			if (strlen ($description) > 100) 
			{
				$description = substr($description,0,100) . "...";
			}
			$products[$key]['description']=$description;
			
			$product1 = new Product();
		  $product1->get($product['id']);
			//load the rest of the attribs
			$attributs = $product1->getAttributs();
			$products[$key]['attributs']=$attributs;

		}
		
		//load the view
		$view = new View();
		$view->assign("show_pagination", (bool)($total > $perpage));
		$view->assign("products", $products);
			$view->assign("ordby", $this->getRequest('ordby'));
		$view->assign("pagination", $pagination);
		// Traitement de la langue 
		$ln=$_SESSION['langue']? $_SESSION['langue']:'fr';
		$view->assign("ln", $ln);
		return $view->getString();
	}
	function advanced_search()
	{
	
		usingModel('Label');
		usingModel('Category');
		$label = new Label();
		$category = new Category();
		$labels = $label->getList();
		$categories = $category->getFormattedList();
		$categories_en = $category->getFormattedListEn();
			//var_dump($categories);exit;
		$view = new View();
		$view->assign('categories', $categories);
	      $view->assign('categories_en', $categories_en);
		$view->assign('labels', $labels);
		$ln=$_SESSION['langue']? $_SESSION['langue']:'fr';
		$view->assign("ln", $ln);
		return $view->getString();
	}
	function promotions() {
		usingModel("Product");
		$perpage = 9;//how many results per page
		$product = new Product();
		$start = $this->control->getRequest("page") ? (($this->control->getRequest("page")-1) * $perpage) : 0 ; 
		//how to order products
		switch ($this->control->getRequest("orderby"))
		{
			case "prix":
				$ordby = 'price';
				break;
			case "type":
				$ordby = 'first_category';
				break;
			default:
				$ordby = 'products.name';
				break;
		}
		//load the products
		$products = $product->getPromoProducts();
		
		//show pagination
		//$pagination = pagination($start, $perpage, $total, "privileges.html", "Ventes privil&egrave;ge", "");
		
		foreach ($products as $key => $product)
		{
			$description=$product["description"];
			if (strlen ($description) > 100) 
			{
				$description = substr($description,0,100) . "...";
			}
			$products[$key]['description']=$description;
			
			$product1 = new Product();
		  $product1->get($product['id']);
			//load the rest of the attribs
			$attributs = $product1->getAttributs();
			$products[$key]['attributs']=$attributs;

		}
		
		//load the view
		$view = new View("browse/search.tpl");
		//$view->assign("show_pagination", (bool)($total > $perpage));
		$view->assign("products", $products);
		//$view->assign("pagination", $pagination);
		// Traitement de la langue 
		$ln=$_SESSION['langue']? $_SESSION['langue']:'fr';
		$view->assign("ln", $ln);
		return $view->getString();
	}
}
?>