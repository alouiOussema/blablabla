<?php
	/**
	 * This controller is responsible for managing clients in the admin
	 *
	 */
/*fadd_devierror_reporting(E_ALL); 
ini_set("display_errors", 1);*/
	class ManagedevisController extends BaseController
	{
		var $default_op="listing";//default method that will be called if no parameter was specified
		var $mastertemplate = 'adminindexon.tpl';//mastertemplate used
		
		/**
		 * Class Contructor
		 * @param string $op - what action will be executed
		 */
		function ManagedevisController($op) 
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
		
			usingModel("Devis");
			usingModel("Rendezvou");
			usingModel("Groupe");
			usingClass("Grid");
			usingClass("HTML");
			usingModel("Admins_groupe");
			usingModel("Admin");
			$devis= new Devis();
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
					"Groupe"=>"name",
					"Total HT <br> sans remise"=>"tht_ss_remise",
					"Remise"=>"remise",
					"Total HT "=>"ht",
					"Date"=>"date"
				
					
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
				$grid->addCondition('devis.ref = "'.$this->control->getRequest("ref").'"');
				if($this->control->getRequest("date"))
				$grid->addCondition('devis.date = "'.$date1.'"');
				/*if($this->control->getRequest("client"))
				$grid->addCondition('rendezvous.identite  like "%'.$this->control->getRequest("client").'%"');*/
				if($this->control->getRequest("an")&& $this->control->getRequest("an")!=0)
				$grid->addCondition('devis.an = "'.$this->control->getRequest("an").'"');
				if($this->control->getRequest("mois")&& $this->control->getRequest("mois")!=0)
				$grid->addCondition('devis.mois = '.$this->control->getRequest("mois").'');
				if($this->control->getRequest("group"))
				$grid->addCondition('devis.groupe_id = "'.$this->control->getRequest("group").'"');
			}
			
			
		     $grid->setDelegate("getList");
			$grid->addColumn("Visualiser", Dispatcher::getPageUrl("managedevis", "action=view"), "Visualiser", "images/adp_eye.png");
			//$grid->addColumn("Visualiser prospect", Dispatcher::getPageUrl("managesettings", "action=view"), "Visualiser", "images/view.gif");
			$grid->addColumnLink("identite",Dispatcher::getPageUrl("managesettings", "action=view"),array("id_prospect"));
					$grid->addColumn("Envoyer par email", Dispatcher::getPageUrl("managedevis", "action=sendmail"), "Email", "images/adp_email.png");
						$grid->addColumn("Visualiser", Dispatcher::getPageUrl("managedevis", "action=view"), "Visualiser", "images/adp_eye.png");
					$grid->addColumn("PDF", Dispatcher::getPageUrl("managedevis", "action=devis_pdf"), "Email", "images/icone_pdf.gif","",false,null,'target="_blank"');
			//	$grid->addColumn("Imprimer", Dispatcher::getPageUrl("managesettings", "action=printdevis"), "Imprimer", "images/icone_imprimer.gif");
			$grid->addColumn("Facturer", Dispatcher::getPageUrl("managefactures", "action=fromDevisToFacture"), "Facturer", "images/icone_invoice.png");
			$grid->addEditField(Dispatcher::getPageUrl('managedevis', 'action=add_devis'), "Editer", "images/edit.gif", "Ajouter", "images/add.gif");
			$grid->addDeleteField(Dispatcher::getPageUrl('managedevis', 'action=delete&return='.$this->control->getBase64return()), "Supprimer", "images/delete_ico.jpg", "Supprimer ce devis ?");
			$grid->setEmptyMessage("Aucun client à afficher");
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
			usingModel("Devis_row");
			usingModel("Devisnotes");
			usingModel("Devis");
			usingModel("Historique");
			$devis = new Devis();
			$devis_row=new Devis_row();
			$devisnotes=new Devisnotes();
			$permission=new Permission_map();
			$function=new Controller_fubctionsmap();
			$function_id=$function->getFunctionID("delete",27);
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
				
			$historique->action="delete_devis";
			
			if(!$historique->findfirst())
			{
				
			
			$historique->action_text="a supprimé un devis";
			
			$historique->save();
				
			}
			}
			
			
			Dispatcher::sendTo1("managedevis", "action=listing");
			
		}
		function delete_Row() 
		{
			usingModel("Permission_map");
			usingModel("Controller_fubctionsmap");
			usingModel("Devis_row");
			$devis_row=new Devis_row();
			$permission=new Permission_map();
			$function=new Controller_fubctionsmap();
			$function_id=$function->getFunctionID("delete",3);
			if(!$permission->hasAccessTo($function_id,$_SESSION['uid'] ))
			{	//echo "permission denied";
					$view = new View("access_denied.tpl");	
					return $view->getString();
			}
			$devis_row->deleteRow($this->control->getRequest("id"));
			Dispatcher::sendTo1("managedevis", "action=listing");
			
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
			usingModel("Devis");
			
			$devis=new Devis();
			$permission=new Permission_map();
			$function=new Controller_fubctionsmap();
			$function_id=$function->getFunctionID("add_devis",27);
			if(!$permission->hasAccessTo($function_id,$_SESSION['uid'] ))
			{	//echo "permission denied";
					$view = new View("access_denied.tpl");	
					return $view->getString();
			}
			$devis->get($this->control->getRequest("id"));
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
			
		$contact_princi=$contact->getContactPrincipale($this->control->getRequest("rdv"));
		
		//var_dump($contact_princi);exit;
			$urlretour="index.php?op=managesettings&action=add_devis";
			$urlretour.="&rdv=".$idrdv;
			
		   $_SESSION['admincontinue']=$urlretour;
			$view = new View();
			$view->assign("rendezvou", $rendezvou);
			$view->assign("groupe", $group);
			$view->assign("devis", $devis);
			$view->assign("urlretourbtn",$urlretourbtn);
			$view->assign("designation", $design);
			$view->assign("contact", $contact_princi);
			
		 $view->assign("updateur", Dispatcher::getPageUrl("managedevis", "action=ajaxadd_devis"));	
			return $view->getString();
		}


