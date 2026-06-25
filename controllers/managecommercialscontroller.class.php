<?php
	
	
	/**
	 * This controller is responsible with managing the commercials from the admin
	 *
	 */
	class ManagecommercialsController extends BaseController
	{
		var $default_op="listing";//default method that will be called if no parameter was specified
		var $mastertemplate = 'adminindexon.tpl';//mastertemplate used
		
		/**
		 * Class Contructor
		 * @param string $op - what action will be executed
		 */
		function ManagecommercialsController($op) 
		{
			parent::BaseController($op);
		}
		
		/**
		 * common operations for all actions of the controller should be put here (it is called automaticaly)
		 */
		function defaults()
		{//load menu in evey method
		
			usingController("MenuController");
			$menu = new MenuController("adminmenu");
			$bienvenue = new MenuController("bienvenue");
			$this->setMasterVar("bienvenue", $bienvenue->dispatch());
				$menu_membre = new MenuController("menu_membre");
			$action=$this->control->getRequest('action');
			if(($action=='edit')||($action=='listrend')||($action=='editmedia')||($action=='editimagescarrousel'))
			$this->setMasterVar("menu", $menu_membre->dispatch());
			else
			$this->setMasterVar("menu", $menu->dispatch());
		}
		
		/**
		 * List the commercials
		 */
		function listing() 
		{
			usingModel("Commercial");
			usingClass("Grid");
			
			
			
			$commercial = new Commercial();
			//$commercials = $commercial->getArray();
			
		
			/*if ($this->control->getRequest("search"))
			{
				$commercial->search = $this->control->getRequest("search");
			}*/
			$grid = new Grid($commercial);
		
			$grid->setFields(array(
			    "Logo"=>"logo",
				"Entreprise"=>"name",
				"Date de creation" => "dateadded",
				"Description Court" => "des_court",
				"Couriel" => "couriel"
				
			));
			
			//$grid->addModifier("vue","afficherzero", "true");
			//$grid->addModifier("nombre_locations","afficherzero", "true");
			//$grid->addModifier("location","affichernbrlocation", "true");
	        $grid->addCheckBox("enpause", "valider", $value="1");
		    $grid->addModifier("status","afficherstatut", "true");
			$grid->addModifier("logo","afficherimage", "true");
			$grid->addColumnLink("name", Dispatcher::getPageUrl("managecommercials", "action=edit"));
			$grid->setDelegate("getList");
			$grid->addEditField(Dispatcher::getPageUrl('managecommercials', 'action=edit'), "Editer", "images/edit.gif", "Ajouter", "images/add.gif");
			$grid->addDeleteField(Dispatcher::getPageUrl('managecommercials', 'action=delete&return='.$this->control->getBase64return()), "Supprimer", "images/delete_ico.jpg", "Supprimer ce produit ?");
			
			
			$grid->setEmptyMessage("Aucun commercial à afficher");
			//$category = new Category();
	
			$view = new View();
			//$view->assign("categories", $category->getFormattedList());
		    $view->assign("commercials", $commercials);
			$view->assign("list", $grid->compile());
			return $view->getString();
		}
		function pause() 
		{
			usingModel("Commercial");
		
			usingModel("Category");			
			$commercial = new Commercial();
			
			$commercials = $commercial->getArray();
				
			foreach ($commercials as $id=>$prod)
			{  
			
			$commercial = new Commercial();
			$commercial->get($prod['id']);
			$x="enpause_".$prod['id'];
			if($this->control->getRequest($x))
			{
			$commercial->statut=0;
			$commercial->save();
			}			
			}	
		   		
		    $view = new View();
			Dispatcher::sendTo("managecommercials");
		}
		function publier() 
		{
			usingModel("Commercial");
		
			usingModel("Category");			
			$commercial = new Commercial();
			
			$commercials = $commercial->getArray();
				
			foreach ($commercials as $id=>$prod)
			{  
			
			$commercial = new Commercial();
			$commercial->get($prod['id']);
			$x="enpause_".$commercial->id;
			if($this->control->getRequest($x))
			{
			$commercial->statut=1;
			$commercial->save();
			}
					
			}	
		   
		    $view = new View();
			Dispatcher::sendTo("managecommercials");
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
					"Horaire"=>"horaire",
					"Identité de la société"=>"identite",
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
				if(($this->control->getRequest("ref"))||($this->control->getRequest("date"))||($this->control->getRequest("client")))
				$grid->addCondition('rendezvous.id  = "'.$this->control->getRequest("ref").'" OR rendezvous.date = "'.$date1.'" OR rendezvous.identite  = "'.$this->control->getRequest("client").'"');
			}
			
			$grid->addCondition('rendezvous.commercial_id  = "'.$this->control->getRequest("id").'"');
						$grid->setDelegate("getList");
			
			
			$grid->addEditField(Dispatcher::getPageUrl('managesettings', 'action=edit'), "Editer", "images/edit.gif", "Ajouter", "images/add.gif");
				$grid->addColumnLink("id", Dispatcher::getPageUrl("managesettings", "action=view"));
			$grid->addDeleteField(Dispatcher::getPageUrl('managesettings', 'action=delete&return='.$this->control->getBase64return()), "Supprimer", "images/delete_ico.jpg", "Supprimer ce rendez-vous ?");
			$grid->setEmptyMessage("Aucun rendez-vous à afficher");
			//$category = new Category();
	
	
	
	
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
		 
		 
		function editflash()
		{
			usingModel("Option");
			$option = new Option();
			$option->setValue("flash1", $this->control->getRequest("flash1"));
			$option->setValue("flash2", $this->control->getRequest("flash2"));
			$option->setValue("flash3", $this->control->getRequest("flash3"));
			$option->setValue("flash4", $this->control->getRequest("flash4"));
			Dispatcher::sendTo("managecommercials");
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
			Dispatcher::sendTo("managecommercials");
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
				$commercial->search = $this->control->getRequest("search");
			}*/
			$grid = new Grid($commercial);
		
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
			$grid->addColumnLink("name", Dispatcher::getPageUrl("managecommercials", "action=edit"));
			$grid->setDelegate("getList");
			$grid->addEditField(Dispatcher::getPageUrl('managecommercials', 'action=edit'), "Editer", "images/edit.gif", "Ajouter", "images/add.gif");
			$grid->addDeleteField(Dispatcher::getPageUrl('managecommercials', 'action=delete&return='.$this->control->getBase64return()), "Supprimer", "images/delete_ico.jpg", "Supprimer ce produit ?");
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
			usingModel("Commercial");
			$commercial= new Commercial();
			$commercial->get($this->control->getRequest("id"));
			
			$images = $commercial->getImagesByAttributs($commercial->id);
			
			$view = new View();
			//var_dump($images);exit;
			$view->assign("images", $images);
			$view->assign("commercial", $commercial);
			return $view->getString();
		}
		
		function editmedia() 
		{
			  usingModel("Commercial");
			$commercial= new Commercial();
			$commercial->get($this->control->getRequest("id"));
			
		
			$images = $commercial->getImagesByAttributs($commercial->id);
			
			$view = new View();
			//var_dump($commercial);exit;
			$view->assign("images", $images);
			$view->assign("commercial", $commercial);
			return $view->getString();
		}
		
		
		
		function ajoutermedia() 
		{
			  usingModel("Commercial");
			$commercial= new Commercial();
			$commercial->get($this->control->getRequest("id"));
			
		
			$commercial->type_media=$this->control->getRequest("media");
			if($this->control->getRequest("media")==1)
			{
			if ($filename = uploadFile("file1",documents."/"))
			{
				$commercial->media = $filename;
				
			}
			}
			else
			{
			if ($filename = uploadFile("file",documents."/"))
			{
				$commercial->media = $filename;
				
			}
			}
			$id=$commercial->save();
			Dispatcher::sendTo("managecommercials","action=editmedia&id=".$id."&saved=1");
		}
		/**
		 * Edit a commercial
		 *
		 * @return unknown
		 */
		function edit() 
		{
		
		$_SESSION['id_membre']=$this->control->getRequest("id");
		
	        usingModel("Admin");
			usingModel("Commercial");
				usingModel("Category");
			usingClass("HTML");
			usingModel("Admin_access");
			usingModel("Controller");
			$commercial = new Commercial();
				$category = new Category();
			   $admin = new Admin();
			$commercial->get($this->control->getRequest("id"));
			
			$categories = $category->getFormattedList();
			foreach ($categories as $id => $name)
			 {
			 if($commercial->category==$id)
				$categories[$id] = array("name" => $name, "selected" =>true);
				else
				$categories[$id] = array("name" => $name, "selected" =>false);
			}

		    $admin->user_id=$this->control->getRequest("id");
		   $admin->findfirst();
			$view = new View();
			
				$view->assign("categories", $categories);
			$view->assign("commercial", $commercial);
				$view->assign("admin", $admin);
			$view->assign("editor", HTML::generateTinyMCE());
			$view->assign("updateur4", Dispatcher::getPageUrl("managecommercials", "action=ajaxedit"));
			$view->assign("dateselectorstart", HTML::generateDateSelector("dateselectorstart", unformatdate(date("Y","m","d"))));
			$view->assign("dateselectorjs", HTML::generateDateSelectorJS());
			$view->assign("updateur5", Dispatcher::getPageUrl("managecommercials", "action=ajaxedit1"));
			 $view->assign("updateur_product", Dispatcher::getPageUrl("managecommercials", "action=addproduct"));
			 return $view->getString();
		}
		
		
		function ajaxedit()
		{
			usingModel("Admin");
			$admin = new Admin();
			$admin->username=$this->control->getRequest("username");
			
			if(!$this->control->getRequest("name"))
			{
				die("Vous devez donner le lom de l'entreprise ");
			}
			else if(!$this->control->getRequest("des_court"))
			{
				die("Vous devez donner une discription courte de l'entreprise");
			}
			/*else if(!$this->control->getRequest("des_long"))
			{
				die("Vous devez donner une discription longue de l'entreprise");
			}*/
			/*else if(!$this->control->getRequest("file"))
			
			{
				
				die("Vous devez donner le logo de l'entreprise");
			}*/
			
			else if(!$this->control->getRequest("region"))
			
			{
				die("Vous devez donner la région de l'entreprise");
			}
			else if(!$this->control->getRequest("parraintechnique"))
			
			{
				die("Vous devez donner le parin technique de l'entreprise");
			}
			else if(!$this->control->getRequest("parrainaffaire"))
			{
				die("Vous devez donner le parin d'affiare de l'entreprise");
			}
			else if(!$this->control->getRequest("site_web"))
			
			{
				die("Vous devez donner le site web de l'entreprise");
			}
			else if(!$this->control->getRequest("couriel"))
			
			{
				die("Vous devez donner le couriel de l'entreprise");
			}
			else if(!$this->control->getRequest("telephone"))
			
			{
				die("Vous devez donner le téléphone de l'entreprise");
			}
			else if(!$this->control->getRequest("cellulaire"))
			
			{
				die("Vous devez donner le cellulaire de l'entreprise");
			}
			else if(!$this->control->getRequest("membre_actif"))
			
			{
				die("Vous devez donner le memebre actif de l'entreprise");
			}
			else if(!$this->control->getRequest("username"))
			{
				die("Vous devez donner un pseudo valide");
			}
			else if(($admin->findFirst())&&($admin->user_id!=$this->control->getRequest("id")))
			
			{
				
				die("Ce pseudo est déjà utilisé par un autre utlisateur");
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
				die("Vous devez donner le lom de l'entreprise ");
			}
			else if(!$this->control->getRequest("des_court"))
			{
				die("Vous devez donner une discription courte de l'entreprise");
			}
			/*else if(!$this->control->getRequest("des_long"))
			{
				die("Vous devez donner une discription longue de l'entreprise");
			}*/
			/*else if(!$this->control->getRequest("file"))
			
			{
				
				die("Vous devez donner le logo de l'entreprise");
			}*/
			
			else if(!$this->control->getRequest("region"))
			
			{
				die("Vous devez donner la région de l'entreprise");
			}
			else if(!$this->control->getRequest("parraintechnique"))
			
			{
				die("Vous devez donner le parin technique de l'entreprise");
			}
			else if(!$this->control->getRequest("parrainaffaire"))
			{
				die("Vous devez donner le parin d'affiare de l'entreprise");
			}
			else if(!$this->control->getRequest("site_web"))
			
			{
				die("Vous devez donner le site web de l'entreprise");
			}
			else if(!$this->control->getRequest("couriel"))
			
			{
				die("Vous devez donner le couriel de l'entreprise");
			}
			else if(!$this->control->getRequest("telephone"))
			
			{
				die("Vous devez donner le téléphone de l'entreprise");
			}
			else if(!$this->control->getRequest("cellulaire"))
			
			{
				die("Vous devez donner le cellulaire de l'entreprise");
			}
			else if(!$this->control->getRequest("membre_actif"))
			
			{
				die("Vous devez donner le memebre actif de l'entreprise");
			}
			else if(!$this->control->getRequest("username"))
			{
				die("Vous devez donner un pseudo valide");
			}
			else if($admin->findFirst())
			
			{
				
				die("Ce pseudo est déjà utilisé par un autre utlisateur");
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
		
		Dispatcher::sendTo("managecommercials","action=creer_adresse&saved=1");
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
		
		
		
		Dispatcher::sendTo("managecommercials","action=ajouter_contrat&saved=1");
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
			usingModel('Commercial');
			$commercial = new Commercial();
		    $admin = new Admin();
			if ($this->control->getRequest("id"))
			{
				$old = true;
			}
			if ($old)
			{
			$commercial->get($this->control->getRequest("id"));
			}
			$this->control->matchRequest($commercial, array("name", "des_court","des_long","region","parrain_technique","parrain_technique1","parrain_affaire","parrain_affaire1","site_web","couriel","telephone","cellulaire","membre_actif","membre_actif1","membre_actif2","membre_actif3","intervalle","category"));
			if ($filename = uploadFile("file".$commercial->attribut_value, C_PATH_PHOTOS, array(array("path" => C_PATH_THUMBS, "width" => "50", "height" => "50", "type" => "fixed"), array("path" => C_PATH_THUMBS_MEDIUM, "width" => "350", 'height' => "300", "type" => "fixed"), array("path" => C_PATH_THUMBS_L, "width" => "268", 'height' => "115", "type" => "fixed"), array("path" => C_PATH_THUMBS_LIST, "width" => "268", 'height' => "115", "type" => "fixed"), array("path" => C_PATH_THUMBS_HOME, "width" => "113", 'height' => "110", "type" => "fixed"), array("path" => C_PATH_THUMBS_SMALL, "width" => "87", 'height' => "87", "type" => "fixed") )))
			{
				$commercial->logo = $filename;
			}
			
			if (!$old)//if we are creating a new account , set it's creation date
			{
				$commercial->dateadded = date("Y-m-d");
			}
			
			$id = $commercial->save();
			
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
			Dispatcher::sendTo("managecommercials","action=edit&id=".$id."&saved=1");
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
			usingModel("Commercial");
			//$commercial = new Commercial();
				//$commercial->get($this->control->getRequest("commercial"));
		//var_dump($commercial);exit;
			if($this->control->getRequest("attribut") && $this->control->getRequest("value")) {
				$attribut = new Attribut();
				$attribut->get($this->control->getRequest("attribut"));
				$id = $attribut->addValue($this->control->getRequest("value"));
				//Dispatcher::sendTo("managecommercials", "action=edit&id=".$commercial->id);
				die((string)$id);
			}
			die((string)"-1");
		}
		/**
		 * Delete a video from a commercial
		 *
		 */
		function deletevideo()
		{
			usingModel("Commercial");
			$commercial = new Commercial();
			$commercial->get($this->control->getRequest("id"));
			@unlink(C_PATH_PHOTOS.'/'.$commercial->video);
			$commercial->video = "0";
			$commercial->save();
			Dispatcher::sendTo("managecommercials", "action=edit&id=".$commercial->id."&saved=1");
		}
		
		/**
		 * delete the commercial
		 *
		 */
		function delete() 
		{//
			usingModel('Commercial');
			usingModel("Admin");
			$commercial = new Commercial();
			$commercial->get($this->control->getRequest("id"));
			$commercial->delete();
		//	$commercial->save();
			$admin=new 	Admin();
			$admin->user_id = $this->control->getRequest("id") ;
		  	$admin->findfirst();
				$admin->delete();
			$this->control->redirectToReturn();
		}
		
		
		function addimagecarrousel()
		{
			usingModel('Commercial');
			$commercial = new Commercial();
			$commercial->id = $this->control->getRequest("product_id");
			$commercial->legende = $this->control->getRequest("legende");
			if ($filename = uploadFile("file".$commercial->attribut_value, C_PATH_PHOTOS, array(array("path" => C_PATH_THUMBS, "width" => "50", "height" => "50", "type" => "fixed"), array("path" => C_PATH_THUMBS_MEDIUM, "width" => "350", 'height' => "300", "type" => "fixed"), array("path" => C_PATH_THUMBS_ZOOM, "width" => "1050", 'height' => "900", "type" => "fixed"), array("path" => C_PATH_THUMBS_LIST, "width" => "180", 'height' => "80", "type" => "fixed"), array("path" => C_PATH_THUMBS_HOME, "width" => "113", 'height' => "110", "type" => "fixed"), array("path" => C_PATH_THUMBS_SMALL, "width" => "87", 'height' => "87", "type" => "fixed") )))
			{
				$commercial->img_carrousel = $filename;
				$commercial->save();
			}
			Dispatcher::sendTo("managecommercials","action=editimagescarrousel&id=".$commercial->id."&saved=1");
		}
		/**
		 * Process adding an image
		 *
		 */
		function addimage()
		{
			usingModel("Product_image");
			
			$commercial_image = new Product_image();
			$commercial_image->commercial = $this->control->getRequest("product_id");
				$commercial_image->legende = $this->control->getRequest("legende");
			if ($filename = uploadFile("file".$commercial_image->attribut_value, C_PATH_PHOTOS, array(array("path" => C_PATH_THUMBS, "width" => "50", "height" => "50", "type" => "fixed"), array("path" => C_PATH_THUMBS_MEDIUM, "width" => "350", 'height' => "300", "type" => "fixed"), array("path" => C_PATH_THUMBS_ZOOM, "width" => "1050", 'height' => "900", "type" => "fixed"), array("path" => C_PATH_THUMBS_LIST, "width" => "180", 'height' => "80", "type" => "fixed"), array("path" => C_PATH_THUMBS_HOME, "width" => "113", 'height' => "110", "type" => "fixed"), array("path" => C_PATH_THUMBS_SMALL, "width" => "87", 'height' => "87", "type" => "fixed") )))
			{
				$commercial_image->picture = $filename;
				$commercial_image->save();
			}
			Dispatcher::sendTo("managecommercials","action=editimages&id=".$commercial_image->commercial."&saved=1");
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
			$commercial_id = $commercial_image->commercial;
			$commercial_image->delete();
			Dispatcher::sendTo("managecommercials","action=editimages&id=".$commercial_id."");
		}
		
		/**
		 * Add an associated commercial
		 *
		 */
		function editassociations()
		{
			usingModel("Category");
			usingModel("Commercial");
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
			$grid->addEditField(Dispatcher::getPageUrl("managecommercials", "action=editattributevalues"), "Editer", "images/edit.gif");
			$grid->addDeleteField(Dispatcher::getPageUrl("managecommercials", "action=deleteattributevalues"), "Effacer", "images/delete.png", "Supprimer ce valeur?");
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
			Dispatcher::sendTo("managecommercials", "action=listattributevalues&id=".$value->attribut);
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
				Dispatcher::sendTo("managecommercials", "action=listattributevalues&id=".$value->attribut);
			}
			else 
			{
				Dispatcher::sendTo("managecommercials", "action=cantdeleteattributvalue&id=".$value->id);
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