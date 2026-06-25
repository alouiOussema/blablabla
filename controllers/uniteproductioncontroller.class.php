<?php
	/**
	 * This is the controller responsible for the login process in the admin part 
	 *
	 */
	
	class UniteproductionController extends BaseController
	{
		var $default_op="form";//default method that will be called if no parameter was specified
		var $mastertemplate = 'uniteproductionindexon.tpl'; //mastertemplate used
		
		/**
		 * common operations for all actions of the controller should be put here (it is called automaticaly)
		 */
		function defaults()
		{	
		
			 usingController("MenuController");
			$menuuniteproduction = new MenuController("menuuniteproduction");
			$this->setMasterVar("menuuniteproduction", $menuuniteproduction->dispatch());
    	}
		
		/**
		 * Class Contructor
		 * @param string $op - what action will be executed
		 */
		function UniteproductionController($op) 
		{
			parent::BaseController($op);
		}
		
		/**
		 * Display the login form
		 */
		function form() 
		{
			$view = new View();
			return $view->getString();
		}
		
		/**
		 * Process the login form
		 */
		function process()
		{
		
			usingModel("Unite_production");
			$uniteproduction = new Unite_production();
			$uniteproduction->username = $this->control->getRequest("user");
			$uniteproduction->pass = $this->control->getRequest("pass");
			if ($uniteproduction->findFirst())
			{//the login was successfull
				$_SESSION['uniteproductionid'] = $uniteproduction->id; 
				
				$_SESSION['category'] = "0";
			Dispatcher::sendTo1("uniteproduction", "action=postlogin");
			}
			else 
			{//login failed - send back with error
				Dispatcher::sendTo1("uniteproduction", "err=1");
			}
		}
		
		/**
		 * Show message after login
		 */
		function postlogin()
		{
			if (!$_SESSION['uniteproductionid'])
			{
				Dispatcher::sendTo1("uniteproduction");
			}
			$view = new View('uniteproduction/postlogin.tpl');
			return $view->getString();
		}
		
		/**
		 * Logout
		 */
		function logout()
		{
			session_destroy();
			Dispatcher::sendTo1("uniteproduction");
		}
		
	}
?>