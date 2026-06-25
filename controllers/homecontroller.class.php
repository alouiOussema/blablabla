<?php



/**

 * This controller is responsible for displaying the home page, register page, login page 

 *

 */

class HomeController extends BaseController 

{

	var $default_op="form";//default method that will be called if no parameter was specified

		var $mastertemplate = 'adminindexon.tpl'; //mastertemplate used

		

		/**

		 * common operations for all actions of the controller should be put here (it is called automaticaly)

		 */

		function defaults()

		{	

			//load the menu
if($_SESSION['uid']){
			usingController("MenuController");

			$menu = new MenuController("adminmenu");

			$this->setMasterVar("menu", $menu->dispatch());

			$bienvenue = new MenuController("bienvenue");

			$this->setMasterVar("bienvenue", $bienvenue->dispatch());

			
}
			

			

		}

		

		/**

		 * Class Contructor

		 * @param string $op - what action will be executed

		 */

		function AdminloginController($op) 

		{

			parent::BaseController($op);

		}

		

		/**

		 * Display the login form

		 */

		function form() 

		{			
		if($_SESSION['uid'])
		{
				Dispatcher::sendTo1("adminlogin", "action=postlogin");
			}

			else
			{
				$view = new View();
				return $view->getString();
			}
	
		}

		

		/**

		 * Process the login form

		 */

		function process()

		{

			usingModel("Admin");

			$admin = new Admin();

			$admin->username = $this->control->getRequest("user");

			$admin->pass = $this->control->getRequest("pass");

			if ($admin->findFirst())

			{//the login was successfull

				$_SESSION['uid'] = $admin->id;

				$_SESSION['category'] = "0";

				if($admin->user_type!=1)

				{

				    $_SESSION['id_membre']=$admin->id;

					 $_SESSION['is_membre']=1;

					 

				Dispatcher::sendTo1("manageproducts", "action=edit&id=$admin->id");	

				}

				

			   

				Dispatcher::sendTo1("adminlogin", "action=postlogin");

			}

			else 

			{//login failed - send back with error

				Dispatcher::sendTo1("adminlogin", "err=1");

			}

		}

		

		/**

		 * Show message after login

		 */

		function postlogin()

		{

			if (!Dispatcher::isUserType("admin"))

			{

				Dispatcher::sendTo1("adminlogin");

			}
		/*	if (!$_SESSION['uid'])

			{

				Dispatcher::sendTo1("adminlogin");

			}*/
			$view = new View('adminlogin/postlogin.tpl');

			return $view->getString();

		}

		

		/**

		 * Logout

		 */

		function logout()

		{

			session_destroy();

			Dispatcher::sendTo1("adminlogin");

		}

		



}

?>

