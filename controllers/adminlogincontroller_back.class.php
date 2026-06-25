<?php
	/**
	 * This is the controller responsible for the login process in the admin part 
	 *
	 */
	
	class AdminloginController extends BaseController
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
				Dispatcher::sendTo1("adminlogin", "action=postlogin");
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
			if ($admin->findFirst() )
			{//the login was successfull
				$_SESSION['uid'] = $admin->id; 
				$_SESSION['type'] = $admin->user_type;
				$_SESSION['category'] = "0";
				if($admin->user_type!=1)
				{
				     $_SESSION['id_membre']=$admin->user_id;
					 $_SESSION['is_membre']=1;
					 
				      Dispatcher::sendTo1("manageproducts", "action=interfacee&id=$admin->user_id&commercial_id=$admin->user_id");	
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
			usingClass("HTML");
			usingModel("Rendezvou");
			usingModel("Groupe");
			$rendezvou = new Rendezvou();
			$groupe = new Groupe();
			usingModel("Admins_groupe");
			$admin_group=new Admins_groupe();
			//$ad_groups="";
			if (!Dispatcher::isUserType("admin"))
			{
				Dispatcher::sendTo1("adminlogin");
			}
			
			usingModel("Admin");
			usingModel("Private_rdv_access");
			$private=new Private_rdv_access();
			$relance = new Admin();
			$relanceweek = new Admin();
			$relancemonth = new Admin();
			$notrelanced = new Admin();
			$admin=new Admin();
			$admin->get($_SESSION['uid']);
			//$private->hasAccessTo($admin->user_type,$_SESSION['uid']);
			//var_dump($private->hasAccessTo($admin->user_type,$_SESSION['uid']));
			/*if($admin->user_type!=1)
			{*/
				$ad_groups=$admin_group->getAdminGroups($_SESSION['uid']);
			//}
			//var_dump($ad_groups);
			$date = date("Y-m-d");
			$date_begin = date( "Y-m-d", time() + 1 * 24 * 60 * 60 );
			$date_endweek = date( "Y-m-d", time() - 1 * 24 * 60 * 60 );
			$date_week = date( "Y-m-d", time() + 7 * 24 * 60 * 60 );
			$date_month = date( "Y-m-d", time() + 30 * 24 * 60 * 60 ); 
			$date_last_week = date( "Y-m-d", time() - 30 * 24 * 60 * 60 );

			$relancesToday= $relance->relanceToday($date,$ad_groups);
		
			$Notrelanced=$notrelanced->relanceXDay($date_last_week, $date_endweek,$ad_groups );
			$relancesWeek = $relanceweek->relanceXDay($date_begin, $date_week,$ad_groups );
			$relancesMonth=$relancemonth->relanceXDay($date_begin, $date_month,$ad_groups);
/*
			$relancesday = $relance->relanceToday($date,$ad_groups);
			
			$i=0;
				foreach ($relancesday as  $value) {
					
			if($value[3]==$date)
			{
			$relancesToday[$i]["nb_rel"]=1;
			$relancesToday[$i]["id"]=$value[0];
			$relancesToday[$i]["identite"]=$value[1];
			$relancesToday[$i]["groupe"]=$value[10];
			$relancesToday[$i]["name_respensable"]=$value[2];
			$relancesToday[$i]["objectifrelance"]=$value[4];
			$i++;

				}
				if($value[5]==$date)
				{
			$relancesToday[$i]["nb_rel2"]=1;
			$relancesToday[$i]["id"]=$value[0];
			$relancesToday[$i]["identite"]=$value[1];
			$relancesToday[$i]["groupe"]=$value[10];
			$relancesToday[$i]["name_respensable"]=$value[2];
			$relancesToday[$i]["objectifrelance"]=$value[6];
			$i++;
				}
				 if($value[7]==$date){
			$relancesToday[$i]["nb_rel3"]=1;
			$relancesToday[$i]["id"]=$value[0];
			$relancesToday[$i]["identite"]=$value[1];
			$relancesToday[$i]["groupe"]=$value[10];
			$relancesToday[$i]["name_respensable"]=$value[2];
			$relancesToday[$i]["objectifrelance"]=$value[8];
				$i++;
				}

			
			}

			
			$Notrelanc = $notrelanced->relanceXDay($date_last_week, $date_endweek,$ad_groups );
				$m=0;
				foreach ($Notrelanc as  $value) {
					
					
					if($value[3]<=$date_endweek && $value[3]>=$date_last_week)
					{
					$Notrelanced[$m]["id"]=$value[0];
					$Notrelanced[$m]["identite"]=$value[1];
					$Notrelanced[$m]["name_respensable"]=$value[2];
					$Notrelanced[$m]["objectifrelance"]=$value[4];
					$Notrelanced[$m]["daterelance"]=$value[3];
					$m++;

				}
				 if($value[5]<=$date_endweek && $value[5]>=$date_last_week)
				{
				$Notrelanced[$m]["id"]=$value[0];
				$Notrelanced[$m]["identite"]=$value[1];
				$Notrelanced[$m]["name_respensable"]=$value[2];
				$Notrelanced[$m]["objectifrelance"]=$value[6];
				$Notrelanced[$m]["daterelance"]=$value[5];
				$m++;
				}
				if($value[7]<=$date_endweek && $value[7]>=$date_last_week){
				$Notrelanced[$m]["id"]=$value[0];
				$Notrelanced[$m]["identite"]=$value[1];
				$Notrelanced[$m]["name_respensable"]=$value[2];
				$Notrelanced[$m]["objectifrelance"]=$value[8];
				$Notrelanced[$m]["daterelance"]=$value[7];
				$m++;
				
				}
			}

		$relancesWe = $relanceweek->relanceXDay($date_begin, $date_week,$ad_groups );
			$j=0;
				foreach ($relancesWe as  $value) {
					
					
					if($value[3]<=$date_week && $value[3]>=$date_begin)
					{
						$relancesWeek[$j]["id"]=$value[0];
						$relancesWeek[$j]["identite"]=$value[1];
						$relancesWeek[$j]["name_respensable"]=$value[2];
						$relancesWeek[$j]["objectifrelance"]=$value[4];
						$relancesWeek[$j]["daterelance"]=$value[3];
						$j++;

					}
					 if($value[5]<=$date_week && $value[5]>=$date_begin)
					{
						$relancesWeek[$j]["id"]=$value[0];
						$relancesWeek[$j]["identite"]=$value[1];
						$relancesWeek[$j]["name_respensable"]=$value[2];
						$relancesWeek[$j]["objectifrelance"]=$value[6];
						$relancesWeek[$j]["daterelance"]=$value[5];
						$j++;
					}
					if($value[7]<=$date_week && $value[7]>=$date_begin){
						$relancesWeek[$j]["id"]=$value[0];
						$relancesWeek[$j]["identite"]=$value[1];
						$relancesWeek[$j]["name_respensable"]=$value[2];
						$relancesWeek[$j]["objectifrelance"]=$value[8];
						$relancesWeek[$j]["daterelance"]=$value[7];
						$j++;
					
					}
			}


$relancesMon = $relancemonth->relanceXDay($date_begin, $date_month,$ad_groups);
			$k=0;
				foreach ($relancesMon as  $value) {
					
					
					if($value[3]<=$date_month && $value[3]>=$date_begin)
					{
						$relancesMonth[$k]["id"]=$value[0];
						$relancesMonth[$k]["identite"]=$value[1];
						$relancesMonth[$k]["name_respensable"]=$value[2];
						$relancesMonth[$k]["objectifrelance"]=$value[4];
						$relancesMonth[$k]["daterelance"]=$value[3];
						$k++;

					}
					 if($value[5]<=$date_month && $value[5]>=$date_begin)
					{
						$relancesMonth[$k]["id"]=$value[0];
						$relancesMonth[$k]["identite"]=$value[1];
						$relancesMonth[$k]["name_respensable"]=$value[2];
						$relancesMonth[$k]["objectifrelance"]=$value[6];
						$relancesMonth[$k]["daterelance"]=$value[5];
						$k++;
					}
					if($value[7]<=$date_month && $value[7]>=$date_begin){
						$relancesMonth[$k]["id"]=$value[0];
						$relancesMonth[$k]["identite"]=$value[1];
						$relancesMonth[$k]["name_respensable"]=$value[2];
						$relancesMonth[$k]["objectifrelance"]=$value[8];
						$relancesMonth[$k]["daterelance"]=$value[7];
						$k++;
					
					}
			}

  */

			$countnotrelanced = count($Notrelanced);
			$countrelancetoday = count($relancesToday);
			$countrelanceweek = count($relancesWeek);
			$countrelancemonth = count($relancesMonth);
		
			
				$listGroup=$groupe->getarray();
			
			if($_SESSION['uid'])
			   foreach ($listGroup as &$cat)
			    {
			   
			    $cat["selected"] = $admin_group->hasGroup($_SESSION['uid'] ,$cat["id"]);
					    
			   }

			$view = new View('adminlogin/postlogin.tpl');
			$listClient=$rendezvou->getListIdentite($ad_groups);
			   $listRefs=$rendezvou->getListRefs($ad_groups);
			$view->assign("countnotrelanced", $countnotrelanced);
			$view->assign("countrelancetoday", $countrelancetoday);
			$view->assign("countrelanceweek", $countrelanceweek);
			$view->assign("countrelancemonth", $countrelancemonth);
			$view->assign("refs", $listRefs);
			$view->assign("clients", $listClient);
			$view->assign("Notrelanced", $Notrelanced);
			$view->assign("relancesToday", $relancesToday);
			$view->assign("relancesWeek", $relancesWeek);
			$view->assign("relancesMonth", $relancesMonth);
			$view->assign("date", HTML::generateDateSelector("date", unformatdate($rendezvou->dateadded)));
			$view->assign("dateselectorjs", HTML::generateDateSelectorJS());
			$view->assign("groups", $listGroup);
			$view->assign("private", $private->hasAccessTo($admin->user_type,$_SESSION['uid']));

			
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