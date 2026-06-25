<?php
	/**
	 * This controller is responsible for managing clients in the admin
	 *
	 */
	 /*error_reporting(E_ALL); 
ini_set("display_errors", 1);*/
	class ManagesettingsController extends BaseController
	{
		var $default_op="listing";//default method that will be called if no parameter was specified
		var $mastertemplate = 'adminindexon.tpl';//mastertemplate used
		
		/**
		 * Class Contructor
		 * @param string $op - what action will be executed
		 */
		function ManagesettingsController($op) 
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
		/*	if(($action=='edit')||($action=='editimages')||($action=='editmedia')||($action=='editimagescarrousel'))
			$this->setMasterVar("menu", $menu_membre->dispatch());
			else
			*/
			$this->setMasterVar("menu", $menu->dispatch());
			
	        /*			usingModel("Admin");
						$admin=new Admin();
						$admin->get($_SESSION['uid']);
						if(($action=='view')&& $admin->user_type!=0)
                   $this->setMasterVar("menu", $menu_membre->dispatch());*/
	
		}
		
		/**
		 * List the clients
		 */
		function listing() 
		{
			usingModel("Rendezvou");
			usingModel("Groupe");
			
			usingClass("Grid");
			usingClass("HTML");
			usingModel("Admins_groupe");
			usingModel("Admin");
			usingModel("Private_rdv_access");
			$private=new Private_rdv_access();
			$rendezvou = new Rendezvou();
			$groupe = new Groupe();
			$grid = new Grid($rendezvou);
			$admin_group=new Admins_groupe();
			$admin=new Admin();
			$admin->get($_SESSION['uid']);
			
			
			$grid->setFields(array(
			    "Réf"=>"id",
					"Date"=>"dateadded",
					"Date relance 1"=>"daterelance",
					"Date relance 2"=>"date_relance1",
					"Date relance 3"=>"date_relance2",
					"Date mise &agrave; jour"=>"dateupdate",
					"Etat"=>"status",
					"Groupe"=>"groupe",
					
					"Soci&eacute;t&eacute;"=>"identite"
				
					
			));
			$ad_groups=$admin_group->getAdminGroups($_SESSION['uid']);
			if(!$private->hasAccessTo($admin->user_type,$_SESSION['uid']))
			{	//echo "permission denied";
				$grid->addCondition('rendezvous.private=0');
			}
		//  $ad_groups="";
			//$grid->addModifier("logo","afficherimage", "true");
			$grid->addColumnLink("name", Dispatcher::getPageUrl("managesettings", "action=edit"));
			if (isset($_POST['ref']))
			{ 
		
				if($this->control->getRequest("date"))
				{
					$date = explode("/",$this->control->getRequest("date"));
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
			else{
				
				if($admin->user_type==4)
			
				$grid->addCondition('rendezvous.admin='.$admin->id);
			}
			

		     $grid->setDelegate("getList");
	
			$grid->addColumn("Visualiser", Dispatcher::getPageUrl("managesettings", "action=view"), "Visualiser", "images/adp_eye.png");
			
				$grid->addColumn("Commenter", Dispatcher::getPageUrl("managesettings", "action=addnote"), "commentaires", "images/contacte.png","makeYesNo","images/adp_comment.png");
					$grid->addColumn("Envoyer email", Dispatcher::getPageUrl("managesettings", "action=sendmail"), "Email", "images/adp_email.png");
					$grid->addColumn("Listes", Dispatcher::getPageUrl("managesettings", "action=addtolist"), "Listes", "images/adp_list.png");
					//	$grid->addColumn("Imprimer", Dispatcher::getPageUrl("managesettings", "action=printcv"), "Commenter", "images/awb.png");
			$grid->addEditField(Dispatcher::getPageUrl('managesettings', 'action=edit'), "Editer", "images/edit.gif", "Ajouter", "images/add.gif");
		
			//	$grid->addColumn("Fiche", Dispatcher::getPageUrl("managesettings", "action=view"), "Fiche", "images/view.gif");
			$grid->addDeleteField(Dispatcher::getPageUrl('managesettings', 'action=delete&return='.$this->control->getBase64return()), "Supprimer", "images/delete_ico.jpg", "Supprimer ce client ?");
			$grid->setEmptyMessage("Aucun client à afficher");
		//	$grid->surpressAdd();
			$view = new View();
				$listGroup=$groupe->getarray();
			
			if($_SESSION['uid'])
			   foreach ($listGroup as &$cat)
			    {
			   
			    $cat["selected"] = $admin_group->hasGroup($_SESSION['uid'] ,$cat["id"]);
					    
			   }
			   $listClient=$rendezvou->getListIdentite($ad_groups);
			   $listRefs=$rendezvou->getListRefs($ad_groups);
			$view->assign("list", $grid->compile());
			$view->assign("date", HTML::generateDateSelector("date", unformatdate($rendezvou->dateadded)));
			$view->assign("dateselectorjs", HTML::generateDateSelectorJS());
			$view->assign("groups", $listGroup);
			$view->assign("refs", $listRefs);
			$view->assign("clients", $listClient);
			$view->assign("private", $private->hasAccessTo($admin->user_type,$_SESSION['uid']));
			return $view->getString();
		}
		
				function addtolist()
		{	
			$urlretourbtn=$_SESSION['admincontinue'] ;
			usingModel("Rendezvou");
			usingModel("Rdvlist");
			usingClass("HTML");
			 usingModel("Permission_map");
			usingModel("Controller_fubctionsmap");
			$permission=new Permission_map();
			$function=new Controller_fubctionsmap();
			$function_id=$function->getFunctionID("addtolist",3);
			if(!$permission->hasAccessTo($function_id,$_SESSION['uid'] ))
			{	//echo "permission denied";
					$view = new View("access_denied.tpl");	
					return $view->getString();
			}
			$user = new Rendezvou();
			$user->get($this->control->getRequest("id"));
			
			$urlretour="index.php?op=manageclients&action=addtolist";
			$urlretour.="&id=".$this->control->getRequest("id");
		   $_SESSION['admincontinue']=$urlretour;
			$userlist = new Rdvlist();
	   	    $userlist->enabled=1;
			$lists=$userlist->getArray();
			$view = new View();
			$view->assign("user", $user);
			$view->assign("lists", $lists);
			$view->assign("listes", HTML::generateTinyMCE());
			$view->assign("urlretourbtn",$urlretourbtn);
			return $view->getString();
		}
		function doaddtolist()
		{
			
			usingModel("Rdv_list_map");
			$userlist= new Rdv_list_map();
			$userlist->rdv=$this->control->getRequest("user");
			$userlist->list=$this->control->getRequest("list");
			
			$userlist->save();
			Dispatcher::sendTo("managesettings","action=view&id=".$this->control->getRequest("user")."&savedaddtolist=1");

			
		}
		function delete() 
		{
			usingModel("Permission_map");
			usingModel("Controller_fubctionsmap");
			usingModel("Rendezvou");
			$rendezvou = new Rendezvou();
			$permission=new Permission_map();
			$function=new Controller_fubctionsmap();
			$function_id=$function->getFunctionID("delete",3);
			if(!$permission->hasAccessTo($function_id,$_SESSION['uid'] ))
			{	//echo "permission denied";
					$view = new View("access_denied.tpl");	
					return $view->getString();
			}
			
			$rendezvou->delete($this->control->getRequest("id"));
			if($_GET['commercial_id'])
			Dispatcher::sendTo("manageproducts", "action=listrend&id&id=".$_GET['commercial_id']);
			else
			Dispatcher::sendTo1("managesettings", "action=listrend");
			
		}
		function ActivateRdv() 
		{
			usingModel("Permission_map");
			usingModel("Controller_fubctionsmap");
			usingModel("Rendezvou");
			$rendezvou = new Rendezvou();
			$permission=new Permission_map();
			$function=new Controller_fubctionsmap();
			$function_id=$function->getFunctionID("ActivateRdv",3);
			if(!$permission->hasAccessTo($function_id,$_SESSION['uid'] ))
			{	//echo "permission denied";
					$view = new View("access_denied.tpl");	
					return $view->getString();
			}
			
			$rendezvou->Activate($this->control->getRequest("id"));
			if($_GET['commercial_id'])
			Dispatcher::sendTo("manageproducts", "action=listrend&id&id=".$_GET['commercial_id']);
			else
			Dispatcher::sendTo1("managesettings", "action=listrend");
			
		}
		
		function pause() 
		{
			usingModel("Product");
		
			usingModel("Category");			
			$product = new Product();
			
			$products = $product->getArray();
				
			foreach ($products as $id=>$prod)
			{  
			
			$product = new Product();
			$product->get($prod['id']);
			$x="enpause_".$prod['id'];
			if($this->control->getRequest($x))
			{
			$product->statut=0;
			$product->save();
			}			
			}	
		   		
		    $view = new View();
			Dispatcher::sendTo("manageproducts");
		}
		/**
		 * add / edit a user
		 */
		
		
		
		/**
		 * Process the editing
		 *
		 */
		 
		 
		function view()
		{	
		
			if(isset($_GET["id_prospect"])&&$_GET["id_prospect"])
			$id = $_GET["id_prospect"];
			else
			$id = $this->control->getRequest("id");
			usingModel("Admin");
			usingClass("HTML");
			usingModel("Rdvnote");
			usingModel("Rendezvou");
			usingModel("Entreprise");	
			usingModel("Invoice");
			usingModel("Groupe");
			usingModel("Type_vente");
			usingModel("Private_rdv_access");
			usingModel("Devisnotes");
			usingModel("Facturenotes");
			usingModel("Pvnotes");
			usingModel("Devis");
			usingModel("Facture");
			usingModel("Pvs");
		
			$devis=new Devis();
			$facture=new Facture();
			$pv=new Pvs();
			$devisnotes=new Devisnotes();
			$facturenotes=new Facturenotes();
			$pvnotes=new Pvnotes();
			
			$private=new Private_rdv_access();
			$admin=new Admin();
			$coursier=new Admin();
			$gerant=new Admin();
			$admin->get($_SESSION['uid']);
			
		   	$rendezvou = new Rendezvou();
			
		  	$rendezvou->get($id);
			$gerant->get($rendezvou->admin);
		  	if((!$private->hasAccessTo($admin->user_type,$_SESSION['uid']))&&($rendezvou->private==1))
			{	//echo "permission denied";
				$view = new View("access_denied.tpl");	
				return $view->getString();
			}
			
		
	  	 	$rdvnote= new Rdvnote();
			$invoice= new Invoice();
			$groupe = new Groupe();
			$type_vente=new Type_vente();
			usingModel("Contact");
			$contact= new Contact();
	$entreprise = new Entreprise();
			$contact->rdv=$rendezvou->id;
			$rdvnote->rdv=$rendezvou->id;
			$invoice->rdv=$rendezvou->id;
			$entreprise->get($rendezvou->entreprise);
			$groupe->rdv=$rendezvou->id;
			$typ_vente=$type_vente->getTypebyId($id);
				//var_dump($typ_vente);
	   		$notes=$rdvnote->getnotes();
			$contacts=$contact->getcontacts();
			$invoices = $invoice->getinvoices();
			$groupes = $groupe->getarray();
			$group = "";
			foreach ($groupes as $gr)
			{
				if($rendezvou->hasGroupe($id,$gr["id"]))
				{
					if($group)
					$group .= ",".$gr["name"];
					else
					$group = $gr["name"];
				}
			}
			
				;
				usingModel("Relanced_bies");
			
				$relancedby= Relanced_bies::getrelancedby1($rendezvou->id);
				$rendezvou->relanced_by3="";
				$rendezvou->relanced_by1="";
				$rendezvou->relanced_by2="";
				
				$coursier->get($rendezvou->id_coursier);
				$rendezvou->coursier=$coursier->prenom;
				foreach ($relancedby as  $gr) 
				{
					if($rendezvou->relanced_by1 !="")
					{
					if($gr["username"]!="")
					$rendezvou->relanced_by1.=",".$gr["username"];
					}
					else
					$rendezvou->relanced_by1=$gr["username"];
				}
				if(!$rendezvou->relanced_by1) $rendezvou->relanced_by1="Tout le monde";
			
			$relancedby2= Relanced_bies::getrelancedby2($rendezvou->id);

				foreach ($relancedby2 as  $gr) 
				{
					if($rendezvou->relanced_by2 !="")
					{
					if($gr["username"]!="")
					$rendezvou->relanced_by2.=",".$gr["username"];
					}
					else
					$rendezvou->relanced_by2=$gr["username"];
				}
				if(!$rendezvou->relanced_by2) $rendezvou->relanced_by2="Tout le monde";
			
			
			$relancedby3= Relanced_bies::getrelancedby3($rendezvou->id);

				foreach ($relancedby3 as  $gr) 
				{
					if($rendezvou->relanced_by3 !="")
					{
					if($gr["username"]!="")
					$rendezvou->relanced_by3.=",".$gr["username"];
					}
					else
					$rendezvou->relanced_by3=$gr["username"];
				}
				if(!$rendezvou->relanced_by3) $rendezvou->relanced_by3="Tout le monde";
			//devis notes
				$devis_notes=$devisnotes->getNote($rendezvou->id);
				$facture_notes=$facturenotes->getNote($rendezvou->id);
				$pv_notes=$pvnotes->getNote($rendezvou->id);
				$devis_list=$devis->getrdvpdevis($id);
				$facture_list=$facture->getrdvpfactures($id);
				$pv_list=$pv->getrdvpv($id);
			$view = new View();
				
			$view->assign("notes", $notes);
          	$view->assign("contacts", $contacts);
			$view->assign("deviss", $devis_list);
			$view->assign("factures", $facture_list);
			$view->assign("pvs", $pv_list);
			$view->assign("invoices", $invoices);
			$view->assign("entreprise", $entreprise);
				$view->assign("group", $group);
			$view->assign("devisnotes", $devis_notes);
			$view->assign("facturenotes", $facture_notes);
			$view->assign("pvnotes", $pv_notes);
			$view->assign("gerant", $gerant);
			
			$view->assign("but_visit",$typ_vente);
			$view->assign("url_return", base64_decode($this->control->getRequest("return")));
			$view->assign("client", $rendezvou);
			
			if(isset($_SESSION['admincontinuelist']))
				$view->assign("admincontinuelist",  $_SESSION['admincontinuelist']);
			$view->assign("admin", (bool)Dispatcher::isUserType("admin"));
			$view->assign("admin", $admin);
			
			$view->assign("js", HTML::generateDateSelectorJS());
			//$dispatcher = Dispatcher::getInstance();
			
			return $view->getString();
		}
		
			function printcv()
		{ 
		   $urlretourbtn=$_SESSION['admincontinue'] ; 
			usingController("ClientsController");
			$ClientsController = new ClientsController("printcv");
			$ClientsController->control->add("id", $this->control->getRequest("id"));
			$result = $ClientsController->dispatch();
			 $urlretour="index.php?op=managesettings&action=printcv";
			$urlretour.="&id=".$this->control->getRequest("id");
		   $_SESSION['admincontinue']=$urlretour;
 
			$this->setMastertemplate("adminindexonprint.tpl");
			$view = new View("managesettings/edit.tpl");
			$view->assign("form", $result);
			$view->assign("urlretourbtn",$urlretourbtn);
			return $view->getString();
		}
		function addnote()
		{
		    $urlretourbtn=$_SESSION['admincontinue'] ;
				usingModel("Rendezvou");
			$rendezvou = new Rendezvou();
			usingClass("HTML");
	
			$rendezvou->get($this->control->getRequest("id"));
			$urlretour="index.php?op=managesettings&action=addnote";
			$urlretour.="&id=".$this->control->getRequest("id");
		   $_SESSION['admincontinue']=$urlretour;
			$view = new View();
			$view->assign("rendezvou", $rendezvou);
			$view->assign("editor", HTML::generateTinyMCE());
				$view->assign("urlretourbtn",$urlretourbtn);
			$view->assign("urlretourbtn",$urlretourbtn);			
			return $view->getString();
		}
		
				function addcontact()
		{
		    $urlretourbtn=$_SESSION['admincontinue'] ;
				usingModel("Rendezvou");
			$rendezvou = new Rendezvou();
			usingModel("Contact");
			$contact= new contact();
			usingClass("HTML");
	        $contact->get($this->control->getRequest("id"));
			$rdv=$this->control->getRequest("rdv")?$this->control->getRequest("rdv"):$contact->rdv;
			$rendezvou->get($rdv);
			$urlretour="index.php?op=managesettings&action=addnote";
			$urlretour.="&id=".$this->control->getRequest("id");
		   $_SESSION['admincontinue']=$urlretour;
			$view = new View();
			$view->assign("rendezvou", $rendezvou);
				$view->assign("contact", $contact);
			$view->assign("editor", HTML::generateTinyMCE());
				$view->assign("urlretourbtn",$urlretourbtn);
			$view->assign("urlretourbtn",$urlretourbtn);			
			return $view->getString();
		}
		function doaddcontact()
		{
			usingModel("Contact");
			$contact= new contact();
			usingModel("Rendezvou");
			usingModel("Historique");
			$rendezvou = new Rendezvou();
			$contact->rdv=$this->control->getRequest("rdv");
			$contact->id=$this->control->getRequest("id");
			$contact->principale=intval($this->control->getRequest("principale"));
		//	$contact->findfirst();
			$contact->nom=$this->control->getRequest("nom");
			$contact->prenom=$this->control->getRequest("prenom");
			$contact->fonction=$this->control->getRequest("fonction");
			$contact->email=$this->control->getRequest("email");
			$contact->tel=$this->control->getRequest("tel");
			$contact->mobile=$this->control->getRequest("mobile");
			$contact->save();
				
			$historique=new Historique();
			$historique->admin =$_SESSION['uid'];
			$historique->rdv =$this->control->getRequest("rdv");
			$historique->dateedit=date("Y-m-d");
			$historique->action ="addcontact";
				
			
			
			if(!$historique->findfirst())
			{
				
			
			$historique->action_text ="a ajout&eacute un contact";
			
			$historique->save();
			}
			Dispatcher::sendTo("managesettings","action=view&id=".$this->control->getRequest("rdv")."&savedcontact=1");
		}
		function deletenote()
		{
			usingModel("Rdvnote");
			$rdvnote= new Rdvnote();
				usingModel("Rendezvou");
				usingModel("Historique");
			usingModel("Permission_map");
			usingModel("Controller_fubctionsmap");
			$permission=new Permission_map();
			$function=new Controller_fubctionsmap();
			$function_id=$function->getFunctionID("deletenote",3);
			if(!$permission->hasAccessTo($function_id,$_SESSION['uid'] ))
			{	//echo "permission denied";
					$view = new View("access_denied.tpl");	
					return $view->getString();
			}
			$rendezvou = new Rendezvou();
			$rdvnote->get($this->control->getRequest("id"));
			$iduser=$rdvnote->rdv;
			$rendezvou->get($iduser);
			$rendezvou->commentaires=$rendezvou->commentaires-1;
			  $rendezvou->dateupdate=date("Y-m-d");
			$rendezvou->save();
			$rdvnote->delete();
			$historique=new Historique();
			$historique->admin =$_SESSION['uid'];
			$historique->rdv =$iduser;
			$historique->dateedit=date("Y-m-d");
			$historique->action="deletenote";
				
			
			
			if(!$historique->findfirst())
			{
				
			
			$historique->action_text ="a supprim&eacute un commentaire";
			
			$historique->save();
				
			}
			Dispatcher::sendTo("managesettings","action=view&id=".$iduser."&saveddeletenote=1");
		}
			function deletecontact()
		{
			  usingModel("Contact");
			  usingModel("Permission_map");
			usingModel("Controller_fubctionsmap");
			usingModel("Historique");
			$permission=new Permission_map();
			$function=new Controller_fubctionsmap();
			$function_id=$function->getFunctionID("deletecontact",3);
			if(!$permission->hasAccessTo($function_id,$_SESSION['uid'] ))
			{	//echo "permission denied";
					$view = new View("access_denied.tpl");	
					return $view->getString();
			}
			$contact= new contact();
			$contact->get($this->control->getRequest("id"));
			$iduser=$contact->rdv;
			$contact->delete();
			$historique=new Historique();
			$historique->admin =$_SESSION['uid'];
			$historique->rdv =$iduser;
			$historique->dateedit=date("Y-m-d");
			$historique->action ="deletecontact";
				
			
			
			if(!$historique->findfirst())
			{
				
			
			$historique->action_text ="a supprim&eacute un contact";
			
			$historique->save();
			}
			Dispatcher::sendTo("managesettings","action=view&id=".$iduser."&saveddeletecontact=1");
		}
		function doaddnote()
		{
			usingModel("Rdvnote");
			$rdvnote= new Rdvnote();
			usingModel("Rendezvou");
			usingModel("Historique");
			$rendezvou = new Rendezvou();
			$rdvnote->rdv=$this->control->getRequest("rdv");
			$idrdv=$rdvnote->rdv;
			$rdvnote->admin=$_SESSION["uid"];
			$rdvnote->content=$this->control->getRequest("content1");
			$rdvnote->datecrea=date('Y-m-d H:i:s');
			$rdvnote->save();
			
			$historique=new Historique();
			$historique->admin =$_SESSION['uid'];
			$historique->rdv =$this->control->getRequest("rdv");
			$historique->dateedit=date("Y-m-d");
			$historique->action="addnote";
				
			
			
			if(!$historique->findfirst())
			{
				
			
			$historique->action_text ="a ajouté un commentaire";
			
			$historique->save();
				
			}		
			$rendezvou->get($idrdv);
			  $rendezvou->dateupdate=date("Y-m-d");
			$rendezvou->commentaires=$rendezvou->commentaires+1;
			$rendezvou->save();
			
			
			Dispatcher::sendTo("managesettings","action=view&id=".$this->control->getRequest("rdv")."&savednote=1");
		}
		function sendmail()
		{  
		   $urlretourbtn=$_SESSION['admincontinue'] ;
		    usingModel("Rendezvou");
			$rendezvou = new Rendezvou();
			usingClass("HTML");
			usingModel("Mail_template");
			
			$mail_templates= new Mail_template();
			$mail_templates=$mail_templates->getmailmanuelle();
			$rendezvou->get($this->control->getRequest("id"));

			 $urlretour="index.php?op=managesettings&action=sendmail";
			$urlretour.="&id=".$this->control->getRequest("id");
		   $_SESSION['admincontinue']=$urlretour;
			
			$view = new View();
			//$view->assign("signature", $signature);
			$view->assign("rendezvou", $rendezvou);
			$view->assign("mail_templates", $mail_templates);
		$view->assign("editor", HTML::generateTinyMCE());
			$view->assign("updateurl", Dispatcher::getPageUrl("managesettings", "action=updatemail"));
			
			$view->assign("urlretourbtn",$urlretourbtn);
			return $view->getString();
		}
			function dosendmail()
		{
			usingModel("Rendezvou");
			usingClass("HTML");
			usingModel("Contact");
			usingModel("Admin");
			usingModel("Historique");
			$admin=new Admin();
			$contact= new Contact();
			$rendezvou = new Rendezvou();
			$admin->get($_SESSION['uid']);
			$rendezvou->get($this->control->getRequest("rdv"));
			$contact_princi=$contact->getContactPrincipale($this->control->getRequest("rdv"));
			$content=nl2br($this->control->getRequest("content_".$this->control->getRequest("typemail")));
			
			$contents=str_replace(array("%CONTACT%"), array($rendezvou->name_respensable), $content);
			if(!empty($contact_princi))
			{
			$to=$contact_princi->email;
			}
			else 
			{
				$to=$rendezvou->mail;
			}
			 $headers = "MIME-Version: 1.0" . "\r\n";
			 $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
			 $headers .="From: ".$admin->prenom." ".$admin->nom." <".$admin->email.">\r\n";
			@mail($to, $this->control->getRequest("subject") ,$contents,$headers);
				$historique=new Historique();
			$historique->admin =$_SESSION['uid'];
			$historique->rdv =$this->control->getRequest("rdv");
			$historique->dateedit=date("Y-m-d");
			$historique->action="sendmail";
				
			
			
			if(!$historique->findfirst())
			{
				
			
			$historique->action_text ="a envoy&eacute un email";
			
			$historique->save();
				
			}	
			
			Dispatcher::sendTo("managesettings","action=view&id=".$this->control->getRequest("rdv")."&savedsendmail=1");
			
		}
		
		
		
		
		
		
		
		
		
		
		
		
		function sendmailRenew()
		{  
		   $urlretourbtn=$_SESSION['admincontinue'] ;
		    usingModel("Rendezvou");
			$rendezvou = new Rendezvou();
			usingClass("HTML");
			usingModel("Designation_groupe");
			usingModel("Designation");
			usingModel("Admin");
			$admin=new Admin();
			$admin->get($_SESSION['uid']);
			$rendezvou->get($this->control->getRequest("id"));

			 $urlretour="index.php?op=managesettings&action=view";
			$urlretour.="&id=".$this->control->getRequest("id");
		   $_SESSION['admincontinue']=$urlretour;
			
			
			$designation_grp = new Designation_groupe();
			$designation_grps =$designation_grp->getDesignationByGroups();
			//var_dump($designation_grps);exit;
			$design=array();
			$j=0;
				if($admin->id)
				foreach ($designation_grps as $dg)
				{
				/*if( $admin_group->hasGroup($admin->id,$dg["groupe_id"]))

					{*/
						$design[$j]["id"]=$dg["id"];
						$design[$j]["name"]=$dg["name"];
						$j++;
					//}

			}
			
			$date_fact=date("d-m-Y");
			
			$view = new View("managesettings/sendmailRenew.tpl");
			$view->assign("rendezvou", $rendezvou);
			$view->assign("admin", $admin);
		$view->assign("date_expiration", HTML::generateDateSelector("date_expiration", $date_fact));
			$view->assign("js", HTML::generateDateSelectorJS());
			$view->assign("updateurl", Dispatcher::getPageUrl("managesettings", "action=updatemail"));
			$view->assign("designation", $design);
			$view->assign("urlretourbtn",$urlretourbtn);
			return $view->getString();
		}
		
			function sendmailRenew_etape2()
		{  
		   $urlretourbtn=$_SESSION['admincontinue'] ;
		    usingModel("Rendezvou");
			$rendezvou = new Rendezvou();
			usingClass("HTML");
			usingModel("Mail_template");
			usingModel("Designation_groupe");
			usingModel("Designation");
			usingModel("Admin");
			usingModel("Contact");
			usingModel("Facture");
			$contact= new Contact();
			$facture=new Facture();
			$mail_templates= new Mail_template();
			//$mail_templates=$mail_templates->getmailmanuelle();
			$admin=new Admin();
			$admin->get($_SESSION['uid']);
			usingModel("Signature");
			$signature=new Signature();
			
			$mail_templates=$mail_templates->getRenewmail();
			
			$issuperadmin=0;
			
			$mail_list="";
			for($i=0;$i<count($admin_emails);$i++)
			{
				if($admin_emails[$i]['email']==$admin->email)
				$issuperadmin=1;
				
				if($mail_list!="")
			$mail_list=$mail_list.",".$admin_emails[$i]['email'];
			else 
			$mail_list=$admin_emails[$i]['email'];
			}
			
			$rendezvou->get($this->control->getRequest("id"));

			
			$content=$mail_templates['content'];
			$contact_princi=$contact->getContactPrincipale($this->control->getRequest("id"));
			if(!empty($contact_princi))
			{
			$content = str_replace(array("%NOM%", "%PRENOM%","%nom%","%prenom%"), array($contact_princi['nom'],$contact_princi['prenom'],$contact_princi['nom'],$contact_princi['prenom']),$content);
			}else
			{
				$content=str_replace('%nom% %prenom%',$rendezvou->name_respensable,$content);
				$content = str_replace(array("%PRENOM% %NOM%",'%nom% %prenom%'), array($rendezvou->name_respensable,$rendezvou->name_respensable),$content);
			}
			$content=str_replace('%produit%',$this->control->getRequest("prod"),$content);
			$content=str_replace('%dateExpiration%',$this->control->getRequest("date_expiration"),$content);
			
			$subject=$mail_templates['subject'];
			$subject=str_replace('%produit%',$this->control->getRequest("prod"),$subject);
			$mail_templates['content']=strip_tags($content, '<br><p><br />');
			$mail_templates['subject']=$subject;

			 $urlretour="index.php?op=managesettings&action=sendmailRenew";
			$urlretour.="&id=".$this->control->getRequest("id");
		   $_SESSION['admincontinue']=$urlretour;
			
			
			$designation_grp = new Designation_groupe();
			$designation_grps =$designation_grp->getDesignationByGroups();
			//var_dump($designation_grps);exit;
			$design=array();
			$j=0;
				if($admin->id)
				foreach ($designation_grps as $dg)
				{
				/*if( $admin_group->hasGroup($admin->id,$dg["groupe_id"]))

					{*/
						$design[$j]["id"]=$dg["id"];
						$design[$j]["name"]=$dg["name"];
						$j++;
					//}

			}
			$signature->admin=$_SESSION['uid'];
if(!$signature->findfirst())
			{
			$signature->admin=-1;	
			$signature->findfirst();
			}
			$date_fact=date("d-m-Y");
			$files=$facture->getRdvFactureProforma($this->control->getRequest("id"));
			$view = new View("managesettings/sendmailRenew_etape2.tpl");
			$view->assign("signature", $signature);
			$view->assign("rendezvou", $rendezvou);
			$view->assign("files", $files);
			$view->assign("admin", $admin);
			$view->assign("mail_templates", $mail_templates);
			$view->assign("emails",$mail_list);
			$view->assign("issuper",$issuperadmin);
		$view->assign("editor", HTML::generateTinyMCE());
		$view->assign("date_expiration", HTML::generateDateSelector("date_expiration", $date_fact));
			$view->assign("js", HTML::generateDateSelectorJS());
			$view->assign("updateurl", Dispatcher::getPageUrl("managesettings", "action=updatemail"));
			$view->assign("designation", $design);
			$view->assign("urlretourbtn",$urlretourbtn);
			return $view->getString();
		}
			function dosendmailRenew()
		{
			usingModel("Rendezvou");
			usingClass("HTML");
			usingModel("Contact");
			usingModel("Admin");
			usingModel("Historique");
			$admin=new Admin();
			$contact= new Contact();
			$rendezvou = new Rendezvou();
				usingModel("Facture");;
			$facture=new Facture();
			$admin->get($_SESSION['uid']);
			$rendezvou->get($this->control->getRequest("id"));
			$from=$this->control->getRequest("from");
			$cc="";
			if($this->control->getRequest("cc"))
			$cc =$this->control->getRequest("cc");
			$to=$this->control->getRequest("to");
			$subject=utf8_encode(stripslashes($this->control->getRequest("subject")));
	$subject=stripslashes($subject);
$mess=nl2br($this->control->getRequest("mail_cont"));
$send_files="";
$my_path ="user_files/";

  $mime_boundary="==Multipart_Boundary_x".md5(mt_rand())."x";
         $headers ="From: ".$admin->prenom." ".$admin->nom." <".$from.">\r\n" .
		  "CC: ".$cc."\r\n";
          $headers .= "MIME-Version: 1.0\r\n" .
            "Content-Type: multipart/mixed;\r\n" .
            " boundary=\"{$mime_boundary}\"";
         $message = "This is a multi-part message in MIME format.\n\n" .
            "--{$mime_boundary}\n" .
            "Content-type:text/html; charset=\"iso-8859-1\"\n" .
            "Content-Transfer-Encoding: 7bit\n\n" .
         $mess . "\n\n";
	
	$files=$facture->getRdvFactureProforma($this->control->getRequest("id"));
	for($i=0;$i<count($files);$i++)
	{
		if(isset($_POST['file_'.$files[$i]['id']])&& (!empty($_POST['file_'.$files[$i]['id']])))
		
		{
			
			include(dirname(__FILE__) .'/../mpdf60/mpdf.php');


			usingModel("Facture_row");
			$devis_row = new Facture_row();
			$devis = new Facture();
			usingModel("Tva");
			$tva=new Tva();
			
			$devis->get($_POST['file_'.$files[$i]['id']]);
			
			$date = explode("-",$devis->date_facturation);
			$date3 = $date[2]."/".$date[1]."/".$date[0];
			$devis->date_facturation=$date3;			
			$tva->get($devis->tva);
		
			
			$ref=str_replace("/","_",$devis->ref);
//$filename='Facture_'.$ref.'.pdf';


$filename='Facture_'.$ref.'_'.str_replace(" ","_",$devis->raison_sociale).'_Tanitoss'.'.pdf';
			
			$rows=$devis_row->getRows($_POST['file_'.$files[$i]['id']]);
			$count_remise=$devis_row->getCountRemise($_POST['file_'.$files[$i]['id']]);
			 

			//$mpdf=new mPDF();
			$mpdf=new mPDF('c','','','',15,15,40,30,10,10);
		//	$mpdf=new mPDF('c','A4','','',32,25,47,47,10,10); 

//$mpdf->mirrorMargins = 1;
	
		$footer = '<div class="foot" align="center" style="font-size:9pt">Tanit Online Services SARL,R&eacute;sidence EL Habib EL Mourouj 5, 2074 t&eacute;l:79.493.684 
MF:973157/GAM000</div>
</div>';

$header = '
<table width="100%" style="border-bottom: 1px solid #000000; vertical-align: bottom; font-family: Arial,sans-serif; font-size: 8.5pt;"><tr>
<td width="33%"><img src="images/groupes_logos/logo-tanitoss.png" style="width:350px;" /></td>
<td width="33%" align="center"></td>
<td width="33%" style="text-align: right;color:black;"><b>Tanit online Services SARL</b><br>
Adresse:01, R&eacute;sidence EL Habib Mourouj 5 Ben Arous, 2074<br>
Email:chedly.elkhelifi@tanitoss.com
<br>
T&eacute;l&eacute;phone:79 493 684<br>
Matricule Fiscale:973157/GAM000<br></td>
</tr></table>
';

$mpdf->SetHTMLHeader($header);
//$mpdf->SetHTMLHeader($headerE);
$mpdf->SetHTMLFooter($footer);
			
$html="";

$html.='<style type="text/css">


th {
    background-color:#EB800E;
    color: white;
	height:30px;
	font-weight:normal;
	border: 1px solid #000;
	//
}

#prod td{
	border: 1px solid ;

}

.design_tab{
border: 0px solid #EB800E;
border-spacing: 0px 0px;
border-bottom:none; empty-cells: hide;	
font-size: 13px;
font-family: Arial,sans-serif;
margin-top:15px;
}
#prod .total{
	border-bottom: 1px solid #fff;
	text-align:left;
	background-color:#fff;
	color:black;

}
.foot{
	 background-color: #EB800E;
	color: white;
	padding-top: 8px;
	padding-bottom: 8px;
}';

$html.='</style>
<br><br><br><br>
<h1 style="color:#eb800e;text-align:center;text-align:right;font-size:25px;margin-top:50px;font-family:Arial;font-weight:bold;line-height:0px;margin:0px;padding:0px"> FACTURE '.$devis->ref.'</h1>';
if ($devis->date_facturation!='' && $devis->date_facturation!='00/00/0000' )
$html.='<div style="text-align:right;">DATE: '.$devis->date_facturation.'</div>';


$mf="";
if(	$devis->adresse!="")
$mf.='<b>Adresse: </b>'.$devis->adresse.'<br>';
if($devis->mf!="")
$mf.='<b>MF: </b>'.$devis->mf.'<br>';
if($devis->bon_commande!="")
$mf.='<b>BDC: </b>'.$devis->bon_commande.'<br>';
$html.='<div style="text-align:left;margin-top:40px;"><b>CLIENT: '.utf8_encode($devis->raison_sociale).'</b><br>'.utf8_encode($mf).'</div>';

$html.='<table id="prod" class="design_tab"  width="100%" >

  <tr>

    <th width="55%">D&eacute;signation</th>
    <th>Quantit&eacute;</th>
    <th>PU</th>';
	 if( $count_remise>0)
     $html.='<th>Remise</th>';
     $html.='<th>Montant HT(DT)</th>
  </tr>';
if (count($rows>0)){

for($i=0;$i<count($rows);$i++)
{

 $html.=' <tr><td><b>'. utf8_encode($rows[$i]['nom_prd']).'</b><br />'.utf8_encode($rows[$i]['commentaire']).'</td><td style="text-align:right">'.$rows[$i]['qte'].'</td><td style="text-align:right">'.$rows[$i]['prix_unit'].'</td>';
 if( $count_remise>0)
 {
	 $html.='<td style="text-align:right">';
if ($rows[$i]['type_remise'] == 1)
$html.=$rows[$i]['remise'].' DT';
else 
	$html.=intval($rows[$i]['remise']).' %';
	$html.='</td>';
 }
$html.='<td style="text-align:right">'.$rows[$i]["prix_ht"].'</td></tr>';
}
if( $count_remise>0)
 {
	 $colspan=2;
 }
 else{
	 $colspan=1;
	 }

 $html.=' <tr><td colspan='.$colspan.'></td><th colspan="2" style="border:0px;text-align:right;" class="total">Total HT</th><td style="text-align:right">'.$devis->tht_ss_remise.'</td></tr>';
if ($devis->remise>0)
{
$html.='<tr><td colspan='.$colspan.' ></td><th colspan="2" style="border:0px;text-align:right;" class="total">Remise</th><td style="text-align:right">';
if($devis->type_remise ==1)
$html.=$devis->remise.' TND ';
else 
$html.=$devis->remise.' %';
$html.='</td></tr>';
$html.='<tr><td colspan='.$colspan.'  ></td><th colspan="2" style="border:0px;text-align:right;" class="total">Total HT<br />avec remise</th><td style="text-align:right" >'.$devis->tht.'</td></tr>';
}
$html.=' <tr><td colspan='.$colspan.'></td><th colspan="2" style="border:0px;text-align:right;" class="total">TVA ('.$tva->tva.'%)</th><td style="text-align:right">'.$devis->tva_val.'</td></tr>';
$html.=' <tr><td colspan='.$colspan.'></td><th colspan="2" style="border:0px;text-align:right;" class="total">Timbre fiscal</th><td style="text-align:right">0.600</td></tr>';
$html.='<tr><td colspan='.$colspan.'  ></td><th colspan="2" style="border:0px;text-align:right;font-weight:bold;" class="total">Total TTC</th><td style="text-align:right;background-color:#ccc;">'.$devis->ttc.'</td></tr>';
}
$html.='
</table>
';
$html.='<div style="text-align:left;margin-top:30px;">La pr&eacute;sente facture est arr&ecirc;t&eacute;e &agrave; la somme de '.
utf8_encode($devis->montant_en_lettres).'<br><br><br></div>

<b>Relev&eacute;  d\'identit&eacute; bancaire:</b><br>
<b>Nom :</b> Tanit Online Services<br>
<b>Domiciliation:</b> Amen Bank El mourouj 4 Tunisie<br>
<b>RIB: </b>07 077 0 135 101 100010 45<br>
<b>IBAN: </b>TN 59 0707 7013 5101 1000 1045<br>
<b>Code BIC:</b> CFCTTNTT';
$mpdf->WriteHTML($html);
$mpdf->mirrorMargins = 0;
$ref=str_replace("/","_",$devis->ref);
$filename='Facture_'.$ref.'_'.str_replace(" ","_",$devis->raison_sociale).'_Tanitoss'.'.pdf';
//$filename='Facture_'.$ref.'.pdf';
$path='user_files/'.$filename;
$mpdf->Output($path,'F');
			

		$file =$path;
		$file_size = filesize($file);
   	 $handle = fopen($file, "r");
   	 $data = fread($handle, $file_size);
   	 fclose($handle);
   	 $data = chunk_split(base64_encode($data));
	 $message .= "--{$mime_boundary}\n" .
                 "Content-Type: application/octet-stream;name=\"".$filename."\"\n" .
                  " name=\"".$filename."\"\n" .
                  "Content-Disposition: attachment;\n" .
                  " filename=\"".$filename."\"\n" .
                  "Content-Transfer-Encoding: base64\n\n" .
               $data . "\n\n";
	}}

	if( !empty($_FILES['my_file']['name']) )
  {
	  
	 $filename=$_FILES['my_file']['name'];
	 	$file2 =$my_path.$filename;
  if (move_uploaded_file($_FILES["my_file"]["tmp_name"], 
                                     $file2)) {
										 
		 /*if($send_files)
		$send_files.="<br>".$filename;
		else
		$send_files.=$filename;*/
    $file_size2 = filesize($file2);
    $handle2 = fopen($file2, "r");
    $content2 = fread($handle2, $file_size2);
    fclose($handle2);
    $content2 = chunk_split(base64_encode($content2));	
	 $message .= "--{$mime_boundary}\n" .
                  "Content-Type: application/octet-stream;name=\"".$filename."\"\n" .
                  " name=\"".$filename."\"\n" .
                  "Content-Disposition: attachment;\n" .
                  " filename=\"".$filename."\"\n" .
                  "Content-Transfer-Encoding: base64\n\n" .
              $content2 . "\n\n";	
    }
  }
         $message.="--{$mime_boundary}--\n";
		 
if (!mail($to, '=?utf-8?B?'.base64_encode($subject).'?=', $message, $headers))
   echo "Error in mail";
  /* else if($send_files)
   {
	$historique=new Historique();
		$historique->admin =$_SESSION['uid'];
		$historique->rdv =$devis->prospect_id;
		$historique->dateedit=date("Y-m-d");
		$historique->action ="senddevismail";
		$historique->id_devis=$this->control->getRequest("id");
			
		
		
		if(!$historique->findfirst())
		{
			
		
		$historique->action_text ="a envoy&eacute le devis par email ";
		
		$historique->save();
			
	  }
	  }
			*/
			Dispatcher::sendTo("managesettings","action=view&id=".$this->control->getRequest("id")."&savedsendmail=1");
			
		}
		
		
		
		/***********************************************/
		function sendmailisRenew()
		{  
		   $urlretourbtn=$_SESSION['admincontinue'] ;
		    usingModel("Rendezvou");
			$rendezvou = new Rendezvou();
			usingClass("HTML");
			usingModel("Designation_groupe");
			usingModel("Designation");
			usingModel("Admin");
			$admin=new Admin();
			$admin->get($_SESSION['uid']);
			$rendezvou->get($this->control->getRequest("id"));

			 $urlretour="index.php?op=managesettings&action=view";
			$urlretour.="&id=".$this->control->getRequest("id");
		   $_SESSION['admincontinue']=$urlretour;
			
			
			$designation_grp = new Designation_groupe();
			$designation_grps =$designation_grp->getDesignationByGroups();
			//var_dump($designation_grps);exit;
			$design=array();
			$j=0;
				if($admin->id)
				foreach ($designation_grps as $dg)
				{
				/*if( $admin_group->hasGroup($admin->id,$dg["groupe_id"]))

					{*/
						$design[$j]["id"]=$dg["id"];
						$design[$j]["name"]=$dg["name"];
						$j++;
					//}

			}
			
			$date_to=date("d-m-Y", strtotime('+1 year'));
			$date_from=date("d-m-Y");
			$view = new View("managesettings/sendmailisRenew.tpl");
			$view->assign("rendezvou", $rendezvou);
			$view->assign("admin", $admin);
			$view->assign("date_to", HTML::generateDateSelector("date_to", $date_to));
			$view->assign("date_from", HTML::generateDateSelector("date_from", $date_from));
			$view->assign("js", HTML::generateDateSelectorJS());
			$view->assign("updateurl", Dispatcher::getPageUrl("managesettings", "action=updatemail"));
			$view->assign("designation", $design);
			$view->assign("urlretourbtn",$urlretourbtn);
			return $view->getString();
		}
		
			function sendmailisRenew_etape2()
		{  
		   $urlretourbtn=$_SESSION['admincontinue'] ;
		    usingModel("Rendezvou");
			$rendezvou = new Rendezvou();
			usingClass("HTML");
			usingModel("Mail_template");
			usingModel("Designation_groupe");
			usingModel("Designation");
			usingModel("Admin");
			usingModel("Contact");
			usingModel("Facture");
			$contact= new Contact();
			$facture=new Facture();
			$mail_templates= new Mail_template();
			//$mail_templates=$mail_templates->getmailmanuelle();
			$admin=new Admin();
			$admin->get($_SESSION['uid']);
			usingModel("Signature");
			$signature=new Signature();
			
			$mail_templates=$mail_templates->getisRenewmail();
			
			$issuperadmin=0;
			
			$mail_list="";
			for($i=0;$i<count($admin_emails);$i++)
			{
				if($admin_emails[$i]['email']==$admin->email)
				$issuperadmin=1;
				
				if($mail_list!="")
			$mail_list=$mail_list.",".$admin_emails[$i]['email'];
			else 
			$mail_list=$admin_emails[$i]['email'];
			}
			
			$rendezvou->get($this->control->getRequest("id"));

			
			$content=$mail_templates['content'];
			$contact_princi=$contact->getContactPrincipale($this->control->getRequest("id"));
			if(!empty($contact_princi))
			{
			$content = str_replace(array("%NOM%", "%PRENOM%","%nom%","%prenom%"), array($contact_princi['nom'],$contact_princi['prenom'],$contact_princi['nom'],$contact_princi['prenom']),$content);
			}else
			{
				$content=str_replace('%nom% %prenom%',$rendezvou->name_respensable,$content);
				$content = str_replace(array("%PRENOM% %NOM%",'%nom% %prenom%'), array($rendezvou->name_respensable,$rendezvou->name_respensable),$content);
			}
			$content=str_replace('%produit%',$this->control->getRequest("prod"),$content);
			$content=str_replace('%dateFrom%',$this->control->getRequest("date_from"),$content);
			$content=str_replace('%dateTo%',$this->control->getRequest("date_to"),$content);
			$content=str_replace('%Email%',$rendezvou->mail,$content);
			$subject=$mail_templates['subject'];
			$subject=str_replace('%produit%',$this->control->getRequest("prod"),$subject);
			$mail_templates['content']=strip_tags($content, '<br><p><br />');
			$mail_templates['subject']=$subject;

			 $urlretour="index.php?op=managesettings&action=sendmailisRenew";
			$urlretour.="&id=".$this->control->getRequest("id");
		   $_SESSION['admincontinue']=$urlretour;
			
			
			$designation_grp = new Designation_groupe();
			$designation_grps =$designation_grp->getDesignationByGroups();
			//var_dump($designation_grps);exit;
			$design=array();
			$j=0;
				if($admin->id)
				foreach ($designation_grps as $dg)
				{
				/*if( $admin_group->hasGroup($admin->id,$dg["groupe_id"]))

					{*/
						$design[$j]["id"]=$dg["id"];
						$design[$j]["name"]=$dg["name"];
						$j++;
					//}

			}
			$signature->admin=$_SESSION['uid'];
if(!$signature->findfirst())
			{
			$signature->admin=-1;	
			$signature->findfirst();
			}
			//$date_fact=date("d-m-Y");
			//$files=$facture->getRdvFactureProforma($this->control->getRequest("id"));
			$view = new View("managesettings/sendmailisRenew_etape2.tpl");
			$view->assign("signature", $signature);
			$view->assign("rendezvou", $rendezvou);
			//$view->assign("files", $files);
			$view->assign("admin", $admin);
			$view->assign("mail_templates", $mail_templates);
			$view->assign("emails",$mail_list);
			$view->assign("issuper",$issuperadmin);
		$view->assign("editor", HTML::generateTinyMCE());
			$view->assign("js", HTML::generateDateSelectorJS());
			$view->assign("updateurl", Dispatcher::getPageUrl("managesettings", "action=updatemail"));
			$view->assign("designation", $design);
			$view->assign("urlretourbtn",$urlretourbtn);
			return $view->getString();
		}
			function dosendmailisRenew()
		{
			usingModel("Rendezvou");
			usingClass("HTML");
			usingModel("Contact");
			usingModel("Admin");
			usingModel("Historique");
			$admin=new Admin();
			$contact= new Contact();
			$rendezvou = new Rendezvou();
				usingModel("Facture");;
			$facture=new Facture();
			$admin->get($_SESSION['uid']);
			$rendezvou->get($this->control->getRequest("id"));
			$from=$this->control->getRequest("from");
			$cc="";
			if($this->control->getRequest("cc"))
			$cc =$this->control->getRequest("cc");
			$to=$this->control->getRequest("to");
			$subject=utf8_encode(stripslashes($this->control->getRequest("subject")));
	$subject=stripslashes($subject);
$mess=nl2br($this->control->getRequest("mail_cont"));
$send_files="";
$my_path ="user_files/";

  $mime_boundary="==Multipart_Boundary_x".md5(mt_rand())."x";
         $headers ="From: ".$admin->prenom." ".$admin->nom." <".$from.">\r\n" .
		  "CC: ".$cc."\r\n";
          $headers .= "MIME-Version: 1.0\r\n" .
            "Content-Type: multipart/mixed;\r\n" .
            " boundary=\"{$mime_boundary}\"";
         $message = "This is a multi-part message in MIME format.\n\n" .
            "--{$mime_boundary}\n" .
            "Content-type:text/html; charset=\"iso-8859-1\"\n" .
            "Content-Transfer-Encoding: 7bit\n\n" .
         $mess . "\n\n";
	
/*	$files=$facture->getRdvFactureProforma($this->control->getRequest("id"));
	for($i=0;$i<count($files);$i++)
	{
		if(isset($_POST['file_'.$files[$i]['id']])&& (!empty($_POST['file_'.$files[$i]['id']])))
		
		{
			
			include(dirname(__FILE__) .'/../mpdf60/mpdf.php');


			usingModel("Facture_row");
			$devis_row = new Facture_row();
			$devis = new Facture();
			usingModel("Tva");
			$tva=new Tva();
			
			$devis->get($_POST['file_'.$files[$i]['id']]);
			
			$date = explode("-",$devis->date_facturation);
			$date3 = $date[2]."/".$date[1]."/".$date[0];
			$devis->date_facturation=$date3;			
			$tva->get($devis->tva);
		
			
			$ref=str_replace("/","_",$devis->ref);
//$filename='Facture_'.$ref.'.pdf';


$filename='Facture_'.$ref.'_'.str_replace(" ","_",$devis->raison_sociale).'_Tanitoss'.'.pdf';
			
			$rows=$devis_row->getRows($_POST['file_'.$files[$i]['id']]);
			$count_remise=$devis_row->getCountRemise($_POST['file_'.$files[$i]['id']]);
			 

			//$mpdf=new mPDF();
			$mpdf=new mPDF('c','','','',15,15,40,30,10,10);
		//	$mpdf=new mPDF('c','A4','','',32,25,47,47,10,10); 

//$mpdf->mirrorMargins = 1;
	
		$footer = '<div class="foot" align="center" style="font-size:9pt">Tanit Online Services SARL,R&eacute;sidence EL Habib EL Mourouj 5, 2074 t&eacute;l:79.493.684 
MF:973157/GAM000</div>
</div>';

$header = '
<table width="100%" style="border-bottom: 1px solid #000000; vertical-align: bottom; font-family: Arial,sans-serif; font-size: 8.5pt;"><tr>
<td width="33%"><img src="images/groupes_logos/logo-tanitoss.png" style="width:350px;" /></td>
<td width="33%" align="center"></td>
<td width="33%" style="text-align: right;color:black;"><b>Tanit online Services SARL</b><br>
Adresse:01, R&eacute;sidence EL Habib Mourouj 5 Ben Arous, 2074<br>
Email:chedly.elkhelifi@tanitoss.com
<br>
T&eacute;l&eacute;phone:79 493 684<br>
Matricule Fiscale:973157/GAM000<br></td>
</tr></table>
';

$mpdf->SetHTMLHeader($header);
//$mpdf->SetHTMLHeader($headerE);
$mpdf->SetHTMLFooter($footer);
			
$html="";

$html.='<style type="text/css">


th {
    background-color:#EB800E;
    color: white;
	height:30px;
	font-weight:normal;
	border: 1px solid #000;
	//
}

#prod td{
	border: 1px solid ;

}

.design_tab{
border: 0px solid #EB800E;
border-spacing: 0px 0px;
border-bottom:none; empty-cells: hide;	
font-size: 13px;
font-family: Arial,sans-serif;
margin-top:15px;
}
#prod .total{
	border-bottom: 1px solid #fff;
	text-align:left;
	background-color:#fff;
	color:black;

}
.foot{
	 background-color: #EB800E;
	color: white;
	padding-top: 8px;
	padding-bottom: 8px;
}';

$html.='</style>
<br><br><br><br>
<h1 style="color:#eb800e;text-align:center;text-align:right;font-size:25px;margin-top:50px;font-family:Arial;font-weight:bold;line-height:0px;margin:0px;padding:0px"> FACTURE '.$devis->ref.'</h1>';
if ($devis->date_facturation!='' && $devis->date_facturation!='00/00/0000' )
$html.='<div style="text-align:right;">DATE: '.$devis->date_facturation.'</div>';


$mf="";
if(	$devis->adresse!="")
$mf.='<b>Adresse: </b>'.$devis->adresse.'<br>';
if($devis->mf!="")
$mf.='<b>MF: </b>'.$devis->mf.'<br>';
if($devis->bon_commande!="")
$mf.='<b>BDC: </b>'.$devis->bon_commande.'<br>';
$html.='<div style="text-align:left;margin-top:40px;"><b>CLIENT: '.utf8_encode($devis->raison_sociale).'</b><br>'.utf8_encode($mf).'</div>';

$html.='<table id="prod" class="design_tab"  width="100%" >

  <tr>

    <th width="55%">D&eacute;signation</th>
    <th>Quantit&eacute;</th>
    <th>PU</th>';
	 if( $count_remise>0)
     $html.='<th>Remise</th>';
     $html.='<th>Montant HT(DT)</th>
  </tr>';
if (count($rows>0)){

for($i=0;$i<count($rows);$i++)
{

 $html.=' <tr><td><b>'. utf8_encode($rows[$i]['nom_prd']).'</b><br />'.utf8_encode($rows[$i]['commentaire']).'</td><td style="text-align:right">'.$rows[$i]['qte'].'</td><td style="text-align:right">'.$rows[$i]['prix_unit'].'</td>';
 if( $count_remise>0)
 {
	 $html.='<td style="text-align:right">';
if ($rows[$i]['type_remise'] == 1)
$html.=$rows[$i]['remise'].' DT';
else 
	$html.=intval($rows[$i]['remise']).' %';
	$html.='</td>';
 }
$html.='<td style="text-align:right">'.$rows[$i]["prix_ht"].'</td></tr>';
}
if( $count_remise>0)
 {
	 $colspan=2;
 }
 else{
	 $colspan=1;
	 }

 $html.=' <tr><td colspan='.$colspan.'></td><th colspan="2" style="border:0px;text-align:right;" class="total">Total HT</th><td style="text-align:right">'.$devis->tht_ss_remise.'</td></tr>';
if ($devis->remise>0)
{
$html.='<tr><td colspan='.$colspan.' ></td><th colspan="2" style="border:0px;text-align:right;" class="total">Remise</th><td style="text-align:right">';
if($devis->type_remise ==1)
$html.=$devis->remise.' TND ';
else 
$html.=$devis->remise.' %';
$html.='</td></tr>';
$html.='<tr><td colspan='.$colspan.'  ></td><th colspan="2" style="border:0px;text-align:right;" class="total">Total HT<br />avec remise</th><td style="text-align:right" >'.$devis->tht.'</td></tr>';
}
$html.=' <tr><td colspan='.$colspan.'></td><th colspan="2" style="border:0px;text-align:right;" class="total">TVA ('.$tva->tva.'%)</th><td style="text-align:right">'.$devis->tva_val.'</td></tr>';
$html.=' <tr><td colspan='.$colspan.'></td><th colspan="2" style="border:0px;text-align:right;" class="total">Timbre fiscal</th><td style="text-align:right">0.600</td></tr>';
$html.='<tr><td colspan='.$colspan.'  ></td><th colspan="2" style="border:0px;text-align:right;font-weight:bold;" class="total">Total TTC</th><td style="text-align:right;background-color:#ccc;">'.$devis->ttc.'</td></tr>';
}
$html.='
</table>
';
$html.='<div style="text-align:left;margin-top:30px;">La pr&eacute;sente facture est arr&ecirc;t&eacute;e &agrave; la somme de '.
utf8_encode($devis->montant_en_lettres).'<br><br><br></div>

<b>Relev&eacute;  d\'identit&eacute; bancaire:</b><br>
<b>Nom :</b> Tanit Online Services<br>
<b>Domiciliation:</b> Amen Bank El mourouj 4 Tunisie<br>
<b>RIB: </b>07 077 0 135 101 100010 45<br>
<b>IBAN: </b>TN 59 0707 7013 5101 1000 1045<br>
<b>Code BIC:</b> CFCTTNTT';
$mpdf->WriteHTML($html);
$mpdf->mirrorMargins = 0;
$ref=str_replace("/","_",$devis->ref);
$filename='Facture_'.$ref.'_'.str_replace(" ","_",$devis->raison_sociale).'_Tanitoss'.'.pdf';
//$filename='Facture_'.$ref.'.pdf';
$path='user_files/'.$filename;
$mpdf->Output($path,'F');
			

		$file =$path;
		$file_size = filesize($file);
   	 $handle = fopen($file, "r");
   	 $data = fread($handle, $file_size);
   	 fclose($handle);
   	 $data = chunk_split(base64_encode($data));
	 $message .= "--{$mime_boundary}\n" .
                 "Content-Type: application/octet-stream;name=\"".$filename."\"\n" .
                  " name=\"".$filename."\"\n" .
                  "Content-Disposition: attachment;\n" .
                  " filename=\"".$filename."\"\n" .
                  "Content-Transfer-Encoding: base64\n\n" .
               $data . "\n\n";
	}}*/

	if( !empty($_FILES['my_file']['name']) )
  {
	  
	 $filename=$_FILES['my_file']['name'];
	 	$file2 =$my_path.$filename;
  if (move_uploaded_file($_FILES["my_file"]["tmp_name"], 
                                     $file2)) {
										 
		 /*if($send_files)
		$send_files.="<br>".$filename;
		else
		$send_files.=$filename;*/
    $file_size2 = filesize($file2);
    $handle2 = fopen($file2, "r");
    $content2 = fread($handle2, $file_size2);
    fclose($handle2);
    $content2 = chunk_split(base64_encode($content2));	
	 $message .= "--{$mime_boundary}\n" .
                  "Content-Type: application/octet-stream;name=\"".$filename."\"\n" .
                  " name=\"".$filename."\"\n" .
                  "Content-Disposition: attachment;\n" .
                  " filename=\"".$filename."\"\n" .
                  "Content-Transfer-Encoding: base64\n\n" .
              $content2 . "\n\n";	
    }
  }
         $message.="--{$mime_boundary}--\n";
		 
if (!mail($to, '=?utf-8?B?'.base64_encode($subject).'?=', $message, $headers))
   echo "Error in mail";
  /* else if($send_files)
   {
	$historique=new Historique();
		$historique->admin =$_SESSION['uid'];
		$historique->rdv =$devis->prospect_id;
		$historique->dateedit=date("Y-m-d");
		$historique->action ="senddevismail";
		$historique->id_devis=$this->control->getRequest("id");
			
		
		
		if(!$historique->findfirst())
		{
			
		
		$historique->action_text ="a envoy&eacute le devis par email ";
		
		$historique->save();
			
	  }
	  }
			*/
			Dispatcher::sendTo("managesettings","action=view&id=".$this->control->getRequest("id")."&savedsendmail=1");
			
		}
				function updatemail()
	{
	      	usingModel("Rendezvou");
			usingClass("HTML");
			usingModel("Mail_template");
			usingModel("Contact");
			usingModel("Signature");
			$signature=new Signature();
			$contact= new Contact();
			$rendezvou = new Rendezvou();
			UsingModel("Rdv_groupe");
			$rdvg=new Rdv_groupe();
			$rendezvou->get($this->control->getRequest("rdv"));
			$mail_templates= new Mail_template();
		    $mail_templates->get($this->control->getRequest("typemail"));
			$rdvGroupes=$rdvg->getrdvGroupes($this->control->getRequest("rdv"));
			$contact_princi=$contact->getContactPrincipale($this->control->getRequest("rdv"));
			$content=$mail_templates->content;
			$signature->admin=$_SESSION['uid'];
			if(!$signature->findfirst())
			{
			$signature->admin=-1;	
			$signature->findfirst();
			}
			//$devis_templates['subject']=$subject;
			if(!empty($contact_princi))
			{
			$content = str_replace(array("%NOM%", "%PRENOM%","%nom%","%prenom%"), array($contact_princi['nom'],$contact_princi['prenom'],$contact_princi['nom'],$contact_princi['prenom']),$content);
			}else
			{
				$content=str_replace('%nom% %prenom%',$rendezvou->name_respensable,$content);
				$content = str_replace(array("%PRENOM% %NOM%",'%nom% %prenom%'), array($rendezvou->name_respensable,$rendezvou->name_respensable),$content);
			}
			
			
			
			if(count($rdvGroupes)>1||count($rdvGroupes)<1) 
			{
			$content=str_replace('%groupe%','Tanitoss',$content);
			$subject=str_replace('%groupe%','Tanitoss',$mail_templates->subject);	
			}
			else{
				$content=str_replace('%groupe%',$rdvGroupes[0]['name'],$content);
			$subject=str_replace('%groupe%',$rdvGroupes[0]['name'],$mail_templates->subject);
				}
			$mail_templates->content=$content;
			$mail_templates->subject=$subject;
			
			
			
			
			
			//$contents = str_replace(array("%NOM%", "%PRENOM%","<p>","<br>","</p>"), array($user->nom ,$user->prenom,"\n","\n","\n"),  $mail_templates->content);
		$item_id="content_".$mail_templates->id;
		$html=' <li>
		<label>Objet</label>
	<input type="text" name="subject"  value="'.($mail_templates->subject).'" />
	</li>
  
	<li>
		<label>Votre Email</label>
	<textarea name="'.$item_id.'" id="'.$item_id.'"  rows="20" cols="50">'.$mail_templates->content .'<br>'.$signature->signature.'</textarea>
	</li>
	
			';
			
		
			 die((string)$html );	
	}
		
		
		 function edit() 
		{	usingModel("Admin");
			usingModel("Permission_map");
			usingModel("Controller_fubctionsmap");
			usingModel("Type_vente");
			$_SESSION['id_rendevou']=$this->control->getRequest("id");
			usingModel("But");
			usingModel("Etat");
			usingModel("Groupe");
			usingModel("Entreprise");
			usingModel("Rendezvou");
			usingClass("HTML");
			usingModel("Relanced_bies");
			usingModel("Private_rdv_access");
		
			$private=new Private_rdv_access();
			$type_vente=new Type_vente();
			$permission=new Permission_map();
			$function=new Controller_fubctionsmap();
			$relanced=new Relanced_bies();
			
			$but = new But();
			$etat = new Etat();
			$group = new Groupe();
				$entreprise = new Entreprise();
			$function_id=$function->getFunctionID("edit",3);
			$admin=new Admin();
			$admin->get($_SESSION['uid']);
			$rendezvou = new Rendezvou();

			$rendezvou->get($this->control->getRequest("id"));
			if(!$permission->hasAccessTo($function_id,$_SESSION['uid'] )
)
			{	//echo "permission denied";
				
			}
			else if((!$private->hasAccessTo($admin->user_type,$_SESSION['uid']))&&($rendezvou->private==1))
			{
				$view = new View("access_denied.tpl");	
				return $view->getString();
			}
			
			$relancedby1=$relanced->getrelancedby1($this->control->getRequest("id"));
			$relancedby2=$relanced->getrelancedby2($this->control->getRequest("id"));
			$relancedby3=$relanced->getrelancedby3($this->control->getRequest("id"));
			$listType=$type_vente->getList();
			$groupes = $group->getarray();
			if($this->control->getRequest("id"))
			{
				foreach ($listType as &$cat)
				{
					$cat["selected"] = $type_vente->hasType($this->control->getRequest("id"),$cat["id"]);

				}
				
				foreach ($groupes as &$gr)
				{
					$gr["selected"] = $rendezvou->hasGroupe($this->control->getRequest("id"),$gr["id"]);
				}
			}
				$entreprises = $entreprise->getarray();
			
			
			$admins=$admin->getAdmins();
			foreach ($admins as &$gr)
				{
					for($i=0;$i<count($relancedby1);$i++)
				{ if($relancedby1[$i]['relanced_by1']==$gr['id'])
					$gr["selected"] =1;
				}
				}
				$admins2=$admin->getAdmins();
			foreach ($admins2 as &$gr)
				{
					for($i=0;$i<count($relancedby2);$i++)
				{ if($relancedby2[$i]['relanced_by2']==$gr['id'])
					$gr["selected"] =1;
				}
				}
				$admins3=$admin->getAdmins();
			foreach ($admins3 as &$gr)
				{
					for($i=0;$i<count($relancedby3);$i++)
				{ if($relancedby3[$i]['relanced_by3']==$gr['id'])
					$gr["selected"] =1;
				}
				}
			$view = new View();

			$view->assign("rendezvous", $rendezvou);
			$view->assign("buts", $but->getarray());
			$view->assign("type_ventes",$listType);
			$view->assign("etats", $etat->getarray());
			$view->assign("groups", $groupes);
				$view->assign("entreprises", $entreprises);
			$view->assign("admins", $admins);
			$view->assign("admins2", $admins2);
			$view->assign("admins3", $admins3);
			$view->assign("admins4", $admin->getAdmins());
			
			$view->assign("type", $admin->user_type);
			$view->assign("editor", HTML::generateTinyMCE());
			$view->assign("updateur4", Dispatcher::getPageUrl("managesettings", "action=ajaxedit"));
			if($this->control->getRequest("id"))
			$view->assign("daterelance", HTML::generateDateSelector("daterelance", unformatdate($rendezvou->daterelance?$rendezvou->daterelance:"")));
		else
			$view->assign("daterelance", HTML::generateDateSelector("daterelance", unformatdate($rendezvou->daterelance?$rendezvou->daterelance:date("Y-m-d"))));
			$view->assign("daterelance1", HTML::generateDateSelector("daterelance1", unformatdate($rendezvou->date_relance1?$rendezvou->date_relance1:"")));
			$view->assign("daterelance2", HTML::generateDateSelector("daterelance2", unformatdate($rendezvou->date_relance2?$rendezvou->date_relance2:"")));
			$view->assign("datedeplacement", HTML::generateDateSelector("datedeplacement", unformatdate($rendezvou->datedeplacement?$rendezvou->datedeplacement:date("Y-m-d"))));
			$view->assign("dateselectorjs", HTML::generateDateSelectorJS());
			$view->assign("updateur5", Dispatcher::getPageUrl("managesettings", "action=ajaxedit1"));
			$view->assign("updateur_product", Dispatcher::getPageUrl("managesettings", "action=addproduct"));
			//$view->assign("type", $admin->user_type);
			return $view->getString();
		}
		
	

		function ajaxedit()
		{
			usingModel("Admin");
			$admin = new Admin();
			$admin->username=$this->control->getRequest("username");
			
			if(!$this->control->getRequest("identite"))
			{
				die("Vous devez donner l'identité de la société   ");
			}
			
			else if(!$this->control->getRequest("but_visit"))
			{
				die("Vous devez donner le but du visit");
			}
			
			else
			{
			
			die((string)"1");
			}

		}
		
		function ajaxedit1()
		{
			usingModel("Admin");
			$admin = new Admin();
			$admin->username=$this->control->getRequest("username");
			
			if(!$this->control->getRequest("identite"))
			{
				die("Vous devez donner l'identité de la société   ");
			}
			
			else if(!$this->control->getRequest("but_visit"))
			{
				die("Vous devez donner le but du visit");
			}
			
			else
			{
			
			die((string)"1");
			}


		}

		function doedit() 
		{
		//echo $this->control->getRequest("valide");exit;
		usingModel("Rendezvou");
		usingModel("Type_vente");
		usingClass("HTML");
		$rendezvou = new Rendezvou();
		$type_vente=new Type_vente();
		usingModel("Historique");
		$rendezvou->get($this->control->getRequest("id"));
		$but_visit=$this->control->getRequest("but_visit");
		$groupes=$this->control->getRequest("groupes")?$this->control->getRequest("groupes"):array(1);
		
		$this->control->matchRequest($rendezvou, array("objectifrelance","objectifrelance1","objectifrelance1","identite", "but_visit","name_respensable", "telephone","telephone1", "mail", "address","registrecom","tva","note", "status", "titlefile4","private" ));
		$date1=explode("-",$_POST['daterelance']);
		$date2=explode("-",$_POST['daterelance1']);
		$date3=explode("-",$_POST['daterelance2']);
		//$date4=explode("-",$_POST['datedeplacement']);
		if(!$this->control->getRequest("id"))
		{
			$rendezvou->dateadded=date("Y-m-d");
		}
		else
		$rendezvou->dateupdate=date("Y-m-d");
	   $rendezvou->entreprise =  $this->control->getRequest("entreprise")?$this->control->getRequest("entreprise"):1;
		$rendezvou->daterelance =  $date1[2]."-".$date1[1]."-".$date1[0];
		$rendezvou->date_relance1 =  $date2[2]."-".$date2[1]."-".$date2[0];
		$rendezvou->date_relance2 =  $date3[2]."-".$date3[1]."-".$date3[0];
		//$rendezvou->datedeplacement =  $date4[2]."-".$date4[1]."-".$date4[0];
		$rendezvou->private=$_POST['private'];
		$rendezvou->admin=$this->control->getRequest("gerant")?$this->control->getRequest("gerant"):$_SESSION['uid'];
		$iddddd=$rendezvou->save();
		$historique=new Historique();
		$historique->admin =$_SESSION['uid'];
		$historique->rdv =$iddddd;
		$historique->dateedit=date("Y-m-d");
		if($this->control->getRequest("id"))
		{
		
		$historique->action ="updatefiche";
			
		}
		else
		{
		$historique->action="addfiche";
		}
		
		if(!$historique->findfirst())
		{
			if($this->control->getRequest("id"))
		{
		
		$historique->action_text ="a modifié le prospect ";
			
		}
		else
		{
		$historique->action_text ="a ajouté le prospect";
		}
		$historique->save();
			
		}	
	
	
		if($iddddd)
		{
			$type_vente->clearType_vente($iddddd);
			foreach ($but_visit as $type)
			{
				$type_vente->addrdvTypeVente($iddddd,$type);
			}
			
			$rendezvou->clearGroupe($iddddd);
			foreach ($groupes as $groupe)
			{
				$rendezvou->addRdvGroupe($iddddd,$groupe);
			}
			
			if($this->control->getRequest("admin"))
		{
			$admins=$this->control->getRequest("admin");
	
				$rendezvou->addRdvRelancedby1($iddddd,$admins);

		}
		else{
			$rendezvou->addRdvRelancedby1($iddddd,array($_SESSION['uid']));
		}
		if($this->control->getRequest("admin2"))
		{
			$admins=$this->control->getRequest("admin2");

				$rendezvou->addRdvRelancedby2($iddddd,$admins);

		}
		if($this->control->getRequest("admin3"))
		{$admins=$this->control->getRequest("admin3");

				$rendezvou->addRdvRelancedby3($iddddd,$admins);

		}
			
		}
		$rendezvou->get($iddddd);

		if ($filename1=uploadFile('file1',"user_files/"))
			{
				$rendezvou->file1 = $filename1;
				//echo $filename;exit;
				$rendezvou->save();
			}
		if ($filename2=uploadFile('file2',"user_files/"))
			{
			$rendezvou->file2 = $filename2;
			//echo $filename;exit;
			$rendezvou->save();
			}
		if ($filename3=uploadFile('file3',"user_files/"))
		{
			$rendezvou->file3 = $filename3;
			//echo $filename;exit;
			$rendezvou->save();
		}
		if ($filename4=uploadFile('file4',"user_files/"))
		{
			$rendezvou->file4 = $filename4;
		//echo $filename;exit;
			$rendezvou->save();
		}
		if ($filename5=uploadFile('file5',"user_files/"))
		{
			$rendezvou->file5 = $filename5;
			//echo $filename;exit;
			$rendezvou->save();
			
			
		}

		Dispatcher::sendTo("managesettings","action=view&id=".$rendezvou->id);
		//Dispatcher::sendTo("managesettings");
}	



 function editrelance() 
		{
		
		
		
	//	$this->setMasterTemplate("adminindexoncommerc.tpl");
		
		$_SESSION['id_rendevou']=$this->control->getRequest("id");
		 usingModel("But");
		  usingModel("Etat");
	       usingModel("Rendezvou");
			usingClass("HTML");
			  usingModel("Admin");
			    usingModel("Relanced_bies");
			/*usingModel("Admin");		
		
		$admin = new Admin();*/
		$but = new But();
		$etat = new Etat();
		$admin = new Admin();
		$relanced=new Relanced_bies();
	//$admin->get($_SESSION['uid']);
			
			
			
		
			
		$rendezvou = new Rendezvou();
			//$rendezvous = $rendezvou->getArray();
			
			$rendezvou->get($this->control->getRequest("id"));	
			
			//var_dump($rendezvou);exit;
			/*
	if(isset($_SESSION['id_membre']))
		{
		$idcommercial=$_SESSION['id_membre'];
		}
		else
		{
			$idcommercial=$this->control->getRequest("commercial_id");
			
		}
		*/
		$relancedby1=$relanced->getrelancedby1($this->control->getRequest("id"));
			$relancedby2=$relanced->getrelancedby2($this->control->getRequest("id"));
			$relancedby3=$relanced->getrelancedby3($this->control->getRequest("id"));
		$admins=$admin->getAdmins();
			foreach ($admins as &$gr)
				{
					for($i=0;$i<count($relancedby1);$i++)
				{ if($relancedby1[$i]['relanced_by1']==$gr['id'])
					$gr["selected"] =1;
				}
				}
				$admins2=$admin->getAdmins();
			foreach ($admins2 as &$gr)
				{
					for($i=0;$i<count($relancedby2);$i++)
				{ if($relancedby2[$i]['relanced_by2']==$gr['id'])
					$gr["selected"] =1;
				}
				}
				$admins3=$admin->getAdmins();
			foreach ($admins3 as &$gr)
				{
					for($i=0;$i<count($relancedby3);$i++)
				{ if($relancedby3[$i]['relanced_by3']==$gr['id'])
					$gr["selected"] =1;
				}
				}
			
			$view = new View();
			
			$view->assign("rendezvous", $rendezvou);
		//	$view->assign("commercial_id", $idcommercial);	
				$view->assign("buts", $but->getarray());
				$view->assign("etats", $etat->getarray());
				$view->assign("admins", $admins);
				$view->assign("admins2", $admins2);
				$view->assign("admins3", $admins3);
			$view->assign("editor", HTML::generateTinyMCE());
			$view->assign("updateur4", Dispatcher::getPageUrl("managesettings", "action=ajaxedit"));
			$view->assign("daterelance", HTML::generateDateSelector("daterelance", unformatdate($rendezvou->daterelance)));
			$view->assign("daterelance1", HTML::generateDateSelector("daterelance1", unformatdate($rendezvou->date_relance1)));
			$view->assign("daterelance2", HTML::generateDateSelector("daterelance2", unformatdate($rendezvou->date_relance2)));
			$view->assign("dateselectorjs", HTML::generateDateSelectorJS());
			$view->assign("updateur5", Dispatcher::getPageUrl("managesettings", "action=ajaxedit1"));
			 $view->assign("updateur_product", Dispatcher::getPageUrl("managesettings", "action=addproduct"));
			 	//$view->assign("type", $admin->user_type);
			 return $view->getString();
		}
 


