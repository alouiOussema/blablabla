<?php
/**
 * This controller is responsible with showing the menus
 *
 */
class MenuController extends BaseController 
{
	var $default_op = 'adminmenu';//default method that will be called if no parameter was specified
	
	/**
	 * Class Contructor
	 * @param string $op - what action will be executed
	 */
	function MenuController($op) 
	{
		parent::BaseController($op);
	}
	
	/**
	 * Public menu
	 *
	 */
	function publicmenu() 
	{
		$view = new View("menu_user_top.tpl");
		$ln=$_SESSION['langue']? $_SESSION['langue']:'fr';
		$view->assign("ln", $ln);
		return $view->getString();
	}
	
	/**
	 * Public menu
	 *
	 */
	function mainmenu() 
	{
		$view = new View("main_menu.tpl");
		$ln=$_SESSION['langue']? $_SESSION['langue']:'fr';
		$view->assign("ln", $ln);
		return $view->getString();
	}
	
	/**
	 * Admin menu
	 */
	 
	 function menuuniteproduction()
	{
		$menu_items = array(
			array(
				"items"	=> array(
		
	"&nbsp;'<br/>'"=>		array('<B style="color:#FFFFFF">'."&nbsp;".'</B>'),
	
	"manageprojectmanager"=>	array('<B style="color:#FFFFFF">'."Liste des Chefs des projet".'</B>'			, Dispatcher::getPageUrl("manageprojectmanager")),
	
		"&nbsp;'<br/>'"=>		array('<B style="color:#FFFFFF">'."&nbsp;".'</B>')
						,
						"&nbsp;'<br/>'"=>		array('<B style="color:#FFFFFF">'."&nbsp;".'</B>'),
	
	
	"manageprojets"=>	array('<B style="color:#FFFFFF">'."Liste des projets".'</B>'			, Dispatcher::getPageUrl("manageprojets")),
				)
			)
		);
		usingModel("Unite_production");		
		$unite_production = new Unite_production();
		$unite_production->get($_SESSION['uniteproductionid']);
			$menu = array();
		foreach ($menu_items as $category)
		{
			$count = 0;
			$menuarray = array();
			foreach ($category['items'] as $module => $menuitem)
			{
					array_push($menuarray, $menuitem);
			}
			if (count($menuarray) > 0)
			{
				array_push($menu, array("title" => $category['title'], "image" => $category['image'], 'items' => $menuarray));
			}
		}
		if ($_SESSION['uniteproductionid'])
			array_push($menu, array("title" => "Session", "image" => "images/product_ico.gif", 'items' =>  array(array("Sortir" , Dispatcher::getPageUrl("uniteproduction", "action=logout")))));
			$view = new View("menu_adminon_production.tpl");
			if ($_SESSION['uniteproductionid'])
		$view->assign("menu", $menu);
		
		return $view->getString();
	}
	 	function chefmenu()
	{
		$menu_items = array(
			array(
				"items"	=> array(
		
	"&nbsp;'<br/>'"=>		array('<B style="color:#FFFFFF">'."&nbsp;".'</B>'),
	
	"manageprojetsattente"=>	array('<B style="color:#FFFFFF">'."Liste de mes projets".'</B>'			, Dispatcher::getPageUrl("manageprojetsattente")),
	
	"manageprojetsfermes"=>	array('<B style="color:#FFFFFF">'."Liste de mes projets ferm&eacute;es(r&eacute;alis&eacute;es)".'</B>'			, Dispatcher::getPageUrl("manageprojetsfermes")),
		"manageprojetsencours"=>	array('<B style="color:#FFFFFF">'."Liste de mes projets ouverts(en cours de r&eacute;alisation)".'</B>'			, Dispatcher::getPageUrl("manageprojetsencours")),
	
		"&nbsp;'<br/>'"=>		array('<B style="color:#FFFFFF">'."&nbsp;".'</B>')
						
				)
			)
		);
		usingModel("Chef_projet");		
		$chef_projet = new Chef_projet();
		$chef_projet->get($_SESSION['chefid']);
			$menu = array();
		foreach ($menu_items as $category)
		{
			$count = 0;
			$menuarray = array();
			foreach ($category['items'] as $module => $menuitem)
			{
					array_push($menuarray, $menuitem);
			}
			if (count($menuarray) > 0)
			{
				array_push($menu, array("title" => $category['title'], "image" => $category['image'], 'items' => $menuarray));
			}
		}
		if (Dispatcher::isUserType("chef"))
			array_push($menu, array("title" => "Session", "image" => "images/product_ico.gif", 'items' =>  array(array("Sortir" , Dispatcher::getPageUrl("cheflogin", "action=logout")))));
			$view = new View("menu_adminon_chef.tpl");
		$view->assign("menu", $menu);
		return $view->getString();
	}
	
