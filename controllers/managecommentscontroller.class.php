<?php
	/**
	 * This controller is responsible for managing clients in the admin
	 *
	 */
	 
	

	class ManagecommentsController extends BaseController
	{
		var $default_op="listing";//default method that will be called if no parameter was specified
		var $mastertemplate = 'adminindexon.tpl';//mastertemplate used
		
		/**
		 * Class Contructor
		 * @param string $op - what action will be executed
		 */
		function ManagecommentsController($op) 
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
				$menucommercial = new MenuController("menucommercial");
				$this->setMasterVar("menucommercial", $menucommercial->dispatch());				
			$action=$this->control->getRequest('action');
			if(($action=='edit')||($action=='editimages')||($action=='editmedia')||($action=='editimagescarrousel'))
			$this->setMasterVar("menu", $menu_membre->dispatch());
			else
			$this->setMasterVar("menu", $menu->dispatch());
		}
		
		/**
		 * List the clients
		 */
		function listing() 
		{
			usingModel("Rendezvou");
			usingClass("Grid");
			usingClass("HTML");
			
			
			$rendezvou = new Rendezvou();
			
			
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
					"statut"=>"status",
					"Action"=>"voir"
			));
			
			
			
			
			
			//$grid->addModifier("vue","afficherzero", "true");
			//$grid->addModifier("nombre_locations","afficherzero", "true");
			//$grid->addModifier("location","affichernbrlocation", "true");
	        $grid->addCheckBox("enpause", "valider", $value="1");
		    $grid->addModifier("status","afficherstatut", "true");
			$grid->addModifier("logo","afficherimage", "true");
			$grid->addColumnLink("id", Dispatcher::getPageUrl("managesettings", "action=edit"));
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
				
						$grid->setDelegate("getList");
			
			
			$grid->addEditField(Dispatcher::getPageUrl('managesettings', 'action=edit'), "Editer", "images/edit.gif", "Ajouter", "images/add.gif");
				$grid->addColumnLink("voir", Dispatcher::getPageUrl("managesettings", "action=view"));
			$grid->addDeleteField(Dispatcher::getPageUrl('managesettings', 'action=delete&return='.$this->control->getBase64return()), "Supprimer", "images/delete_ico.jpg", "Supprimer ce rendez-vous ?");
			$grid->setEmptyMessage("Aucun rendez-vous à afficher");
			//$category = new Category();
	
	
			$grid->surpressAdd();
	
			$view = new View();
			
			//$view->assign("categories", $category->getFormattedList());
		 
			$view->assign("list", $grid->compile());
			$view->assign("date", HTML::generateDateSelector("date", unformatdate($rendezvou->dateadded)));
			$view->assign("dateselectorjs", HTML::generateDateSelectorJS());
			return $view->getString();
		}
		
		
		function delete() 
		{
			usingModel("Rendezvou");
			$rendezvou = new Rendezvou();
		
			$rendezvou->delete($this->control->getRequest("id"));
			
			if($_GET['commercial_id'])
			Dispatcher::sendTo("manageproducts", "action=listrend&id&id=".$_GET['commercial_id']);
			else
			Dispatcher::sendTo1("managesettings", "action=listrend");
			
		}
		
		
		function pause() 
		{
			usingModel("Product");
		
			usingModel("Category");			
			$product = new Product();
			
			$products = $product->getArray();
				
			foreach ($products as $id=>$prod)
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
		/**
		 * add / edit a user
		 */
		
		
		
		/**
		 * Process the editing
		 *
		 */
		 
		 
		  function view() 
		{
		
		$_SESSION['id_membre']=$this->control->getRequest("id");
		
	       usingModel("Rendezvou");
			usingClass("HTML");
			
			
			
			
			
		
			
		$rendezvou = new Rendezvou();
			//$rendezvous = $rendezvou->getArray();
			
			$rendezvou->get($this->control->getRequest("id"));	
		
			//var_dump($rendezvou);exit;
			
			$view = new View();
			
			$view->assign("rendezvous", $rendezvou);
				
			$view->assign("editor", HTML::generateTinyMCE());
			$view->assign("updateur4", Dispatcher::getPageUrl("managesettings", "action=ajaxedit"));
			$view->assign("date", HTML::generateDateSelector("date", unformatdate($rendezvou->date)));
			$view->assign("dateselectorjs", HTML::generateDateSelectorJS());
			$view->assign("updateur5", Dispatcher::getPageUrl("managesettings", "action=ajaxedit1"));
			 $view->assign("updateur_product", Dispatcher::getPageUrl("managesettings", "action=addproduct"));
			 return $view->getString();
		}
		
		
		
		
		 function edit() 
		{
		
		
		
		$this->setMasterTemplate("adminindexoncommerc.tpl");
		
		$_SESSION['id_rendevou']=$this->control->getRequest("id");
		
	       usingModel("Rendezvou");
			usingClass("HTML");
			
			
			
			
			
		
			
		$rendezvou = new Rendezvou();
			//$rendezvous = $rendezvou->getArray();
			
			$rendezvou->get($this->control->getRequest("id"));	
			
			//var_dump($rendezvou);exit;
	if(isset($_SESSION['id_membre']))
		{
		$idcommercial=$_SESSION['id_membre'];
		}
		else
		{
			$idcommercial=$this->control->getRequest("commercial_id");
			
		}
		
			
			$view = new View();
			
			$view->assign("rendezvous", $rendezvou);
			$view->assign("commercial_id", $idcommercial);	
			
			$view->assign("editor", HTML::generateTinyMCE());
			$view->assign("updateur4", Dispatcher::getPageUrl("managesettings", "action=ajaxedit"));
			$view->assign("date", HTML::generateDateSelector("date", unformatdate($rendezvou->dateadded?$rendezvou->dateadded:date("Y-m-d"))));
			$view->assign("dateselectorjs", HTML::generateDateSelectorJS());
			$view->assign("updateur5", Dispatcher::getPageUrl("managesettings", "action=ajaxedit1"));
			 $view->assign("updateur_product", Dispatcher::getPageUrl("managesettings", "action=addproduct"));
			 return $view->getString();
		}
		
	

		function ajaxedit()
		{
			usingModel("Admin");
			$admin = new Admin();
			$admin->username=$this->control->getRequest("username");
			
			if(!$this->control->getRequest("identite"))
			{
				die("Vous devez donner l'identité de la société   ");
			}
			
			else if(!$this->control->getRequest("but_visit"))
			{
				die("Vous devez donner le but du visit");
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
			
			if(!$this->control->getRequest("identite"))
			{
				die("Vous devez donner l'identité de la société   ");
			}
			
			else if(!$this->control->getRequest("but_visit"))
			{
				die("Vous devez donner le but du visit");
			}
			
			else
			{
			
			die((string)"1");
			}


		}

		function doedit() 
		{
			
			usingModel("Rendezvou");
			usingClass("HTML");
			
			
		
		
			$rendezvou = new Rendezvou();
		  
		 
		   		$rendezvou->get($this->control->getRequest("id"));
		   
	
		
			$this->control->matchRequest($rendezvou, array("identite", "horaire", "but_visit", "soncas", "prix", "element_recuperer", "name_respensable", "telephone", "mail", "mensualite", "budget_communication", "tremplins", "pack_page", "a_recuperer", "note", "statut","status" ));
			
			$date1=explode("-",$_POST['date']);

			 $rendezvou->dateadded =  $date1[2]."-".$date1[1]."-".$date1[0];

		  $rendezvou->commercial_id =  $this->control->getRequest("commercial_id");
			$rendezvou->save();
			if($this->control->getRequest("status") == 6)
			{
				usingModel("Dossierssigne");
				$dossierssigne = new Dossierssigne();
				$dossierssigne->emptyDossiersszignes($this->control->getRequest("id"));
				$dossierssigne->get(); 
				$dossierssigne->commercial_id = $this->control->getRequest("commercial_id");
				$dossierssigne->name = $this->control->getRequest("identite");
				$dossierssigne->rdv_id = $this->control->getRequest("id");
				$dossierssigne->save();
				
			}
			//print $_SESSION['id_membre'].'-----'.$_GET['commercial_id'];exit;
		
	     //  Dispatcher::getPageUrl("manageproducts", )
		// Dispatcher::sendTo("managesettings","action=edit&id=".$id."&saved=1");

			
			if(isset($_SESSION['uid']))
			Dispatcher::sendTo1("manageproducts", "&action=listrend&id=".$this->control->getRequest("commercial_id"));
			else
			Dispatcher::sendTo1("managesettings", "action=edit&id=".$this->control->getRequest("id")."&saved=1");
		}
		
		
		
		/**
		 * Export users in csv
		 *
		 */
		function export()
		{
			usingModel("User");
			usingClass("IOStream");
			$user = new User();
			$users = $user->getExportArray();
			$csv = array();
			$csv[] = "No,Civilite,Nom,Prenom,Complement Nom,Email,Mot de passe,Adresse,Code postal,Ville,Pays,Date de naissance,Tel,GSM,Sports,Newsletter RAFTIM,Newsletter Partenaires";
			foreach ($users as $useritem)
			{
				$csv[] = implode(",", $useritem); 
			}
			$csvstring = implode("\r\n", $csv);
			IOStream::generateDownloadHeaders("exportclients.csv");
			echo $csvstring;
			die();
		}
		
		
		
	}
?>