<?php
	/**
	 * This controller is responsible with managing the admin accounts
	 *
	 */
	class ManagegroupesController extends BaseController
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
			usingModel("Groupe");
			$grid = new Grid(new Groupe());

			$grid->setEmptyMessage("Aucun type trouv&eacute;");
			$grid->setFields(array("id" => "id", "Groupe" => "name"));
			$grid->setDelegate("getList");
			$grid->addEditField(Dispatcher::getPageUrl("managegroupes", "action=edit"), "Editer", "images/edit.gif", "Ajouter", "images/add.gif");
			$grid->addDeleteField(Dispatcher::getPageUrl("managegroupes", "action=delete"), "Effacer", "images/delete.png", "Supprimer ce type ?");
			$grid->addColumnLink("Groupe", Dispatcher::getPageUrl("managegroupes", "action=edit"));
			$view = new View();
			$view->assign("list", $grid->compile());
			return $view->getString();

			}
		
		function edit()
		{//edit an account
			usingModel("Groupe");
			usingModel("Permission_map");
			usingModel("Controller_fubctionsmap");
			$permission=new Permission_map();
			$function=new Controller_fubctionsmap();
			$function_id=$function->getFunctionID("edit",25);
			if(!$permission->hasAccessTo($function_id,$_SESSION['uid'] ))
			{	//echo "permission denied";
					$view = new View("access_denied.tpl");	
					return $view->getString();
			}
			$id=$this->control->getRequest("id");
			$groupe=new Groupe();
			$groupe->get($id);
			$view = new View();
			$view->assign("groupe", $groupe);
			$view->assign("updateurl", Dispatcher::getPageUrl("managegroupes", "action=ajaxedit1"));
			return $view->getString();
		}
		function doedit() 
		{
			//echo $this->control->getRequest("valide");exit;
			usingModel("Groupe");
			usingClass("HTML");
			$groupe = new Groupe();
		   	$groupe->get($this->control->getRequest("id"));
		//$this->control->matchRequest($rendezvou, array("objectifrelance","objectifrelance1","objectifrelance1","identite", "but_visit","name_respensable", "telephone","telephone1", "mail", "address","registrecom","tva","note", "status", "group","titlefile4" ));
			$groupe->name =$_POST['name'];
			$groupe->mail =$_POST['mail'];
			$groupe->color =$_POST['color1'];
			$groupe->abreviation =$_POST['abreviation'];
         if ($filename= uploadFile("logo", "images/groupes_logos/"))
			{ 

			/*$extension = strrchr($filename, '.');
		//Ensuite on teste
	
				$name=$_POST['name'].$extension;*/
				$groupe->logo =$filename;
			}
			$iddddd=$groupe->save();
			Dispatcher::sendTo("managegroupes");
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
			
			
			function ajaxedit1()
		{
			if(!$this->control->getRequest("name"))
			{
				die("Vous devez donner le nom du groupe");
			}
			/*else if(!$this->control->getRequest("color1"))
			{
				die("Vous devez donner  le code couleur du groupe");
			}*/
		else if(!$this->control->getRequest("abreviation"))
			{
				die("Vous devez donner l'abreviation du groupe");
			}
				/*else if(!eregi("^[-_a-z . _  0-9]*@[a-z0-9]{3,}\.[a-z]{2,4}$",$this->control->getRequest("mail")))
			
			{
				die("Vous devez donner une adresse mail valide");
			}*/
			else if(!$this->control->getRequest("logo1")&& !$this->control->getRequest("logo"))
			{
				die("Vous devez uploader le logo du groupe");
			}
			
		else if($this->control->getRequest("logo"))
			{
			$filename=$this->control->getRequest("logo");
			$extensions = array('.png', '.gif', '.jpg', '.jpeg');
			// récupère la partie de la chaine à partir du dernier . pour connaître l'extension.
			$extension = strrchr($filename, '.');
			//Ensuite on teste
			if(!in_array($extension, $extensions)) //Si l'extension n'est pas dans le tableau
			{
			die("Vous devez uploader un fichier de type png, gif, jpg, jpeg...");
			}
			else
			{
			die((string)"1");
			}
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