function doeditrelance() 
		{
			//echo $this->control->getRequest("valide");exit;
			usingModel("Rendezvou");
			usingClass("HTML");
			
			usingModel("Historique");
		
		
			$rendezvou = new Rendezvou();
		  
		 
		   		$rendezvou->get($this->control->getRequest("id"));
		   
				
			$this->control->matchRequest($rendezvou, array("objectifrelance","objectifrelance1","objectifrelance2","identite", "but_visit","name_respensable", "telephone","telephone1", "mail", "address","registrecom","tva","note", "status","titlefile4" ));
			
			$date1=explode("-",$_POST['daterelance']);
			$date2=explode("-",$_POST['daterelance1']);
			$date3=explode("-",$_POST['daterelance2']);

			if(!$this->control->getRequest("id"))
			{
			$rendezvou->dateadded=date("Y-m-d");
			}
			else
	    	$rendezvou->dateupdate=date("Y-m-d");
			 $rendezvou->daterelance =  $date1[2]."-".$date1[1]."-".$date1[0];
			 $rendezvou->date_relance1 =  $date2[2]."-".$date2[1]."-".$date2[0];
			 $rendezvou->date_relance2 =  $date3[2]."-".$date3[1]."-".$date3[0];
			 
       // var_dump( $rendezvou->daterelance)."/".var_dump($rendezvou->daterelance) ;
			$iddddd=$rendezvou->save();
			$historique=new Historique();
			$historique->admin =$_SESSION['uid'];
			$historique->rdv =$this->control->getRequest("id");
			$historique->dateedit=date("Y-m-d");
			$historique->action ="editrelance";
				
			
			
			if(!$historique->findfirst())
			{
				
			
			$historique->action_text ="a modifi&eacute; la date de r&eacute;lance";
			
			$historique->save();
			}
			$rendezvou->get($iddddd);
		if($this->control->getRequest("admin"))
		{
			$admins=$this->control->getRequest("admin");
			
	
				$rendezvou->addRdvRelancedby1($iddddd,$admins);
		}
		if($this->control->getRequest("admin2"))
		{
			$admins=$this->control->getRequest("admin2");
				$rendezvou->addRdvRelancedby2($iddddd,$admins);

		}
		if($this->control->getRequest("admin3"))
		{$admins=$this->control->getRequest("admin3");
	
				$rendezvou->addRdvRelancedby3($iddddd,$admins);
		}
			if ($filename1=uploadFile('file1',"user_files/"))
			{
				$rendezvou->file1 = $filename1;
				//echo $filename;exit;
				$rendezvou->save();
			}
			if ($filename2=uploadFile('file2',"user_files/"))
			{
				$rendezvou->file2 = $filename2;
				//echo $filename;exit;
				$rendezvou->save();
			}
			if ($filename3=uploadFile('file3',"user_files/"))
			{
				$rendezvou->file3 = $filename3;
				//echo $filename;exit;
				$rendezvou->save();
			}
			if ($filename4=uploadFile('file4',"user_files/"))
			{
				$rendezvou->file4 = $filename4;
				//echo $filename;exit;
				$rendezvou->save();
			}
			if ($filename5=uploadFile('file5',"user_files/"))
			{
				$rendezvou->file5 = $filename5;
				//echo $filename;exit;
				$rendezvou->save();
			}

			
			Dispatcher::sendTo("managesettings","action=view&id=".$this->control->getRequest("id"));
			//Dispatcher::sendTo("managesettings");
}	




