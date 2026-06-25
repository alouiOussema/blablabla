<?php
	/**
	 * This controller is responsible for managing clients in the admin
	 *
	 */
/*error_reporting(E_ALL); 
/*error_reporting(E_ALL); 
ini_set("display_errors", 1);*/
	class AccountingController extends BaseController
	{
		var $default_op="listing";//default method that will be called if no parameter was specified
		var $mastertemplate = 'adminindexon.tpl';//mastertemplate used
		
		/**
		 * Class Contructor
		 * @param string $op - what action will be executed
		 */
		function AccountingController($op) 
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
		
			usingModel("Facture");
			usingModel("Rendezvou");
			usingModel("Groupe");
			usingClass("Grid");
			usingClass("HTML");
			usingModel("Admins_groupe");
			usingModel("Admin");
			$devis= new Facture();
			$groupe = new Groupe();
			$grid = new Grid($devis);
			$admin_group=new Admins_groupe();
			$admin=new Admin();
			$admin->get($_SESSION['uid']);
			$rendezvou= new Rendezvou();
			$grid->setFields(array(
			    "id"=>"id",
					"R&eacute;ference"=>"ref",
					"Prospect"=>"identite",
					"nom"=>"nom",
					"prenom"=>"prenom",
					"Statut"=>"status",
					"Total HT <br> sans remise"=>"tht_ss_remise",
					"Remise"=>"remise",
					"Total HT "=>"ht",
					"TVA "=>"tva_val",
					"Total TTC "=>"ttc",
					"Date"=>"date_facturation"
				
					
			));
			$ad_groups=$admin_group->getAdminGroups($_SESSION['uid']);
			
			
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
				$grid->addCondition('factures.ref = "'.$this->control->getRequest("ref").'"');
				if($this->control->getRequest("date"))
				$grid->addCondition('factures.date_facturation = "'.$date1.'"');
				/*if($this->control->getRequest("client"))
				$grid->addCondition('rendezvous.identite  like "%'.$this->control->getRequest("client").'%"');*/
				if($this->control->getRequest("an")&& $this->control->getRequest("an")!=0)
				$grid->addCondition('factures.an = "'.$this->control->getRequest("an").'"');
				if($this->control->getRequest("mois")&& $this->control->getRequest("mois")!=0)
				$grid->addCondition('factures.mois = '.$this->control->getRequest("mois").'');
				if($this->control->getRequest("group"))
				$grid->addCondition('factures.groupe_id = "'.$this->control->getRequest("group").'"');
			}
			
			$grid->addCondition('factures.statut<>1');
		     $grid->setDelegate("getList");
			$grid->addColumn("Visualiser", Dispatcher::getPageUrl("managefactures", "action=view"), "Visualiser", "images/adp_eye.png");
			//$grid->addColumn("Visualiser prospect", Dispatcher::getPageUrl("managesettings", "action=view"), "Visualiser", "images/view.gif");
			$grid->addColumnLink("identite",Dispatcher::getPageUrl("managesettings", "action=view"),array("id_prospect"));
					$grid->addColumn("Envoyer par email", Dispatcher::getPageUrl("managefactures", "action=sendmail"), "Email", "images/adp_email.png");
						$grid->addColumn("Visualiser", Dispatcher::getPageUrl("managefactures", "action=view"), "Visualiser", "images/adp_eye.png");
					$grid->addColumn("PDF", Dispatcher::getPageUrl("managefactures", "action=devis_pdf"), "Email", "images/icone_pdf.gif","",false,null,'target="_blank"');
			//	$grid->addColumn("Imprimer", Dispatcher::getPageUrl("managesettings", "action=printdevis"), "Imprimer", "images/icone_imprimer.gif");
				//$grid->addColumn("Commenter", Dispatcher::getPageUrl("managedevis", "action=addnote"), "commentaires", "images/contacte.png","makeYesNo","images/adp_comment.png");
			$grid->addEditField(Dispatcher::getPageUrl('managefactures', 'action=add_devis'), "Editer", "images/edit.gif", "Ajouter", "images/add.gif");
			$grid->addDeleteField(Dispatcher::getPageUrl('managefactures', 'action=delete&return='.$this->control->getBase64return()), "Supprimer", "images/delete_ico.jpg", "Supprimer cette facture ?");
			$grid->setEmptyMessage("Aucune facture &agrave;� afficher");
		/*//	$grid->surpressAdd();
			*/
				$listGroup=$groupe->getarray();
			
			if($_SESSION['uid'])
			   foreach ($listGroup as &$cat)
			    {
			   
			    $cat["selected"] = $admin_group->hasGroup($_SESSION['uid'] ,$cat["id"]);
					    
			   }
			   $listClient=$rendezvou->getListIdentite($ad_groups);
			   $listRefs=$devis->getListRefs($ad_groups);
			   $view = new View();
			 //s  var_dump();
			$view->assign("list", $grid->compile());
			
			$view->assign("date", HTML::generateDateSelector("date", unformatdate($devis->date)));
			$view->assign("dateselectorjs", HTML::generateDateSelectorJS());
			$view->assign("groups", $listGroup);
		$view->assign("refs", $listRefs);
			$view->assign("clients", $listClient);
			//$view->assign("private", $private->hasAccessTo($admin->user_type,$_SESSION['uid']));
			return $view->getString();
		}
