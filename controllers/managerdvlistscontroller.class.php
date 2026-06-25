<?php
	/**
	 * This controller is responsible with managing the admin accounts
	 *
	 */
	class ManagerdvlistsController extends BaseController
	{
		var $default_op="listing";//default method that will be called if no parameter was specified
		var $mastertemplate = 'adminindexon.tpl';//mastertemplate used
		
		/**
		 * Class Contructor
		 * @param string $op - what action will be executed
		 */
		function ManagerdvlistsController($op) 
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
		}
		function listing() 
		{
		$urlretourbtn=$_SESSION['admincontinue'] ;
			usingModel("Rdvlist");
			usingClass("Grid");
			$rdvlist = new Rdvlist();
			$rdvlist->get($this->control->getRequest("id"));
					$grid = new Grid($rdvlist);
			$grid->setFields(array(
				"Nom" => "name",
				"Active"	=> "enabled"
			));
			
			$urlretour="index.php?op=managerdvlists";
		$_SESSION['admincontinue']=$urlretour;
			$grid->addModifier("enabled", "makeYesNo", true);
		
			$grid->setDelegate("getList");	//print "dd";exit;
	//		$grid->addColumn("Envoyer Via email", Dispatcher::getPageUrl("managerdvlists", "action=sendwithmail"), "Email", "images/adp_email.png");
			$grid->addEditField(Dispatcher::getPageUrl("managerdvlists", "action=edit"), "Editer", "images/edit.gif", "Ajouter", "images/add.gif");
			$grid->addDeleteField(Dispatcher::getPageUrl("managerdvlists", "action=delete&return=".$this->control->getBase64return()), "Effacer", "images/delete.png", "Supprimer cette liste ?");
			$grid->addColumn("les Clients ", Dispatcher::getPageUrl("managerdvlists", "action=listingcv"), "les clients", "images/view.gif");
			$grid->addColumn("Activer/D&egrave;sactiver", Dispatcher::getPageUrl("managerdvlists", "action=enabledisable&return=".$this->control->getBase64return()), "Activer/Desactiver", "images/tick.png");
			$grid->setEmptyMessage("Pas des listes");
			$grid->addColumnLink("name", Dispatcher::getPageUrl("managerdvlists", "action=edit"));
			$view = new View();
			$view->assign("list", $grid->compile());
			$view->assign("urlretourbtn",$urlretourbtn);
			return $view->getString();
		}
		
				function listingcv() 
		{
			usingModel("Rendezvou");
			usingClass("Grid");
			usingClass("HTML");
			$rendezvou = new Rendezvou();
			$grid = new Grid($rendezvou);
		
			$grid->setFields(array(
			    "Réf"=>"id",
					"Date"=>"date",
					"Etat"=>"status",
					
					"Société"=>"identite",
					"Nom du client"=>"name_respensable"
					
			));
		   
			//$grid->addModifier("logo","afficherimage", "true");
			$grid->addColumnLink("name", Dispatcher::getPageUrl("managesettings", "action=edit"));
			if (isset($_POST['ref']))
			{ 
				if($this->control->getRequest("date"))
				{
					$date = explode("-",$this->control->getRequest("date"));
					$date1 = $date[2]."-".$date[1]."-".$date[0];
				}
				else
				{
					$date1 = "";
				}
				if($this->control->getRequest("ref"))
				$grid->addCondition('rendezvous.id  = "'.$this->control->getRequest("ref").'"');
				if($this->control->getRequest("date"))
				$grid->addCondition('rendezvous.dateadded = "'.$date1.'"');
				if($this->control->getRequest("client"))
				$grid->addCondition('rendezvous.identite  like "%'.$this->control->getRequest("client").'%"');
				
			}
			$grid->addCondition('rdv_list_maps.list="'.addslashes($this->control->getRequest("id")).'"');
		     $grid->setDelegate("getListcv");
		
			$grid->addColumn("Visualiser", Dispatcher::getPageUrl("managesettings", "action=view"), "Visualiser", "images/adp_eye.png");
			
				$grid->addColumn("Commenter", Dispatcher::getPageUrl("managesettings", "action=addnote"), "commentaires", "images/contacte.png","makeYesNo","images/adp_comment.png");
					$grid->addColumn("Envoyer email", Dispatcher::getPageUrl("managesettings", "action=sendmail"), "Email", "images/adp_email.png");
					//	$grid->addColumn("Imprimer", Dispatcher::getPageUrl("managesettings", "action=printcv"), "Commenter", "images/awb.png");
			$grid->addEditField(Dispatcher::getPageUrl('managesettings', 'action=edit'), "Editer", "images/edit.gif", "Ajouter", "images/add.gif");
		
			//	$grid->addColumn("Fiche", Dispatcher::getPageUrl("managesettings", "action=view"), "Fiche", "images/view.gif");
		//	$grid->addDeleteField(Dispatcher::getPageUrl('managerdvlists', 'action=deletefromlist&return='.$this->control->getBase64return()), "Supprimer", "images/delete_ico.jpg", "Supprimer ce client ?");
		
		$grid->addDeleteField(Dispatcher::getPageUrl("managerdvlists", "action=deletefromlist&list=".$this->control->getRequest("id")), "Effacer", "images/delete.png", "Supprimer ce client de la liste?");
		
			$grid->setEmptyMessage("Aucun client à afficher");
		//	$grid->surpressAdd();
			$view = new View();
			$view->assign("list", $grid->compile());
			$view->assign("date", HTML::generateDateSelector("date", unformatdate($rendezvou->dateadded)));
			$view->assign("dateselectorjs", HTML::generateDateSelectorJS());
			return $view->getString();
		}
		
		
		function edit() 
		{  $urlretourbtn=$_SESSION['admincontinue'] ;
			usingModel("Rdvlist");
			$rdvlist = new Rdvlist();
			$rdvlist->get($this->control->getRequest("id"));
			$urlretour="index.php?op=managerdvlists&action=edit";
			$urlretour.="&id=".$this->control->getRequest("id");
		   $_SESSION['admincontinue']=$urlretour;
			
			$view = new View();
			$view->assign("rdvlist", $rdvlist);
			$view->assign("urlretourbtn",$urlretourbtn);
			return $view->getString();
		
		
		}
		function deletefromlist()
		{
			usingModel("Permission_map");
			usingModel("Controller_fubctionsmap");
			usingModel("Rdv_list_map");
			$permission=new Permission_map();
			$function=new Controller_fubctionsmap();
			$function_id=$function->getFunctionID("delete",4);
			if(!$permission->hasAccessTo($function_id,$_SESSION['uid'] ))
			{	//echo "permission denied";
					$view = new View("access_denied.tpl");	
					return $view->getString();
			}
			$userlist= new Rdv_list_map();
			$userlist->rdv=$this->control->getRequest("id");
			$userlist->list=$this->control->getRequest("list");
				$userlist->findfirst();
			$userlist->delete();
			Dispatcher::sendTo("managerdvlists","action=listingcv&id=".$this->control->getRequest("list")."&saveddeletefromlist=1");

		}

