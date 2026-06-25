<?php
	/**
	 * This controller is responsible for managing clients in the admin
	 *
	 */
	class ManageprojetsattenteController extends BaseController
	{
		var $default_op="listing";//default method that will be called if no parameter was specified
		var $mastertemplate = 'adminindexonchef.tpl';//mastertemplate used
		
		/**
		 * Class Contructor
		 * @param string $op - what action will be executed
		 */
		function ManageprojetsattenteController($op) 
		{
			parent::BaseController($op);
		}
		/**
		 * common operations for all actions of the controller should be put here (it is called automaticaly)
		 */
		function defaults()
		{
		     usingController("MenuController");
			$chefmenu = new MenuController("chefmenu");
			$this->setMasterVar("chefmenu", $chefmenu->chefmenu());
			$bienvenuechef = new MenuController("bienvenuechef");
			$this->setMasterVar("bienvenuechef", $bienvenuechef->dispatch());
		}
		/**
		 * List the clients
		 */
		function listing() 
		{
			usingModel("Projet");
			usingClass("Grid");
			usingClass("HTML");
			$projet = new Projet();
			$grid = new Grid($projet);
			$grid->setFields(array(
			        "Réf"=>"id",
					"Date affectation"=>"date_affectation",
					"Date de modification"=>"date_modification",
					"Date Debut"=>"date_debut", 
					"Date Fin"=>"date_fin",
					"commentaire"=>"commentaire"
			));
			$grid->addEditField(Dispatcher::getPageUrl('manageprojetsattente', 'action=edit'), "Editer", "images/edit.gif", "Ajouter", "images/add.gif");
			$grid->addColumn("Messages client", Dispatcher::getPageUrl("manageprojetsattente", "action=listemessages&return=".$this->control->getBase64return()), "Activer/Desactiver", "images/help_f2.png");
			$grid->addColumn("Remarque et suivi", Dispatcher::getPageUrl("manageprojetsattente", "action=suivi&return=".$this->control->getBase64return()), "Activer/Desactiver", "images/view.gif");
		    $grid->addCondition('chef="'.$_SESSION['chefid'].'"');
		    $grid->setDelegate("getListChef");
			$grid->setEmptyMessage("Aucun projets à afficher");
			$grid->surpressAdd();
			$view = new View();
		    $view->assign("list", $grid->compile());
			$view->assign("date", HTML::generateDateSelector("date", unformatdate($rendezvou->dateadded)));
			$view->assign("dateselectorjs", HTML::generateDateSelectorJS());
			return $view->getString();
		}
	 function edit() 
	  	{
	        usingModel("Projet");
		    usingModel("Dossierssigne");
			usingClass("HTML");
	    	$projet = new Projet();
			$projet->get($this->control->getRequest("id"));	
			$dossierssigne = new Dossierssigne();
			$dossierssigne->get($projet->rendezvou);
			$view = new View();
			$view->assign("projet", $projet);
			$view->assign("dossierssigne", $dossierssigne);
		    return $view->getString();
		}
		
		
		function suivi() 
		{       
		        usingModel("Projet");
				$projet = new Projet();
				$projet->get($this->control->getRequest("id"));	
		        usingModel("Dossierssigne");
				usingModel("Chef_projects_ticket");
		        usingClass("HTML");
			    $dossierssigne = new Dossierssigne();
				$dossierssigne->get($projet->rendezvou);
				$chef_projects_ticket = new Chef_projects_ticket();
				$chef_projects_ticket->dossier=$projet->rendezvou;
				$listtickets=$chef_projects_ticket->getarray();
		      	$view = new View();
		        $view->assign("listtickets", $listtickets);
			    $view->assign("dossierssigne", $dossierssigne);
			    return $view->getString();
		}
		
				
		function ajouterticket() 
		{
		    	usingModel("Chef_projects_ticket");
		   		$chef_projects_ticket = new Chef_projects_ticket();
				$chef_projects_ticket->dossier=$this->control->getRequest("dossierssigne");
				$chef_projects_ticket->contenu=$this->control->getRequest("contenu");
				$chef_projects_ticket->type_emeteur=1;
				$chef_projects_ticket->date_envoi=date("y-m-d h:m:s");
				$chef_projects_ticket->save();
		      	$view = new View();
		        $view->assign("dossierssigne", $dossierssigne);
			    Dispatcher::sendTo("manageprojetsattente","action=suivi&id=".$this->control->getRequest("dossierssigne")."&saved=1");
		}
		
		
	function listemessages() 
		{
		        usingModel("Dossierssigne");
				usingModel("Messages_client");
		        usingClass("HTML");
			    $dossierssigne = new Dossierssigne();
			    $dossierssigne->get($this->control->getRequest("id"));
				usingModel("Messages_client");
				usingClass("Grid");
				usingClass("HTML");
				$messages_client = new Messages_client();
				$grid = new Grid($messages_client);
				$grid->setFields(array(
						"N°"=>"id",
						"Date d'ajout"=>"dateenvoi",
						"contenu"=>"contenu",
							));
				$grid->addCondition('messages_clients.projet  = '.$this->control->getRequest("id").'');
				$grid->setDelegate("getListValide");
				$grid->setEmptyMessage("Aucun message");
				$grid->surpressAdd();
				$view = new View();
				$view->assign("list", $grid->compile());
			    $view->assign("dossierssigne", $dossierssigne);
				return $view->getString();
			}
		
	}
?>