	function adminmenu()
	{
	
		$menu_items = array(
			array(
				"items"	=> array(
			
		
	//"managevendeurs"=>	array('<B >'."Vendeurs".'</B>'			, Dispatcher::getPageUrl("managevendeurs")),
 "managesettings"=>	array('<B >'."Prospects".'</B>'			, Dispatcher::getPageUrl("managesettings")),
 "managesettings&action=search"=>	array('<B >'."Recherche rapide".'</B>'			, Dispatcher::getPageUrl("managesettings&action=search")),
 "managerdvlists"=>	array('<B >'."Clients".'</B>'			, Dispatcher::getPageUrl("managerdvlists")),
 "managediffusions"=>	array('<B >'."Diffusion".'</B>'			, Dispatcher::getPageUrl("managediffusions")),
 "managemails"=>	array('<B >'."Emails".'</B>'			, Dispatcher::getPageUrl("managemails")),	
"manageregistrationinfos"=>	array('<B >'."Mon compte".'</B>'			, Dispatcher::getPageUrl("manageaccounts","action=edit&id=".$_SESSION['uid'])),	
"manageaccounts"	=> 	array("Comptes "		, Dispatcher::getPageUrl("manageaccounts")),
"managepermission"	=> 	array("Roles "		, Dispatcher::getPageUrl("managepermission")),
"managedevis"	=> 	array("Devis "		, Dispatcher::getPageUrl("managedevis")),
"managefactures"	=> 	array("Factures "		, Dispatcher::getPageUrl("managefactures")),
"managepv"	=> 	array("PVs "		, Dispatcher::getPageUrl("managepv")),
"manageattachement"	=> 	array("Pi&egrave;ces jointes"		, Dispatcher::getPageUrl("manageattachement")),
"aaaaaaa"=>array('<B >'."Configuration".'</B>' ),	
"accounting"	=> 	array("Comptabilit&eacute;"		, Dispatcher::getPageUrl("accounting")),	
	"adminlogin"=>array('<B >'."D&eacute;connexion".'</B>' , Dispatcher::getPageUrl("adminlogin", "action=logout")),

						
				)
			)
		);
		usingModel("Admin");		
		usingModel("Rdvlist");
		$admin = new Admin();
		
		//$admin->get($_SESSION['uid']);
			// excepetion : nous avons toujours les m�me droit d'acc�s 
		$admin->get($_SESSION['uid']);

		//filter the menu showing only the controllers for which the admin has access to 
		$menu = array();
		
		foreach ($menu_items as $category)
		{
			$count = 0;
			$menuarray = array();
			foreach ($category['items'] as $module => $menuitem)
			{
				if($admin->user_type==1)
				{ 
					if ($admin->hasAccessTo($module))
					 {
						array_push($menuarray, $menuitem);
					 }
				}
				else
				 {	
					
					if ($admin->hasAccessTo($module))
					{
						if (($module!="manageaccounts")&&($module!="managepermission")&&($module!=="aaaaaaa")&&($module!=="accounting"))
						{
						array_push($menuarray, $menuitem);
						}
					}
						//var_dump($menuitem);
					 
				 }
			}
			if (count($menuarray) > 0)
			{
				array_push($menu, array("title" => $category['title'], "image" => $category['image'], 'items' => $menuarray));
			}
		}
		//add the logout 
		$rdvlist=new Rdvlist();
		
		$view = new View("menu_adminon.tpl");
		$view->assign("menu", $menu);
		$view->assign("rdv_list", $rdvlist->getRdvLists());
		return $view->getString();
	}
	
	
	
	
	
	
	function menucommercial()
	{
		      $rendevou = $_SESSION['id_rendevou'];
	         usingModel("Rendezvou");
			$rendezvou = new Rendezvou();
		    $rendezvou->get($_SESSION['id_rendevou']);
		   $id=$rendezvou->commercial_id;
		$_SESSION['commercial_id'] = $id;
		$menu_items = array(
			array(
				"items"	=> array(
					
			"&nbsp;'<br/>' "=>		array('<B style="color:#FFFFFF">'."&nbsp;".'</B>'),
			

		
	"managemember"=>	array('<B style="color:#FFFFFF">'."Retour".'</B>'			, Dispatcher::getPageUrl("manageproducts")),
	
				"&nbsp;'<br/>' "=>		array('<B style="color:#FFFFFF">'."&nbsp;".'</B>'),
						"&nbsp;'<br/>' "=>		array('<B style="color:#FFFFFF">'."&nbsp;".'</B>'),
			
	"managegaleriephoto"=>	array('<B style="color:#FFFFFF">'."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Suivi Clients".'</B>'			, Dispatcher::getPageUrl("manageproducts", "action=listrend&id=".$this->control->getRequest("commercial_id"))),
	
		
	
	"managenewprofil"=>	array('<B style="color:#FFFFFF">'."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Nouveau Client".'</B>'			, Dispatcher::getPageUrl("managesettings", "action=edit&commercial_id=".$this->control->getRequest("commercial_id"))),
	
		"adminlogin"=>array('<B >'."D&eacute;connexion".'</B>' , Dispatcher::getPageUrl("adminlogin", "action=logout")),
	
	
	
	
		"&nbsp;'<br/>'"=>		array('<B style="color:#FFFFFF">'."&nbsp;".'</B>')
						
				)
			)
		);
		usingModel("Admin");		
		
		$admin = new Admin();
		
		$admin->get($_SESSION['uid']);
		
		//filter the menu showing only the controllers for which the admin has access to 
		$menu = array();
		foreach ($menu_items as $category)
		{
			$count = 0;
			$menuarray = array();
			foreach ($category['items'] as $module => $menuitem)
			{
				
					
				if($admin->user_type==1)
				{
					if ($admin->hasAccessTo($module))
					 {
						array_push($menuarray, $menuitem);
					 }
				}
				else
				 {
			
					if ($module!="managemember")
					 {
						array_push($menuarray, $menuitem);
					 }
				 }
				
				
				
			}
			if (count($menuarray) > 0)
			{
				array_push($menu, array("title" => $category['title'], "image" => $category['image'], 'items' => $menuarray));
			}
		}
		//add the logout 
		
		$view = new View("menucommercial.tpl");
		$view->assign("menu", $menu);
		return $view->getString();
	}
	function menu_membre()
	{
		if($this->control->getRequest("commercial_id"))
		{
			$menu_items = array(
			array(
				"items"	=> array(
					
			"&nbsp;'<br/>' "=>		array('<B style="color:#FFFFFF">'."&nbsp;".'</B>'),
			

		
	"managemember"=>	array('<B style="color:#FFFFFF">'."Retour".'</B>'			, Dispatcher::getPageUrl("manageproducts")),
	
				"&nbsp;'<br/>' "=>		array('<B style="color:#FFFFFF">'."&nbsp;".'</B>'),
						"&nbsp;'<br/>' "=>		array('<B style="color:#FFFFFF">'."&nbsp;".'</B>'),
			
	"managegaleriephoto"=>	array('<B style="color:#FFFFFF">'."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Suivi Clients".'</B>'			, Dispatcher::getPageUrl("manageproducts", "action=listrend&id=".$this->control->getRequest("commercial_id")."&commercial_id=".$this->control->getRequest("commercial_id"))),
	
		
	
	"managenewprofil"=>	array('<B style="color:#FFFFFF">'."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Nouveau Client".'</B>'			, Dispatcher::getPageUrl("managesettings", "action=edit&commercial_id=".$this->control->getRequest("commercial_id"))),
	
		"adminlogin"=>array('<B >'."D&eacute;connexion".'</B>' , Dispatcher::getPageUrl("adminlogin", "action=logout")),
	
	
	
	
		"&nbsp;'<br/>'"=>		array('<B style="color:#FFFFFF">'."&nbsp;".'</B>')
						
				)
			)
		);}
		else
		{
		$menu_items = array(
			array(
				"items"	=> array(
					
			"&nbsp;'<br/>' "=>		array('<B style="color:#FFFFFF">'."&nbsp;".'</B>'),
			

		
	"managemember"=>	array('<B style="color:#FFFFFF">'."Retour".'</B>'			, Dispatcher::getPageUrl("manageproducts")),
	
				"&nbsp;'<br/>' "=>		array('<B style="color:#FFFFFF">'."&nbsp;".'</B>'),
						"&nbsp;'<br/>' "=>		array('<B style="color:#FFFFFF">'."&nbsp;".'</B>'),
			
	"managegaleriephoto"=>	array('<B style="color:#FFFFFF">'."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Suivi Clients".'</B>'			, Dispatcher::getPageUrl("manageproducts", "action=listrend&id=".$this->control->getRequest("id")."&commercial_id=".$this->control->getRequest("id"))),
	
		
	
	"managenewprofil"=>	array('<B style="color:#FFFFFF">'."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Nouveau Client".'</B>'			, Dispatcher::getPageUrl("managesettings", "action=edit&commercial_id=".$this->control->getRequest("id"))),
	
		"adminlogin"=>array('<B >'."D&eacute;connexion".'</B>' , Dispatcher::getPageUrl("adminlogin", "action=logout")),
	
	
	
	
		"&nbsp;'<br/>'"=>		array('<B style="color:#FFFFFF">'."&nbsp;".'</B>')
						
				)
			)
		);
		
		}
		usingModel("Admin");		
		
		$admin = new Admin();
		
		$admin->get($_SESSION['uid']);
		
		//filter the menu showing only the controllers for which the admin has access to 
		$menu = array();
		foreach ($menu_items as $category)
		{
			$count = 0;
			$menuarray = array();
			foreach ($category['items'] as $module => $menuitem)
			{
				
					
				if($admin->user_type==1)
				{
					if ($admin->hasAccessTo($module))
					 {
						array_push($menuarray, $menuitem);
					 }
				}
				else
				 {
			
					if ($module!="managemember")
					 {
						array_push($menuarray, $menuitem);
					 }
				 }
				
				
				
			}
			if (count($menuarray) > 0)
			{
				array_push($menu, array("title" => $category['title'], "image" => $category['image'], 'items' => $menuarray));
			}
		}
		//add the logout 
	
		
		$view = new View("menu_membre.tpl");
		$view->assign("menu", $menu);
		$view->assign("commercial_id", $this->control->getRequest("commercial_id"));
		$view->assign("type", $admin->user_type);
		return $view->getString();
	}
	function bienvenue()
	{
	     usingModel("Admin");		
		if (Dispatcher::isUserType("admin"))
		
			$admin_logged = (bool)Dispatcher::isUserType("admin", true);
		
			
			
		$admin = new Admin();
		
		$admin->get($_SESSION['uid']);
		
	     $view = new View("bienvenue.tpl");
			$view->assign("admin", $admin);
			$view->assign("admin_logged", $admin_logged);

		return $view->getString();
	}
}
?>