function addfiles()
		{
		    $urlretourbtn=$_SESSION['admincontinue'] ;
			usingModel("Rendezvou");
			$rendezvou = new Rendezvou();
			usingClass("HTML");
		 	usingModel("Permission_map");
			usingModel("Controller_fubctionsmap");
			usingModel("Rdv_file");
			$permission=new Permission_map();
			$function=new Controller_fubctionsmap();
			$function_id=$function->getFunctionID("addinvoice",3);
			/*if(!$permission->hasAccessTo($function_id,$_SESSION['uid'] ))
			{	//echo "permission denied";
					$view = new View("access_denied.tpl");	
					return $view->getString();
			}*/
			$rdvfile= new Rdv_file();
			
			$rdvfiles=$rdvfile->getfiles($this->control->getRequest("id"));
			$rendezvou->get($this->control->getRequest("id"));
			$urlretour="index.php?op=managesettings&action=addfiles";
			$urlretour.="&id=".$this->control->getRequest("id");
		   $_SESSION['admincontinue']=$urlretour;
			$view = new View();
			$view->assign("rendezvou", $rendezvou);
			$view->assign("rdvfiles", $rdvfiles);
			$view->assign("urlretourbtn",$urlretourbtn);
			$view->assign("urlretourbtn",$urlretourbtn);			
			return $view->getString();
		}