function doadd_devis()
		{
			usingModel("Devis");
			usingModel("Rendezvou");
			usingModel("Groupe");
			usingModel("Devisnotes");
			usingModel("Historique");
			$rendezvou = new Rendezvou();
			$devis = new Devis();
			$groupe = new Groupe();
			$devisnotes=new Devisnotes();
			$devis->get($this->control->getRequest("id"));
			$devis->prospect_id=$this->control->getRequest("rdv");
			
			$devis->nom=$this->control->getRequest("nom");
			$devis->prenom=$this->control->getRequest("prenom");
			$devis->raison_sociale=$this->control->getRequest("raison_sociale");
			$devis->adresse=$this->control->getRequest("adresse");
			$devis->email=$this->control->getRequest("email");
			$devis->tel=$this->control->getRequest("tel");
			$devis->groupe_id=$this->control->getRequest("groupe_id");
			$devis->date=date('Y-m-d H:i:s');
			$date=date('Y-m-d');
			$date1=explode("-",$date);
			$devis->mois=$date1[1];
			$devis->an=$date1[0];
			
			$max_num=$devis->getMaxnumDevis($this->control->getRequest("groupe_id"))+1;
			
			$grp_abrev=$groupe->getGroupAbrev($devis->groupe_id);
			
			$devis->num_devis=$max_num;
			
		while ( strlen($max_num) < 3 ) $max_num = '0' . $max_num;
			$ref=$devis->an."/".$grp_abrev."/".$devis->mois."/".$max_num;
			if(!$this->control->getRequest("id"))
			$devis->ref=$ref;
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
			$historique->action="update_devis";
			else 	
			$historique->action="add_devis";
			
			if(!$historique->findfirst())
			{
				
			if($this->control->getRequest("id"))
			$historique->action_text="a modifié un devis";
			else 
			$historique->action_text="a crée un devis";
			
			$historique->save();
				
			}
			}
			
			Dispatcher::sendTo("managedevis","action=add_designation&id=".$this->control->getRequest("rdv")."&id_dev=".$id_devis);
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
			usingModel("Devis");
			usingModel("Devis_row");
			
			$permission=new Permission_map();
			$function=new Controller_fubctionsmap();
			$function_id=$function->getFunctionID("add_designation",27);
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
	
			$devis = new Devis();
			$devis_row = new Devis_row();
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
			usingModel("Devis_row");
			usingModel("Devis");
			$devis = new Devis();
			$iddevis=$this->control->getRequest("id");
			$devis->get($iddevis);
			$devis_row = new Devis_row();
			$id_desig=$this->control->getRequest("idrow");
			$rdv=$this->control->getRequest("rdv");
			$devis_row->get($id_desig);
			$prix_ht=0.00;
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
				$idevis=$devis->save();
		Dispatcher::sendTo("managedevis","action=add_designation&id=".$this->control->getRequest("rdv")."&id_dev=".$this->control->getRequest("id"));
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
			usingModel("Devis_row");
			usingModel("Devis");
			usingModel("Permission_map");
			usingModel("Controller_fubctionsmap");
			$permission=new Permission_map();
			$function=new Controller_fubctionsmap();
			$function_id=$function->getFunctionID("delete_designRow",27);
			if(!$permission->hasAccessTo($function_id,$_SESSION['uid'] ))
			{	//echo "permission denied";
					$view = new View("access_denied.tpl");	
					return $view->getString();
			}
			$devis_row = new Devis_row();
			$idrow=$this->control->getRequest("id");
			$devis_row->get($idrow);
			$id_devis=$devis_row->id_devis;
			$devis_row->delete($idrow);
			$devis=new Devis();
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
			
	
		Dispatcher::sendTo("managedevis","action=add_designation&id=".$this->control->getRequest("rdv")."&id_dev=".$this->control->getRequest("id_devis"));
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
			usingModel("Devis");
			usingModel("Devis_row");
			$devis_row = new Devis_row();
			$devis= new Devis();
			$devis->get($this->control->getRequest("id"));
			$count_remise=$devis_row->getCountRemise($this->control->getRequest("id"));
			$devis_rows=$devis_row->getRows($this->control->getRequest("id"));
			$groupe=new Groupe();
			$groupe->get($devis->groupe_id);
			$view = new View();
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
			$function_id=$function->getFunctionID("add_remise",27);
			if(!$permission->hasAccessTo($function_id,$_SESSION['uid'] ))
			{	//echo "permission denied";
					$view = new View("access_denied.tpl");	
					return $view->getString();
			}
		
			$idevis=$this->control->getRequest("id_dev");
			$rdv=$this->control->getRequest("id");
			$view = new View();
			$urlretour="index.php?op=managedevis&action=add_designation&id=".$rdv."&id_dev=".$idevis;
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
			usingModel("Devis");
			$devis = new Devis();
			$iddevis=$this->control->getRequest("id");
			$devis->get($iddevis);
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
				$idevis=$devis->save();
		Dispatcher::sendTo("managedevis","action=add_designation&id=".$this->control->getRequest("rdv")."&id_dev=".$this->control->getRequest("id"));
			
		}
		function devis_pdf(){
		
include(dirname(__FILE__) .'/../mpdf60/mpdf.php');

			usingModel("Admin");
			usingClass("HTML");
			usingModel("Rendezvou");
			usingModel("Invoice");
			usingModel("Groupe");
			usingModel("Devis");
			usingModel("Devis_row");
			$devis_row = new Devis_row();
			$devis= new Devis();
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
<td width="33%"><img src="images/groupes_logos/'.$groupe->logo.'" style="width:230px;" /></td>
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
/*#footer{
	display:none;}*/
$html.='</style>

<h2 style="color:'.$groupe->color.';text-align:center;padding-top:25px;text-align:right;font-size:25px"> Devis N&deg;'.$devis->ref.'</h2>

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
$html.='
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

			
			}
			
			
