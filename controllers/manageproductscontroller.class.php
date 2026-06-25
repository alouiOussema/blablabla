<?php
	
	
	/**
	 * This controller is responsible with managing the commercials from the admin
	 *
	 */
	class ManageproductsController extends BaseController
	{
		var $default_op="listing";//default method that will be called if no parameter was specified
		var $mastertemplate = 'adminindexon.tpl';//mastertemplate used
		
		/**
		 * Class Contructor
		 * @param string $op - what action will be executed
		 */
		function ManageproductsController($op) 
		{
			parent::BaseController($op);
		}
		
		/**
		 * common operations for all actions of the controller should be put here (it is called automaticaly)
		 */
		function defaults()
		{//load menu in evey method
		
			usingController("MenuController");
			$menucommercial = new MenuController("menucommercial");
				$this->setMasterVar("menucommercial", $menucommercial->dispatch());	
			$menu = new MenuController("adminmenu");
			$bienvenue = new MenuController("bienvenue");
			$this->setMasterVar("bienvenue", $bienvenue->dispatch());
				$menu_membre = new MenuController("menu_membre");
			$action=$this->control->getRequest('action');
			if(($action=='edit')||($action=='listrend')||($action=='editmedia')||($action=='editimagescarrousel')||($action=='interfacee'))
			$this->setMasterVar("menu", $menu_membre->dispatch());
			else
			$this->setMasterVar("menu", $menu->dispatch());
		}
		
		/**
		 * List the commercials
		 */
		function listing() 
		{
			usingModel("Product");
			usingClass("Grid");
			
			
			
			$product = new Product();
			//$commercials = $product->getArray();
			
		
			/*if ($this->control->getRequest("search"))
			{
				$product->search = $this->control->getRequest("search");
			}*/
			$grid = new Grid($product);
		
			$grid->setFields(array(
			    "Logo"=>"logo",
				"Raison social"=>"name",
				"Adresse" => "des_long"
				
			));
			
			//$grid->addModifier("vue","afficherzero", "true");
			//$grid->addModifier("nombre_locations","afficherzero", "true");
			//$grid->addModifier("location","affichernbrlocation", "true");
	        //$grid->addCheckBox("enpause", "valider", $value="1");
		   
			$grid->addModifier("logo","afficherimage", "true");
			
			$grid->setDelegate("getList");
			$grid->addColumnLink("name", Dispatcher::getPageUrl("manageproducts", "action=edit"));
			$grid->addEditField(Dispatcher::getPageUrl('manageproducts', 'action=edit'), "Editer", "images/edit.gif", "Ajouter", "images/add.gif");
			$grid->addDeleteField(Dispatcher::getPageUrl('manageproducts', 'action=delete&return='.$this->control->getBase64return()), "Supprimer", "images/delete_ico.jpg", "Supprimer ce produit ?");
			$grid->setEmptyMessage("Aucun vendeur à afficher");
			//$category = new Category();
	
			$view = new View();
			//$view->assign("categories", $category->getFormattedList());
		    $view->assign("commercials", $commercials);
			$view->assign("list", $grid->compile());
			return $view->getString();
		}
		function pause() 
		{
			usingModel("Product");
		
			usingModel("Category");			
			$product = new Product();
			
			$commercials = $product->getArray();
				
			foreach ($commercials as $id=>$prod)
			{  
			
			$product = new Product();
			$product->get($prod['id']);
			$x="enpause_".$prod['id'];
			if($this->control->getRequest($x))
			{
			$product->statut=0;
			$product->save();
			}			
			}	
		   		
		    $view = new View();
			Dispatcher::sendTo("manageproducts");
		}
		function publier() 
		{
			usingModel("Product");
		
			usingModel("Category");			
			$product = new Product();
			
			$commercials = $product->getArray();
				
			foreach ($commercials as $id=>$prod)
			{  
			
			$product = new Product();
			$product->get($prod['id']);
			$x="enpause_".$product->id;
			if($this->control->getRequest($x))
			{
			$product->statut=1;
			$product->save();
			}
					
			}	
		   
		    $view = new View();
			Dispatcher::sendTo("manageproducts");
		}
		
		
		function listrend()
		{
		
			usingModel("Rendezvou");
			usingClass("Grid");
			usingClass("HTML");
			
			
			$rendezvou = new Rendezvou();
		//	$rendezvous = $rendezvou->getArray();
			
		//if(isset($_POST['ref']))
		
		/*	if ($this->control->getRequest("ref"))
			{
				$product->search = $this->control->getRequest("search");
			}*/
			$grid = new Grid($rendezvou);
		
			$grid->setFields(array(
			    "Réf"=>"id",
					"Date"=>"date", 
					
					"Société"=>"identite",
					"Nom du client"=>"name_respensable"
					
			));
			
			
			
			
			 $grid->addModifier("status","afficherstatut", "true");
			//$grid->addModifier("vue","afficherzero", "true");
			//$grid->addModifier("nombre_locations","afficherzero", "true");
			//$grid->addModifier("location","affichernbrlocation", "true");
	       
			$grid->addModifier("logo","afficherimage", "true");
			$grid->addColumnLink("name", Dispatcher::getPageUrl("managesettings", "action=edit"));
			if (isset($_POST['ref']))
			{ 
				if($this->control->getRequest("date"))
				{
					$date = explode("-",$this->control->getRequest("date"));
					$date1 = $date[2]."-".$date[1]."-".$date[0];
				}
				else
				{
					$date1 = "";
				}
				if($this->control->getRequest("ref"))
				$grid->addCondition('rendezvous.id  = "'.$this->control->getRequest("ref").'"');
				if($this->control->getRequest("date"))
				$grid->addCondition('rendezvous.dateadded = "'.$date1.'"');
				if($this->control->getRequest("client"))
				$grid->addCondition('rendezvous.identite  like "%'.$this->control->getRequest("client").'%"');
				
			}
		if(isset($_SESSION['id_membre']))
		{
		$idcommercial=$this->control->getRequest("commercial_id");
		//echo "tttttttt".$idcommercial;exit;
		}
		else
		{
			$idcommercial=$this->control->getRequest("commercial_id");
		}
			
			$grid->addCondition('rendezvous.commercial_id  = "'.$idcommercial.'"');
						$grid->setDelegate("getList");
			
		
		$grid->addEditField(Dispatcher::getPageUrl('managesettings', 'action=edit&commercial_id='.$idcommercial), "Editer", "images/edit.gif", "Ajouter", "images/add.gif");
		
				$grid->addColumn("Fiche", Dispatcher::getPageUrl("managesettings", "action=view&commercial_id=".$this->control->getRequest("commercial_id")), "Fiche", "images/view.gif");
			$grid->addDeleteField(Dispatcher::getPageUrl('managesettings', 'action=delete&return='.$this->control->getBase64return()), "Supprimer", "images/delete_ico.jpg", "Supprimer ce client ?");
			$grid->setEmptyMessage("Aucun client à afficher");
	
	
	
			$view = new View();
			
			//$view->assign("categories", $category->getFormattedList());
		  
			$view->assign("list", $grid->compile());
			$view->assign("date", HTML::generateDateSelector("date", unformatdate($rendezvou->date)));
			$view->assign("dateselectorjs", HTML::generateDateSelectorJS());
			return $view->getString();
		}
		
		/**
		 * Edit the commercials that appear in the flash banner
		 *
		 */
		 
		 function interfacee()
		 
		 {
		 $_SESSION['id_membre'] = $this->control->getRequest("id");
		if(isset($_SESSION['id_membre']))
		{
	     	$idclient=$_SESSION['id_membre'];
		}
		else
		{
			$idclient=$this->control->getRequest("id");
		}
		//print  	$idcommercial;exit;
	//	$_SESSION['id_membre']=$admin->user_id;
		//			 $_SESSION['is_membre']=1;
		
	        usingModel("Admin");
			usingModel("Product");
				usingModel("Category");
			usingClass("HTML");
			usingModel("Admin_access");
			usingModel("Controller");
			$product = new Product();
				$category = new Category();
			   $admin = new Admin();
			$product->get($idclient);
			$_SESSION['commercial_id']=$product->commercial_id;
				$idcommercial=$product->commercial_id;
			$categories = $category->getFormattedList();
			foreach ($categories as $id => $name)
			 {
			 if($product->category==$id)
				$categories[$id] = array("name" => $name, "selected" =>true);
				else
				$categories[$id] = array("name" => $name, "selected" =>false);
			}

		    $admin->user_id=	$idcommercial;
		   $admin->findfirst();
				$admin1 = new Admin();
				$admin1->get($_SESSION['uid']);
				
			$view = new View();
			
				$view->assign("categories", $categories);
			$view->assign("product", $product);
				$view->assign("admin", $admin);
				$view->assign("idcommercial", $idclient);
			$view->assign("editor", HTML::generateTinyMCE());
			$view->assign("updateur4", Dispatcher::getPageUrl("manageproducts", "action=ajaxedit"));
			if($admin1->user_type==0)
			$view->assign("dateselectorstart", HTML::generateDateSelector("dateselectorstart", unformatdate($product->dateadded?$product->dateadded:date("Y-m-d"))));
			else
			$view->assign("dateselectorstart", unformatdate($product->dateadded?$product->dateadded:date("Y-m-d")));
			$view->assign("dateselectorjs", HTML::generateDateSelectorJS());
			$view->assign("updateur5", Dispatcher::getPageUrl("manageproducts", "action=ajaxedit1"));
			 $view->assign("updateur_product", Dispatcher::getPageUrl("manageproducts", "action=addproduct"));
			 return $view->getString();

		 }
		function editflash()
		{
			usingModel("Option");
			$option = new Option();
			$option->setValue("flash1", $this->control->getRequest("flash1"));
			$option->setValue("flash2", $this->control->getRequest("flash2"));
			$option->setValue("flash3", $this->control->getRequest("flash3"));
			$option->setValue("flash4", $this->control->getRequest("flash4"));
			Dispatcher::sendTo("manageproducts");
		}
		
		/**
		 * Edit megadeals
		 *
		 */
		function megadeals()
		{
			usingModel("Option");
			$option = new Option();
			$option->setValue("megadeal1", $this->control->getRequest("megadeal1"));
			$option->setValue("megadeal2", $this->control->getRequest("megadeal2"));
			$option->setValue("megadeal3", $this->control->getRequest("megadeal3"));
			Dispatcher::sendTo("manageproducts");
		}
		
		/**
		 * Edit the images
		 */
		function editimages() 
		{
			usingModel("Rendezvou");
			usingClass("Grid");
			
			
			
			$rendezvou = new Rendezvou();
			$rendezvous = $rendezvou->getArray();
			
		
			/*if ($this->control->getRequest("search"))
			{
				$product->search = $this->control->getRequest("search");
			}*/
			$grid = new Grid($product);
		
			$grid->setFields(array(
			    "Réf"=>"id",
					"Date"=>"date", 
					"Horaire"=>"horaire",
					"Identité de la société"=>"identité",
					"Nom du respensable"=>"name_respensable",
					"Téléphone"=>"telephone",
					"E-mail"=>"mail",
					"Statut"=>"statut"
				
			));
			
			//$grid->addModifier("vue","afficherzero", "true");
			//$grid->addModifier("nombre_locations","afficherzero", "true");
			//$grid->addModifier("location","affichernbrlocation", "true");
	        $grid->addCheckBox("enpause", "valider", $value="1");
		    $grid->addModifier("status","afficherstatut", "true");
			$grid->addModifier("logo","afficherimage", "true");
			$grid->addColumnLink("name", Dispatcher::getPageUrl("manageproducts", "action=edit"));
			$grid->setDelegate("getList");
			$grid->addEditField(Dispatcher::getPageUrl('manageproducts', 'action=edit'), "Editer", "images/edit.gif", "Ajouter", "images/add.gif");
			$grid->addDeleteField(Dispatcher::getPageUrl('manageproducts', 'action=delete&return='.$this->control->getBase64return()), "Supprimer", "images/delete_ico.jpg", "Supprimer ce produit ?");
			$grid->setEmptyMessage("Aucun rendez-vous à afficher");
			//$category = new Category();
	
			$view = new View();
			//$view->assign("categories", $category->getFormattedList());
		    $view->assign("commercials", $commercials);
			$view->assign("list", $grid->compile());
			return $view->getString();
		}
		function editimagescarrousel() 
		{
			usingModel("Product");
			$product= new Product();
			$product->get($this->control->getRequest("id"));
			
			$images = $product->getImagesByAttributs($product->id);
			
			$view = new View();
			//var_dump($images);exit;
			$view->assign("images", $images);
			$view->assign("product", $product);
			return $view->getString();
		}









 function ajourendevou() 
		{
		
		
		
		
		
		
		
	       usingModel("Rendezvou");
			usingClass("HTML");
			
			
			
			
			
		
			
		
			$view = new View();
			
			
			$view->assign("commercial_id", $this->control->getRequest("id"));	
			$view->assign("editor", HTML::generateTinyMCE());
			$view->assign("updateur4", Dispatcher::getPageUrl("managesettings", "action=ajaxedit"));
			
			$view->assign("dateselectorjs", HTML::generateDateSelectorJS());
			$view->assign("updateur5", Dispatcher::getPageUrl("managesettings", "action=ajaxedit1"));
			 $view->assign("updateur_product", Dispatcher::getPageUrl("managesettings", "action=addproduct"));
			 return $view->getString();
		}
		
		
		function ajoutrdv() 
		{
			
			
		usingModel("Rendezvou");
		usingClass("HTML");
		
		$rendezvou = new Rendezvou();
		$rendezvou->commercial_id=$this->control->getRequest("commercial_id");
		$rendezvou->identite=$this->control->getRequest("identite");
		
			
		$rendezvou->horaire=$this->control->getRequest("horaire");
		$rendezvou->but_visit=$this->control->getRequest("but_visit");
		$rendezvou->soncas=$this->control->getRequest("soncas");
		$rendezvou->prix=$this->control->getRequest("prix");
		$rendezvou->element_recuperer=$this->control->getRequest("element_recuperer");
		
		
		$rendezvou->name_respensable=$this->control->getRequest("name_respensable");
		$rendezvou->telephone=$this->control->getRequest("telephone");
		$rendezvou->mail=$this->control->getRequest("mail");
		$rendezvou->mensualite=$this->control->getRequest("mensualite");
		
		$this->control->matchRequest($rendezvou, array("budget_communication", "tremplins", "pack_page", "a_recuperer", "note", "statut" ));
		
		
		
		$rendezvou->dateadded =  date("Y-m-d");
		
		$rendezvou->save();
		
		
		Dispatcher::sendTo("managesettings", "");
		//$this->redirectToReturn();
		}
		

				function editmedia() 
		{
			  usingModel("Product");
			$product= new Product();
			$product->get($this->control->getRequest("id"));
			
		
			$images = $product->getImagesByAttributs($product->id);
			
			$view = new View();
			//var_dump($product);exit;
			$view->assign("images", $images);
			$view->assign("product", $product);
			return $view->getString();
		}
		
		
		
		function ajoutermedia() 
		{
			  usingModel("Product");
			$product= new Product();
			$product->get($this->control->getRequest("id"));
			
		
			$product->type_media=$this->control->getRequest("media");
			if($this->control->getRequest("media")==1)
			{
			if ($filename = uploadFile("file1",documents."/"))
			{
				$product->media = $filename;
				
			}
			}
			else
			{
			if ($filename = uploadFile("file",documents."/"))
			{
				$product->media = $filename;
				
			}
			}
			$id=$product->save();
			Dispatcher::sendTo("manageproducts","action=editmedia&id=".$id."&saved=1");
		}
		/**
		 * Edit a product
		 *
		 * @return unknown
		 */
		function edit() 
		{
		
	//	$_SESSION['id_membre'] = $this->control->getRequest("id");
		if(isset($_SESSION['id_membre']))
		{
	     	$idclient=$_SESSION['id_membre'];
		}
		else
		{
			$idclient=$this->control->getRequest("id");
		}
		//print  	$idcommercial;exit;
	//	$_SESSION['id_membre']=$admin->user_id;
		//			 $_SESSION['is_membre']=1;
		
	        usingModel("Admin");
			usingModel("Product");
				//usingModel("Category");
			usingClass("HTML");
			usingModel("Admin_access");
			usingModel("Controller");
			$product = new Product();
				
			   $admin = new Admin();
			$product->get($idclient);
			$_SESSION['commercial_id']=$product->commercial_id;
				$idcommercial=$product->commercial_id;
		

		    $admin->user_id=	$idcommercial;
		   $admin->findfirst();
				$admin1 = new Admin();
				$admin1->get($_SESSION['uid']);
				
			$view = new View();
			
			
			$view->assign("product", $product);
				$view->assign("admin", $admin);
			$view->assign("editor", HTML::generateTinyMCE());
			$view->assign("updateur4", Dispatcher::getPageUrl("manageproducts", "action=ajaxedit"));
			if($admin1->user_type==0)
			$view->assign("dateselectorstart", HTML::generateDateSelector("dateselectorstart", unformatdate($product->dateadded?$product->dateadded:date("Y-m-d"))));
			else
			$view->assign("dateselectorstart", unformatdate($product->dateadded?$product->dateadded:date("Y-m-d")));
			$view->assign("dateselectorjs", HTML::generateDateSelectorJS());
			$view->assign("updateur5", Dispatcher::getPageUrl("manageproducts", "action=ajaxedit1"));
			 $view->assign("updateur_product", Dispatcher::getPageUrl("manageproducts", "action=addproduct"));
			 return $view->getString();
		}
		
		
		function ajaxedit()
		{
			usingModel("Admin");
			$admin = new Admin();
			$admin->username=$this->control->getRequest("username");
			
			if(!$this->control->getRequest("name"))
			{
				die("Vous devez remplir le raison social ");
			}
			
			
			else if(!$this->control->getRequest("couriel"))
			
			{
				die("Vous devez remplir l'adresse email");
			}
			else if(!$this->control->getRequest("telephone"))
			
			{
				die("Vous devez remplir le téléphone ");
			}
			else if(!$this->control->getRequest("cellulaire"))
			
			{
				die("Vous devez remplir le numero du fax");
			}
			
			else if(!$this->control->getRequest("username"))
			{
				die("Vous devez donner un pseudo valide");
			}
			else if(($admin->findFirst())&&($admin->user_id!=$this->control->getRequest("id")))
			
			{
				
				die("Ce pseudo est déjà utilisé ");
			}
			else if(!$this->control->getRequest("pass"))
			{
				die("Vous devez donner un mot de passe valide");
			}
			else
			{
			
			die((string)"1");
			}

		}
		
		function ajaxedit1()
		{
			usingModel("Admin");
			$admin = new Admin();
			$admin->username=$this->control->getRequest("username");
			
				if(!$this->control->getRequest("name"))
			{
				die("Vous devez donner le Nom du commercial ");
			}
			else if(!$this->control->getRequest("des_court"))
			{
				die("Vous devez donner le Prenom du commercial ");
			}
			else if(!eregi("^[-_a-z . _  0-9]*@[a-z0-9]{3,}\.[a-z]{2,4}$",$this->control->getRequest("couriel")))
			
			{
				die("Vous devez donner une adresse mail valide");
			}
			
			else if(!$this->control->getRequest("telephone"))
			
			{
				die("Vous devez donner le téléphone du commercial");
			}
			else if(!$this->control->getRequest("cellulaire"))
			
			{
				die("Vous devez donner le cellulaire du commercial");
			}
			
			else if(!$this->control->getRequest("username"))
			{
				die("Vous devez donner un pseudo valide");
			}
			else if(($admin->findFirst())&&($admin->username==$this->control->getRequest("username")))
			
			{
				
				die("Ce pseudo est déjà utilisé par un autre commercial");
			}
			else if(!$this->control->getRequest("pass"))
			{
				die("Vous devez donner un mot de passe valide");
			}
			else
			{
			
			die((string)"1");
			}

		}
		
		function addproduct()  
		{
		
		
		  
			if(!$this->control->getRequest("titre")) {
			
			die((string)'<ul class="error"><li>'."Le titre est obligatoire".'</li></ul>');
			
			
			}
			elseif(!$this->control->getRequest("soustitre")) {
			
			die((string)'<ul class="error"><li>'."Le soustitre est obligatoire".'</li></ul>');
			
			}
			
			elseif(!$this->control->getRequest("category")) {
			
			die((string)'<ul class="error"><li>'."La categorie est obligatoire".'</li></ul>');
			
			}
				elseif(!$this->control->getRequest("price")) {
			
			die((string)'<ul class="error"><li>'."Le prix est obligatoire".'</li></ul>');
			
			}
		
			
			else
			{
			die((string)"1");		
			}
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
		 
		 function addadresse()
		{
		     usingModel("Adresse");
		
			$adresse = new Adresse();
			$adresse->adresse = $this->control->getRequest("adresse");
			$adresse->adresse2 = $this->control->getRequest("adresse2");
			$adresse->cp = $this->control->getRequest("cp");
			$adresse->ville = $this->control->getRequest("ville");
			$adresse->pays = $this->control->getRequest("country");
			//var_dump($adresse);exit;
			$adresse->save();
		
		Dispatcher::sendTo("manageproducts","action=creer_adresse&saved=1");
		}
			
			
			
			function ajouter_contrat() 
		{//
        	$this->setMasterTemplate("empty.tpl");
	  		$this->supress_defaults();
			usingModel("Country");
			$country = new Country();
			$countries = $country->getArray();
			$view = new View();		
			$view->assign("countries", $countries);
			return $view->getString();
		}
			
			
			 function addcontrat()
			{
		     usingModel("Contrat");
		
			$contrat = new Contrat();
			
			$contrat->titre = $this->control->getRequest("titre");
			
			if ($filename = uploadFile("file"))
			{
				$contrat->piece_jointe = $filename;
				
			}
			
			$contrat->save();
		
		
		
		Dispatcher::sendTo("manageproducts","action=ajouter_contrat&saved=1");
		}
			
		function showmess()
		{
			$view = new View();
			return $view->getString();
		}
		
		/**
		 * //process form
		 *
		 */
		function doedit() 
		{
		   
			usingModel("Admin");
			usingModel('Product');
			$product = new Product();
		    $admin = new Admin();
			if ($this->control->getRequest("id"))
			{
				$old = true;
			}
			if ($old)
			{
			$product->get($this->control->getRequest("id"));
			}
			$this->control->matchRequest($product, array("name", "des_court", "couriel", "telephone","cellulaire", "dateadded" ,"des_long"));
			if ($filename = uploadFile("file".$product->attribut_value, C_PATH_PHOTOS, array(array("path" => C_PATH_THUMBS, "width" => "50", "height" => "50", "type" => "fixed"), array("path" => C_PATH_THUMBS_MEDIUM, "width" => "350", 'height' => "300", "type" => "fixed"), array("path" => C_PATH_THUMBS_L, "width" => "268", 'height' => "115", "type" => "fixed"), array("path" => C_PATH_THUMBS_LIST, "width" => "268", 'height' => "115", "type" => "fixed"), array("path" => C_PATH_THUMBS_HOME, "width" => "113", 'height' => "110", "type" => "fixed"), array("path" => C_PATH_THUMBS_SMALL, "width" => "87", 'height' => "87", "type" => "fixed") )))
			{
				$product->logo = $filename;
			}
			
			if (!$old)//if we are creating a new account , set it's creation date
			{
				$product->dateadded = date("Y-m-d");
			}
		
	
			$id = $product->save();
			
            $admin->user_id = $id ;
			if ($old)
			{
			  	$admin->findfirst();
			}
			$admin->user_type = 1;
			$admin->name = $this->control->getRequest("name");
			$admin->username = $this->control->getRequest("username");
			$admin->pass = $this->control->getRequest("pass");
			$admin->email = $this->control->getRequest("couriel");
			if (!$old)//if we are creating a new account , set it's creation date
			{
				$admin->dateadded = date("Y-m-d");
			}
			$admin_id = $admin->save();
				$admin_access = new Admin_access();
				$controller = new Controller();
				$controllers = $controller->getArray();
				$admin_access->admin = $admin_id;
				$admin_access->emptyList();
				foreach ($controllers as $c)
				{
					//if ($this->control->getRequest("c".$c['id']))
					//{
						$admin_access->addToList($c['id']);
					//}
				}
			Dispatcher::sendTo("manageproducts","action=edit&id=".$id."&saved=1");
		}
		
		/**
		 * //this is a method called through ajax in order to add a new attribut value
		 *
		 */
		function addattribut() 
		{
			usingModel("Attribut");
			if($this->control->getRequest("attribut") && $this->control->getRequest("value")) {
				$attribut = new Attribut();
				$attribut->get($this->control->getRequest("attribut"));
				$id = $attribut->addValue($this->control->getRequest("value"));
				die((string)$id);
			}
			die((string)"-1");
		}
		
		
		
		function addattributcouleur() 
		{   usingModel("Attribut");
			usingModel("Product");
			//$product = new Product();
				//$product->get($this->control->getRequest("product"));
		//var_dump($product);exit;
			if($this->control->getRequest("attribut") && $this->control->getRequest("value")) {
				$attribut = new Attribut();
				$attribut->get($this->control->getRequest("attribut"));
				$id = $attribut->addValue($this->control->getRequest("value"));
				//Dispatcher::sendTo("manageproducts", "action=edit&id=".$product->id);
				die((string)$id);
			}
			die((string)"-1");
		}
		/**
		 * Delete a video from a product
		 *
		 */
		function deletevideo()
		{
			usingModel("Product");
			$product = new Product();
			$product->get($this->control->getRequest("id"));
			@unlink(C_PATH_PHOTOS.'/'.$product->video);
			$product->video = "0";
			$product->save();
			Dispatcher::sendTo("manageproducts", "action=edit&id=".$product->id."&saved=1");
		}
		
		/**
		 * delete the product
		 *
		 */
		function delete() 
		{//
			usingModel('Product');
			usingModel("Admin");
			$product = new Product();
			$product->get($this->control->getRequest("id"));
			$product->delete();
		//	$product->save();
			$admin=new 	Admin();
			$admin->user_id = $this->control->getRequest("id") ;
		  	$admin->findfirst();
				$admin->delete();
			$this->control->redirectToReturn();
		}
		
		
		function addimagecarrousel()
		{
			usingModel('Product');
			$product = new Product();
			$product->id = $this->control->getRequest("product_id");
			$product->legende = $this->control->getRequest("legende");
			if ($filename = uploadFile("file".$product->attribut_value, C_PATH_PHOTOS, array(array("path" => C_PATH_THUMBS, "width" => "50", "height" => "50", "type" => "fixed"), array("path" => C_PATH_THUMBS_MEDIUM, "width" => "350", 'height' => "300", "type" => "fixed"), array("path" => C_PATH_THUMBS_ZOOM, "width" => "1050", 'height' => "900", "type" => "fixed"), array("path" => C_PATH_THUMBS_LIST, "width" => "180", 'height' => "80", "type" => "fixed"), array("path" => C_PATH_THUMBS_HOME, "width" => "113", 'height' => "110", "type" => "fixed"), array("path" => C_PATH_THUMBS_SMALL, "width" => "87", 'height' => "87", "type" => "fixed") )))
			{
				$product->img_carrousel = $filename;
				$product->save();
			}
			Dispatcher::sendTo("manageproducts","action=editimagescarrousel&id=".$product->id."&saved=1");
		}
		/**
		 * Process adding an image
		 *
		 */
		function addimage()
		{
			usingModel("Product_image");
			
			$commercial_image = new Product_image();
			$commercial_image->product = $this->control->getRequest("product_id");
				$commercial_image->legende = $this->control->getRequest("legende");
			if ($filename = uploadFile("file".$commercial_image->attribut_value, C_PATH_PHOTOS, array(array("path" => C_PATH_THUMBS, "width" => "50", "height" => "50", "type" => "fixed"), array("path" => C_PATH_THUMBS_MEDIUM, "width" => "350", 'height' => "300", "type" => "fixed"), array("path" => C_PATH_THUMBS_ZOOM, "width" => "1050", 'height' => "900", "type" => "fixed"), array("path" => C_PATH_THUMBS_LIST, "width" => "180", 'height' => "80", "type" => "fixed"), array("path" => C_PATH_THUMBS_HOME, "width" => "113", 'height' => "110", "type" => "fixed"), array("path" => C_PATH_THUMBS_SMALL, "width" => "87", 'height' => "87", "type" => "fixed") )))
			{
				$commercial_image->picture = $filename;
				$commercial_image->save();
			}
			Dispatcher::sendTo("manageproducts","action=editimages&id=".$commercial_image->product."&saved=1");
		}
		
		/**
		 * Delete an image
		 *
		 */
		function deleteimage()
		{
			usingModel("Product_image");
			$commercial_image = new Product_image();
			$commercial_image->get($this->control->getRequest("id"));
			$commercial_id = $commercial_image->product;
			$commercial_image->delete();
			Dispatcher::sendTo("manageproducts","action=editimages&id=".$commercial_id."");
		}
		
		/**
		 * Add an associated product
		 *
		 */
		function editassociations()
		{
			usingModel("Category");
			usingModel("Product");
			usingModel("Product_association");
			$category = new Category();
			$commercial_association = new Product_association();
			$commercial_association->product1 = $this->control->getRequest("id");
			$associations = $commercial_association->getArray();
			$commercial_association->reset();
			$commercial_association->product2 = $this->control->getRequest("id");
			$associations = array_merge($associations, $commercial_association->getArray());
			
			$items = $category->getJSONFormatedList();
			$categories = $category->getFormattedList();
			$this->setMasterTemplate("empty.tpl");
			$view = new View();
			$view->assign("items", $items);
			$view->assign("categories", $categories);
			return $view->getString();
		}
		
		/**
		 * Lists the values of an attribut in a popup, for editing
		 *
		 */
		function listattributevalues()
		{
			$this->setMasterTemplate("empty.tpl");
			usingModel("Attribut_value");
			usingModel("Attribut");
			usingClass("Grid");
			$attrib_value = new Attribut_value();
			$attrib_value->attribut =$this->control->getRequest("id");
			$grid = new Grid($attrib_value);
			$grid->setCount(10);
			$grid->setFields(array("Valeur"  => "value"));
			$grid->addEditField(Dispatcher::getPageUrl("manageproducts", "action=editattributevalues"), "Editer", "images/edit.gif");
			$grid->addDeleteField(Dispatcher::getPageUrl("manageproducts", "action=deleteattributevalues"), "Effacer", "images/delete.png", "Supprimer ce valeur?");
			$grid->setEmptyMessage("Pas des valeurs");
			$grid->surpressAdd();
			$view = new View();
			$view->assign("list", $grid->compile());
			return $view->getString();
		}
		
		/**
		 * Edit the value of an attribute
		 *
		 */
		function editattributevalues()
		{
			$this->setMasterTemplate("empty.tpl");
			usingModel("Attribut_value");
			$value = new Attribut_value();
			$value->get($this->control->getRequest("id"));
			$view = new View();
			$view->assign("value", $value);
			return $view->getString();
		}
		
		/**
		 * Process the editing of an attribute value
		 *
		 */
		function doeditattributevalues()
		{
			usingModel("Attribut_value");
			$value = new Attribut_value();
			$value->get($this->control->getRequest("id"));
			$value->value = $this->control->getRequest("value");
			$value->save();
			Dispatcher::sendTo("manageproducts", "action=listattributevalues&id=".$value->attribut);
		}
		
		/**
		 * Delete an attribute value
		 *
		 */
		function deleteattributevalues()
		{
			usingModel("Attribut_value");
			$value = new Attribut_value();
			$value->get($this->control->getRequest("id"));
			//check if we may delete this value (if commercials still exist that have this value, we don't let them delete it)
			if ($value->canDelete())
			{
				$value->delete();
				Dispatcher::sendTo("manageproducts", "action=listattributevalues&id=".$value->attribut);
			}
			else 
			{
				Dispatcher::sendTo("manageproducts", "action=cantdeleteattributvalue&id=".$value->id);
			}
		}
		
		/**
		 * Show an error message that we can't delete the attribute value
		 *
		 */
		function cantdeleteattributvalue()
		{
			$this->setMasterTemplate("empty.tpl");
			usingModel("Attribut_value");
			$value = new Attribut_value();
			$value->get($this->control->getRequest("id"));
			$view = new View();
			$view->assign("value", $value);
			return $view->getString();
		}
		
	}
?>