function deletefile(){
			usingModel("Rdv_file");
			$dossier_file= new Rdv_file();
			$dossier_file->get($this->control->getRequest("id"));
			$dossier_file->delete();
			if($this->control->getRequest("isAjax"))
			{
				echo $this->control->getRequest("id");
				exit;
			}
			Dispatcher::sendTo("managesettings","action=addfiles&id=".$this->control->getRequest("rdv"));
		}
/**
		 * uploadFiles
		 *
		 */
		function uploadFiles() 
		{	
		usingModel("Rdv_file");
			if (!empty($_FILES)) {

				$tempFile = $_FILES['Filedata']['tmp_name'];
				$targetPath = 'user_files/rdvfiles/'.$this->control->getRequest("rdv").'/';
				if(!file_exists($targetPath)){
						 mkdir($targetPath, 0777, true);
					}
				$targetFile =  str_replace('//','/',$targetPath) . $_FILES['Filedata']['name'];	
				if(move_uploaded_file($tempFile,$targetFile))
				{
				
				$dossier_file= new Rdv_file();
				$dossier_file->rdv  = $this->control->getRequest("rdv");
				$dossier_file->filename = $_FILES['Filedata']['name'];
				  $dossier_file->date_add=date("Y-m-d");
				$id = $dossier_file->save();
				}
				echo $id;exit;
			}

		}