function  sendmail(){
	include(dirname(__FILE__) .'/../mpdf60/mpdf.php');
	usingModel("Groupes_attachement");
			usingModel("Admin");
			usingModel("Devis");
			usingModel("Rendezvou");
			usingModel("Groupe");
			usingClass("HTML");
			usingModel("Mail_template");
			usingClass("HTML");
			usingModel("Devis_row");
			usingModel("Signature");
			$signature=new Signature();
			$attachement=new Groupes_attachement();
			$devis_row = new Devis_row();
			$admin=new Admin();
			$mail_templates= new Mail_template();
			$rendezvou = new Rendezvou();
			$devis = new Devis();
			$groupe = new Groupe();
			$devis->get($this->control->getRequest("id"));	
			$groupe->get($devis->groupe_id);
			$devis_templates=$mail_templates->getdevismail();
			$content=$devis_templates['content'];
			$content=str_replace('%nom%',$devis->nom,$content);
			$content=str_replace('%prenom%',$devis->prenom,$content);
			$content=str_replace('%groupe%',$groupe->name,$content);
			$subject=$devis_templates['subject'];
			$subject=str_replace('%ref%',$devis->ref,$subject);
			$subject=str_replace('%prospect%',utf8_encode($devis->raison_sociale),$subject);
			$subject=str_replace('%groupe%',$groupe->name,$subject);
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
$filename='Devis_'.$ref.'.pdf';



			
			$rows=$devis_row->getRows($this->control->getRequest("id"));
			$count_remise=$devis_row->getCountRemise($this->control->getRequest("id"));
			 

			$mpdf=new mPDF();
		//	$mpdf=new mPDF('c','A4','','',32,25,47,47,10,10); 

//$mpdf->mirrorMargins = 1;
			$footer = '<div class="foot" align="center" style="font-size:10pt">Tanit Online Services SARL Adresse:01,R&eacute;sidence EL Habib EL Mourouj 5, 2074<br />    E-mail:contact@tanitoss.com t&eacute;l:79.493.684 <br />
MF:973157/GAM000</div>
</div>';

$header = '
<table width="100%" style="border-bottom: 1px solid #000000; vertical-align: bottom; font-family: Arial,sans-serif; font-size: 8.5pt;"><tr>
<td width="33%"><img src="images/groupes_logos/'.$groupe->logo.'" style="width:230px;" /></td>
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
padding-top:50px;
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
/*#footer{
	display:none;}*/
$html.='</style>

<h2 style="color:'.$groupe->color.';text-align:center;padding-top:100px;text-align:right;"> Devis N&deg;'.$devis->ref.'</h2>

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
$html.='
</table>
';
$mpdf->WriteHTML($html);
$ref=str_replace("/","_",$devis->ref);
$filename='Devis_'.$ref.'.pdf';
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
			usingModel("Devis");
			usingClass("HTML");
			usingModel("Groupe");
			usingModel("Admin");
			usingModel("Devisnotes");
			usingModel("Historique");
			$devisnotes=new Devisnotes();
			$attachement=new Groupes_attachement();
			$groupe=new Groupe();
			$devis=new Devis();
			$admin=new Admin();
			$admin->get($_SESSION['uid']);
			
			$devis->get($this->control->getRequest("id"));
			$groupe->get($this->control->getRequest("groupe"));
			$from=$this->control->getRequest("from");
			$cc="";
			if($this->control->getRequest("cc"))
			$cc =$this->control->getRequest("cc");
			$to=$this->control->getRequest("to");
			$subject=$this->control->getRequest("subject");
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
$my_file='Devis_'.$ref.'.pdf';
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
		$historique->action ="senddevismail";
		$historique->id_devis=$this->control->getRequest("id");
			
		
		
		if(!$historique->findfirst())
		{
			
		
		$historique->action_text ="a envoy&eacute le devis par email ";
		
		$historique->save();
			
	  }
	  }
Dispatcher::sendTo("managedevis");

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