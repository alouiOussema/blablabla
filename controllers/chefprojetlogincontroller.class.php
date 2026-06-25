<?php
	/**
	 * This is the controller responsible for the login process in the admin part 
	 *
	 */
	
	class ChefprojetloginController extends BaseController
	{
		var $default_op="form";//default method that will be called if no parameter was specified
		var $mastertemplate = 'adminindexonchef.tpl'; //mastertemplate used
		
		/**
		 * common operations for all actions of the controller should be put here (it is called automaticaly)
		 */
				function defaults()
				{	
					 usingController("MenuController");
					 $chefmenu = new MenuController("chefmenu");
					 $this->setMasterVar("chefmenu", $chefmenu->dispatch());
					 $bienvenuechef = new MenuController("bienvenuechef");
					 $this->setMasterVar("bienvenuechef", $bienvenuechef->dispatch());
				}
		
		/**
		 * Class Contructor
		 * @param string $op - what action will be executed
		 */
					function ChefprojetloginController($op) 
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
			 usingModel("Chef_projet");
			$chef_projet = new Chef_projet();
			$chef_projet->username = $this->control->getRequest("user");
			$chef_projet->pass = $this->control->getRequest("pass");
			if ($chef_projet->findFirst())
			{	
				$_SESSION['chefid'] = $chef_projet->id;
				$_SESSION['category'] = "0";
				Dispatcher::sendTo("chefprojetlogin", "action=postlogin");
			}
			else 
			{
				Dispatcher::sendTo("chefprojetlogin", "err=1");
			}
		}
		
		/**
		 * Show message after login
		 */
		function postlogin()
		{
			if (!Dispatcher::isUserType("chef"))
			{
				Dispatcher::sendTo1("chefprojetlogin");
			}
			$view = new View();
			return $view->getString();
		}
		
		/**
		 * Logout
		 */
		function logout()
		{
			session_destroy();
			Dispatcher::sendTo1("chefprojetlogin");
		}
		
	}
?>