function addinvoice()
		{
		    $urlretourbtn=$_SESSION['admincontinue'] ;
			usingModel("Rendezvou");
			$rendezvou = new Rendezvou();
			usingClass("HTML");
		 	usingModel("Permission_map");
			usingModel("Controller_fubctionsmap");
			usingModel("Invoice");
			$permission=new Permission_map();
			$function=new Controller_fubctionsmap();
			$function_id=$function->getFunctionID("addinvoice",3);
			if(!$permission->hasAccessTo($function_id,$_SESSION['uid'] ))
			{	//echo "permission denied";
					$view = new View("access_denied.tpl");	
					return $view->getString();
			}
			$rdvnote= new Invoice();
			$rdvnote->get($this->control->getRequest("id"));
			
			$rendezvou->get($this->control->getRequest("id"));print $rdvnote->get($this->control->getRequest("id"));
			$urlretour="index.php?op=managesettings&action=addinvoice";
			$urlretour.="&id=".$this->control->getRequest("id");
		   $_SESSION['admincontinue']=$urlretour;
			$view = new View();
			$view->assign("rendezvou", $rendezvou);
			$view->assign("rdvnote", $rdvnote);
			$view->assign("datefacture", HTML::generateDateSelector("datefacture", unformatdate($rdvnote->datefacture?$rdvnote->datefacture:date("Y-m-d"))));
			$view->assign("dateselectorjs", HTML::generateDateSelectorJS());
			$view->assign("editor", HTML::generateTinyMCE());
			$view->assign("urlretourbtn",$urlretourbtn);
			$view->assign("urlretourbtn",$urlretourbtn);			
			return $view->getString();
		}