function delete() 
		{
			usingModel("Permission_map");
			usingModel("Controller_fubctionsmap");
			usingModel("Facture_row");
			usingModel("Facturenotes");
			usingModel("Facture");
			usingModel("Historique");
			$devis = new Facture();
			$devis_row=new Facture_row();
			$devisnotes=new Facturenotes();
			$permission=new Permission_map();
			$function=new Controller_fubctionsmap();
			$function_id=$function->getFunctionID("delete",30);
			$devis->get($this->control->getRequest("id"));
			if(!$permission->hasAccessTo($function_id,$_SESSION['uid'] ))
			{	//echo "permission denied";
					$view = new View("access_denied.tpl");	
					return $view->getString();
			}
			$devisnotes->admin=$_SESSION['uid'];
			$devisnotes->rdv=$devis->prospect_id;
			$rdv=$devis->prospect_id;
			$devisnotes->ref=$devis->ref;
			$devisnotes->id_devis=$this->control->getRequest("id");
			$devisnotes->datecrea=date("y-m-d");
			$del=$devis->delete($this->control->getRequest("id"));
			$devis_row->deleteRows($this->control->getRequest("id"));
			if($del)
			{
			
			$devisnotes->content="a supprimé";
			$id=$devisnotes->save();
			$historique=new Historique();
			$historique->admin =$_SESSION['uid'];
			$historique->rdv =$rdv;
			$historique->dateedit=date("Y-m-d");
				
			$historique->action="delete_facture";
			
			if(!$historique->findfirst())
			{
				
			
			$historique->action_text="a supprimé une facture";
			
			$historique->save();
				
			}
			}
			Dispatcher::sendTo1("managefactures", "action=listing");
			
		}


		

		function view()
		{	usingModel("Admin");
			usingClass("HTML");
			usingModel("Rendezvou");
			usingModel("Invoice");
			usingModel("Groupe");
			usingModel("Facture");
			usingModel("Facture_row");
			$devis_row = new Facture_row();
			$devis= new Facture();
			$devis->get($this->control->getRequest("id"));
			$count_remise=$devis_row->getCountRemise($this->control->getRequest("id"));
			$devis_rows=$devis_row->getRows($this->control->getRequest("id"));
			$groupe=new Groupe();
			$groupe->get($devis->groupe_id);
			usingModel("Tva");
			$tva=new tva();
			usingModel("Facture_status");
			$status=new Facture_status();
			$tva->get($devis->tva);
			
			if($this->control->getRequest("statut"))
			{
				$devis->get($this->control->getRequest("id"));
				$devis->statut=$this->control->getRequest("statut");
				$devis->save();
			}
			$view = new View();
			$view->assign("tva",$tva);
			$view->assign("statuss",$status->getarray());
			$view->assign("devis",$devis);
			$view->assign("rows",$devis_rows);
			$view->assign("groupe",$groupe);
			$view->assign("count",$count_remise);
			return $view->getString();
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
		
		
		
	}
?>