function delete() 
		{//
		usingModel("Permission_map");
		usingModel("Controller_fubctionsmap");
			usingModel("Rdvlist");
			$rdvlist = new Rdvlist();
			$permission=new Permission_map();
			$function=new Controller_fubctionsmap();
			$function_id=$function->getFunctionID("delete",4);
			if(!$permission->hasAccessTo($function_id,$_SESSION['uid'] ))
			{	//echo "permission denied";
					$view = new View("access_denied.tpl");	
					return $view->getString();
			}
			$rdvlist->get($this->control->getRequest("id"));
			$rdvlist->delete();
			Dispatcher::sendTo("managerdvlists");
		}






		function sendwithmail()
		{   $urlretourbtn=$_SESSION['admincontinue'] ;
            
 
			usingModel("Rdvlist");
			$rdvlist = new Rdvlist();
			$rdvlist->get($this->control->getRequest("id"));
			$urlretour="index.php?op=managerdvlists&action=sendwithmail";
			$urlretour.="&id=".$this->control->getRequest("id");
		   $_SESSION['admincontinue']=$urlretour;
			$view = new View();
		
			$view->assign("user", $rdvlist);
			$view->assign("urlretourbtn",$urlretourbtn);
			return $view->getString();
		}
	
		function dosendwithmail()
		{
			usingModel("User");
			usingClass("HTML");
			usingModel("Resume");
			 usingClass("phpmailer");
			 // usingClass("Fpdf");
		     $mail = new PHPMailer();
		
			usingModel("Rdvlist");
			$rdvlist = new Rdvlist();
			$rdvlist->get($this->control->getRequest("user"));
			$cvs=array();
			$cvs=$rdvlist->getPdfList();
			foreach($cvs as $iduser)
			{
			//var_dump($iduser["id"]);exit;
			$user = new User();
			$user->get($iduser["id"]);
			//var_dump($user);exit;
			//usingController("ClientsController");
			//$ClientsController = new ClientsController("printcvpdf");
			//$ClientsController->control->add("id",$iduser["id"]);
			//$result = $ClientsController->dispatch();
				$resume= new Resume();
			$resume->user=$user->id;
	        $resume->findFirst();
			if($resume->cv1)
			{
				$mail->AddAttachment(C_PATH_PHOTOS."resume/".$resume->cv1);
				if($resume->cv2)
				{
				$mail->AddAttachment(C_PATH_PHOTOS."resume/".$resume->cv2);
					if($resume->cv3)
					{
					$mail->AddAttachment(C_PATH_PHOTOS."resume/".$resume->cv3);
					}
				}
			}
			
			//$filename="ADP-model-".$iduser["id"].".pdf";
			//$pdf=new FPDF();
			//$pdf->AddPage();
	
			//$pdf->SetFont('Arial','',12);
			//$pdf->Write(5,strip_tags($result));
		
			//$pdf->Output("user_files/resumepdf/".$filename,"F");
			//$mail->AddAttachment(C_PATH_PHOTOS."resumepdf/".$filename);
			
			
			$user->reset();
			$resume->reset();
			}
			
			$content=nl2br($this->control->getRequest("content"));
			
			
			$mail->IsHTML(true);// send as HTML
			  $content = $this->control->getRequest("content");
			
					   $mail->From =C_MAIL_REPLY_TO;
		   $mail->FromName = C_MAIL_REPLY_TO;
		   $mail->AddReplyTo =C_MAIL_REPLY_TO;
		   // Définition du sujet/objet
		   
		   $mail->Subject = $this->control->getRequest("subject");
		 
		  
		     $mail->Body =$content;
		 
		   $mail->AddAddress($this->control->getRequest("email"), "");
	
		  
		 
		   $mail->send();
			Dispatcher::sendTo("managerdvlists");
		}
		/**
		 * Process the edit
		 *
		 */
		function doedit() 
		{
			usingModel("Rdvlist");
			$rdvlist = new Rdvlist();
			$rdvlist->get($this->control->getRequest("id"));
			$this->control->matchRequest($rdvlist, array("name"));
			
			$id = $rdvlist->save();
			Dispatcher::sendTo("managerdvlists");
		}
		
		/**
		 * Enable or disable a category
		 *
		 */
		function enabledisable() 
		{
			usingModel("Rdvlist");
			$rdvlist = new Rdvlist();
			$rdvlist->get($this->control->getRequest("id"));
			$rdvlist->enabledisable();
			Redirect(base64_decode($this->control->getRequest("return")));
		}
		
	}
?>