function doaddinvoice()
		{
			usingModel("Invoice");
			$rdvnote= new Invoice();
			usingModel("Rendezvou");
			$rendezvou = new Rendezvou();
			$rdvnote->rdv=$this->control->getRequest("rdv");
			$idrdv=$rdvnote->rdv;
			
			$date1=explode("-",$_POST['datefacture']);
	

			 $rdvnote->datefacture =  $date1[2]."-".$date1[1]."-".$date1[0];
			
			$rdvnote->nbfacture=$this->control->getRequest("nbfacture");
			$rdvnote->montant=$this->control->getRequest("montant");
			
			if ($filename1= uploadFile("file1", "user_files/"))
			{
				$rdvnote->file1 = $filename1;
				//echo $filename;exit;
				
			}
			
			
			
			
			
			$rdvnote->admin=$_SESSION["uid"];
			//$rdvnote->content=$this->control->getRequest("content");
			$rdvnote->datecrea=date('Y-m-d H:i:s');
			$rdvnote->save();
				
			$rendezvou->get($idrdv);
			  $rendezvou->dateupdate=date("Y-m-d");
			$rendezvou->commentaires=$rendezvou->commentaires+1;
			$rendezvou->save();
			Dispatcher::sendTo("managesettings","action=view&id=".$this->control->getRequest("rdv")."&savedinvoice=1");
		}


