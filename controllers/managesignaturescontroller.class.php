<?php
	/**
	 * This controller is responsible with managing the admin accounts
	 *
	 */
	class ManagesignaturesController extends BaseController
	{
		var $default_op="listing";//default method that will be called if no parameter was specified
		var $mastertemplate = 'adminindexon.tpl';//mastertemplate used
		
		/**
		 * Class Contructor
		 * @param string $op - what action will be executed
		 */
		function ManagesignaturesController($op) 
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
			usingModel("Signature");
			$grid = new Grid(new Signature());

			$grid->setEmptyMessage("Aucune signature trouv&eacute;");
			$grid->setFields(array("id" => "id", "Signature" => "signature","Utilisateur"=>"username"));
			$grid->setDelegate("getList");
			$grid->addEditField(Dispatcher::getPageUrl("managesignatures", "action=edit"), "Editer", "images/edit.gif", "Ajouter", "images/add.gif");
			$grid->addDeleteField(Dispatcher::getPageUrl("managesignatures", "action=delete"), "Effacer", "images/delete.png", "Supprimer ce type ?");
			$grid->addColumnLink("admin", Dispatcher::getPageUrl("managesignatures", "action=edit"));
			$view = new View();
			$view->assign("list", $grid->compile());
			return $view->getString();

			}
		
		function edit()
		{//edit an account
		usingModel("Admin");
			usingModel("Signature");
			usingModel("Permission_map");
			usingModel("Controller_fubctionsmap");
			$permission=new Permission_map();
			$function=new Controller_fubctionsmap();
			$function_id=$function->getFunctionID("edit",24);
			if(!$permission->hasAccessTo($function_id,$_SESSION['uid'] ))
			{	//echo "permission denied";
					$view = new View("access_denied.tpl");	
					return $view->getString();
			}
			$id=$this->control->getRequest("id");
			$signature=new Signature();
			$signature->get($id);
			$admin=new Admin();
			$admin->get($_SESSION['uid']);
			$view = new View();
			$admins=$admin->getAdmins();
			$view->assign("admins", $admins);
			$view->assign("signature", $signature);
			$view->assign("updateurl", Dispatcher::getPageUrl("managetype_vente", "action=ajaxedit"));
			return $view->getString();
		}
		function doedit() 
		{
			//echo $this->control->getRequest("valide");exit;
			usingModel("Signature");
			usingClass("HTML");
			$signature = new Signature();
		   	$signature->get($this->control->getRequest("id"));
		//$this->control->matchRequest($rendezvou, array("objectifrelance","objectifrelance1","objectifrelance1","identite", "but_visit","name_respensable", "telephone","telephone1", "mail", "address","registrecom","tva","note", "status", "group","titlefile4" ));
			 $signature->admin =$_POST['gerant'];
			$signature->findfirst();
			$signature->signature =$_POST['signature'];
        
			$iddddd=$signature->save();
			Dispatcher::sendTo("managesignatures");
			//Dispatcher::sendTo("managesettings");
}	
		
		function delete() 
		{//
			usingModel("Signature");
			usingModel("Permission_map");
			usingModel("Controller_fubctionsmap");
			$permission=new Permission_map();
			$function=new Controller_fubctionsmap();
			$function_id=$function->getFunctionID("delete",24);
			if(!$permission->hasAccessTo($function_id,$_SESSION['uid'] ))
			{	//echo "permission denied";
					$view = new View("access_denied.tpl");	
					return $view->getString();
			}
			$signature = new Signature();
			$signature->get($this->control->getRequest("id"));
			$signature->delete();
			Dispatcher::sendTo("managesignatures");
		}	
		function ajaxedit()
		{
			usingModel("Type_vente");
			$type_vente = new Type_vente();
			$type_vente->type_vente=$this->control->getRequest("type_vente");
			
			if(!$this->control->getRequest("type_vente"))
			{
				die("Vous devez donner un type");
			}
			
			else
			{
			
			die((string)"1");
			}

		}
		
			function updateRole()
		{//edit an account
			usingModel("Controller_fubctionsmap");
			usingModel("Permission_map");
			$function=new Controller_fubctionsmap();
			//$tab=$function->getList();
			$permission=new Permission_map();
				if($_POST["id_funct"]){
					$permission->update_role();	
					//var_dump($_POST["check"][1])."/".var_dump($_POST["check"][2])."/".var_dump($_POST["check"][3]);
				}
				






	//	Dispatcher::sendTo("managepermission","action=listing");
			//$view->assign("updateurl", Dispatcher::getPageUrl("manageaccounts", "action=ajaxedit"));
			//$view->assign("controllers", $admin_access->getCheckList());
			//$view->assign("typeList", $listType);
			//$view->assign("groupes", $listGroup);
	
		}
		
	}
?>