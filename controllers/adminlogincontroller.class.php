<?php
	/**
	 * This is the controller responsible for the login process in the admin part 
	 *
	 */
	/*error_reporting(E_ALL); 
ini_set("display_errors", 1);*/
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
			usingModel("Facture_nextnumber");
			usingModel("Historique");
			$next = new Facture_nextnumber();
			$historique=new Historique();
			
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
			//$_SESSION['gerant_now']="-1";
			//var_dump($ad_groups);
			$date = date("Y-m-d");
			$date_begin = date( "Y-m-d", time() + 1 * 24 * 60 * 60 );
			$date_endweek = date( "Y-m-d", time() - 1 * 24 * 60 * 60 );
			$date_week = date( "Y-m-d", time() + 7 * 24 * 60 * 60 );
			$date_a_week = date( "Y-m-d", time() - 7 * 24 * 60 * 60 );
			$date_month = date( "Y-m-d", time() + 30 * 24 * 60 * 60 ); 
			$date_last_week = date( "Y-m-d", time() - 30 * 24 * 60 * 60 );
			$where="";
			$where2="";
			$whereAdmin="";
			$_SESSION['gerant_now']=$this->control->getRequest("gerant_now")?$this->control->getRequest("gerant_now"):$_SESSION['gerant_now'];
			//echo $this->control->getRequest("gerant_now");exit;
				if($this->control->getRequest("gerant"))
				{
					$where.=" and rendezvous.admin=".$this->control->getRequest("gerant");
					
				}
				 if($_SESSION['gerant_now'] && $_SESSION['gerant_now']!="-1")
				{
					
					$where.=" and rendezvous.admin=".$_SESSION['gerant_now'];
					$where2.=" and (".$_SESSION['gerant_now']." in (select relanced_by1 from relanced_bies where relanced_bies.rdv=rendezvous.id ))";
					//$where2.=" and rendezvous.admin=".$this->control->getRequest("gerant_now");
					$whereAdmin.="and historiques.admin=".$_SESSION['gerant_now'];
				}
				 if($admin->user_type!=1)
				{
				
				$whereAdmin.=" and historiques.admin=".$_SESSION['uid'];
				}
			$relancesToday= $relance->relanceToday($date,$ad_groups,$where2);
			$Notrelanced=$notrelanced->relanceXDay($date_last_week, $date_endweek,$ad_groups,$where2 );
			$relancesWeek = $relanceweek->relanceXDay($date_begin, $date_week,$ad_groups,$where2 );
			
			
			$relancesRdvToday= $relance->relanceRdvToday($date,$ad_groups,$where);
			$NotrelancedRdv=$notrelanced->relanceRdvXDay($date_last_week, $date_endweek,$ad_groups,$where );
			$relancesRdvWeek = $relanceweek->relanceRdvXDay( $date_a_week,$date_endweek,$ad_groups,$where );
			
			$editedrdvToday=$historique->editedrdvToday($date,$whereAdmin);
			$editedrdvWeek=$historique->editedrdvXday( $date_a_week,$date_endweek,$whereAdmin );
			$editedrdvMonth=$historique->editedrdvXday( $date_last_week,$date_endweek,$whereAdmin );
			
			
			$commentedrdvToday=$historique->commentedrdvToday($date,$whereAdmin);
			$commentedrdvWeek=$historique->commentedrdvXday( $date_a_week,$date_endweek,$whereAdmin );
			$commentedrdvMonth=$historique->commentedrdvXday( $date_last_week,$date_endweek,$whereAdmin );
			
			
			$createddevisToday=$historique->createddevisToday($date,$whereAdmin);
			$createddevisWeek=$historique->createddevisXday( $date_a_week,$date_endweek,$whereAdmin );
			$createddevisMonth=$historique->createddevisXday( $date_last_week,$date_endweek,$whereAdmin );
			
			$updateddevisToday=$historique->updateddevisToday($date,$whereAdmin);
			$updateddevisWeek=$historique->updateddevisXday( $date_a_week,$date_endweek,$whereAdmin );
			$updateddevisMonth=$historique->updateddevisXday( $date_last_week,$date_endweek,$whereAdmin );
			$deleteddevisToday=$historique->deleteddevisToday($date,$whereAdmin);
			$deleteddevisWeek=$historique->deleteddevisXday( $date_a_week,$date_endweek,$whereAdmin );
			$deleteddevisMonth=$historique->deleteddevisXday( $date_last_week,$date_endweek,$whereAdmin );
			
			
			$createdinvoiceToday=$historique->createdinvoiceToday($date,$whereAdmin);
			$createdinvoiceWeek=$historique->createdinvoiceXday( $date_a_week,$date_endweek,$whereAdmin );
			$createdinvoiceMonth=$historique->createdinvoiceXday( $date_last_week,$date_endweek,$whereAdmin );
			
			$updatedinvoiceToday=$historique->updatedinvoiceToday($date,$whereAdmin);
			$updatedinvoiceWeek=$historique->updatedinvoiceXday( $date_a_week,$date_endweek,$whereAdmin );
			$updatedinvoiceMonth=$historique->updatedinvoiceXday( $date_last_week,$date_endweek,$whereAdmin );
			
			$deletedinvoiceToday=$historique->deletedinvoiceToday($date,$whereAdmin);
			$deletedinvoiceWeek=$historique->deletedinvoiceXday( $date_a_week,$date_endweek,$whereAdmin );
			$deletedinvoiceMonth=$historique->deletedinvoiceXday( $date_last_week,$date_endweek,$whereAdmin );
			
			$sendedfilesToday=$historique->sendedfilesToday($date,$whereAdmin);
			$sendedfilesWeek=$historique->sendedfilesXday( $date_a_week,$date_endweek,$whereAdmin );
			$sendedfilesMonth=$historique->sendedfilesXday( $date_last_week,$date_endweek,$whereAdmin );
			
			
			$addcontactrdvToday=$historique->addcontactrdvToday($date,$whereAdmin);
			$addcontactrdvWeek=$historique->addcontactrdvXday( $date_a_week,$date_endweek,$whereAdmin );
			$addcontactrdvMonth=$historique->addcontactrdvXday( $date_last_week,$date_endweek,$whereAdmin );
			
			
			$editrelancerdvToday=$historique->editrelancerdvToday($date,$whereAdmin);
			$editrelancerdvWeek=$historique->editrelancerdvXday( $date_a_week,$date_endweek,$whereAdmin );
			$editrelancerdvMonth=$historique->editrelancerdvXday( $date_last_week,$date_endweek,$whereAdmin );
			
			$senddevisToday=$historique->senddevisToday($date,$whereAdmin);
			$senddevisWeek=$historique->senddevisXday( $date_a_week,$date_endweek,$whereAdmin );
			$senddevisMonth=$historique->senddevisXday( $date_last_week,$date_endweek,$whereAdmin );
			
			$sendfactureToday=$historique->sendinvoiceToday($date,$whereAdmin);
			$sendfactureWeek=$historique->senddinvoiceXday( $date_a_week,$date_endweek,$whereAdmin );
			$sendfactureMonth=$historique->senddinvoiceXday( $date_last_week,$date_endweek,$whereAdmin );
			
			$deplacement = new Rendezvou();
			
			$deplacementTOday=$deplacement->getListDeplacementToDay($date);
			$deplacementWeek=$deplacement->getListDeplacementXDay($date_begin,$date_week );
			$deplacementMonth=$deplacement->getListDeplacementXDay($date_begin,$date_month);
			//$relancesMonth=$relancemonth->relanceXDay($date_begin, $date_month,$ad_groups);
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
			$admins=$admin->getAdmins();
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
			$next->is_current=1;
			$next->findfirst();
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
			
			$view->assign("editedrdvToday",$editedrdvToday);
			$view->assign("editedrdvWeek",$editedrdvWeek );
			$view->assign("editedrdvMonth",$editedrdvMonth);
			$view->assign("commentedrdvToday",$commentedrdvToday);
			$view->assign("commentedrdvWeek",$commentedrdvWeek );
			$view->assign("commentedrdvMonth",$commentedrdvMonth);
			$view->assign("createddevisToday",$createddevisToday);
			$view->assign("createddevisWeek",$createddevisWeek );
			$view->assign("createddevisMonth",$createddevisMonth);
			$view->assign("updateddevisToday",$updateddevisToday);
			$view->assign("updateddevisWeek",$updateddevisWeek );
			$view->assign("updateddevisMonth",$updateddevisMonth);
			
			$view->assign("deleteddevisToday",$deleteddevisToday);
			$view->assign("deleteddevisWeek",$deleteddevisWeek );
			$view->assign("deleteddevisMonth",$deleteddevisMonth);
			$view->assign("createdinvoiceToday",$createdinvoiceToday);
			$view->assign("createdinvoiceWeek",$createdinvoiceWeek );
			$view->assign("createdinvoiceMonth",$createdinvoiceMonth);
			
			$view->assign("updatedinvoiceToday",$updatedinvoiceToday);
			$view->assign("updatedinvoiceWeek",$updatedinvoiceWeek );
			$view->assign("updatedinvoiceMonth",$updatedinvoiceMonth);
			$view->assign("deletedinvoiceToday",$deletedinvoiceToday);
			$view->assign("deletedinvoiceWeek",$deletedinvoiceWeek );
			$view->assign("deletedinvoiceMonth",$deletedinvoiceMonth);
			$view->assign("sendedfilesToday",$sendedfilesToday);
			$view->assign("sendedfilesWeek",$sendedfilesWeek );
			$view->assign("sendedfilesMonth",$sendedfilesMonth);
			$view->assign("NotrelancedRdv", $NotrelancedRdv);
			$view->assign("relancesRdvToday", $relancesRdvToday);
			$view->assign("relancesRdvWeek", $relancesRdvWeek);
			$view->assign("addcontactrdvToday",$addcontactrdvToday);
			$view->assign("addcontactrdvWeek",$addcontactrdvWeek);
			$view->assign("addcontactrdvMonth",$addcontactrdvMonth);
			$view->assign("editrelancerdvToday",$editrelancerdvToday);
			$view->assign("editrelancerdvWeek",$editrelancerdvWeek);
			$view->assign("editrelancerdvMonth",$editrelancerdvMonth);
			$view->assign("sendfactureToday",$sendfactureToday);
			$view->assign("sendfactureWeek",$sendfactureWeek);
			$view->assign("sendfactureMonth",$sendfactureMonth);
			$view->assign("senddevisToday",$senddevisToday);
			$view->assign("senddevisWeek",$senddevisWeek);
			$view->assign("senddevisMonth",$senddevisMonth);
			$view->assign("deplacementTOday",$deplacementTOday);
			$view->assign("deplacementWeek",$deplacementWeek);
			$view->assign("deplacementMonth",$deplacementMonth);

		//	$view->assign("relancesMonth", $relancesMonth);
			$view->assign("date", HTML::generateDateSelector("date", unformatdate($rendezvou->dateadded)));
			$view->assign("dateselectorjs", HTML::generateDateSelectorJS());
			$view->assign("groups", $listGroup);
			$view->assign("admin", $admin);
			$view->assign("admins", $admins);
			$view->assign("gerant_now", $_SESSION['gerant_now']);
			$view->assign("gerant", $this->control->getRequest("gerant"));
			$view->assign("next", $next);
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