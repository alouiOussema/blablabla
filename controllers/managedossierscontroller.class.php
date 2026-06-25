<?php
	
	class ManagedossiersController extends BaseController
	{
		var $default_op="listing";//default method that will be called if no parameter was specified
		var $mastertemplate = 'adminindexon.tpl';//mastertemplate used
		
		/**
		 * Class Contructor
		 * @param string $op - what action will be executed
		 */
		function ManagedossiersController($op) 
		{
			parent::BaseController($op);
		}
			function defaults()
		{//load menu in evey method
		
			usingController("MenuController");
			$menu = new MenuController("adminmenu");
			$this->setMasterVar("menu", $menu->dispatch());
			$bienvenue = new MenuController("bienvenue");
			$this->setMasterVar("bienvenue", $bienvenue->dispatch());
		}
		
		/**
		 * List the commercials
		 */
		function listing() 
		{
			usingModel("Dossierssigne");
			usingClass("Grid");
			usingClass("HTML");
			$dossierssigne = new Dossierssigne();
			$grid = new Grid($dossierssigne);
			$grid->setFields(array(
			        "N"=>"id",
					"Titre"=>"name",
					"Statut"=>"statut",
					"Etat"=>"etat",
					
				
			));
			$grid->addModifier("statut","afficherstatutdossier", "true");
			$grid->addEditField(Dispatcher::getPageUrl('managedossiers', 'action=edit'), "Editer", "images/edit.gif", "Ajouter", "images/add.gif");
			$grid->addColumn("Remarque et suivi", Dispatcher::getPageUrl("managedossiers", "action=suivi&return=".$this->control->getBase64return()), "Activer/Desactiver", "images/view.gif");
			
			$grid->setDelegate("getListDossier");
			$grid->setEmptyMessage("Aucun dossier");
			$grid->surpressAdd();
			$view = new View();
			$view->assign("list", $grid->compile());
			return $view->getString();
		}
					
		function suivi() 
		{
		        usingModel("Dossierssigne");
				usingModel("Messages_client");
		        usingClass("HTML");
			    $dossierssigne = new Dossierssigne();
				$messages_client = new Messages_client();
			    $dossierssigne->get($this->control->getRequest("id"));
				$messages_client->projet=$this->control->getRequest("id");
				$messages=$messages_client->getarray();
		      	$view = new View();
		        $view->assign("messages", $messages);
			    $view->assign("dossierssigne", $dossierssigne);
			    return $view->getString();
		}
		
	  function ajouterticket() 
		{
		    	usingModel("Messages_client");
		   		$messages_client = new Messages_client();
				$messages_client->projet=$this->control->getRequest("dossierssigne");
				$messages_client->contenu=$this->control->getRequest("contenu");
				$messages_client->dateenvoi=date("y-m-d h:m:s");
				$messages_client->save();
		      	
		 
			  Dispatcher::sendTo("managedossiers","action=suivi&id=".$this->control->getRequest("dossierssigne")."&saved=1");
		}
		
		
		
				function edit() 
		{
		        usingModel("Dossierssigne");
		        usingClass("HTML");
			    $dossierssigne = new Dossierssigne();
			    $dossierssigne->get($this->control->getRequest("id"));
		      	$view = new View();
			    $view->assign("dossierssigne", $dossierssigne);
				
				if($dossierssigne->datebetalivraison)
				{
			    $view->assign("datebetalivraison", HTML::generateDateSelector("datebetalivraison",$dossierssigne->datebetalivraison));
				
				}
				else
				{
				 $view->assign("datebetalivraison", HTML::generateDateSelector("datebetalivraison", " "));
				}    
				
				if($dossierssigne->datemaxlivraison)
				{
			     $view->assign("datemaxlivraison", HTML::generateDateSelector("datemaxlivraison", $dossierssigne->datemaxlivraison)); 
				}
				else
				{
				 $view->assign("datemaxlivraison", HTML::generateDateSelector("datemaxlivraison", ""));
				}     
			    $view->assign("dateselectorjs", HTML::generateDateSelectorJS());
				$view->assign("updateur5", Dispatcher::getPageUrl("manageprojectmanager", "action=ajaxedit1"));
				$view->assign("updateur_product", Dispatcher::getPageUrl("manageprojectmanager", "action=addproduct"));
			    return $view->getString();
		}
		
function doedit() 
		{
			usingModel('Dossierssigne');
		    $dossierssigne = new Dossierssigne();
			$dossierssigne->get($this->control->getRequest("id"));
			$this->control->matchRequest($dossierssigne, array("name","statut","url","lienmaquette","lientest","mutualise","urlftp","userftp","passftp"));
			$dossierssigne->datebetalivraison=unformatdate($this->control->getRequest("datebetalivraison"));
			$dossierssigne->datemaxlivraison=unformatdate($this->control->getRequest("datemaxlivraison"));
		
			$id = $dossierssigne->save();
			Dispatcher::sendTo("managedossiers","action=edit&id=".$id."&saved=1");
		}
		
		function ajaxedit()
		{
			usingModel("Chef_projet");
			$chef_projet = new Chef_projet();
			$chef_projet->username=$this->control->getRequest("username");
			if(!$this->control->getRequest("nom"))
			{
				die("Vous devez donner le Nom  ");
			}
			else if(!$this->control->getRequest("prenom"))
			{
				die("Vous devez donner le Prenom ");
			}
			
			else if(!$this->control->getRequest("email"))
			
			{
				die("Vous devez donner l'adresse mail ");
			}
			else if(!$this->control->getRequest("telephone"))
			
			{
				die("Vous devez donner le téléphone ");
			}
			
			
			else if(!$this->control->getRequest("username"))
			{
				die("Vous devez donner un pseudo valide");
			}
			else if(($chef_projet->findFirst())&&($chef_projet->id!=$this->control->getRequest("id")))
			
			{
					die("Ce pseudo est déjà utilisé par un autre chef de projet");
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
		function delete() 
		{
		    usingModel('Chef_projet');
			$chef_projet = new Chef_projet();
			$chef_projet->get($this->control->getRequest("id"));
			$chef_projet->delete();
					$this->control->redirectToReturn();
		}
		
		  function view() 
		{
		    usingModel("Rendezvou");
			usingModel("Projet");
			
		 	usingClass("HTML");
	        $rendezvou = new Rendezvou();
			$rendezvou->get($this->control->getRequest("id"));	
			$projet = new Projet();
			$projet->rendezvou=$this->control->getRequest("id");
			$projet->findFirst();
			
			$view = new View();
			$view->assign("rendezvous", $rendezvou);
			$view->assign("projet", $projet);
			$view->assign("editor", HTML::generateTinyMCE());
			$view->assign("updateur4", Dispatcher::getPageUrl("managesettings", "action=ajaxedit"));
			$view->assign("date", HTML::generateDateSelector("date", unformatdate($rendezvou->date)));
			if($projet->date_debut)
			{
			$view->assign("date_debut", HTML::generateDateSelector("date_debut", unformatdate($projet->date_debut)));
			}
			else
			{
			$view->assign("date_debut", HTML::generateDateSelector("date_debut", $this->control->getRequest("date_debut")));
			}
			if($projet->date_fin)
			{
			$view->assign("date_fin", HTML::generateDateSelector("date_fin", unformatdate($projet->date_fin)));
			}
			else
			{
			$view->assign("date_fin", HTML::generateDateSelector("date_fin", $this->control->getRequest("date_fin")));
			}
			$view->assign("dateselectorjs", HTML::generateDateSelectorJS());
			$view->assign("updateur5", Dispatcher::getPageUrl("managesettings", "action=ajaxedit1"));
			$view->assign("updateur_product", Dispatcher::getPageUrl("managesettings", "action=addproduct"));
			
			usingModel("Chef_projet");
			
			$chef_projet = new Chef_projet();
            $chef_projets=$chef_projet->getarray();
			
			$view->assign("chef_projets", $chef_projets);
			
			return $view->getString();
		
		}
		
		
		//listprojets
		
		function listprojets()
		{
			$this->setMasterTemplate("empty.tpl");
	    	usingModel("Projet");
			usingClass("Grid");
			$projet = new Projet();
    		$grid = new Grid($projet);
			$grid->setFields(array(
				"chef"=>"chef",
				"rendezvou" => "identite",
				"date_debut" => "date_debut",
				"date_fin" => "date_fin",
				"statut" => "statut",
			));
			$grid->addModifier("statut", "translateStatus", true);
		 	$grid->addColumnLink("name", Dispatcher::getPageUrl("managedossiers", "action=edit"));
			$grid->addCondition('chef="'.$this->control->getRequest("id").'"');
			$grid->setDelegate("getListChef");
			$grid->setEmptyMessage("Aucun projet affecté a cet chef de projet");
			$view = new View();
			$grid->surpressAdd();
			$view = new View();
		   	$view->assign("list", $grid->compile());
			return $view->getString();
		}
	function doaffecterchef()
		{
		    usingModel("Projet");
			$projet = new Projet();
			$projet->get($this->control->getRequest("id"));
			$projet->rendezvou=$this->control->getRequest("rendezvou");
			$projet->chef=$this->control->getRequest("chef");
			$projet->commentaire=$this->control->getRequest("commentaire");
			$projet->date_debut=unformatdate($this->control->getRequest("date_debut"));
			$projet->date_fin=unformatdate($this->control->getRequest("date_fin"));
			if(!$this->control->getRequest("id"))
			{
			$projet->date_affectation =date("y-m-d h:m:s");
			}
			else
			{
			$projet->date_modification =date("y-m-d h:m:s");
			}
			$projet->save();
			$view = new View();
		 	Dispatcher::sendTo1("managedossiers", "action=view&id=".$this->control->getRequest("rendezvou")."&saved=1");
		}
	
	}
?>