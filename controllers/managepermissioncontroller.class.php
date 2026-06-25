<?php
	/**
	 * This controller is responsible with managing the admin accounts
	 *
	 */
	class ManagepermissionController extends BaseController
	{
		var $default_op="listing";//default method that will be called if no parameter was specified
		var $mastertemplate = 'adminindexon.tpl';//mastertemplate used
		
		/**
		 * Class Contructor
		 * @param string $op - what action will be executed
		 */
		function ManagepermissionController($op) 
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
			//usingClass("Grid");
			usingModel("Private_rdv_access");
			$private=new Private_rdv_access();
			usingModel("Admin");
			usingModel("Admin_access");
			usingModel("Controller");
			usingModel("Controller_fubctionsmap");
			$function=new Controller_fubctionsmap();
			usingModel("Permission_map");
			$user = new Admin();
			$controller = new Controller();
			$permission=new Permission_map();
			$user->get($_SESSION['uid']);
			//var_dump($user->user_type);
				if($user->user_type!=1)
				{ 
				$view = new View("access_denied.tpl");	
				return $view->getString();
				}

				else
				{
					if($_POST["id_funct"]){
					$permission->update_role();	
					}
					else if($_POST["update_controller"]){
					Admin_access::Update_role();	
					}
					$view = new View();
					$tab=$controller->getList();

					$i=0;
					foreach ($tab as $cat)
					{
						
						$res1[$i]["id"]=$cat[0];
						$res1[$i]["title"]=$cat[1];
						$res=$function->getControllerFunction($cat[0]);
						$res1[$i]["admin"]=Admin_access::Has_access($cat[0],1);
						$res1[$i]["manager"]=Admin_access::Has_access($cat[0],2);
						$res1[$i]["commerc"]=Admin_access::Has_access($cat[0],3);
						$res1[$i]["assiscommerc"]=Admin_access::Has_access($cat[0],4);
						//$res1[$i]["func"]=$res;
						$m=0;
						foreach ($res as $cat1)
						{
						//var_dump($cat[0]);
							$res1[$i]["func"][$m]["id"]=$cat1[0];
							$res1[$i]["func"][$m]["role"]=$cat1[1];
							$fun=$permission->getRoles($cat1[0]);

							foreach ($fun as $cat11)
							{
							//var_dump($cat[0]);
								if($cat11[0]==1)
								{
									$res1[$i]["func"][$m]["admin"]=$cat11[1];
								}
								else if ($cat11[0]==2)
								{
									$res1[$i]["func"][$m]["manager"]=$cat11[1];
								}
								else if ($cat11[0]==3)
								{
									$res1[$i]["func"][$m]["commerc"]=$cat11[1];
								}
								else 
								{
									$res1[$i]["func"][$m]["assiscommerc"]=$cat11[1];
								}
								}
								$m++;
						}
						$i++;
					}
					$view->assign("res", $res1);
					$view->assign("private", $private->getPrivateAccess());
				//	var_dump($private->getPrivateAccess());
					return $view->getString();
					}
			}
		function  view_privaterdv(){

//usingClass("Grid");
			
			usingModel("Private_rdv_access");
			usingModel("Admin");
			$user = new Admin();
			$private=new Private_rdv_access();
			$user->get($_SESSION['uid']);
			//var_dump($user->user_type);
				if($user->user_type!=1)
				{ 
				$view = new View("access_denied.tpl");	
				return $view->getString();
				}

				else
				{
					
					$private->update_privateAcess();	
					//var_dump($_POST["check"][1])."/".var_dump
						Dispatcher::sendTo("managepermission");
					}

		}
		function edit()
		{//edit an account
			usingModel("Admin");
			usingModel("Admin_access");			
			usingModel("Groupe");	
			usingModel("Admins_groupe");
			$id=$this->control->getRequest("id");
			$admin = new Admin();
			$groupe = new Groupe();
			$admin_group=new Admins_groupe();
			$admin->get($id);
			$admin_access = new Admin_access();
			$admin_access->admin = $admin->id;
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
			$view->assign("updateurl", Dispatcher::getPageUrl("manageaccounts", "action=ajaxedit"));
			$view->assign("controllers", $admin_access->getCheckList());
			$view->assign("typeList", $listType);
			$view->assign("groupes", $listGroup);
			return $view->getString();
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