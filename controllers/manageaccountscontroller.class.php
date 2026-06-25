<?php
	/**
	 * This controller is responsible with managing the admin accounts
	 *
	 */
	class ManageaccountsController extends BaseController
	{
		var $default_op="listing";//default method that will be called if no parameter was specified
		var $mastertemplate = 'adminindexon.tpl';//mastertemplate used
		
		/**
		 * Class Contructor
		 * @param string $op - what action will be executed
		 */
		function ManageaccountsController($op) 
		{
			parent::BaseController($op);
		}
		
		/**
		 * common operations for all actions of the controller should be put here (it is called automaticaly)
		 */
		function defaults()
		{//load the menu
			usingController("MenuController");
			$menu = new MenuController("adminmenu");
			$this->setMasterVar("menu", $menu->dispatch());
			$bienvenue = new MenuController("bienvenue");
			$this->setMasterVar("bienvenue", $bienvenue->dispatch());
			$menu_membre = new MenuController("menu_membre");
			$this->setMasterVar("menu_membre", $menu_membre->dispatch());

		}
		
		//list the accounts
		function listing() 
		{
			usingClass("Grid");
			usingModel("Admin");
			$grid = new Grid(new Admin());
			//$grid->surpressAdd();
			//$grid->addCondition('admins.id  !='.$_SESSION['uid'].'');
//			$grid->setWidth("700px");
			$user = new Admin();
			$user->get($_SESSION['uid']);
			//var_dump($user->user_type);
				if($user->user_type!=1)
				{ 
					$view = new View("access_denied.tpl");	
					return $view->getString();
				}
			$grid->setEmptyMessage("Pas des comptes trouv&eacute;s");
			$grid->setFields(array("Nom d'utilisateur" => "username", "Type compte" => "type","Date de creation" => "dateadded", "Email" => "email","Active"	=> "enabled"));
			$grid->setDelegate("getList");
			$grid->addModifier("enabled", "makeYesNo", true);
			$grid->addColumn("Activer/D&egrave;sactiver", Dispatcher::getPageUrl("manageaccounts", "action=enabledisable&return=".$this->control->getBase64return()), "enabled", "images/tick.png","makeYesNo","images/publish_x.png");
			$grid->addEditField(Dispatcher::getPageUrl("manageaccounts", "action=edit"), "Editer", "images/edit.gif", "Ajouter", "images/add.gif");
			$grid->addDeleteField(Dispatcher::getPageUrl("manageaccounts", "action=delete"), "Effacer", "images/delete.png", "Supprimer ce compte ?");
			$grid->addModifier("dateadded", "formatdate", true);
			$grid->addColumnLink("username", Dispatcher::getPageUrl("manageaccounts", "action=edit"));
		
			$view = new View();
			$view->assign("list", $grid->compile());
			return $view->getString();
		}
		
		function edit()
		{//edit an account
			usingModel("Admin");
			usingModel("Admin_access");			
			usingModel("Groupe");	
			usingModel("Admins_groupe");
			usingModel("Permission_map");
			usingModel("Controller_fubctionsmap");

			$id=$this->control->getRequest("id");

			$admin = new Admin();
			$groupe = new Groupe();
			$admin_group=new Admins_groupe();
			$permission=new Permission_map();
			$function=new Controller_fubctionsmap();
			$admin->get($id);
			$admin_access = new Admin_access();
			$admin_access->admin = $admin->id;
			$admin_access->type = $admin->user_type;
			$function_id=$function->getFunctionID("edit",1);
		   if(!$permission->hasAccessTo($function_id,$_SESSION['uid'] ))
				{	$disabled=1;
				
				}
			else 
				{
					$disabled=0;
				}
			
			$view = new View();
			$view->assign("admin", $admin);
			$listGroup=$groupe->getarray();
			
			if($admin->id)
			   foreach ($listGroup as &$cat)
			    {
			   
			    $cat["selected"] = $admin_group->hasGroup($admin->id,$cat["id"]);
					    
			   }
			   $listType=$admin->getListAdminType();
			   if($admin->id)
			   foreach ($listType as &$cat)
			    {
			   
			    $cat["selected"] = $admin->hasType($admin->id,$cat["id"]);
					    
			   }
			
			$view->assign("disabled", $disabled);
			$view->assign("updateurl", Dispatcher::getPageUrl("manageaccounts", "action=ajaxedit"));
			$view->assign("controllers", $admin_access->getCheckListAcess());
			$view->assign("typeList", $listType);
			$view->assign("groupes", $listGroup);
			return $view->getString();
		}
		
		
		function ajaxedit()
		{
			usingModel("Admin");
			$admin = new Admin();
			$admin->username=$this->control->getRequest("username");
			
			if(!$this->control->getRequest("nom"))
			{
				die("Vous devez donner votre nom");
			}
			else if(!$this->control->getRequest("prenom"))
			{
				die("Vous devez donner votre prenom");
			}
			else if(!$this->control->getRequest("username"))
			{
				die("Vous devez donner votre username");
			}
			else if(($admin->findFirst())&&($admin->id!=$this->control->getRequest("id")))
			
			{
				
				die("Ce pseudo est déjà utilisé par un autre utlisateur");
			}
			
			else if(!$this->control->getRequest("pass"))
			
			{
				die("Vous devez donner votre mot de passe");
			}
			else if(!$this->control->getRequest("confpass"))
			
			{
				die("Confirmation de mot de passe invalide");
			}
			else if($this->control->getRequest("pass")!=$this->control->getRequest("confpass"))
			{
				die("Confirmation de mot de passe invalide");
			}
			else if(!eregi("^[-_a-z . _  0-9]*@[a-z0-9]{3,}\.[a-z]{2,4}$",$this->control->getRequest("email")))
			
			{
				die("Vous devez donner une adresse mail valide");
			}
			else if(!$this->control->getRequest("groupes"))
			{
				die("Veuillez sélectionner un groupe");
			}
			else if(!$this->control->getRequest("type"))
			{
				die("Veuillez choisir un type de compte");
			}
			else
			{
			
			die((string)"1");
			}

		}
		function ajaxadd()
		{
			usingModel("Admin");
			$admin = new Admin();
			$admin->username=$this->control->getRequest("username");
			
			if(!$this->control->getRequest("nom"))
			{
				die("Vous devez donner votre nom");
			}
			else if(!$this->control->getRequest("prenom"))
			{
				die("Vous devez donner votre prenom");
			}
			else if(!$this->control->getRequest("username"))
			{
				die("Vous devez donner votre username");
			}
			else if(($admin->findFirst())&&($admin->id!=$this->control->getRequest("id")))
			
			{
				
				die("Ce pseudo est déjà utilisé par un autre utlisateur");
			}
			
			else if(!$this->control->getRequest("pass"))
			
			{
				die("Vous devez donner votre mot de passe");
			}
			else if(!$this->control->getRequest("confpass"))
			
			{
				die("Confirmation de mot de passe invalide");
			}
			else if($this->control->getRequest("pass")!=$this->control->getRequest("confpass"))
			
			{
				die("Confirmation de mot de passe invalide");
			}
			else if(!eregi("^[-_a-z . _  0-9]*@[a-z0-9]{3,}\.[a-z]{2,4}$",$this->control->getRequest("email")))
			
			{
				die("Vous devez donner une adresse mail valide");
			}
			else if(!$this->control->getRequest("groupes"))
			{
				die("Veuillez sélectionner un groupe");
			}
			else if(!$this->control->getRequest("type"))
			{
				die("Veuillez choisir un type de compte");
			}
			else
			{
			
			die((string)"1");
			}

		}
		function add()
		{//edit an account
			usingModel("Admin");
			usingModel("Admin_access");			
			usingModel("Groupe");	
			usingModel("Admins_groupe");
			usingModel("Permission_map");
			usingModel("Controller_fubctionsmap");
			usingModel("Invoice");
			$permission=new Permission_map();
			$function=new Controller_fubctionsmap();
			$function_id=$function->getFunctionID("add",1);
			if(!$permission->hasAccessTo($function_id,$_SESSION['uid'] ))
			{	//echo "permission denied";
					$view = new View("access_denied.tpl");	
					return $view->getString();
			}


			$groupe = new Groupe();
			$admin_group=new Admins_groupe();
			$admin = new Admin();
			$admin_access = new Admin_access();
			$listGroup=$groupe->getarray();
			
			if($admin->id)
			   foreach ($listGroup as &$cat)
			    {
			   
			    $cat["selected"] = $admin_group->hasGroup($admin->id,$cat["id"]);
					    
			   }
			   $listType=$admin->getListAdminType();
			   if($admin->id)
			   foreach ($listType as &$cat)
			    {
			   
			    $cat["selected"] = $admin->hasType($admin->id,$cat["id"]);
					    
			   }
			$view = new View();
			$view->assign("admin", $admin);
			$view->assign("updateur2", Dispatcher::getPageUrl("manageaccounts", "action=ajaxadd"));
			$view->assign("typeList", $listType);
			$view->assign("groupes", $listGroup);
			return $view->getString();
		}
		function delete() 
		{//
			usingModel("Admin");
			usingModel("Permission_map");
			usingModel("Controller_fubctionsmap");
			usingModel("Invoice");
			$permission=new Permission_map();
			$function=new Controller_fubctionsmap();
			$function_id=$function->getFunctionID("delete",1);
			if(!$permission->hasAccessTo($function_id,$_SESSION['uid'] ))
			{	//echo "permission denied";
					$view = new View("access_denied.tpl");	
					return $view->getString();
			}
			$admin = new Admin();
			$admin->get($this->control->getRequest("id"));
			$admin->delete();
			Dispatcher::sendTo("manageaccounts");
		}
		
		function process()
		{//process the form
			usingModel("Admin");
			usingModel("Admin_access");
			usingModel("Controller");
			usingModel("Admins_groupe");
			$admin = new Admin();

			if ($admin->get($this->control->getRequest("id")))
			{
				$old = true;
			}
			$admin->nom = $this->control->getRequest("nom");
			$admin->prenom = $this->control->getRequest("prenom");
			$admin->username = $this->control->getRequest("username");
			$admin->pass = $this->control->getRequest("pass");
			$admin->email = $this->control->getRequest("email");
			$admin->user_type = $this->control->getRequest("type");
			$tab = $this->control->getRequest("groupes");
			$groupes=explode(",",$tab);
			$admin_group= new Admins_groupe();

			if (!$old)//if we are creating a new account , set it's creation date
			{
				$admin->dateadded = date("Y-m-d");
			}
			$admin_id = $admin->save();

		if($admin_id)
			{
			$admin_group->clearAdmin_groupe($admin_id);
		   foreach ($tab as $group) {

		    $admin_group->addadminGroup($admin_id,$group);
		   }
			}	
			//if ($admin_id != 1) 
			//{//don't allow the admin to delete accesses for the first admin account, so he won't lock himself out
				$admin_access = new Admin_access();
				$controller = new Controller();
				$controllers = $controller->getArray();
				$admin_access->admin = $admin_id;
				$admin_access->type = $this->control->getRequest("type");
				
				$admin_access->emptyList();
				
				foreach ($controllers as $c)
				{
					//if ($this->control->getRequest("c".$c['id']))
					//{
						$admin_access->has_access =$this->control->getRequest("c".$c['id'])?1:0;
						$admin_access->addToListAccess($c['id']);
					//}
				}
			//}
			Dispatcher::sendTo("manageaccounts", "action=edit&id=".$admin_id."&saved=1");
			//Dispatcher::sendTo("manageaccounts", "action=edit");
		}
		function enabledisable() 
		{
			usingModel("Admin");
			usingModel("Permission_map");
			usingModel("Controller_fubctionsmap");
			usingModel("Invoice");
			$permission=new Permission_map();
			$function=new Controller_fubctionsmap();
			$function_id=$function->getFunctionID("enabledisable",1);
			if(!$permission->hasAccessTo($function_id,$_SESSION['uid'] ))
			{	//echo "permission denied";
					$view = new View("access_denied.tpl");	
					return $view->getString();
			}
			$user = new Admin();
			$user->get($this->control->getRequest("id"));
			$user->enabledisable();
			Redirect(base64_decode($this->control->getRequest("return")));
		}
		
	}
?>