function deletedevisnote(){
			usingModel("Devisnotes");
			usingModel("Permission_map");
			usingModel("Controller_fubctionsmap");
			$permission=new Permission_map();
			$function=new Controller_fubctionsmap();
			$function_id=$function->getFunctionID("deletedevisnote",3);
			if(!$permission->hasAccessTo($function_id,$_SESSION['uid'] ))
			{	//echo "permission denied";
					$view = new View("access_denied.tpl");	
					return $view->getString();
			}
			$devisnotes=new Devisnotes();
			$rslt=$devisnotes->delete($this->control->getRequest("id"));
	Dispatcher::sendTo("managesettings","action=view&id=".$this->control->getRequest("rdv"));
	}
	function deletefacturenote(){
			usingModel("Facturenotes");
			usingModel("Permission_map");
			usingModel("Controller_fubctionsmap");
			$permission=new Permission_map();
			$function=new Controller_fubctionsmap();
			$function_id=$function->getFunctionID("deletefacturenote",3);
			if(!$permission->hasAccessTo($function_id,$_SESSION['uid'] ))
			{	//echo "permission denied";
					$view = new View("access_denied.tpl");	
					return $view->getString();
			}
			$devisnotes=new Facturenotes();
			$rslt=$devisnotes->delete($this->control->getRequest("id"));
	Dispatcher::sendTo("managesettings","action=view&id=".$this->control->getRequest("rdv"));
	}
	function deletepvnote(){
			usingModel("Pvnotes");
			usingModel("Permission_map");
			usingModel("Controller_fubctionsmap");
			$permission=new Permission_map();
			$function=new Controller_fubctionsmap();
			/*$function_id=$function->getFunctionID("deletedevisnote",3);
			if(!$permission->hasAccessTo($function_id,$_SESSION['uid'] ))
			{	//echo "permission denied";
					$view = new View("access_denied.tpl");	
					return $view->getString();
			}*/
			$pvnotes=new Pvnotes();
			$rslt=$pvnotes->delete($this->control->getRequest("id"));
	Dispatcher::sendTo("managesettings","action=view&id=".$this->control->getRequest("rdv"));
	}
	function deleterdvnote(){
		usingModel("Rendezvou");
		usingModel("Permission_map");
			usingModel("Controller_fubctionsmap");
			$permission=new Permission_map();
			$function=new Controller_fubctionsmap();
			$function_id=$function->getFunctionID("deleterdvnote",3);
			if(!$permission->hasAccessTo($function_id,$_SESSION['uid'] ))
			{	//echo "permission denied";
					$view = new View("access_denied.tpl");	
					return $view->getString();
			}
			$rendezvou = new Rendezvou();
			$rendezvou->get($this->control->getRequest("id"));
			
			$rendezvou->note="";
			//var_dump($rendezvou);exit;
			$rdv=$rendezvou->save();
			Dispatcher::sendTo("managesettings","action=view&id=".$this->control->getRequest("id"));
		}
		/**
		 * Export users in csv
		 *
		 */
		function export()
		{
			usingModel("User");
			usingClass("IOStream");
			$user = new User();
			$users = $user->getExportArray();
			$csv = array();
			$csv[] = "No,Civilite,Nom,Prenom,Complement Nom,Email,Mot de passe,Adresse,Code postal,Ville,Pays,Date de naissance,Tel,GSM,Sports,Newsletter RAFTIM,Newsletter Partenaires";
			foreach ($users as $useritem)
			{
				$csv[] = implode(",", $useritem); 
			}
			$csvstring = implode("\r\n", $csv);
			IOStream::generateDownloadHeaders("exportclients.csv");
			echo $csvstring;
			die();
		}
		
		function search()
   {  		usingModel("Rendezvou");
			usingModel("Groupe");
			usingModel("Etat");
			usingClass("Grid");
			usingClass("HTML");
			usingModel("Admins_groupe");
			usingModel("Admin");
			usingModel("Private_rdv_access");
			$private=new Private_rdv_access();
			$rendezvou = new Rendezvou();
			$groupe = new Groupe();
			$etat=new Etat();
			$admin_group=new Admins_groupe();
			$admin=new Admin();
			$admin->get($_SESSION['uid']);
			$urlretour="index.php?op=managesettings&action=search";
			
			if($this->control->getRequest("dosearch")=='dosearch')
			{
				$grid = new Grid($rendezvou);
				$grid->setFields(array(
			    "Réf"=>"id",
					"Date"=>"dateadded",
					"Date relance 1"=>"daterelance",
					"Date relance 2"=>"date_relance1",
					"Date relance 3"=>"date_relance2",
					"Date mise à jour"=>"dateupdate",
					"Etat"=>"status",
					"Groupe"=>"groupe",
					
					"Société"=>"identite"
				
					
			));
			$ad_groups=$admin_group->getAdminGroups($_SESSION['uid']);
			if(!$private->hasAccessTo($admin->user_type,$_SESSION['uid']))
			{	//echo "permission denied";
				$grid->addCondition('rendezvous.private=0');
			}
		//  $ad_groups="";
			//$grid->addModifier("logo","afficherimage", "true");
			$grid->addColumnLink("name", Dispatcher::getPageUrl("managesettings", "action=edit"));
			/*if (isset($_POST['ref']))
			{ */
		
				if($this->control->getRequest("dateadded"))
				{
					$date = explode("-",$this->control->getRequest("dateadded"));
					$date1 = $date[2]."-".$date[1]."-".$date[0];
				}
				else
				{
					$date1 = "";
				}
				if($this->control->getRequest("daterelance"))
				{
					$date = explode("-",$this->control->getRequest("daterelance"));
					$date2 = $date[2]."-".$date[1]."-".$date[0];
				}
				else
				{
					$date2 = "";
				}
				
				if($this->control->getRequest("dateupdate"))
				{
					$date = explode("-",$this->control->getRequest("dateupdate"));
					$date3 = $date[2]."-".$date[1]."-".$date[0];
				}
				else
				{
					$date3 = "";
				}
				
				
				if($this->control->getRequest("ref"))
				$grid->addCondition('rendezvous.id  = "'.$this->control->getRequest("ref").'"');
				if($this->control->getRequest("email")!="")
			{
				$grid->addCondition('(rendezvous.mail like "%'.addslashes($this->control->getRequest("email")).'%"  or "'.$this->control->getRequest("email").'" in (select email from contacts where contacts.email  like "%'.addslashes($this->control->getRequest("email")).'%" and  contacts.rdv=rendezvous.id ))' );
			$urlretour.="&email=".$this->control->getRequest("email");
			
			}
			if($this->control->getRequest("tel"))
				$grid->addCondition('(rendezvous.telephone = "'.$this->control->getRequest("tel").'" or  rendezvous.telephone1 = "'.$this->control->getRequest("tel").'" or  "'.$this->control->getRequest("tel").'" in (select tel from contacts where contacts.tel = "'.$this->control->getRequest("tel").'" and  contacts.rdv=rendezvous.id ))');
			
				if($this->control->getRequest("dateadded"))
				$grid->addCondition('rendezvous.dateadded = "'.$date1.'"');
				if($this->control->getRequest("daterelance"))
				$grid->addCondition('rendezvous.daterelance = "'.$date2.'"');
				if($this->control->getRequest("dateupdate"))
				$grid->addCondition('rendezvous.dateupdate = "'.$date3.'"');
				if($this->control->getRequest("identite"))
				$grid->addCondition('rendezvous.identite  like "%'.addslashes($this->control->getRequest("identite")).'%"');
			if($this->control->getRequest("name_respensable"))
				$grid->addCondition('rendezvous.name_respensable  like "%'.addslashes($this->control->getRequest("name_respensable")).'%"');
				if($this->control->getRequest("group"))
				$grid->addCondition('rdv_groupes.id_groupe  = "'.$this->control->getRequest("group").'"');
			if($this->control->getRequest("group"))
				$grid->addCondition('rdv_groupes.id_groupe  = "'.$this->control->getRequest("group").'"');
			if($this->control->getRequest("group"))
				$grid->addCondition('rdv_groupes.id_groupe  = "'.$this->control->getRequest("group").'"');
			if($this->control->getRequest("etat"))
				$grid->addCondition('rendezvous.status  = "'.$this->control->getRequest("etat").'"');
			if($this->control->getRequest("nom"))
				$grid->addCondition('("'. $this->control->getRequest("nom").'" in (select nom from contacts where contacts.nom  like "%'.addslashes($this->control->getRequest("nom")).'%" and  contacts.rdv=rendezvous.id ))');
			if($this->control->getRequest("prenom"))
				$grid->addCondition( '("'.$this->control->getRequest("prenom").'" in (select prenom from contacts where contacts.prenom  like "%'.addslashes($this->control->getRequest("prenom")).'%" and  contacts.rdv=rendezvous.id ))');
			
			/*}
			else{
				
				if($admin->user_type==4)
			
				$grid->addCondition('rendezvous.admin='.$admin->id);
			}*/
			

		     $grid->setDelegate("getListprospects");
	
			$grid->addColumn("Visualiser", Dispatcher::getPageUrl("managesettings", "action=view"), "Visualiser", "images/adp_eye.png");
			
				$grid->addColumn("Commenter", Dispatcher::getPageUrl("managesettings", "action=addnote"), "commentaires", "images/contacte.png","makeYesNo","images/adp_comment.png");
					$grid->addColumn("Envoyer email", Dispatcher::getPageUrl("managesettings", "action=sendmail"), "Email", "images/adp_email.png");
					$grid->addColumn("Listes", Dispatcher::getPageUrl("managesettings", "action=addtolist"), "Listes", "images/adp_list.png");
					//	$grid->addColumn("Imprimer", Dispatcher::getPageUrl("managesettings", "action=printcv"), "Commenter", "images/awb.png");
			$grid->addEditField(Dispatcher::getPageUrl('managesettings', 'action=edit'), "Editer", "images/edit.gif", "Ajouter", "images/add.gif");
		
			//	$grid->addColumn("Fiche", Dispatcher::getPageUrl("managesettings", "action=view"), "Fiche", "images/view.gif");
			$grid->addDeleteField(Dispatcher::getPageUrl('managesettings', 'action=delete&return='.$this->control->getBase64return()), "Supprimer", "images/delete_ico.jpg", "Supprimer ce client ?");
			$grid->setEmptyMessage("Aucun client à afficher");
			}
		//	$grid->surpressAdd();
			$view = new View();
				$listGroup=$groupe->getarray();
			
			if($_SESSION['uid'])
			   foreach ($listGroup as &$cat)
			    {
			   
			    $cat["selected"] = $admin_group->hasGroup($_SESSION['uid'] ,$cat["id"]);
					    
			   }
			  // $listClient=$rendezvou->getListIdentite($ad_groups);
			  // $listRefs=$rendezvou->getListRefs($ad_groups);
			  
			  if($this->control->getRequest("dosearch")=='dosearch')
			{
				$now=$this->control->getRequest("dateupdate");
				$daterelance=$this->control->getRequest("daterelance");	
				$dateadded=$this->control->getRequest("dateadded");					
				$view->assign("ref",$this->control->getRequest("ref"));
				$view->assign("identite",$this->control->getRequest("identite"));
				$view->assign("name_respensable",$this->control->getRequest("name_respensable"));
				$view->assign("email",$this->control->getRequest("email"));
				$view->assign("tel",$this->control->getRequest("tel"));	
				$view->assign("group",$this->control->getRequest("group"));	
				$view->assign("dateupdate",$this->control->getRequest("dateupdate"));		
				$view->assign("dateadded",$this->control->getRequest("dateadded"));	
				$view->assign("daterelance",$this->control->getRequest("daterelance"));					
				$view->assign("list", $grid->compile());
			}
			
			else
			{
				$view->assign("list", "");
			}
			//$view->assign("date", HTML::generateDateSelector("date", unformatdate($rendezvou->dateadded)));
			//$view->assign("dateselectorjs", HTML::generateDateSelectorJS());
			$view->assign("daterelance", HTML::generateDateSelector("daterelance", $daterelance));
			$view->assign("dateupdate", HTML::generateDateSelector("dateupdate", $now));
			$view->assign("dateadded", HTML::generateDateSelector("dateadded", $dateadded));
				$view->assign("js", HTML::generateDateSelectorJS());
			$view->assign("groups", $listGroup);
			$view->assign("etats", $etat->getarray());
			$view->assign("private", $private->hasAccessTo($admin->user_type,$_SESSION['uid']));
			return $view->getString();
   }
   function edit_deplacement(){
	   usingClass("HTML");
		usingModel("Rendezvou");
		$deplacement = new Rendezvou();
		 usingModel("Admin");
		$admin = new Admin();
		$admins=$admin->getAdmins();

		$deplacement->get($this->control->getRequest("id"));
		
	   	$view = new View();
		$view->assign("dateselectorjs", HTML::generateDateSelectorJS());
		$view->assign("datedeplacement", HTML::generateDateSelector("datedeplacement", unformatdate($deplacement->datedeplacement!="0000-00-00"?$deplacement->datedeplacement:date("Y-m-d"))));
		$view->assign("deplacement", $deplacement);
		$view->assign("admins", $admins);
		return $view->getString();	  
   }
   
   
   function doeditdeplacement()
   {
	 usingModel("Rendezvou");
	 usingModel("Historique");
	$deplacement = new Rendezvou();
	 $deplacement->get($this->control->getRequest("id"));
	 $dat=$deplacement->datedeplacement;
	 $date4=explode("-",$_POST['datedeplacement']);
	$deplacement->datedeplacement =  $date4[2]."-".$date4[1]."-".$date4[0];
	$deplacement->heuredeplacement=$this->control->getRequest("heuredeplacement");
	 $deplacement->objectifdeplacement=$this->control->getRequest("objectifdeplacement");
	 $deplacement->id_coursier=$this->control->getRequest("id_coursier");
	 $deplacement->depla_isdone=$this->control->getRequest("depla_isdone")?1:0;
	 $iddddd=$deplacement->save();
			$historique=new Historique();
			$historique->admin =$_SESSION['uid'];
			$historique->rdv =$this->control->getRequest("id");
			$historique->dateedit=date("Y-m-d");
			$historique->action ="edit_deplacement";
				
			
			
			if(!$historique->findfirst())
			{
				
			if($dat!="0000-00-00")
			$historique->action_text ="a modifi&eacute; le d&eacute;placemnt";
			else
				$historique->action_text ="a ajout&eacute; un d&eacute;placemnt";
				
			$historique->save();
			}
	   Dispatcher::sendTo("managesettings","action=view&id=".$this->control->getRequest("id"));
   }
   
   
   
   
   function delete_deplacement()
   {
	 usingModel("Rendezvou");
	 usingModel("Historique");
	$deplacement = new Rendezvou();
	 $deplacement->get($this->control->getRequest("id"));
	$deplacement->datedeplacement ="0000-00-00";
	$deplacement->heuredeplacement=" ";
	 $deplacement->objectifdeplacement=" ";
	 $deplacement->id_coursier=" ";
	 $deplacement->depla_isdone=0;
	 $iddddd=$deplacement->save();
			$historique=new Historique();
			$historique->admin =$_SESSION['uid'];
			$historique->rdv =$this->control->getRequest("id");
			$historique->dateedit=date("Y-m-d");
			$historique->action ="delete_deplacement";
				
			
			
			if(!$historique->findfirst())
			{
				
			
			$historique->action_text ="a supprim&eacute; le d&eacute;placemnt";
			
			$historique->save();
			}
			//Dispatcher::sendTo("managesettings","action=view&id=".$this->control->getRequest("id"));
	   Dispatcher::sendTo("adminlogin","action=postlogin");
   }
