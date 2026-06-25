<?php

/**
 * This controller is responsible with managing the email templates from the admin
 *
 */
class ManagemailsController extends BaseController 
{
	var $default_op = 'listing';//default method that will be called if no parameter was specified
	var $mastertemplate = 'adminindexon.tpl';//mastertemplate used
	
	/**
	 * Class Contructor
	 * @param string $op - what action will be executed
	 */
	function ManagemailsController($op)
	{
		parent::BaseController($op);
	}
	
	/**
	 * common operations for all actions of the controller should be put here (it is called automaticaly)
	 */
	function defaults()
	{//load menu in evey method
		usingController("MenuController");
		$menu = new MenuController("adminmenu");
		$this->setMasterVar("menu", $menu->dispatch());
		$bienvenue = new MenuController("bienvenue");
			$this->setMasterVar("bienvenue", $bienvenue->dispatch());
			$menu_membre = new MenuController("menu_membre");
			$this->setMasterVar("menu_membre", $menu_membre->dispatch());
	}
	
	/**
	 * List the templates
	 */
	function listing()
	{
		usingModel("Mail_template");
		usingClass("Grid");
		$grid = new Grid(new Mail_template());
		$grid->setFields(array(
			"Template" =>	"title"
		));
		$grid->addColumnLink("title", Dispatcher::getPageUrl("managemails", "action=edit"));
		$grid->addEditField(Dispatcher::getPageUrl("managemails","action=edit"), "Editer", "images/edit.gif");
		//$grid->surpressAdd();
		$view = new View();
		$view->assign("list", $grid->compile());
		return $view->getString();
	}
	
	/**
	 * Show form to edit a template
	 */
	function edit()
	{
		usingClass("HTML");
		usingModel("Mail_template");
		 usingModel("Permission_map");
			usingModel("Controller_fubctionsmap");
			$permission=new Permission_map();
			$function=new Controller_fubctionsmap();
			$function_id=$function->getFunctionID("edit",23);
			if(!$permission->hasAccessTo($function_id,$_SESSION['uid'] ))
			{	//echo "permission denied";
					$view = new View("access_denied.tpl");	
					return $view->getString();
			}
		$mailtpl = new Mail_template();
		$mailtpl->get($this->control->getRequest("id"));
		usingModel("Groupe");
		usingModel("Admins_groupe");
		$groupe = new Groupe();
		$listGroup=$groupe->getarray();
		$admin_group=new Admins_groupe();	
		if($_SESSION['uid'])
		   foreach ($listGroup as &$cat)
			{
		   
			$cat["selected"] = $admin_group->hasGroup($_SESSION['uid'] ,$cat["id"]);
					
		   }
		usingModel("Mail_types");
		$mail_types = new Mail_types();
		$types=$mail_types->getarray();
		$view = new View();
		$view->assign("mailtpl", $mailtpl);
		$view->assign("groupes", $listGroup);
		$view->assign("types", $types);
		$view->assign("editor", HTML::generateTinyMCE());
		return $view->getString();
	}
	
	/**
	 * Process the form 
	 */
	function doedit()
	{
		usingModel("Mail_template");
		$mailtpl = new Mail_template();
		$mailtpl->get($this->control->getRequest("id"));
		$mailtpl->subject = $this->control->getRequest("subject");
		$mailtpl->type = $this->control->getRequest("type");
		$mailtpl->title = $this->control->getRequest("title");
		$mailtpl->groupe = $this->control->getRequest("groupe");
		$mailtpl->content = str_replace("../","", $this->control->getRequest("content1"));
		
		$mailtpl->save();
//		Dispatcher::sendTo("managemails", "action=edit&id=".$mailtpl->id."&saved=1");
		Dispatcher::sendTo("managemails");
	}
}
?>