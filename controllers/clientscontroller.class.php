<?php

	/**
	 * This controller is responsible for the user account part 
	 *
	 */
	class ClientsController extends BaseController
	{
		var $default_op="clienthome";//default method that will be called if no parameter was specified
		var $mastertemplate = 'index.tpl';//mastertemplate used
		
		/**
		 * Class Contructor
		 * @param string $op - what action will be executed
		 */
		function ClientsController($op) 
		{
			parent::BaseController($op);
		}
		
		/**
		 * common operations for all actions of the controller should be put here (it is called automaticaly)
		 */
		function defaults()
		{
			//load the panels
			usingController("PanelsController");
			usingController("BannersController");
			usingController("MenuController");
			usingController("SearchController");
		     $pied_panel = new PanelsController("pied_panel");
	    	$this->setMasterVar("pied_panel" ,$pied_panel->dispatch());
		
		
			$fastsearch = new SearchController("fastsearch");
			$this->setMasterVar("fastsearch", $fastsearch->dispatch());

			$mainmenu = new MenuController("mainmenu");
			$this->setMasterVar("mainmenu", $mainmenu->dispatch());
			$leftpanel = new PanelsController("leftpanel");
			$marquepanel = new PanelsController("marquepanel");
		
		$this->setMasterVar("marquepanel" ,$marquepanel->dispatch());
			$this->setMasterVar("leftpanel" ,$leftpanel->dispatch());
			$toppanel = new PanelsController("toppanel");
			$this->setMasterVar("toppanel", $toppanel->dispatch());
			$banner1 = new BannersController("banner");
			$banner1->control->add("position", "1");
			$this->setMasterVar("banner1", $banner1->dispatch());
			$rightpanel = new PanelsController("rightpanel");
			$this->setMasterVar("rightpanel", $rightpanel->dispatch());
			$topmenu = new MenuController("publicmenu");
			$this->setMasterVar("topmenu", $topmenu->dispatch());
			$metapanel = new PanelsController("metapanel");
			$metapanel->control->add("url", $this->control->getRequest("url"));
			$this->setMasterVar("metapanel", $metapanel->dispatch());
		}
		
		/**
		 * this method is meant to be called by other controllers (admin & front) in order to display the edit client form
		 * note: this has proven to be a mistake becouse the two forms have drifften quite apart, so i had to make some additional verifications to see 
		 * if it is called from admin or from front end
		 */
		function edit()
		{
			usingModel("User");
			usingModel("Usersnousconnaissez");
			usingClass('Registry');
			
			$registry = Registry::getInstance();
			$this->setMasterTemplate("empty.tpl");
			$this->supress_defaults();
			$user = new User();
			if (Dispatcher::isUserType("admin"))//means we are loading this from the admin, so load whatever id we got
				$user->get($this->control->getRequest("id"));
			else if ($this->control->getRequest("clientobj")) //if there is an error
				$user = $this->control->getRequest("clientobj");
			else //user can only edit himself
				$user->get($_SESSION['uid']);
			usingModel("Country");
			$country = new Country();
			$countries = $country->getArray();			
			usingModel("Adresse");
			$adresse = new Adresse();
			$adresses = $adresse->getArray();			
			$usersnousconnaissez = new Usersnousconnaissez();
			$usersnousconnaissezs = $usersnousconnaissez->getArray();
			usingModel("Usertype");
			$usertype = new Usertype();
			$usertypes = $usertype->getArray();
				
			
			
			
			//if viewing from admin , load the default template, otherwise load the new template. if logged in as admin in one tab, and trying to register in another tab (firefox shares sessions
			//between tabs and windows) , show the user an error message, becouse the admin template dosen't fit in the front end master template
			if (Dispatcher::isUserType("admin") && $this->control->getRequest("url") != "enregistrer.html")
			{
				$view = new View();
			}
			else if(Dispatcher::isUserType("admin") && $this->control->getRequest("url") == "enregistrer.html")
			{
				$view = new View("clients/error_message.tpl");
				return $view->getString();
			}
			else 
			{
				$view = new View();
			}
			
			$view->assign("usertypes", $usertypes);
			$view->assign("countries", $countries);
				$view->assign("usersnousconnaissezs", $usersnousconnaissezs);
		$view->assign("updateur2", Dispatcher::getPageUrl("manageclients", "action=adduser_compte"));
	
			$view->assign("adresses", $adresses);
			$view->assign("url_return", base64_decode($this->control->getRequest("return")));
			$view->assign("client", $user);
		    $ln=$_SESSION['langue']? $_SESSION['langue']:'fr';
		    $view->assign("ln", $ln);
			$view->assign("admin", (bool)Dispatcher::isUserType("admin"));
			$dispatcher = Dispatcher::getInstance();
			return $view->getString();
		}
		
		function creer_adresse() 
		{//
        	$this->setMasterTemplate("empty.tpl");
	  		$this->supress_defaults();
			usingModel("Country");
			$country = new Country();
			$countries = $country->getArray();
			$view = new View();		
			$view->assign("countries", $countries);
			$view->assign("updateur_adresse", Dispatcher::getPageUrl("clients", "action=ajax_creer_adresse"));
			return $view->getString();
		}
		/**
		 * This method is called from the manageclients controller in order to view the informations of a client
		 */
		 
		 
		 
		 
		function ajax_creer_adresse()  
		{
			usingModel("User");
		    $user = new User();
			
			if(!$this->control->getRequest("adresse")) {
			
			die((string)'<ul class="error"><li>'."L 'adresse est obligatoire".'</li></ul>');
			
			}
			/*$user->pseudo = $this->control->getRequest("pseudo");	
			if($user->findFirst()) {
			die((string)"Identifiant existe");'<B style="color:#FFFFFF">'.
			}*/	
			elseif(!$this->control->getRequest("cp")) {				
				die((string)'<ul class="error"><li>'."Le code postale est obligatoire".'</li></ul>');
			}		
			
			elseif(!$this->control->getRequest("ville")) {			
			die((string)'<ul class="error"><li>'."Ville est obligatoire".'</li></ul>');
			
			}
			
			
			
			
			else
			{
			die((string)"1");		
			}
		}	
		
		 function addadresse()
		{
		     usingModel("Adresse");
			//var_dump( $this->control->getRequest("adresse"));exit;
			$adresse = new Adresse();
			$adresse->adresse = $this->control->getRequest("adresse");
			$adresse->adresse2 = $this->control->getRequest("adresse2");
			$adresse->cp = $this->control->getRequest("cp");
			$adresse->ville = $this->control->getRequest("ville");
			$adresse->pays = $this->control->getRequest("country");
			//var_dump($adresse);exit;
			$adresse->save();
		
		
		
		Dispatcher::sendTo("clients","action=creer_adresse&saved=1");
		}
			
		 
		 
		 function editimages() 
		{
			$this->setMasterTemplate("empty.tpl");
			$this->supress_defaults();
			usingModel("User");
			usingModel("Users_image");
			$user= new User();
			$user->get($this->control->getRequest("id"));
			
			
			$user_image = new Users_image();
			$images = $user_image->getImagesByAttributs($user->id);
			
		
			$view = new View();
			
			$view->assign("images", $images);
			$view->assign("user", $user);
			return $view->getString();
		}
		
		function addimage()
		{
			usingModel("Users_image");
			
			$users_image = new Users_image();
			$users_image->user = $this->control->getRequest("user_id");
			$users_image->legende = $this->control->getRequest("legende");
		//	$users_image->attribut_value = $this->control->getRequest("color_id") ? $this->control->getRequest("color_id") : "0";
			if ($filename = uploadFile("file", C_PATH_PHOTOS, array(array("path" => C_PATH_THUMBS, "width" => "50", "height" => "50", "type" => "fixed"), array("path" => C_PATH_THUMBS_MEDIUM, "width" => "350", 'height' => "300", "type" => "fixed"), array("path" => C_PATH_THUMBS_ZOOM, "width" => "1050", 'height' => "900", "type" => "fixed"), array("path" => C_PATH_THUMBS_LIST, "width" => "180", 'height' => "80", "type" => "fixed"), array("path" => C_PATH_THUMBS_HOME, "width" => "113", 'height' => "110", "type" => "fixed"), array("path" => C_PATH_THUMBS_SMALL, "width" => "87", 'height' => "87", "type" => "fixed") )))
			{
				$users_image->picture = $filename;
				$users_image->save();
			}
			Dispatcher::sendTo("clients","action=editimages&id=".$users_image->user."&saved=1");
		}
		function deleteimage()
		{
			usingModel("Users_image");
			$users_image = new Users_image();
			$users_image->get($this->control->getRequest("id"));
			$users_id = $users_image->user;
			$users_image->delete();
			Dispatcher::sendTo("clients","action=editimages&id=".$users_id."");
		}
		
			 function ajouterfichiers() 
		{
			$this->setMasterTemplate("empty.tpl");
			$this->supress_defaults();
			usingModel("User");
			
			$user= new User();
			$user->get($this->control->getRequest("id"));
			
			
			
			$view = new View();
			
		
		
			
			
			$view->assign("user", $user);
			return $view->getString();
		}
		
		
		function supprimer_dentity()
		{
			usingModel("User");
			
			
			
			
			$user= new User();
			
			$user->get($this->control->getRequest("id"));
			$user->piece_identity=" ";
			
	
			$id=$user->save();
			Dispatcher::sendTo("manageclients","action=edit&id=".$id);	
				}
				function supprimer_justificatif()
		{
			usingModel("User");
			
			
			
			
			$user= new User();
			
			$user->get($this->control->getRequest("id"));
			$user->piece_justificatif=" ";
			
	
			$id=$user->save();
			Dispatcher::sendTo("manageclients","action=edit&id=".$id);	
				}
		
		function supprimer_RIB()
		{
			usingModel("User");
			
			
			
			
			$user= new User();
			
			$user->get($this->control->getRequest("id"));
			$user->RIB=" ";
			
	
			$id=$user->save();
			Dispatcher::sendTo("manageclients","action=edit&id=".$id);	
				}
		
		
		function doajouterfichiers()
		{
			usingModel("User");
			
			
			
			
			$user= new User();
			
			$user->get($this->control->getRequest("id"));
			
			
	
			if ($filename = uploadFile("file",documents."/"))
			{
				$user->piece_identity = $filename;
				
			}
			$user->save();
			Dispatcher::sendTo("clients","action=ajouterfichiers&id=".$user->id."&saved=1");
		}
		
		
		
		 function ajouterfichiersRIB() 
		{
			$this->setMasterTemplate("empty.tpl");
			$this->supress_defaults();
			usingModel("User");
			
			$user= new User();
			$user->get($this->control->getRequest("id"));
			
			
			
			$view = new View();
			
		
		
			
			
			$view->assign("user", $user);
			return $view->getString();
		}
		function doajouterfichiersRIB()
		{
			usingModel("User");
			
			
			
			
			$user= new User();
			$user->get($this->control->getRequest("id"));
			
			
	
			if ($filename = uploadFile("file",documents."/"))
			{
				$user->RIB = $filename;
				$user->save();
			}
			Dispatcher::sendTo("clients","action=ajouterfichiersRIB&id=".$user->id."&saved=1");
		}
		 function ajouterfichierspiece_justificatif() 
		{
			$this->setMasterTemplate("empty.tpl");
			$this->supress_defaults();
			usingModel("User");
			
			$user= new User();
			$user->get($this->control->getRequest("id"));
			
			
			
			$view = new View();
			
		
		
			
			
			$view->assign("user", $user);
			return $view->getString();
		}
		function doajouterfichierspiece_justificatif()
		{
			usingModel("User");
			
			
			
			
			$user= new User();
			$user->get($this->control->getRequest("id"));
			
			
	
			if ($filename = uploadFile("file",documents."/"))
			{
				$user->piece_justificatif = $filename;
				$user->save();
			}
			Dispatcher::sendTo("clients","action=ajouterfichierspiece_justificatif&id=".$user->id."&saved=1");
		}
		function view()
		{
			usingModel("User");
			usingClass('Registry');
			usingClass("HTML");
			$registry = Registry::getInstance();
			$this->setMasterTemplate("empty.tpl");
			$this->supress_defaults();
			//load user
			$user = new User();
			if (Dispatcher::isUserType("admin"))//means we are loading this from the admin, so load whatever id we got
				$user->get($this->control->getRequest("id"));
			else if ($this->control->getRequest("clientobj")) //if there is an error
				$user = $this->control->getRequest("clientobj");
			else //user can only edit himself
				$user->get($_SESSION['uid']);
			//load the totals (C.A .. )
			$user->getDataStats();
			usingModel("Country");
			$country = new Country();
			$countries = $country->getArray();
			$view = new View();
			$view->assign("countries", $countries);
			$view->assign("payment_methods", $registry->get("payment_methods"));
			$sports = $registry->get("sports");
			$client_sports = unserialize($user->sports);
			if (!is_array($client_sports))
			{
				$client_sports = array();
			}
			$final_sports = array();
			foreach ($sports as $key => $sport)
			{
				$s = array();
				if (in_array($key, $client_sports))
				{
					$s['selected'] = true;
				}
				else 
				{
					$s['selected'] = false;
				}
				$s['id'] = $key;
				$s['name'] = $sport;
				array_push($final_sports, $s);
			}
			$view->assign("sports", $final_sports);
			$view->assign("url_return", base64_decode($this->control->getRequest("return")));
			$view->assign("maincategories", $user->getMainCategories());
			$view->assign("client", $user);
			$view->assign("admin", (bool)Dispatcher::isUserType("admin"));
			$view->assign("relance", HTML::generateDateSelector("daterelance", $user->daterelance));
			$view->assign("js", HTML::generateDateSelectorJS());
			$dispatcher = Dispatcher::getInstance();
			return $view->getString();
		}
		
		
		/**
		 * this is the action from clients which edits the account , calls the edit() method 
		 */
		function editaccount()
		{
			usingModel("User");
			usingModel("User");
			usingClass('Registry');
			usingClass("HTML");
			$registry = Registry::getInstance();
		
	
			$user = new User();
				usingController("ClientsController");
			$clientsController = new ClientsController("edit");
			$form = $clientsController->dispatch();
			if (Dispatcher::isUserType("admin"))//means we are loading this from the admin, so load whatever id we got
				$user->get($this->control->getRequest("id"));
			else if ($this->control->getRequest("clientobj")) //if there is an error
				$user = $this->control->getRequest("clientobj");
			else //user can only edit himself
				$user->get($_SESSION['uid']);

			usingModel("Country");
			$country = new Country();
			$countries = $country->getArray();
			
			//if viewing from admin , load the default template, otherwise load the new template. if logged in as admin in one tab, and trying to register in another tab (firefox shares sessions
			//between tabs and windows) , show the user an error message, becouse the admin template dosen't fit in the front end master template
			if (Dispatcher::isUserType("admin") && $this->control->getRequest("url") != "enregistrer.html")
			{
				$view = new View();
			}
			else if(Dispatcher::isUserType("admin") && $this->control->getRequest("url") == "enregistrer.html")
			{
				$view = new View("clients/error_message.tpl");
				return $view->getString();
			}
			else 
			{
				$view = new View();
			}
		
			$view->assign("countries", $countries);
			$view->assign("client", $user);
			$view->assign("admin", (bool)Dispatcher::isUserType("admin"));
				$ln=$_SESSION['langue']? $_SESSION['langue']:'fr';
		$view->assign("ln", $ln);
			$view->assign("form", $form);
			return $view->getString();
			
			
			
			
			
			
		
		}
		
		/**
		 * Process the edit account form
		 *
		 */
		function doedit()
		{
			usingModel("User");
			$user = new User();
			if (Dispatcher::isUserType("user", true))
				$user->get($_SESSION['uid']);
			$this->control->matchRequest($user,  array( "nom", "prenom", "pseudo", "email", "pass", "bill_address",  "bill_cp", "bill_city", "bill_country", "bill_info_comp","tel",  "newsletter", "delivery_address", "delivery_cp", "delivery_city", "delivery_country", "delivery_info_comp"));
			$sports = explode("|", $this->control->getRequest("sports_hid"));
			if (!is_array($sports))
			{
				$sports = array();
			}
			$user->sports = serialize($sports);
			$user->birthdate = unformatdate($this->control->getRequest("birthdate"), "/");
			$user->save();
			Redirect("infocompte_s.html");
		}
		
		/**
		 * Show favorite products of a user
		 */
		function favorites()
		{
			usingModel("User");
			$user = new User();
			$user->get($_SESSION['uid']);
			$products = $user->getFavoriteProducts();
			foreach ($products as $key => $prod)
			{
				if ($prod['promotion'])
				{
					$products[$key]['promoprice'] = $prod['price'] - $prod['price'] * $prod['promotion']/100;
				}
			}
			$view = new View();
			$view->assign("products", $products);
			return $view->getString();
		}
		
		/**
		 * Show the account menu
		 */
		function clienthome()
		{
			$view = new View();
			return $view->getString();
		}
		
		
		/**
		 * Show the invoices list of a user
		 */
		function bills()
		{
			usingModel("Order");
			$order = new Order();
			$orders = $order->getClientBillList($_SESSION['uid']);
			$view = new View();
			$view->assign("orders", $orders);
				$ln=$_SESSION['langue']? $_SESSION['langue']:'fr';
		$view->assign("ln", $ln);
			return $view->getString();
		}
		
		/**
		 * Show an invoice
		 */
		function viewbill()
		{
			usingModel("Order");
			usingModel("Product");
			usingModel("Country");
			$this->setMasterTemplate("index.tpl");
			//$this->supress_defaults();
			
			$order = new Order();
			$order->get($this->control->getRequest("id"));
			if ($order->user != $_SESSION['uid'])
			{//naughty naughty !!!
				Redirect("login.html");
			}
			$product = new Product();
			foreach ($order->items as $key => $item)
			{
				$product->reset();
				$product->get($item->product);
				$order->items[$key]->product_name = $product->name;
				$order->items[$key]->product_ref = $product->ref;
			}
			if($order->discount_code)
			{
				usingModel("Discount_code");
				$code = new Discount_code();
				$code->get($order->discount_code);
			}
			$order->tva = getTVA($order->price);
			$order->htprice = getHT($order->price);
			$country = new Country();
			$country->get($order->bill_country);
			$order->bill_country_name = $country->name;
			$view = new View("bill.tpl");
			$view->assign("order", $order);
			$view->assign("discount_code", $code);
			$ln=$_SESSION['langue']? $_SESSION['langue']:'fr';
		$view->assign("ln", $ln);
			return $view->getString();
		}
		
		/**
		 * Show transports of a user
		 */
		function viewtransports()
		{
			usingModel("Order");
			$order = new Order();
			$orders = $order->getClientTransportList($_SESSION['uid']);
			$view = new View();
			$view->assign("orders", $orders);
			return $view->getString();
		}
		
		/**
		 * Bon de livraison
		 *
		 */
		function viewtransport()
		{
			usingModel("Order");
			usingModel("Product");
			usingModel("Country");
			$this->setMasterTemplate("empty.tpl");
			$this->supress_defaults();
			
			$order = new Order();
			$order->get($this->control->getRequest("id"));
			if ($order->user != $_SESSION['uid'])
			{//naughty naughty !!!
				Redirect("login.html");
			}
			$product = new Product();
			foreach ($order->items as $key => $item)
			{
				$product->reset();
				$product->get($item->product);
				$order->items[$key]->product_name = $product->name;
				$order->items[$key]->product_ref = $product->ref;
			}
	
			$country = new Country();
			$country->get($order->bill_country);
			$order->bill_country_name = $country->name;
			$view = new View("bon_livraison.tpl");
			$view->assign("order", $order);
			$view->assign("discount_code", $code);
			return $view->getString();
		}
		
		function parenting()
		{
			if (!Dispatcher::isUserType('user' ,true))
			{
				$_SESSION['continue'] = 'parrainage.html';
				Redirect('login.html');
			}
			usingModel('Parenting');
				
			$parenting = new Parenting();
			$parenting->parent = $_SESSION['uid'];
			$parenting->used_parent = '0';
			$parentings = $parenting->getArray(0,0, 'datecreated', 'desc');
		
			$view = new View("clients/parenting.tpl");
			$view->assign('parentings', $parentings);
				$ln=$_SESSION['langue']? $_SESSION['langue']:'fr';
		$view->assign("ln", $ln);
			return $view->getString();
		}

		function doaddparenting()
		{
			if (!Dispatcher::isUserType('user' ,true))
			{
				$_SESSION['continue'] = 'parrainage.html';
				Redirect('login.html');
			}
			usingModel('Parenting');
			$parenting = new Parenting();
			$parenting->parent = $_SESSION['uid'];
			$parenting->email = $this->getRequest('email');
			$parenting->datecreated = date('Y-m-d H:i:s');
			$parenting->save();
			
			//$parenting->send();
			Redirect('parrainage.html');
		}
		
		function manage_parenting() {
		
			usingModel('Parenting');
			$parenting = new Parenting();
			$parenting->parent = $_SESSION['uid'];
			$parenting->used_parent = '0';
			$parentings = $parenting->getArray(0,0, 'datecreated', 'desc');
			
			 $nb=count($parentings );
			$i = 0;
			while ($i<$nb) 
			{
				
				if( $f = $this->control->getRequest("filleul".$i))
				{
				$filleul = new Parenting();
				$filleul->email = $f;
				//var_dump($filleul->email);exit;
				$filleul->findFirst();

				if ($this->control->getRequest("Submit") == "Supprimer") {
					$filleul->delete($filleul->id);
				}
				else
				 {
				
				usingModel('Parenting');
			$parenting = new Parenting();
			//$parenting->parent = $_SESSION['uid'];
			$parenting->email = $filleul->email;
				usingModel("Mail_template");
			usingClass("HTML");
			$mailtpl  = new Mail_template();
			$tpl = $mailtpl->getTemplate("parrainage");
			$content = str_replace(array("%EMAIL%"), $parenting->email, $tpl['content']);
			//var_dump($parenting->email);exit;
			@mail($parenting->email, $tpl['subject'],  $content, HTML::generateMailHeaders(C_MAIL_FROM, C_MAIL_REPLY_TO, true));
		
					// Relancer le filleul
				}
				}
				$i++;
			}
			Redirect('parrainage.html');
		}

		function sav() {
			$view = new View();
			$ln=$_SESSION['langue']? $_SESSION['langue']:'fr';
		$view->assign("ln", $ln);
			return $view->getString();
		}
		
		function sendSAV() {
			usingModel("Mail_template");
			usingClass("HTML");
			$mailtpl  = new Mail_template();
			$tpl = $mailtpl->getTemplate("sav");
			$content = str_replace(array("%NRCOMMANDE%", "%EMAIL%", "%RAISON%"), array($this->control->getRequest("nrcommande") ,$this->control->getRequest("email") , $this->control->getRequest("raison")), $tpl['content']);
			usingModel("Admin");
			$admin = new Admin();
			$admin->get(1);
			@mail($admin->email, $tpl['subject'], $content, HTML::generateMailHeaders(C_MAIL_FROM, C_MAIL_REPLY_TO, true));			
		}
		
		
		
	}
?>