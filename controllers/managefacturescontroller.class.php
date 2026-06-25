<?php
	/**
	 * This controller is responsible for managing clients in the admin
	 *
	 */
/*error_reporting(E_ALL); 
/*error_reporting(E_ALL); 
ini_set("display_errors", 1);*/
	class ManagefacturesController extends BaseController
	{
		var $default_op="listing";//default method that will be called if no parameter was specified
		var $mastertemplate = 'adminindexon.tpl';//mastertemplate used
		
		/**
		 * Class Contructor
		 * @param string $op - what action will be executed
		 */
		function ManagefacturesController($op) 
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
					"Réference"=>"ref",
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
			$grid->addCondition('factures.statut = 1');
			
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
			$grid->setEmptyMessage("Aucune facture à afficher");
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
		function delete_Row() 
		{
			usingModel("Permission_map");
			usingModel("Controller_fubctionsmap");
			usingModel("Facture_row");
			$devis_row=new Facture_row();
			$permission=new Permission_map();
			$function=new Controller_fubctionsmap();
			$function_id=$function->getFunctionID("delete",3);
			if(!$permission->hasAccessTo($function_id,$_SESSION['uid'] ))
			{	//echo "permission denied";
					$view = new View("access_denied.tpl");	
					return $view->getString();
			}
			$devis_row->deleteRow($this->control->getRequest("id"));
			Dispatcher::sendTo1("managefactures", "action=listing");
			
		}
function add_devis()
		{
		   $urlretourbtn=$_SESSION['admincontinue'] ;
			usingModel("Rendezvou");
			usingModel("Contact");
			usingModel("Groupe");
			usingClass("HTML");
		 	usingModel("Permission_map");
			usingModel("Controller_fubctionsmap");
			usingModel("Admins_groupe");
			usingModel("Admin");
			usingModel("Designation_groupe");
			usingModel("Designation");
			usingModel("Facture");
			usingModel("Entreprise");
				usingModel("Facture_nextnumber");
			$devis=new Facture();
			usingModel("Tva");
			$tva=new Tva();
			usingModel("Facture_status");
			$status=new Facture_status();
			$permission=new Permission_map();
			
			$function=new Controller_fubctionsmap();
			$function_id=$function->getFunctionID("add_devis",30);
			if(!$permission->hasAccessTo($function_id,$_SESSION['uid'] ))
			{	//echo "permission denied";
					$view = new View("access_denied.tpl");	
					return $view->getString();
			}
			
			$devis->get($this->control->getRequest("id"));
			if($devis->id)
			{
				$date = explode("-",$devis->date_facturation);
					$date3 = $date[2]."-".$date[1]."-".$date[0];
			$date_fact=$date3;
			}
			else{
				
				$date_fact=date("d-m-Y");
			}
			$idrdv=$devis->prospect_id?$devis->prospect_id:$this->control->getRequest("rdv");
			$rendezvou = new Rendezvou();
			$rendezvou->get($idrdv);
			
			$contact= new Contact();
			$groupe = new Groupe();
			$groupe->rdv=$rendezvou->id;
			
			$admin_group=new Admins_groupe();
			$admin=new Admin();
			$admin->get($_SESSION['uid']);
			$ad_groups=$admin_group->getAdminGroups($_SESSION['uid']);
			
			
			
			
			$groupes = $groupe->getarray();
			$group =array();
			$i=0;
			if($admin->id)
			foreach ($groupes as $gr)
			{//$rendezvou->hasGroupe($this->control->getRequest("id"),$gr["id"])&&
				if( $admin_group->hasGroup($admin->id,$gr["id"]))
				{
					$group[$i]["id"]=$gr["id"];
					$group[$i]["name"]=$gr["name"];
					$i++;
				}
			}
			
			$designation= new Designation();
			$designations=$designation->getarray();
			$designation_grp = new Designation_groupe();
			
			$designation_grps =$designation_grp->getDesignationByGroups();
			//var_dump($designation_grps);exit;
			$design=array();
			$j=0;
				if($admin->id)
				
			
				

				foreach ($designation_grps as $dg)
				{
				if( $admin_group->hasGroup($admin->id,$dg["groupe_id"]))

					{
						$design[$j]["id"]=$dg["id"];
						$design[$j]["name"]=$dg["name"];
						$j++;
					}

			}
			//$max_num=$devis->getMaxnumDevis($devis->date_facturation)+1;
		$contact_princi=$contact->getContactPrincipale($this->control->getRequest("rdv"));
		$entreprise = new Entreprise();
		
			$entreprisestmp = $entreprise->getarray();
			
			$entreprises=array();
			 foreach ($entreprisestmp as $entreprisetmp)
			    {
					
			   
			   $next = new Facture_nextnumber();
			      $next->is_current=1;
				    $next->entreprise=$entreprisetmp["id"];
			         $next->findfirst();
			   
			    $entreprisetmp["next"] = $next->next_number;
				$entreprises[]=	$entreprisetmp;    
			   }
			   
			
			
		//var_dump($contact_princi);exit;
			$urlretour="index.php?op=managesettings&action=add_devis";
			$urlretour.="&rdv=".$idrdv;
			
		   $_SESSION['admincontinue']=$urlretour;
			$view = new View();
			$view->assign("rendezvou", $rendezvou);
			$view->assign("groupe", $group);
			$view->assign("devis", $devis);
			$view->assign("tvas", $tva->getarray());
			$view->assign("statuss", $status->getarray());
			$view->assign("urlretourbtn",$urlretourbtn);
			$view->assign("designation", $design);
			$view->assign("contact", $contact_princi);
				$view->assign("entreprises", $entreprises);
			$view->assign("date_fact", HTML::generateDateSelector("date_fact", $date_fact));
			$view->assign("js", HTML::generateDateSelectorJS());
		 $view->assign("updateur", Dispatcher::getPageUrl("managedevis", "action=ajaxadd_devis"));	
			return $view->getString();
		}


function doadd_devis()
		{
			usingModel("Facture");
			usingModel("Rendezvou");
			usingModel("Groupe");
			usingModel("Facturenotes");
			usingModel("Facture_row");
			usingModel("Tva");
			usingModel("Historique");
			usingModel("Facture_nextnumber");
			
			
			$rendezvou = new Rendezvou();
			$devis = new Facture();
			$devis_row = new Facture_row();
			$groupe = new Groupe();
			$tva=new Tva();
			$devisnotes=new Facturenotes();
			//$devis2=new Facture();
			$devis->get($this->control->getRequest("id"));
			//$devis2->num_facture=$this->control->getRequest("num_fact");
			$ancinprofoma=false;
if($devis->type_fact==1)
	$ancinprofoma=true;
			//$devis2->findfirst();

		//	if(!$devis2->id|| ($devis2->id&& $devis2->id==$devis->id)){
			$devis->num_facture=$this->control->getRequest("num_fact");
			$date_fact=$devis->date_facturation;
			$devis->prospect_id=$this->control->getRequest("rdv");
			$devis->nom=$this->control->getRequest("nom");
			$devis->prenom=$this->control->getRequest("prenom");
			$devis->raison_sociale=$this->control->getRequest("raison_sociale");
			$devis->adresse=$this->control->getRequest("adresse");
			$devis->email=$this->control->getRequest("email");
			$devis->entreprise=$this->control->getRequest("entreprise");
			$devis->tel=$this->control->getRequest("tel");
			$devis->groupe_id=$this->control->getRequest("groupe_id");
	
			$devis->bon_commande=$this->control->getRequest("bon_commande")?$this->control->getRequest("bon_commande"):" ";
				//echo $this->control->getRequest("bdc")."/".$devis->bon_commande;exit;
			
			$devis->mf=$this->control->getRequest("matriculef")?$this->control->getRequest("matriculef"):" ";
			
			$devis->tva=$this->control->getRequest("tva");
			$devis->statut=$this->control->getRequest("statut");
			$devis->montant_en_lettres=$this->control->getRequest("montant_lettres");
			
			if($this->control->getRequest("date_fact"))
				{
					$date = explode("-",$this->control->getRequest("date_fact"));
					$date3 = $date[2]."-".$date[1]."-".$date[0];
				}
				else
				{
					$date3 = date('Y-m-d');
				}
				
				$devis->date_facturation=$date3;
			$devis->date=date('Y-m-d H:i:s');
			$devis->date_add=date('Y-m-d');
			$date1=explode("-",$date3);
			$devis->mois=$date1[1];
			$devis->an=$date1[0];
			
			//$max_num=$devis->getMaxnumDevis($this->control->getRequest("groupe_id"))+1;
			
			//$grp_abrev=$groupe->getGroupAbrev($devis->groupe_id);
			
			
			
			$tva->get($this->control->getRequest("tva"));
		while ( strlen($max_num) < 2 ) $max_num = '0' . $max_num;
	
			
			//if(!$this->control->getRequest("id")||($date_fact!=$date3))
				if($this->control->getRequest("type_pro"))
					{
			$devis->ref="Proforma";
			$devis->type_fact=1;
					}
		else
		{
			$max_num=$devis->num_facture;
			$ref=$max_num."/".$devis->an;
			$devis->ref=$ref;
			$devis->type_fact=0;
			
			}
		if($this->control->getRequest("id"))
		{
			
			$total_ss_remise=$devis_row->getTotalHT($this->control->getRequest("id"));
			$remise_dv=$devis->remise;
			$type_remise_dv=$devis->type_remise;
			
				if($type_remise_dv==1)
			{
				$total_remise=$total_ss_remise - $remise_dv;
			}
			else{
				$total_remise=$total_ss_remise*(1 - $remise_dv*0.01);
				
				}
				$devis->tht_ss_remise=$total_ss_remise;
				$devis->tht=$total_remise;
				$tva_ss_remise=($tva->tva*$total_ss_remise)/100;
				$tva_remise=($tva->tva*$total_remise)/100;
				$devis->ttc_ss_remise=$total_ss_remise+$tva_ss_remise+(1.000);
				$devis->tva_val=$tva_remise;
				$devis->ttc=$total_remise+$tva_remise+(1.000);
			
		}
			$id_devis=$devis->save();
			if($id_devis)
			{
			$devisnotes->admin=$_SESSION['uid'];
			$devisnotes->rdv=$this->control->getRequest("rdv");
			$devisnotes->id_devis=$id_devis;
			$devisnotes->datecrea=date("y-m-d");
			$devisnotes->ref=$devis->ref;
			if($this->control->getRequest("id"))
			$devisnotes->content="a modifié";
			else 
			$devisnotes->content="a crée";
			$devisnotes->save();
			//$devisnotes->content="";
			
				$historique=new Historique();
			$historique->admin =$_SESSION['uid'];
			$historique->rdv =$this->control->getRequest("rdv");
			$historique->dateedit=date("Y-m-d");
				$historique->id_devis=$id_devis;
			if($this->control->getRequest("id"))
			$historique->action="update_facture";
			else 	
			$historique->action="add_facture";
			
			if(!$historique->findfirst())
			{
				
			if($this->control->getRequest("id"))
			$historique->action_text="a modifié une facture";
			else 
			$historique->action_text="a crée une facture";
			
			$historique->save();
				
			}
			}
			
			
			
			//next number
			if(!$this->control->getRequest("id"))
			{
					
                 $next = new Facture_nextnumber();
			
				$next->is_current=1;
				$next->entreprise=$this->control->getRequest("entreprise");
				
				if($next->findfirst())
				{
				
				
				  if($next->next_number<$this->control->getRequest("num_fact"))
				  {
						if(!$this->control->getRequest("type_pro"))
							{
				  $next->date_update=date('Y-m-d H:i:s');
				
				  $next->next_number=$this->control->getRequest("num_fact");
				   $next->admin=$_SESSION['uid'];			
				  $next->save();
							}
				  }
				
				}			
				
				
			}
			else
			{
               if($ancinprofoma)
					{				 
						 $next = new Facture_nextnumber();
					
						$next->is_current=1;
						$next->entreprise=$this->control->getRequest("entreprise");
						
						if($next->findfirst())
						{
						
						
						  if($next->next_number<$this->control->getRequest("num_fact"))
						  {
								if(!$this->control->getRequest("type_pro"))
									{
						  $next->date_update=date('Y-m-d H:i:s');
						
						  $next->next_number=$this->control->getRequest("num_fact");
						   $next->admin=$_SESSION['uid'];			
						  $next->save();
									}
						  }
						
						}
					}				
			}
			
			
			
			
			Dispatcher::sendTo("managefactures","action=add_designation&id=".$this->control->getRequest("rdv")."&id_dev=".$id_devis);
				
			/*}
			else{
				
				Dispatcher::sendTo("managefactures","action=add_devis&id=".$this->control->getRequest("id")."&err=num");
				
			}*/
			
			
		}
		
		
		
function ajaxadd_devis()
		{
			if(!$this->control->getRequest("nom"))
			{
				die("Vous devez donner le nom du prospect");
			}
		/*	else if(!$this->control->getRequest("prenom"))
			{
				die("Vous devez donner le prenom du prospect");
			}*/
			else if(!$this->control->getRequest("raison_sociale"))
			{
				die("Vous devez donner la raison sociale ");
			}
		
		/*	else if(!eregi("^[-_a-z . _  0-9]*@[a-z0-9]{3,}\.[a-z]{2,4}$",$this->control->getRequest("email")))
			
			{
				die("Vous devez donner une adresse mail valide");
			}*/
			else if(!$this->control->getRequest("tel"))
			
			{
				die("Vous devez donner un numero de téléphone");
			}
			else
			{
			
			die((string)"1");
			}

		}









function add_designation()
		{
		   $urlretourbtn=$_SESSION['admincontinue'] ;
		   usingModel("Rendezvou");
			usingModel("Groupe");
			usingModel("Contact");
			usingClass("HTML");
		 	usingModel("Permission_map");
			usingModel("Controller_fubctionsmap");
			usingModel("Admins_groupe");
			usingModel("Admin");
			usingModel("Designation_groupe");
			usingModel("Designation");
			usingModel("Facture");
			usingModel("Facture_row");
			
			$permission=new Permission_map();
			$function=new Controller_fubctionsmap();
			$function_id=$function->getFunctionID("add_designation",30);
			if(!$permission->hasAccessTo($function_id,$_SESSION['uid'] ))
			{	//echo "permission denied";
					$view = new View("access_denied.tpl");	
					return $view->getString();
			}
			
			$contact= new Contact();
			$rendezvou = new Rendezvou();
			$rendezvou->get($this->control->getRequest("id"));
			$admin_group=new Admins_groupe();
			$admin=new Admin();
			$admin->get($_SESSION['uid']);
			$ad_groups=$admin_group->getAdminGroups($_SESSION['uid']);
	
			$devis = new Facture();
			$devis_row = new Facture_row();
			$count_remise=$devis_row->getCountRemise($this->control->getRequest("id"));
			$devis->get($this->control->getRequest("id_dev"));
			$designation_grp = new Designation_groupe();
			$designation_grps =$designation_grp->getDesignationByGroups();
			//var_dump($designation_grps);exit;
			$design=array();
			$j=0;
				if($admin->id)
				foreach ($designation_grps as $dg)
				{
				if( $admin_group->hasGroup($admin->id,$dg["groupe_id"]))

					{
						$design[$j]["id"]=$dg["id"];
						$design[$j]["name"]=$dg["name"];
						$j++;
					}

			}
			$devis_row->get($this->control->getRequest("idrow")); 
			$devis_rows=$devis_row->getRows($this->control->getRequest("id_dev"));
		
		$contact_princi=$contact->getContactPrincipale($this->control->getRequest("id"));
		//var_dump($contact_princi);exit;
			$urlretour="index.php?op=managedevis&action=add_devis";
			$urlretour.="&id=".$this->control->getRequest("id");
		   $_SESSION['admincontinue']=$urlretour;
		 //  $total_ht=$devis_row->getTotalHT($this->control->getRequest("id_dev"));
			$view = new View();
			
			$view->assign("rdv", $rendezvou);
			$view->assign("devis", $devis);
			$view->assign("urlretourbtn",$urlretourbtn);
			$view->assign("designation", $design);
			$view->assign("rows",$devis_rows);
			$view->assign("row",$devis_row);
			$view->assign("count",$count_remise);
			
			$view->assign("savedevis", Dispatcher::getPageUrl("managedevis", "action=savedevis"));
		 $view->assign("updateur", Dispatcher::getPageUrl("managedevis", "action=ajaxadd_designation"));
		  $view->assign("getdesignurl", Dispatcher::getPageUrl("managedevis", "action=getdesignation"));		
		  $view->assign("deleteur", Dispatcher::getPageUrl("managedevis", "action=delete_designRow"));	
			return $view->getString();
		}



function doadd_designRow()
		{
			usingModel("Facture_row");
			usingModel("Facture");
			$devis = new Facture();
			$iddevis=$this->control->getRequest("id");
			usingModel("Tva");
			$tva=new Tva();
			$devis->get($iddevis);
			$tva->get($devis->tva);
			$devis_row = new Facture_row();
			$id_desig=$this->control->getRequest("idrow");
			$rdv=$this->control->getRequest("rdv");
			$devis_row->get($id_desig);
			$prix_ht=0.00;
			$prix_ttc=0.00;
			$devis_row->id_devis=$this->control->getRequest("id");
			//$devis_row->id_designtaion=$this->control->getRequest("id_design");
			//$devis_row->idrow=$this->control->getRequest("idrow");
			$chaine=explode("_",$this->control->getRequest("iddesg"));
			//var_dump($this->control->getRequest("iddesg"));exit;
			$devis_row->id_designtaion=$chaine[1];
			$devis_row->nom_prd=$this->control->getRequest("prod");
			$devis_row->qte=$this->control->getRequest("qte");
			$devis_row->prix_unit=$this->control->getRequest("prix");
			$devis_row->type_remise=$this->control->getRequest("type_remise");
			$devis_row->remise=$this->control->getRequest("remise");
			$qte=intval($this->control->getRequest("qte"));
			$prix=floatval($this->control->getRequest("prix"));
			$remise=floatval($this->control->getRequest("remise"));
			if($this->control->getRequest("type_remise")==1)
			{
				$prix_ht=$qte*($prix - $remise);
			}
			else{
				$prix_ht=$qte*$prix*(1 - $remise*0.01);
				
				}
				
			$devis_row->prix_ht=$prix_ht;
			$devis_row->commentaire=$this->control->getRequest("comment");
			$devis_row->date_add=date('Y-m-d H:i:s');
			$devis_row->date_update=date('Y-m-d H:i:s');
		
			$idrow=$devis_row->save();
			$total_ss_remise=$devis_row->getTotalHT($this->control->getRequest("id"));
			$remise_dv=$devis->remise;
			$type_remise_dv=$devis->type_remise;
			
				if($type_remise_dv==1)
			{
				$total_remise=$total_ss_remise - $remise_dv;
			}
			else{
				$total_remise=$total_ss_remise*(1 - $remise_dv*0.01);
				
				}
				$devis->tht_ss_remise=$total_ss_remise;
				$devis->tht=$total_remise;
				$tva_ss_remise=($tva->tva*$total_ss_remise)/100;
				$tva_remise=($tva->tva*$total_remise)/100;
				$devis->ttc_ss_remise=$total_ss_remise+$tva_ss_remise+(1.000);
				$devis->tva_val=$tva_remise;
				$devis->ttc=$total_remise+$tva_remise+(1.000);
				
				$idevis=$devis->save();
		Dispatcher::sendTo("managefactures","action=add_designation&id=".$this->control->getRequest("rdv")."&id_dev=".$this->control->getRequest("id"));
		}
function getdesignation(){
	usingModel("Designation");
	$designation = new Designation();
	$idesg=$this->control->getRequest("iddesig");
	$designation->get($idesg);
	echo  $designation->description;
	}
function delete_designRow() 
		{
			usingModel("Facture_row");
			usingModel("Facture");
			usingModel("Permission_map");
			usingModel("Controller_fubctionsmap");
			$permission=new Permission_map();
			$function=new Controller_fubctionsmap();
			$function_id=$function->getFunctionID("delete_designRow",30);
			if(!$permission->hasAccessTo($function_id,$_SESSION['uid'] ))
			{	//echo "permission denied";
					$view = new View("access_denied.tpl");	
					return $view->getString();
			}
			$devis_row = new Facture_row();
			$idrow=$this->control->getRequest("id");
			$devis_row->get($idrow);
			$id_devis=$devis_row->id_devis;
			$devis_row->delete($idrow);
			$devis=new Facture();
			$devis->get($id_devis);
			
			$total_ss_remise=$devis_row->getTotalHT($id_devis);
			$remise=$devis->remise;
			$type_remise=$devis->type_remise;
			
				if($type_remise==1)
			{
				$total_remise=$total_ss_remise - $remise;
			}
			else{
				$total_remise=$total_ss_remise*(1 - $remise*0.01);
				
				}
				$devis->tht_ss_remise=$total_ss_remise;
				$devis->tht=$total_remise;
				$idevis=$devis->save();
			
	
		Dispatcher::sendTo("managefactures","action=add_designation&id=".$this->control->getRequest("rdv")."&id_dev=".$this->control->getRequest("id_devis"));
		}

		
		function fromDevisToFacture() 
		{
			usingModel("Facture_row");
			usingModel("Facture");
			usingModel("Devis");
			usingModel("Devis_row");
			usingModel("Facturenotes");
			usingModel("Permission_map");
			usingModel("Controller_fubctionsmap");
			$permission=new Permission_map();
			$function=new Controller_fubctionsmap();
			$function_id=$function->getFunctionID("fromDevisToFacture",30);
			if(!$permission->hasAccessTo($function_id,$_SESSION['uid'] ))
			{	//echo "permission denied";
					$view = new View("access_denied.tpl");	
					return $view->getString();
			}
			$facture_row=new Facture_row();
			$devis_row = new Devis_row();
			$facturesnotes=new Facturenotes();
			$devis=new devis();
			$facture=new Facture();
			
			$devis->get($this->control->getRequest("id"));

			$facture->prospect_id=$devis->prospect_id;
			
			
			$facture->nom=$devis->nom;
			$facture->prenom=$devis->prenom;
			$facture->raison_sociale=$devis->raison_sociale;
			$facture->adresse=$devis->adresse;
			$facture->email=$devis->email;
			$facture->tel=$devis->tel;
			$facture->groupe_id=$devis->groupe_id;
			$facture->date_facturation=date('Y-m-d');
			$facture->date=date('Y-m-d H:i:s');
			$facture->date_add=date('Y-m-d');
			$date1=explode("-",$devis->date_facturation);
			$devis->mois=$date1[1];
			$facture->an=$date1[0];
			
			//$max_num=$devis->getMaxnumDevis($this->control->getRequest("groupe_id"))+1;
			
			//$grp_abrev=$groupe->getGroupAbrev($devis->groupe_id);
			
			$facture->id_devis=$devis->id;
			$facture->tht_ss_remise=$devis->tht_ss_remise;
			$facture->tht=$devis->tht;
			$facture->ttc_ss_remise=$devis->ttc_ss_remise;
			$facture->tva_val=$devis->tva_val;
			$facture->ttc=$devis->ttc;
			$facture->remise=$devis->remise;
			$id_fact=$facture->save();
			if($id_fact)
			{
			$facturesnotes->admin=$_SESSION['uid'];
			$facturesnotes->rdv=$devis->prospect_id;
			$facturesnotes->id_devis=$id_fact;
			$facturesnotes->datecrea=date("y-m-d");
			$facturesnotes->ref=$devis->ref;
			$facturesnotes->content="a crée";
			
			$facturesnotes->save();
			//$devisnotes->content="";
			}
			
			$devis_rows=$devis_row->getRows($this->control->getRequest("id"));
			foreach($devis_rows as $row)
			{
			$facture_row->id_devis=$id_fact;
			$facture_row->id_designtaion=$row['id_designtaion'];
			$facture_row->nom_prd=$row['nom_prd'];
			$facture_row->qte=$row['qte'];
			$facture_row->prix_unit=$row['prix_unit'];
			$facture_row->type_remise=$row['type_remise'];
			$facture_row->remise=$row['remise'];
			$facture_row->prix_ht=$row['prix_ht'];
			$facture_row->commentaire=$row['commentaire'];
			$facture_row->date_add=date('Y-m-d H:i:s');
			$facture_row->date_update=date('Y-m-d H:i:s');
			$idrow=$facture_row->save();
			}
		
	
		Dispatcher::sendTo("managefactures","action=add_devis&id=".$id_fact);
		}

		
function ajaxadd_designation()
		{
			if($this->control->getRequest("designation")=="0")
			{
				die("Vous devez s&eacute;lectioner une d&eacutesignation");
			}
			else if(!$this->control->getRequest("produit"))
			{
				die("Vous devez donner le nom du produit");
			}
			else if(!$this->control->getRequest("qte"))
			{
				die("Vous devez saisir la quantit&eacute; ");
			}
		else if(!$this->control->getRequest("prix"))
			{
				die("Vous devez donner le prix unitaire de votre produit ");
			}
			else
			{
			
			die((string)"1");
			}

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
		function add_remise()
		{
			usingClass("HTML");
		 	usingModel("Permission_map");
			usingModel("Controller_fubctionsmap");
			
			$permission=new Permission_map();
			$function=new Controller_fubctionsmap();
			$function_id=$function->getFunctionID("add_remise",30);
			if(!$permission->hasAccessTo($function_id,$_SESSION['uid'] ))
			{	//echo "permission denied";
					$view = new View("access_denied.tpl");	
					return $view->getString();
			}
		
			$idevis=$this->control->getRequest("id_dev");
			$date = explode("-",$devis->date_facturation);
			$date3 = $date[2]."/".$date[1]."/".$date[0];
			$devis->date_facturation=$date3;
			$rdv=$this->control->getRequest("id");
			$view = new View();
			$urlretour="index.php?op=managefactures&action=add_designation&id=".$rdv."&id_dev=".$idevis;
			$view = new View();
			$view->assign("rendezvou", $rendezvou);
			$view->assign("groupe", $group);
			$view->assign("devis", $devis);
			$view->assign("urlretourbtn",$urlretour);
			
			
			$view->assign("rdv", $rdv);
			$view->assign("iddevis", $idevis);
			return $view->getString();
		}
		
		
		function doadd_remise()
		{
			usingModel("Facture");
			$devis = new Facture();
			usingModel("Tva");
			$tva = new Tva();
			$iddevis=$this->control->getRequest("id");
			$devis->get($iddevis);
			$tva->get($devis->tva);
			$total_ss_remise=$devis->tht_ss_remise;
			$remise=floatval($this->control->getRequest("remise"));;
			$type_remise=intval($this->control->getRequest("type_remise"));
			$total_remise=0.00;
			
				if($type_remise==1)
			{
				$total_remise=$total_ss_remise - $remise;
			}
			else{
				$total_remise=$total_ss_remise*(1 - $remise*0.01);
				
				}
				$devis->remise=$remise;
				$devis->type_remise=$type_remise;
				$devis->tht=$total_remise;
				

				$tva_remise=($tva->tva*$total_remise)/100;
				$devis->tva_val=$tva_remise;
				$devis->ttc=$total_remise+$tva_remise+(1.000);
				
				
				
				$idevis=$devis->save();
		Dispatcher::sendTo("managefactures","action=add_designation&id=".$this->control->getRequest("rdv")."&id_dev=".$this->control->getRequest("id"));
			
		}
	/*	function devis_pdf(){
		
include(dirname(__FILE__) .'/../mpdf60/mpdf.php');

			usingModel("Admin");
			usingClass("HTML");
			usingModel("Rendezvou");
			usingModel("Invoice");
			usingModel("Groupe");
			usingModel("Facture");
			usingModel("Facture_row");
			$devis_row = new Facture_row();
			$devis= new Facture();
			$devis->get($this->control->getRequest("id"));
			$rows=$devis_row->getRows($this->control->getRequest("id"));
			$groupe=new Groupe();
			$groupe->get($devis->groupe_id);
			$count_remise=$devis_row->getCountRemise($this->control->getRequest("id"));
			 

			$mpdf=new mPDF('c','','','',15,15,40,30,10,10);
		//	$mpdf=new mPDF('c','A4','','',32,25,47,47,10,10); 

//$mpdf->mirrorMargins = 1;
			$footer = '<div class="foot" align="center" style="font-size:10pt">Tanit Online Services SARL Adresse:01,R&eacute;sidence EL Habib EL Mourouj 5, 2074<br />    E-mail:contact@tanitoss.com t&eacute;l:79.493.684 <br />
MF:973157/GAM000</div>
</div>';

$header = '
<table width="100%" style="border-bottom: 1px solid #000000; vertical-align: bottom; font-family: Arial,sans-serif; font-size: 8.5pt;"><tr>
<td width="33%"><img src="images/groupes_logos/logo_tanitoss.png" style="width:230px;" /></td>
<td width="33%" align="center"></td>
<td width="33%" style="text-align: right;color:black;"><b>Tanit online Services SARL</b><br>
<b>Adresse:</b>01, R&eacute;sidence EL Habib Mourouj 5 Ben Arous, 2074<br>
<b>Email:</b>contact@tanitoss.com<br>
<b>Matricule Fiscale:</b>973157/GAM000<br></td>
</tr></table>
';


$mpdf->SetHTMLHeader($header);
//$mpdf->SetHTMLHeader($headerE);
$mpdf->SetHTMLFooter($footer);
			
$html="";

$html.='<style type="text/css">


th {
    background-color:'.$groupe->color.';
    color: white;
	height:30px;
	font-weight:normal;
	//
}

#prod td{
	border: 1px solid ;

}

.design_tab{
border: 0px solid '.$groupe->color.';
border-spacing: 0px 0px;
border-bottom:none; empty-cells: hide;	
font-size: 11pt;
font-family: Arial,sans-serif;
padding-top:40px;
}
#prod .total{
	border-bottom: 1px solid #fff;text-align:left;

}
.foot{
	 background-color: '.$groupe->color.';
	color: white;
	padding-top: 8px;
	padding-bottom: 8px;
}';

$html.='</style>

<h2 style="color:'.$groupe->color.';text-align:center;padding-top:25px;text-align:right;font-size:25px"> Facture N&deg;'.$devis->ref.'</h2>

<div style="text-align:left;padding-top:80px;"><b>CLIENT:</b><br>
Nom de l\'entreprise: <b>'.utf8_encode($devis->raison_sociale).'</b></div>

<table id="prod" class="design_tab"  width="100%" >

  <tr>

    <th width="55%">D&eacute;signation</th>
    <th>Quantit&eacute;</th>
    <th>PU</th>';
	 if( $count_remise>0)
     $html.='<th>Remise</th>';
     $html.='<th>Montant HT(TND)</th>
  </tr>';
if (count($rows>0)){

for($i=0;$i<count($rows);$i++)
{

 $html.=' <tr><td><b>'. utf8_encode($rows[$i]['nom_prd']).'</b><br />'.utf8_encode($rows[$i]['commentaire']).'</td><td>'.$rows[$i]['qte'].'</td><td>'.$rows[$i]['prix_unit'].'</td>';
 if( $count_remise>0)
 {
	 $html.='<td>';
if ($rows[$i]['type_remise'] == 1)
$html.=$rows[$i]['remise'].' TND';
else 
	$html.=intval($rows[$i]['remise']).' %';
	$html.='</td>';
 }
$html.='<td>'.$rows[$i]["prix_ht"].'</td></tr>';
}
if( $count_remise>0)
 {
	 $colspan=2;
 }
 else{
	 $colspan=1;
	 }

 $html.=' <tr><td colspan='.$colspan.'></td><th colspan="2" class="total">Total HT(TND)</th><td>'.$devis->tht_ss_remise.'</td></tr>';
if ($devis->remise>0)
{
$html.='<tr><td colspan='.$colspan.' ></td><th colspan="2" class="total">Remise</th><td>';
if($devis->type_remise ==1)
$html.=$devis->remise.' TND ';
else 
$html.=$devis->remise.' %';
$html.='</td></tr>';
$html.='<tr><td colspan='.$colspan.'  ></td><th colspan="2" class="total">Total HT(TND)<br />avec remise</th><td>'.$devis->tht.'</td></tr>';
}
}
$html.='<br /><br />
</table>
';
$mpdf->WriteHTML($html);
$mpdf->mirrorMargins = 0;
$ref=str_replace("/","_",$devis->ref);
$filename='Devis_'.$ref.'.pdf';
$path='user_files/'.$filename;
//$mpdf->Output($path,'F');
$mpdf->Output();   
exit;

			
			}*/			
			
			
function devis_pdf(){
		
include(dirname(__FILE__) .'/../mpdf60/mpdf.php');

			usingModel("Admin");
			usingClass("HTML");
			usingModel("Rendezvou");
			usingModel("Invoice");
			usingModel("Groupe");
			usingModel("Facture");
			usingModel("Facture_row");
			usingModel("Tva");
			$devis_row = new Facture_row();
			$tva=new Tva();
			$devis= new Facture();
			$devis->get($this->control->getRequest("id"));
			$tva->get($devis->tva);
			$rows=$devis_row->getRows($this->control->getRequest("id"));
			$groupe=new Groupe();
			$groupe->get($devis->groupe_id);
			$count_remise=$devis_row->getCountRemise($this->control->getRequest("id"));
			 
			$date = explode("-",$devis->date_facturation);
			$date3 = $date[2]."/".$date[1]."/".$date[0];
			$devis->date_facturation=$date3;
			$mpdf=new mPDF('c','','','',15,15,40,30,10,10);
		//	$mpdf=new mPDF('c','A4','','',32,25,47,47,10,10); 

//$mpdf->mirrorMargins = 1;
		/*	$footer = '<table width="100%" style="border-top: 1px solid #000000; vertical-align: bottom; font-family: Arial,sans-serif; font-size: 9pt;"><tr>
<td style="text-align: center;" >
Tanit online Services SARL, 01 R&eacute;sidence EL Habib, El Mourouj 5 Ben Arous MF :973157/GAM000 T&eacute;l: 79 493 684 </td>
</tr></table>'


;

$header = '
<table width="100%" style="border: 0px; vertical-align: bottom; font-family: Arial,sans-serif; font-size: 8.5pt;"><tr>
<td width="33%"><img src="images/groupes_logos/logo-tanitoss.png" style="width:230px;" /></td>
<td width="33%" align="center"></td>
<td width="33%" style="text-align: right;color:black;"></td>
</tr></table>
';
*/
if($devis->entreprise==1)
{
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

}
else
{
if ($devis->entreprise==2)
{
	
			$footer = '<div class="foot" align="center" style="font-size:9pt">SKills Provider Square: B5, R&eacute;s. les Fleurs, Rue du Lac Turkana, 1053 Les Berges du Lac  t&eacute;l:70.037.997 
MF:1922926/BAM000</div>
</div>';

$header = '
<table width="100%" style="border-bottom: 1px solid #000000; vertical-align: bottom; font-family: Arial,sans-serif; font-size: 8.5pt;"><tr>
<td width="33%"><img src="images/groupes_logos/skill-provider-square.png" style="width:350px;width:350px;height:100px;" /></td>
<td width="33%" align="center"></td>
<td width="33%" style="text-align: right;color:black;"><b>SKills Provider Square</b><br>
Adresse:B5, R&eacute;s. les Fleurs, Rue du Lac Turkana, 1053 Les Berges du Lac<br>

T&eacute;l&eacute;phone:70 037 997<br>
Matricule Fiscale:1922926/BAM000<br></td>
</tr></table>
';

}
	else
	{
		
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
	
}	
}
		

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

<h1 style="color:#eb800e;text-align:center;text-align:right;font-size:25px;font-family:Arial;font-weight:bold;line-height:0px;margin:0px;padding:0px"> FACTURE '.$devis->ref.'</h1>';
if ($devis->date_facturation!='' && $devis->date_facturation!='00/00/0000' )
$html.='<div style="text-align:right;">DATE: '.$devis->date_facturation.'</div>';

/*<table width="100%" style="border: 0px; font-family: Arial; font-size: 16px;margin-top:60px;line-height: 1.5;"><tr>
<td width="66%" style="text-align: left;"><h1 style="font-size:18px">Tanit Online Services SARL</h1><br>
Adresse: 01, R&eacute;sidence EL Habib, EL Mourouj 5<br>
Code postale:Ben Arous, 2074<br>
T&eacute;l&eacute;phone:79 493 684<br>
Email:chedly.elkhelifi@tanitoss.com<br>
Matricule Fiscale:973157/GAM000<br></td>

<td width="33%" style="text-align:right;"><b> DATE: '.$devis->date_facturation.'</b></td>
</tr></table>
*/
$mf="";
if(	$devis->adresse!="")
$mf.='<b>Adresse: </b>'.$devis->adresse.'<br>';
if($devis->mf!=" ")
$mf.='<b>MF: </b>'.$devis->mf.'<br>';
if($devis->bon_commande!=" ")
$mf.='<b>BDC: </b>'.$devis->bon_commande.'<br>';
$html.='<div style="text-align:left;margin-top:25px;"><b>CLIENT: '.utf8_encode($devis->raison_sociale).'</b><br>'.utf8_encode($mf).' </div>';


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

 $html.=' <tr><td>'. utf8_encode($rows[$i]['nom_prd']).'<br />'.utf8_encode($rows[$i]['commentaire']).'</td><td style="text-align:right">'.$rows[$i]['qte'].'</td><td style="text-align:right">'.$rows[$i]['prix_unit'].'</td>';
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
$html.=' <tr><td colspan='.$colspan.'></td><th colspan="2" style="border:0px;text-align:right;" class="total">Timbre fiscal</th><td style="text-align:right">1.000</td></tr>';
$html.='<tr><td colspan='.$colspan.'  ></td><th colspan="2" style="border:0px;text-align:right;font-weight:bold;" class="total">Total TTC</th><td style="text-align:right;background-color:#ccc;">'.$devis->ttc.'</td></tr>';
}
$html.='
</table>
';

if($devis->entreprise==1)
{
$html.='<div style="text-align:left;margin-top:30px;">La pr&eacute;sente facture est arr&ecirc;t&eacute;e &agrave; la somme de '.
utf8_encode($devis->montant_en_lettres).'<br><br><br></div>

<b>Relev&eacute;  d\'identit&eacute; bancaire:</b><br>


<b>Nom :</b> Tanit Online Services<br>
<b>Domiciliation:</b> Amen Bank El mourouj 4 Tunisie<br>
<b>RIB: </b>07 077 0 135 101 100010 45<br>
<b>IBAN: </b>TN 59 0707 7013 5101 1000 1045<br>
<b>Code BIC:</b> CFCTTNTT';


}
else
{
	if($devis->entreprise==2)
{
$html.='<div style="text-align:left;margin-top:30px;">La pr&eacute;sente facture est arr&ecirc;t&eacute;e &agrave; la somme de '.
utf8_encode($devis->montant_en_lettres).'<br><br><br></div>

<b>Relev&eacute;  d\'identit&eacute; bancaire:</b><br>


<b>Nom :</b> SKills Provider Square<br>
<b>Domiciliation:</b> Amen Bank El mourouj 4 Tunisie<br>
<b>RIB: </b>07 077 0135101101853 45<br>
<b>IBAN: </b>TN 59 07 077 0135101101853 45<br>
<b>Code BIC:</b> CFCTTNTTXXX';


}
else
{
$html.='<div style="text-align:left;margin-top:30px;">La pr&eacute;sente facture est arr&ecirc;t&eacute;e &agrave; la somme de '.
utf8_encode($devis->montant_en_lettres).'<br><br><br></div>

<b>Relev&eacute;  d\'identit&eacute; bancaire:</b><br>


<b>Nom :</b> Tanit Online Services<br>
<b>Domiciliation:</b> Amen Bank El mourouj 4 Tunisie<br>
<b>RIB: </b>07 077 0 135 101 100010 45<br>
<b>IBAN: </b>TN 59 0707 7013 5101 1000 1045<br>
<b>Code BIC:</b> CFCTTNTT';

	
}

}	
		
	


$mpdf->WriteHTML($html);
$mpdf->mirrorMargins = 0;
$ref=str_replace("/","_",$devis->ref);
//$filename='Facture_'.$ref.'.pdf';
$filename='Facture_'.$ref.'_'.str_replace(" ","_",utf8_encode($devis->raison_sociale)).'_Tanitoss'.'.pdf';
//$filename='Facture '.$ref.' '.utf8_encode($devis->raison_sociale).' Tanitoss'.'.pdf';
$path='user_files/'.$filename;
//$mpdf->Output($path,'F');
$mpdf->Output();   
exit;

			
			}			
function  sendmail(){
	include(dirname(__FILE__) .'/../mpdf60/mpdf.php');
	usingModel("Groupes_attachement");
			usingModel("Admin");
			usingModel("Facture");
			usingModel("Rendezvou");
			usingModel("Groupe");
			usingClass("HTML");
			usingModel("Mail_template");
			usingClass("HTML");
			usingModel("Facture_row");
			usingModel("Signature");
			$signature=new Signature();
			$attachement=new Groupes_attachement();
			$devis_row = new Facture_row();
			$admin=new Admin();
			$mail_templates= new Mail_template();
			$rendezvou = new Rendezvou();
			$devis = new Facture();
			$groupe = new Groupe();
			usingModel("Tva");
			$tva=new Tva();
			
			$devis->get($this->control->getRequest("id"));
			if(trim($devis->montant_en_lettres)=="")
			{
				Dispatcher::sendTo("managefactures","action=add_devis&id=".$devis->id."&err=mnt");
			}
			$date = explode("-",$devis->date_facturation);
			$date3 = $date[2]."/".$date[1]."/".$date[0];
			$devis->date_facturation=$date3;			
			$tva->get($devis->tva);
			$groupe->get($devis->groupe_id);
			$devis_templates=$mail_templates->getfacturemail();
			$content=$devis_templates['content'];
			$content=str_replace('%nom%',$devis->nom,$content);
			$content=str_replace('%prenom%',$devis->prenom,$content);
			$content=str_replace('%groupe%',$groupe->name,$content);
			$subject=$devis_templates['subject'];
			$subject=str_replace('%reference%',$devis->ref,$subject);
			$subject=str_replace('%prospect%',$devis->raison_sociale,$subject);
			$devis_templates['content']=$content;
			$devis_templates['subject']=$subject;
			$admin->get($_SESSION['uid']);
			
			$admin_emails=$admin->getSuperAdminsEmail();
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
			$ref=str_replace("/","_",$devis->ref);
//$filename='Facture_'.$ref.'.pdf';


$filename='Facture_'.$ref.'_'.str_replace(" ","_",$devis->raison_sociale).'_Tanitoss'.'.pdf';
			
			$rows=$devis_row->getRows($this->control->getRequest("id"));
			$count_remise=$devis_row->getCountRemise($this->control->getRequest("id"));
			 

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
/*#footer{
	display:none;}*/
$html.='</style>
<br><br><br><br>
<h1 style="color:#eb800e;text-align:center;text-align:right;font-size:25px;margin-top:50px;font-family:Arial;font-weight:bold;line-height:0px;margin:0px;padding:0px"> FACTURE '.$devis->ref.'</h1>';
if ($devis->date_facturation!='' && $devis->date_facturation!='00/00/0000' )
$html.='<div style="text-align:right;">DATE: '.$devis->date_facturation.'</div>';

/*<table width="100%" style="border: 0px; font-family: Arial; font-size: 16px;margin-top:60px;line-height: 1.5;"><tr>
<td width="66%" style="text-align: left;"><h1 style="font-size:18px">Tanit Online Services SARL</h1><br>
Adresse: 01, R&eacute;sidence EL Habib, EL Mourouj 5<br>
Code postale:Ben Arous, 2074<br>
T&eacute;l&eacute;phone:79 493 684<br>
Email:chedly.elkhelifi@tanitoss.com<br>
Matricule Fiscale:973157/GAM000<br></td>

<td width="33%" style="text-align:right;"><b> DATE: '.$devis->date_facturation.'</b></td>
</tr></table>
*/
$mf="";
if(	$devis->adresse!="")
$mf.='<b>Adresse: </b>'.$devis->adresse.'<br>';
if($devis->mf!=" ")
$mf.='<b>MF: </b>'.$devis->mf.'<br>';
if($devis->bon_commande!=" ")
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
$html.=' <tr><td colspan='.$colspan.'></td><th colspan="2" style="border:0px;text-align:right;" class="total">Timbre fiscal</th><td style="text-align:right">1.000</td></tr>';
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
$files=$attachement->getGroupesAttachements(array($groupe->id));
$signature->admin=$_SESSION['uid'];
if(!$signature->findfirst())
			{
			$signature->admin=-1;	
			$signature->findfirst();
			}
//$path='user_files/'.$filename;
			$view = new View();
			$view->assign("admin", $admin);
			$view->assign("files", $files);
			$view->assign("filename", $filename);
			$view->assign("groupe", $groupe);
			$view->assign("signature", $signature);
			$view->assign("template",$devis_templates);
			$view->assign("devis",$devis);
			$view->assign("emails",$mail_list);
			$view->assign("issuper",$issuperadmin);
			return $view->getString();		
				
}


	function dosendmail()

		{
			usingModel("Groupes_attachement");
			usingModel("Facture");
			usingClass("HTML");
			usingModel("Groupe");
			usingModel("Admin");
			usingModel("Facturenotes");
			$devisnotes=new Facturenotes();
			usingModel("Historique");
			$attachement=new Groupes_attachement();
			$groupe=new Groupe();
			$devis=new Facture();
			$admin=new Admin();
			$admin->get($_SESSION['uid']);
			
			$devis->get($this->control->getRequest("id"));
			$groupe->get($this->control->getRequest("groupe"));
			$from=$this->control->getRequest("from");
			$cc="";
			if($this->control->getRequest("cc"))
			$cc =$this->control->getRequest("cc");
			$to=$this->control->getRequest("to");
			$subject=utf8_encode($this->control->getRequest("subject"));
$mess=nl2br($this->control->getRequest("mail_cont"));
$send_files="";
$my_path ="user_files/";
if($this->control->getRequest("pdf"))
{
	
 $my_file = $this->control->getRequest("pdf");
}
else
{
$ref=str_replace("/","_",$devis->ref);
$//my_file='Facture '.$ref.' '.utf8_encode($devis->raison_sociale).'/Tanitoss'.'.pdf';
$my_file='Facture_'.$ref.'_'.str_replace(" ","_",utf8_encode($devis->raison_sociale)).'_Tanitoss'.'.pdf';

}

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
	$file = $my_path.$my_file;	
	if(file_exists($file)){	
	$send_files.=$my_file;
    $file_size = filesize($file);
    $handle = fopen($file, "r");
    $data = fread($handle, $file_size);
    fclose($handle);
    $data = chunk_split(base64_encode($data));
	 $message .= "--{$mime_boundary}\n" .
                 "Content-Type: application/octet-stream;name=\"".$my_file."\"\n" .
                  " name=\"".$my_file."\"\n" .
                  "Content-Disposition: attachment;\n" .
                  " filename=\"".$my_file."\"\n" .
                  "Content-Transfer-Encoding: base64\n\n" .
               $data . "\n\n";	
	}
	$files=$attachement->getGroupesAttachements(array($groupe->id));
	for($i=0;$i<count($files);$i++)
	{
		if(isset($_POST['file_'.$files[$i]['id']])&& (!empty($_POST['file_'.$files[$i]['id']])))
		
		{
		if($send_files)
		$send_files.="<br>".$files[$i]['name'];
		else
		$send_files.=$files[$i]['name'];
		
		$file = $my_path.$files[$i]['groupe']."/".$files[$i]['name'];
		$file_size = filesize($file);
   	 $handle = fopen($file, "r");
   	 $data = fread($handle, $file_size);
   	 fclose($handle);
   	 $data = chunk_split(base64_encode($data));
	 $message .= "--{$mime_boundary}\n" .
                 "Content-Type: application/octet-stream;name=\"".$files[$i]['name']."\"\n" .
                  " name=\"".$files[$i]['name']."\"\n" .
                  "Content-Disposition: attachment;\n" .
                  " filename=\"".$files[$i]['name']."\"\n" .
                  "Content-Transfer-Encoding: base64\n\n" .
               $data . "\n\n";
	}}

	if( !empty($_FILES['my_file']['name']) )
  {
	  
	 $filename=$_FILES['my_file']['name'];
	 	$file2 =$my_path.$filename;
  if (move_uploaded_file($_FILES["my_file"]["tmp_name"], 
                                     $file2)) {
										 
		 if($send_files)
		$send_files.="<br>".$filename;
		else
		$send_files.=$filename;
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
if (!mail($to, $subject, $message, $headers))
   echo "Error in mail";
   else if($send_files)
   {
			$devisnotes->admin=$_SESSION['uid'];
			$devisnotes->rdv=$devis->prospect_id;
			$devisnotes->datecrea=date("y-m-d");
			$devisnotes->ismail=1;
			$devisnotes->content="a envoy&eacute; les documents suivants :<br> ".$send_files;
			$devisnotes->save();

			
			$historique=new Historique();
		$historique->admin =$_SESSION['uid'];
		$historique->rdv =$devis->prospect_id;
		$historique->dateedit=date("Y-m-d");
		$historique->action ="sendfacturemail";
		$historique->id_devis=$this->control->getRequest("id");
			
		
		
		if(!$historique->findfirst())
		{
			
		
		$historique->action_text ="a envoy&eacute la facture par email ";
		
		$historique->save();
			
	  }
	/*  $devis=new Facture();
	  $devis->get($this->control->getRequest("id"));
		$devis->statut=2;
		$devis->save();
			*/
	  }
Dispatcher::sendTo("managefactures");

	}
	
	
	function add_nextNumber()
	{
			usingModel("Facture_nextnumber");
			usingClass("HTML");
			usingModel("Entreprise");
			
			//$next->get($this->control->getRequest("id"));
			$view = new View('managefactures/add_nextNumber.tpl');
					$entreprise = new Entreprise();
			$entreprisestmp = $entreprise->getarray();
			$entreprises=array();
			 foreach ($entreprisestmp as $entreprisetmp)
			    {
					
			   
			   $next = new Facture_nextnumber();
			      $next->is_current=1;
				    $next->entreprise=$entreprisetmp["id"];
			         $next->findfirst();
			   
			    $entreprisetmp["next"] = $next->next_number;
				$entreprises[]=	$entreprisetmp;    
			   }
			   
			 
			//$view->assign("next", $next);
			$view->assign("entreprises", $entreprises);
			return $view->getString();	
	}
	
	function doadd_nextNumber()
	{
			usingModel("Facture_nextnumber");
			usingClass("HTML");
			$next = new Facture_nextnumber();
			
			$next->is_current=1;
			$next->entreprise=$this->control->getRequest("entreprise");
			
			if($next->findfirst())
			{
			
			$next->date_update=date('Y-m-d H:i:s');
			
		
			}
			else
			{
				
		
			$next->date_add=date('Y-m-d H:i:s');
			$next->is_current=1;
			
			}	
     $next->next_number=$this->control->getRequest("next_numb");
          $next->admin=$_SESSION['uid'];			
			$next->save();
			
			//$next->update_All();
			
			Dispatcher::sendTo1("managefactures", "action=add_nextNumber&saved=1");
	}
////////////////////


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