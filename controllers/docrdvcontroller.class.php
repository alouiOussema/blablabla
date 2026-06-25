<?php
	/**
	 * This controller is responsible for managing clients in the admin
	 *
	 */
	class DocrdvController extends BaseController
	{
		var $default_op="listing";//default method that will be called if no parameter was specified
		var $mastertemplate = 'adminindexon.tpl';//mastertemplate used
		
		/**
		 * Class Contructor
		 * @param string $op - what action will be executed
		 */
		function DocrdvController($op) 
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
			$bienvenue = new MenuController("bienvenue");
			$this->setMasterVar("bienvenue", $bienvenue->dispatch());
				$menu_membre = new MenuController("menu_membre");
				$menucommercial = new MenuController("menucommercial");
				$this->setMasterVar("menucommercial", $menucommercial->dispatch());				
			$action=$this->control->getRequest('action');
			if(($action=='edit')||($action=='editimages')||($action=='editmedia')||($action=='editimagescarrousel'))
			$this->setMasterVar("menu", $menu_membre->dispatch());
			else
			$this->setMasterVar("menu", $menu->dispatch());
		}
		
		/**
		 * List the clients
		 */
		function listing() 
		{
			if(!$this->control->getRequest("id"))
			Dispatcher::sendTo("managesettings", "doc=nul");
			else
			{
				usingModel("Rendezvou");
			usingClass("Grid");
			
			
			$product = new Rendezvou();
			//$commercials = $product->getArray();
			
		
			/*if ($this->control->getRequest("search"))
			{
				$product->search = $this->control->getRequest("search");
			}*/
			$grid = new Grid($product);
		
			$grid->setFields(array(
			    "id"=>"id",
				"name"=>"name",
				"Titre du documebt"=>"title"
				
			));
			
			//$grid->addModifier("vue","afficherzero", "true");
			//$grid->addModifier("nombre_locations","afficherzero", "true");
			//$grid->addModifier("location","affichernbrlocation", "true");
	     $grid->addColumnLink("name", Dispatcher::getPageUrl("docrdv", "action=edit"));
			$grid->setDelegate("getListdocrdv");
			$grid->addEditField(Dispatcher::getPageUrl('docrdv', 'action=edit&id_rdv='.$_GET['id']), "Editer", "images/edit.gif", "Ajouter", "images/add.gif");
			$grid->addDeleteField(Dispatcher::getPageUrl('docrdv', 'action=delete'), "Supprimer", "images/delete_ico.jpg", "Supprimer ce document ?");
			$grid->setEmptyMessage("Aucun document à afficher");
			//$category = new Category();
	
			$view = new View();
			//$view->assign("categories", $category->getFormattedList());
		    $view->assign("commercials", $commercials);
			$view->assign("list", $grid->compile());
			return $view->getString();
		}
		
		
			}
			
			
			
		function edit() 
		{
		 usingModel("Rendezvou");
			usingClass("HTML");
			
			
			
			
			
		
			
		$prod1 = new Rendezvou();
			//$rendezvous = $rendezvou->getArray();
			
			if(isset($_GET['id']))
			{
				$prod = $prod1->getdocrdvbyid();	
			
		
			$view = new View();
			
			$view->assign("prod", $prod);
			//$view->assign("commercial_id", $this->control->getRequest("id"));	
			$view->assign("editor", HTML::generateTinyMCE());
			$view->assign("updateur4", Dispatcher::getPageUrl("managesettings", "action=ajaxedit"));
			$view->assign("name", $prod[0]["name"]?$prod[0]["name"]:'');
			$view->assign("date", HTML::generateDateSelector("date", unformatdate($prod->dateadded?$prod->dateadded:date("Y-m-d"))));
			$view->assign("dateselectorjs", HTML::generateDateSelectorJS());
			$view->assign("title", $prod[0]["title"]?$prod[0]["title"]:'');
			$view->assign("id", $prod[0]["id"]?$prod[0]["id"]:'');
			$view->assign("id_rdv", $prod[0]["id_rdv"]?$prod[0]["id_rdv"]:'');
			 
			}
			else
			$view = new View();
			 return $view->getString();
		}
		
		
		
		
				function doedit() 
		{
		   
			usingModel("Admin");
			usingModel("Rendezvou");
			$product = new Rendezvou();
		   
		   if(isset($_GET['id']))
			{
				$this->control->matchRequest($product, array("id", "name", "id_rdv", "dateadded"));
			
		
			if ($filename = uploadFile("title".$product->title, "docrdv/"))
			{
				$product->title = $filename;
			}
			
			
		
				$product->dateadded =substr($this->control->getRequest("date"),6,4).'-'.substr($this->control->getRequest("date"),3,2).'-'.substr($this->control->getRequest("date"),0,2);
				
	
			
			$id = $product->savedocrdv($filename);
			
			}
			else
			{
				$this->control->matchRequest($product, array("id", "name", "id_rdv", "dateadded"));
			
		
			if ($filename = uploadFile("title".$product->title, "docrdv/"))
			{
				$product->title = $filename;
			}
			
			
		
				$product->dateadded =substr($this->control->getRequest("date"),6,4).'-'.substr($this->control->getRequest("date"),3,2).'-'.substr($this->control->getRequest("date"),0,2);
				
	
			
			$id = $product->savenewdocrdv($filename);
			}
			
			
            
			Dispatcher::sendTo("docrdv");
		}
		
		
		function delete() 
		{
		//
			usingModel("Rendezvou");
			
			usingModel("Admin");
			
			$product = new Rendezvou();
			
			$product->deletedocrdvbyid($_GET['id']);
		//	$product->save();
			
			Dispatcher::sendTo("docrdv");
		}
		
	}
?>