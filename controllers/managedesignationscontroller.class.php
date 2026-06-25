<?php
	/**
	 * This controller is responsible with managing the admin accounts
	 *
	 */
	class ManagedesignationsController extends BaseController
	{
		var $default_op="listing";//default method that will be called if no parameter was specified
		var $mastertemplate = 'adminindexon.tpl';//mastertemplate used
		
		/**
		 * Class Contructor
		 * @param string $op - what action will be executed
		 */
		function ManagedesignationsController($op) 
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
			usingModel("Designation");
			$grid = new Grid(new Designation());

			$grid->setEmptyMessage("Aucun d&eacutesignation trouv&eacute;");
			$grid->setFields(array("id" => "id", "D&eacute;signation" => "name"));
			$grid->setDelegate("getList");
			$grid->addEditField(Dispatcher::getPageUrl("managedesignations", "action=edit"), "Editer", "images/edit.gif", "Ajouter", "images/add.gif");
			$grid->addDeleteField(Dispatcher::getPageUrl("managedesignations", "action=delete"), "Effacer", "images/delete.png", "Supprimer cette d&eacute;signation ?");
			$grid->addColumnLink("Designation", Dispatcher::getPageUrl("managedesignations", "action=edit"));
			$view = new View();
			$view->assign("list", $grid->compile());
			return $view->getString();

			}
		
		function edit()
		{//edit an account
			usingModel("Designation");
			usingModel("Permission_map");
			usingModel("Controller_fubctionsmap");
			usingModel("Groupe");
			usingModel("Designation_groupe");
			$designation_group=new Designation_groupe();
			$permission=new Permission_map();
			$function=new Controller_fubctionsmap();
			$function_id=$function->getFunctionID("edit",26);
			if(!$permission->hasAccessTo($function_id,$_SESSION['uid'] ))
			{	//echo "permission denied";
					$view = new View("access_denied.tpl");	
					return $view->getString();
			}
			$id=$this->control->getRequest("id");
			$designation=new Designation();
			$designation->get($id);
                        
                        $groupe = new Groupe();
                        $groupes = $groupe->getArray();
                        if($designation->id)
			   foreach ($groupes as &$cat)
			    {
			   
			    $cat["selected"] = $designation_group->hasGroup($designation->id,$cat["id"]);
					    
			   }
			$view = new View();
			$view->assign("designation", $designation);
			$view->assign("groupes", $groupes);
			$view->assign("updateurl", Dispatcher::getPageUrl("managedesignations", "action=ajaxedit"));
			return $view->getString();
		}
		function doedit() 
		{
			//echo $this->control->getRequest("valide");exit;
			usingModel("Designation");
			usingModel("Designation_groupe");
			usingClass("HTML");
			$designation = new Designation();
		   	$designation->get($this->control->getRequest("id"));
			 $designation->name =$_POST['name'];
			 $designation->description =$_POST['comment'];
            $id = $designation->save();
			$designation_group = new Designation_groupe();
			$tab = $this->control->getRequest("groupes");
			$groupes=explode(",",$tab);
			$des_group= new Designation_groupe();
                        if($id)
                        {
                            $des_group->clearDesignation_groupe($id);
                            foreach ($tab as $group) {
                             $des_group->addDesignationGroup($id,$group);
                            }
                        }
			
			Dispatcher::sendTo("managedesignations");
}	
		
		function delete() 
		{//
			usingModel("Designation");
			usingModel("Permission_map");
			usingModel("Controller_fubctionsmap");
			$permission=new Permission_map();
			$function=new Controller_fubctionsmap();
			$function_id=$function->getFunctionID("delete",26);
			if(!$permission->hasAccessTo($function_id,$_SESSION['uid'] ))
			{	//echo "permission denied";
					$view = new View("access_denied.tpl");	
					return $view->getString();
			}
			$designation = new Designation();
			$designation->get($this->control->getRequest("id"));
			$designation->delete();
			Dispatcher::sendTo("managedesignations");
		}	
		function ajaxedit()
		{
			usingModel("Designation");
			$designation = new Designation();
			$designation->designation=$this->control->getRequest("designation");
			
			if(!$this->control->getRequest("designation"))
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
			//$view->assign("designations", $listGroup);
	
		}
		
	}
?>