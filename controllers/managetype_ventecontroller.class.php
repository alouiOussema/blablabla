<?php
	/**
	 * This controller is responsible with managing the admin accounts
	 *
	 */
	class Managetype_venteController extends BaseController
	{
		var $default_op="listing";//default method that will be called if no parameter was specified
		var $mastertemplate = 'adminindexon.tpl';//mastertemplate used
		
		/**
		 * Class Contructor
		 * @param string $op - what action will be executed
		 */
		function Managetype_venteController($op) 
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
			usingModel("Type_vente");
			$grid = new Grid(new Type_vente());

			$grid->setEmptyMessage("Aucun type trouv&eacute;");
			$grid->setFields(array("id" => "id", "Type de vente" => "type_vente"));
			$grid->setDelegate("getList");
			$grid->addEditField(Dispatcher::getPageUrl("managetype_vente", "action=edit"), "Editer", "images/edit.gif", "Ajouter", "images/add.gif");
			$grid->addDeleteField(Dispatcher::getPageUrl("managetype_vente", "action=delete"), "Effacer", "images/delete.png", "Supprimer ce type ?");
			$grid->addColumnLink("type_vente", Dispatcher::getPageUrl("managetype_vente", "action=edit"));
			$view = new View();
			$view->assign("list", $grid->compile());
			return $view->getString();

			}
		
		function edit()
		{//edit an account
			usingModel("Type_vente");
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
			$type_vente=new Type_vente();
			$type_vente->get($id);
			$view = new View();
			$view->assign("type", $type_vente);
			$view->assign("updateurl", Dispatcher::getPageUrl("managetype_vente", "action=ajaxedit"));
			return $view->getString();
		}
		function doedit() 
		{
			//echo $this->control->getRequest("valide");exit;
			usingModel("Type_vente");
			usingClass("HTML");
			$type_vente = new Type_vente();
		   	$type_vente->get($this->control->getRequest("id"));
		//$this->control->matchRequest($rendezvou, array("objectifrelance","objectifrelance1","objectifrelance1","identite", "but_visit","name_respensable", "telephone","telephone1", "mail", "address","registrecom","tva","note", "status", "group","titlefile4" ));
			 $type_vente->type_vente =$_POST['type_vente'];
         
			$iddddd=$type_vente->save();
			Dispatcher::sendTo("managetype_vente");
			//Dispatcher::sendTo("managesettings");
}	
		
		function delete() 
		{//
			usingModel("Type_vente");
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
			$type_vente = new Type_vente();
			$type_vente->get($this->control->getRequest("id"));
			$type_vente->delete();
			Dispatcher::sendTo("managetype_vente");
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