function deplacement_pdf(){
	usingClass("HTML");
	usingModel("Rendezvou");
	usingModel("Contact");
	$deplacement = new Rendezvou();
	include(dirname(__FILE__) .'/../mpdf60/mpdf.php');
	$mpdf=new mPDF('c','','','',15,15,40,30,10,10);
	$date = date("Y-m-d");
	$date2 = date("d/m/Y");
	$footer = '<div class="foot" align="center" style="font-size:9pt">Tanit Online Services SARL:01,R&eacute;sidence EL Habib EL Mourouj 5, 2074  t&eacute;l:79.493.684 
MF:973157/GAM000</div>
</div>';

$header = '
<table width="100%" style="border-bottom: 1px solid #000000; vertical-align: bottom; font-family: Arial,sans-serif; font-size: 8.5pt;"><tr>
<td width="33%"><img src="images/groupes_logos/logo-tanitoss.png" style="width:350px;" /></td>
<td width="33%" align="center"></td>
<td width="33%" style="text-align: right;color:black;"><b>Tanit online Services SARL</b><br>
Adresse:01, R&eacute;sidence EL Habib Mourouj 5 Ben Arous, 2074<br>
Email:chedly.elkhelifi@tanitoss.com
<br>
T&eacute;l&eacute;phone:79 493 684<br>
Matricule Fiscale:973157/GAM000<br></td>
</tr></table>
';

$mpdf->SetHTMLHeader($header);
//$mpdf->SetHTMLHeader($headerE);
$mpdf->SetHTMLFooter($footer);
			
$html="";

$html.='<style type="text/css">


th {
    background-color:#EB800E;
    color: white;
	height:30px;
	font-weight:normal;
	border: 1px solid #000;
	//
}

#prod td{
	border: 1px solid ;

}

.design_tab{
border: 0px solid #EB800E;
border-spacing: 0px 0px;
border-bottom:none; empty-cells: hide;	
font-size: 13px;
font-family: Arial,sans-serif;
margin-top:15px;
}
#prod .total{
	border-bottom: 1px solid #fff;
	text-align:left;
	background-color:#fff;
	color:black;

}
.foot{
	 background-color: #EB800E;
	color: white;
	padding-top: 8px;
	padding-bottom: 8px;
}';
/*#footer{
	display:none;}*/
$html.='</style>
<h1 style="color:#eb800e;text-align:center;text-align:right;font-size:25px;font-family:Arial;font-weight:bold;line-height:0px;margin:0px;padding:0px"> Le '.$date2.'</h1>';
//$html.='<div style="text-align:right;">'.$date2.'</div>';


	$html.='<br /><br /><br />';
	
	
	$deplacementTOday=$deplacement->getListDeplacementToDay($date);
	foreach($deplacementTOday as $value)
	{
		if($_POST['dep_'.$value['id']])
		{
			$contact= new Contact();
			$contact_princi=$contact->getContactPrincipale($value['id']);
			
			
		$html.='<div class="row">';
		$html.='<fieldset>';
		
		$html.='<div class="title">';
$html.='<h1 style="font-size:23px;font-weight:bold;">'.utf8_encode($value["identite"]).'</h1>';
$html.='</div>';
$html.='<div>';
$html.='<span><strong>Adresse :</strong></span>'.utf8_encode($value["address"]);
$html.='</div>';
$html.='<div>';
$html.='<span><strong>Responsable: </strong></span>'.utf8_encode($value["name_respensable"]);
$html.='</div>';
$html.='<div>';
$html.='<span><strong>Email :</strong></span>'.utf8_encode($value["mail"]);
$html.='</div>';
$html.='<div>';
$html.='<span><strong>T&eacute;l :</strong></span>'.utf8_encode($value["telephone"]);
if ($value["telephone1"])
$html.='-'.$value["telephone1"];
$html.='</div>';

if ($contact_princi)
{
$html.='<div>';

$html.='<span style="color: #900;"><strong>Contact principal: </strong></span><br />';
 $html.='<div class="adpcomment">';
    $html.='<span><strong>Nom :</strong></span>'.utf8_encode($contact_princi['nom']).' '.utf8_encode($contact_princi['prenom']).'<br>';
	$html.='<span><strong>Fonction :</strong></span>'.utf8_encode($contact_princi['fonction']).'<br>';
 $html.='<span><strong>Email :</strong></span>'.utf8_encode($contact_princi['email']).'<br>';
	$html.='<span><strong>T&eacute;l :</strong></span>'.utf8_encode($contact_princi['tel']).'<br>';
	if($contact_princi['mobile'])
		$html.='<span><strong>Mobile :</strong></span>'.utf8_encode($contact_princi['mobile']);
    $html.='</div>';
$html.='</div>';           
}
if ($value["heuredeplacement"])
{
$html.='<div>';
$html.='<span><strong>Heure d&eacute;placement: </strong></span>'.utf8_encode($value["heuredeplacement"]);
$html.='</div>';           
}
$html.='<div>';
$html.='<span style="color: #900;"><strong>Objectif: </strong></span><br/>'.utf8_encode($value["objectifdeplacement"]);
$html.='</div>';

$html.='<div>';
//$html.='<span>Affect&eacute; &agrave;: </span>'.$value["coursier"];
		
		$html.='</fieldset>';
		$html.='</div>';
		$html.='<br />';
			$html.='<hr />';
		}
	}


	$mpdf->WriteHTML($html);
$mpdf->mirrorMargins = 0;
$tab=explode("-",$date);
//$filename='Facture_'.$ref.'.pdf';
$filename='deplacement_'.$tab[2].$tab[1].$tab[0].'_Tanitoss'.'.pdf';
//$filename='Facture '.$ref.' '.utf8_encode($devis->raison_sociale).' Tanitoss'.'.pdf';
$path='user_files/'.$filename;
//$mpdf->Output($path,'F');
$mpdf->Output();   
exit;
	}
	
	}
?>