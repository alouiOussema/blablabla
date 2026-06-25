<?php
	
	class ManagedossierschefController extends BaseController
	{
		
		
		var $default_op="listing";//default method that will be called if no parameter was specified
		var $mastertemplate = 'adminindexonchef.tpl';//mastertemplate used
		
		/**
		 * Class Contructor
		 * @param string $op - what action will be executed
		 */
		function ManagedossierschefController($op) 
		{
			parent::BaseController($op);
		}
			function defaults()
		{
			usingController("MenuController");
			$chefmenu = new MenuController("chefmenu");
			$this->setMasterVar("chefmenu", $chefmenu->chefmenu());
			$bienvenuechef = new MenuController("bienvenuechef");
			$this->setMasterVar("bienvenuechef", $bienvenuechef->dispatch());
		}
		
		/**
		 * List the commercials
		 */
		function listing() 
		{
			usingModel("Rendezvou");
			usingClass("Grid");
			usingClass("HTML");
			$rendezvou = new Rendezvou();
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
		   	$grid->addCondition('rendezvous.status  = 6');
		    $grid->addCheckBox("enpause", "valider", $value="1");
		    $grid->addModifier("status","afficherstatut", "true");
			$grid->addModifier("logo","afficherimage", "true");
			$grid->addColumnLink("name", Dispatcher::getPageUrl("managedossiers", "action=edit"));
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
					$grid->addEditField(Dispatcher::getPageUrl('managedossiers', 'action=edit'), "Editer", "images/edit.gif", "Ajouter", "images/add.gif");
				$grid->addColumnLink("voir", Dispatcher::getPageUrl("managedossiers", "action=view"));
			$grid->addDeleteField(Dispatcher::getPageUrl('managedossiers', 'action=delete&return='.$this->control->getBase64return()), "Supprimer", "images/delete_ico.jpg", "Supprimer ce rendez-vous ?");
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
				function edit() 
		{
		        usingModel("Chef_projet");
		        usingClass("HTML");
			    $chef_projet = new Chef_projet();
			    $chef_projet->get($this->control->getRequest("id"));
		      	$view = new View();
			    $view->assign("chef_projet", $chef_projet);
				$view->assign("updateur4", Dispatcher::getPageUrl("manageprojectmanager", "action=ajaxedit"));
			    $view->assign("dateselectorstart", HTML::generateDateSelector("dateselectorstart", unformatdate(date("Y","m","d"))));             	$view->assign("dateselectorjs", HTML::generateDateSelectorJS());
				$view->assign("updateur5", Dispatcher::getPageUrl("manageprojectmanager", "action=ajaxedit1"));
				$view->assign("updateur_product", Dispatcher::getPageUrl("manageprojectmanager", "action=addproduct"));
			     return $view->getString();
		}
		
function doedit() 
		{
		   
			usingModel("Admin");
			usingModel('Chef_projet');
			$chef_projet = new Chef_projet();
		    $admin = new Admin();
			$chef_projet->get($this->control->getRequest("id"));
			$this->control->matchRequest($chef_projet, array("nom", "prenom","email","telephone","portable","dateselectorstart","adresse","username","pass"));
			
			
			if (!$this->control->getRequest("id"))//if we are creating a new account , set it's creation date
			{
				$chef_projet->dateadded = date("Y-m-d");
			}
			
			$id = $chef_projet->save();
			Dispatcher::sendTo("manageprojectmanager","action=edit&id=".$id."&saved=1");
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
		
		
		
	}
?>