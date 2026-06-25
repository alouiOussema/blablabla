<?php
	/**
	 * This controller is responsible for managing clients in the admin
	 *
	 */
/*
error_reporting(E_ALL); 
ini_set("display_errors", 1);*/
	class ManagepvController extends BaseController
	{ 
		var $default_op="listing";//default method that will be called if no parameter was specified
		var $mastertemplate = 'adminindexon.tpl';//mastertemplate used
		
		/**
		 * Class Contructor
		 * @param string $op - what action will be executed
		 */
		function ManagepvController($op) 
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
		
		
function listing()
		{
		
			usingModel("Pvs");
			usingModel("Rendezvou");
			usingModel("Groupe");
			usingClass("Grid");
			usingClass("HTML");
			usingModel("Admins_groupe");
			usingModel("Admin");
			$pv= new Pvs();
			$groupe = new Groupe();
			$grid = new Grid($pv);
			$admin_group=new Admins_groupe();
			$admin=new Admin();
			$admin->get($_SESSION['uid']);
			$rendezvou= new Rendezvou();
			$grid->setFields(array(
			    "id"=>"id",
					"Prospect"=>"identite",
					"nom"=>"nom",
					"prenom"=>"prenom",
					"Groupe"=>"name",
					"Date rdv "=>"date_rdv",
					"Redigé le"=>"date_update"
				
					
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
				$grid->addCondition('pvs.id = "'.$this->control->getRequest("ref").'"');
				if($this->control->getRequest("date"))
				$grid->addCondition('pvs.date_update = "'.$date1.'"');
				/*if($this->control->getRequest("client"))
				$grid->addCondition('rendezvous.identite  like "%'.$this->control->getRequest("client").'%"');*/
				if($this->control->getRequest("group"))
				$grid->addCondition('pvs.groupe_id = "'.$this->control->getRequest("group").'"');
			}
			
			
		     $grid->setDelegate("getList");
			$grid->addColumn("Visualiser", Dispatcher::getPageUrl("managepv", "action=view"), "Visualiser", "images/adp_eye.png");
			//$grid->addColumn("Visualiser prospect", Dispatcher::getPageUrl("managesettings", "action=view"), "Visualiser", "images/view.gif");
			$grid->addColumnLink("identite",Dispatcher::getPageUrl("managesettings", "action=view"),array("id_prospect"));
					$grid->addColumn("Envoyer par email", Dispatcher::getPageUrl("managepv", "action=sendmail"), "Email", "images/adp_email.png");
						$grid->addColumn("Visualiser", Dispatcher::getPageUrl("managepv", "action=view"), "Visualiser", "images/adp_eye.png");
					$grid->addColumn("PDF", Dispatcher::getPageUrl("managepv", "action=pv_pdf"), "Email", "images/icone_pdf.gif","",false,null,'target="_blank"');
			//	$grid->addColumn("Imprimer", Dispatcher::getPageUrl("managesettings", "action=printdevis"), "Imprimer", "images/icone_imprimer.gif");
				//$grid->addColumn("Commenter", Dispatcher::getPageUrl("managedevis", "action=addnote"), "commentaires", "images/contacte.png","makeYesNo","images/adp_comment.png");
			$grid->addEditField(Dispatcher::getPageUrl('managepv', 'action=add_pv'), "Editer", "images/edit.gif", "Ajouter", "images/add.gif");
			$grid->addDeleteField(Dispatcher::getPageUrl('managepv', 'action=delete&return='.$this->control->getBase64return()), "Supprimer", "images/delete_ico.jpg", "Supprimer ce PV ?");
			$grid->setEmptyMessage("Aucun pv à afficher");
		/*//	$grid->surpressAdd();
			*/
				$listGroup=$groupe->getarray();
			
			if($_SESSION['uid'])
			   foreach ($listGroup as &$cat)
			    {
			   
			    $cat["selected"] = $admin_group->hasGroup($_SESSION['uid'] ,$cat["id"]);
					    
			   }
			   $listClient=$rendezvou->getListIdentite($ad_groups);
			   $listRefs=$pv->getListRefs($ad_groups);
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
		
		
		function view()
		{	usingModel("Admin");
			usingClass("HTML");
			usingModel("Rendezvou");
			usingModel("Groupe");
			usingModel("Pvs");
			usingModel("Pv_presents");
			$pv_presents = new Pv_presents();
			$rendezvou= new Rendezvou();
			$pv= new Pvs();
			$pv->get($this->control->getRequest("id"));
			$presents2=$pv_presents->getpresents2($this->control->getRequest("id"));
			$presents1=$pv_presents->getpresents1($this->control->getRequest("id"));
			$groupe=new Groupe();
			$groupe->get($pv->groupe_id);
			$rendezvou->get($pv->prospect_id);
			$view = new View();
			$date = explode("-",$pv->date_rdv);
$date1 = $date[2]."/".$date[1]."/".$date[0];
			$view->assign("pv",$pv);
			$view->assign("presents1",$presents1);
			$view->assign("presents2",$presents2);
			$view->assign("groupe",$groupe);
			$view->assign("date",$date1);
			$view->assign("rendezvou",$rendezvou);
			return $view->getString();
		}
		
		
		
function add_pv()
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
			//usingModel("Designation_groupe");
			//usingModel("Designation");
			usingModel("Pvs");
			
			$pv=new Pvs();
			$permission=new Permission_map();
			$function=new Controller_fubctionsmap();
			//$function_id=$function->getFunctionID("add_pv",29);
		/*	if(!$permission->hasAccessTo($function_id,$_SESSION['uid'] ))
			{	//echo "permission denied";
					$view = new View("access_denied.tpl");	
					return $view->getString();
			}*/
			$pv->get($this->control->getRequest("id"));
			$idrdv=$pv->prospect_id?$pv->prospect_id:$this->control->getRequest("rdv");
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
			
		$contact_princi=$contact->getContactPrincipale($this->control->getRequest("rdv"));
			
		   $_SESSION['admincontinue']=$urlretour;
		   
			$view = new View();
			$view->assign("rendezvou", $rendezvou);
			$view->assign("groupe", $group);
			$view->assign("pv", $pv);
			$view->assign("urlretourbtn",$urlretourbtn);
			//$view->assign("designation", $design);
			$view->assign("contact", $contact_princi);
			
		 $view->assign("updateur", Dispatcher::getPageUrl("managepv", "action=ajaxadd_pv"));
	
			return $view->getString();
		}
function ajaxadd_pv()
		{
			if(!$this->control->getRequest("nom"))
			{
				die("Vous devez donner le nom du prospect");
			}
			else if(!$this->control->getRequest("prenom"))
			{
				die("Vous devez donner le prenom du prospect");
			}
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

function doadd_pv()
		{
			usingModel("Pvs");
			usingModel("Rendezvou");
			usingModel("Groupe");
			usingModel("Pvnotes");
			usingModel("Historique");
			$rendezvou = new Rendezvou();
			$pv= new Pvs();
			$groupe = new Groupe();
			$pvnotes=new Pvnotes();
			$pv->get($this->control->getRequest("id"));
			$pv->prospect_id=$this->control->getRequest("rdv");
			
			$pv->nom=$this->control->getRequest("nom");
			$pv->prenom=$this->control->getRequest("prenom");
			$pv->raison_sociale=$this->control->getRequest("raison_sociale");
			$pv->adresse=$this->control->getRequest("adresse");
			$pv->email=$this->control->getRequest("email");
			$pv->tel=$this->control->getRequest("tel");
			$pv->groupe_id=$this->control->getRequest("groupe_id");
			$pv->date_update=date('Y-m-d H:i:s');
			
			//$max_num=$devis->getMaxnumDevis($this->control->getRequest("groupe_id"))+1;
			
			$grp_abrev=$groupe->getGroupAbrev($pv->groupe_id);
			


			$id_pv=$pv->save();
			if($id_pv)
			{
			$pvnotes->admin=$_SESSION['uid'];
			$pvnotes->rdv=$this->control->getRequest("rdv");
			$pvnotes->id_pv=$id_pv;
			$pvnotes->datecrea=date("y-m-d");
			if($this->control->getRequest("id"))
			$pvnotes->content="a modifié";
			else 
			$pvnotes->content="a crée";
			$pvnotes->save();
			//$devisnotes->content="";
			
					$historique=new Historique();
			$historique->admin =$_SESSION['uid'];
			$historique->rdv =$this->control->getRequest("rdv");
			$historique->dateedit=date("Y-m-d");
				$historique->id_devis=$id_pv;
			if($this->control->getRequest("id"))
			$historique->action="update_pv";
			else 	
			$historique->action="add_pv";
			
			if(!$historique->findfirst())
			{
				
			if($this->control->getRequest("id"))
			$historique->action_text="a modifié un pv";
			else 
			$historique->action_text="a crée un pv";
			
			$historique->save();
				
			}
			}
			
			Dispatcher::sendTo("managepv","action=add_rdv&id=".$this->control->getRequest("rdv")."&id_pv=".$id_pv);
		}
		

	

function add_rdv()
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
			//usingModel("Designation_groupe");
			//usingModel("Designation");
			usingModel("Pvs");
			usingModel("Pv_presents");
			
			$permission=new Permission_map();
			$function=new Controller_fubctionsmap();
			/*$function_id=$function->getFunctionID("add_designation",27);
			if(!$permission->hasAccessTo($function_id,$_SESSION['uid'] ))
			{	//echo "permission denied";
					$view = new View("access_denied.tpl");	
					return $view->getString();
			}
			*/
			$contact= new Contact();
			$rendezvou = new Rendezvou();
			$rendezvou->get($this->control->getRequest("id"));
			$admin_group=new Admins_groupe();
			$admin=new Admin();
			$admin->get($_SESSION['uid']);
			$ad_groups=$admin_group->getAdminGroups($_SESSION['uid']);
	
			$pv = new Pvs();
			$pv_presents = new Pv_presents();
			$pv->get($this->control->getRequest("id_pv"));
			//$infos=$pv_presents->getInfos($this->control->getRequest("id_pv"));
			$groupe=new Groupe();
			$groupe->get($pv->groupe_id);
		$presents2=$pv_presents->getpresents2($this->control->getRequest("id_pv"));
		$presents1=$pv_presents->getpresents1($this->control->getRequest("id_pv"));
		$contact_princi=$contact->getContactPrincipale($this->control->getRequest("id"));
		//var_dump($contact_princi);exit;
			$urlretour="index.php?op=managepv&action=add_pv";
			$urlretour.="&id=".$this->control->getRequest("id");
		   $_SESSION['admincontinue']=$urlretour;
		   $date = explode("-",$pv->date_rdv);
					$date1 = $date[2]."/".$date[1]."/".$date[0];
		 //  $total_ht=$devis_row->getTotalHT($this->control->getRequest("id_dev"));
			$view = new View();
			
			$view->assign("rdv", $rendezvou);
			$view->assign("pv", $pv);
			$view->assign("date_rdv",$date1);
			$view->assign("presents1", $presents1);
			$view->assign("presents2", $presents2);
			$view->assign("urlretourbtn",$urlretourbtn);
			$view->assign("groupe",$groupe);
			//$view->assign("infos",$infos);
			$view->assign("saverdv", Dispatcher::getPageUrl("managepv", "action=saverdv"));
		 $view->assign("updateur", Dispatcher::getPageUrl("managepv", "action=ajaxadd_rdv"));
		  $view->assign("getdesignurl", Dispatcher::getPageUrl("managepv", "action=getdesignation"));		
		  $view->assign("deleteur", Dispatcher::getPageUrl("managepv", "action=delete_designRow"));	
			return $view->getString();
		}

function doadd_rdv()
		{
			usingModel("Pvs");
			usingModel("Pv_presents");
			$pv = new Pvs();
			$idpv=$this->control->getRequest("id");
			$pv->get($idpv);
			$pv_presents = new Pv_presents();
			$rdv=$this->control->getRequest("rdv");
	
			$pv->redacteur=$this->control->getRequest("redacteur");
			$pv->title=$this->control->getRequest("sujet");
			$pv->description=$this->control->getRequest("description");
			$pv_presents->id_pv=$idpv;
		
			if($this->control->getRequest("date")&& $this->control->getRequest("date")!="0000-00-00")
				{
					$date = explode("/",$this->control->getRequest("date"));
					$date1 = $date[2]."-".$date[1]."-".$date[0];
					$pv->date_rdv=$date1;
				}

				
			$idpv=$pv->save();
			
		if($this->control->getRequest("present1"))
				{
					if($this->control->getRequest("id1_1"))
					{
				$id1=$this->control->getRequest("id1_1");
				$pv_presents->get($id1);
					}
					
					$nom=$this->control->getRequest("present1");
				
				if($this->control->getRequest("fonction1"))
				{
					$fonction=$this->control->getRequest("fonction1");
				}
				$pv_presents->nomprenom=$nom;
				$pv_presents->fonction=$fonction;
				$pv_presents->type=1;
				$id=$pv_presents->save();
				}	
			
	for($i=1;$i<=5;$i++)
	{$pv_presents = new Pv_presents();
	
		if($this->control->getRequest("present2_".$i))
				{
				$nom=$this->control->getRequest("present2_".$i);
				if($this->control->getRequest("id2_".$i))
				{
				$id2=$this->control->getRequest("id2_".$i);
				//
				$pv_presents->get($id2);
				}
				
				
				if($this->control->getRequest("fonction2_".$i))
				{
					$fonction=$this->control->getRequest("fonction2_".$i);
				}
				$pv_presents->id_pv=$idpv;
				$pv_presents->nomprenom=$nom;
				$pv_presents->fonction=$fonction;
				$pv_presents->type=2;
				$id1=$pv_presents->save();
				}
	}
	
	
	
		Dispatcher::sendTo("managepv","action=add_rdv&id=".$this->control->getRequest("rdv")."&id_pv=".$idpv);                                                                   
		}
		
		
		
		
		function ajaxadd_rdv()
		{
			if(!$this->control->getRequest("redacteur"))
			{
				die("Vous devez saisir le nom du redacteur");
			}
			else if(!$this->control->getRequest("sujet"))
			{
				die("Vous devez saisir le sujet de rdv");
			}
			/*else if(!$this->control->getRequest("description"))
			{
				die("Vous devez donner les details de votre rdv ");
			}*/
		else if(!$this->control->getRequest("present1"))
			{
				die("Vous devez donner le prix unitaire de votre produit ");
			}
			else
			{
			
			die((string)"1");
			}

		}
		
		//pdf
			function pv_pdf(){
		
include(dirname(__FILE__) .'/../mpdf60/mpdf.php');

			usingModel("Admin");
			usingClass("HTML");
			usingModel("Rendezvou");
			usingModel("Groupe");
			usingModel("Pvs");
			usingModel("Pv_presents");
			$pv_presents = new Pv_presents();
			$rendezvou = new Rendezvou();
			$pv= new Pvs();
			$pv->get($this->control->getRequest("id"));
			$groupe=new Groupe();
			$groupe->get($pv->groupe_id);
			$presents2=$pv_presents->getpresents2($this->control->getRequest("id"));
			$presents1=$pv_presents->getpresents1($this->control->getRequest("id"));
			$rendezvou->get($pv->prospect_id);
			$mpdf=new mPDF('c','','','',15,15,40,30,10,10);
		//	$mpdf=new mPDF('c','A4','','',32,25,47,47,10,10); 

//$mpdf->mirrorMargins = 1;
			$footer = '<div class="foot" align="center" style="font-size:10pt">Tanit Online Services SARL Adresse:01,R&eacute;sidence EL Habib EL Mourouj 5, 2074<br />    E-mail:contact@tanitoss.com t&eacute;l:79.493.684 <br />
MF:973157/GAM000</div>
</div>';

$header = '
<table width="100%" style="border: 1px solid #000000; vertical-align: bottom; font-family: Arial,sans-serif; font-size: 8.5pt; border-collapse: collapse;"><tr>
<td width="32%"  style="border: 1px solid #000000; border-collapse: collapse;padding-top:10px; vertical-align: top;"align="center"><img src="images/groupes_logos/'.$groupe->logo.'" style="width:200px;padding-top:10px" /></td>
<td width="48%" style="border: 1px solid #000000; border-collapse: collapse;font-size:15px;padding-top:10px" align="center"><b>Proc&eacute;s Verbal du Rendez-vous<br> '.$pv->raison_sociale.'<br></b>';
if($rendezvou->file5)
$header .='<img src="images/groupes_logos/'.$rendezvou->file5.'" style="width:200px;" />';
$header .='</td>
<td width="20%" style="text-align:center;margin-top:5px;color:black;border: 1px solid #000000; border-collapse: collapse;padding-top:10px; vertical-align: top;"><b>Redig&eacute; le</b><br>'.$pv->date_update.'<br></td>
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
.label{
	color:'.$groupe->color.';

}
.radcteur{
	padding-top:8px;
	}
.foot{
	 background-color: '.$groupe->color.';
	color: white;
	padding-top: 8px;
	padding-bottom: 8px;
}';
/*#footer{
	display:none;}*/

$html.='</style>';
$html.="<div class='radcteur'><label><b>R&eacute;dacteur: </b></label><span>".$pv->redacteur."</span><br>";
$date = explode("-",$pv->date_rdv);
$date1 = $date[2]."/".$date[1]."/".$date[0];
$html.="<label><b>Date du rendez-vous: </b></label><span>".$date1."</span>";
//$html.='<hr />';
$html.='<h2 style="color:'.$groupe->color.';text-align:center;padding-top:25px;text-align:center;font-size:20px">'.$pv->title.'</h2></div>

<div style="text-align:left;border:1px solid gray;padding:5px">
<b>Présents:</b><br><br>';
$html.='<label ><b class="label">'.$groupe->name.': </b></label><br>';
for($i=0;$i<count($presents1);$i++)
{
$html.=$presents1[$i]["nomprenom"]." :".$presents1[$i]["fonction"].'<br>';
}
$html.='<label><b class="label">'.$pv->raison_sociale.': </b></label><br>';
for($i=0;$i<count($presents2);$i++)
{
$html.=$presents2[$i]["nomprenom"]." :".$presents2[$i]["fonction"].'<br>';
}

$html.='</div>
';
$html.='<hr />';
$html.='<div style="text-align:left;border:1px solid gray;padding:5px">'.$pv->description.'</div>';
$mpdf->WriteHTML(utf8_encode($html));
$mpdf->mirrorMargins = 0;
$filename='Pv_'.$pv->id.'.pdf';
$path='user_files/'.$filename;
//$mpdf->Output($path,'F');
$mpdf->Output();   
exit;

}
function delete() 
		{
			usingModel("Permission_map");
			usingModel("Controller_fubctionsmap");
			usingModel("Pv_presents");
			usingModel("Pvnotes");
			usingModel("Pvs");
			usingModel("Historique");
			$pv = new Pvs();
			$pv_presents=new Pv_presents();
			$pvnotes=new Pvnotes();
			$permission=new Permission_map();
			$function=new Controller_fubctionsmap();
			$function_id=$function->getFunctionID("delete",27);
			$pv->get($this->control->getRequest("id"));
			/*if(!$permission->hasAccessTo($function_id,$_SESSION['uid'] ))
			{	//echo "permission denied";
					$view = new View("access_denied.tpl");	
					return $view->getString();
			}*/
			$pvnotes->admin=$_SESSION['uid'];
			$pvnotes->rdv=$pv->prospect_id;
			$rdv=$pv->prospect_id;
			$pvnotes->id_pv=$this->control->getRequest("id");
			$pvnotes->datecrea=date("y-m-d");
			$del=$pv->delete($this->control->getRequest("id"));
			$pv_presents->deletePresents($this->control->getRequest("id"));
			if($del)
			{
			
			$pvnotes->content="a supprimé";
			$id=$pvnotes->save();
			$historique=new Historique();
			$historique->admin =$_SESSION['uid'];
			$historique->rdv =$rdv;
			$historique->dateedit=date("Y-m-d");
				
			$historique->action="delete_pv";
			
			if(!$historique->findfirst())
			{
				
			
			$historique->action_text="a supprimé un pv";
			
			$historique->save();
				
			}
			}
			Dispatcher::sendTo1("managepv", "action=listing");
			
		}
		
		
					
			
function  sendmail(){
	include(dirname(__FILE__) .'/../mpdf60/mpdf.php');
	usingModel("Groupes_attachement");
			usingModel("Admin");
			usingModel("Pvs");
			usingModel("Rendezvou");
			usingModel("Groupe");
			usingClass("HTML");
			usingModel("Mail_template");
			usingModel("Pv_presents");
			usingModel("Signature");
			$signature=new Signature();
			$attachement=new Groupes_attachement();
			$pv_presents = new Pv_presents();
			$admin=new Admin();
			$mail_templates= new Mail_template();
			$rendezvou = new Rendezvou();
			$pv = new Pvs();
			$groupe = new Groupe();
			$pv->get($this->control->getRequest("id"));	
			$groupe->get($pv->groupe_id);
			$pv_templates=$mail_templates->getpvmail();
			$content=$pv_templates['content'];
			$content=str_replace('%nom%',$pv->nom,$content);
			$content=str_replace('%prenom%',$devis->prenom,$content);
			$content=str_replace('%groupe%',$groupe->name,$content);
			$subject=str_replace('%groupe%',$groupe->name,$pv_templates['subject']);
			$pv_templates['content']=$content;
			$pv_templates['subject']=$subject;
			$admin->get($_SESSION['uid']);
			
			$admin_emails=$admin->getSuperAdminsEmail();
			$issuperadmin=0;
			$presents2=$pv_presents->getpresents2($this->control->getRequest("id"));
			$presents1=$pv_presents->getpresents1($this->control->getRequest("id"));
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





			
			//$rows=$devis_row->getRows($this->control->getRequest("id"));
			//$count_remise=$devis_row->getCountRemise($this->control->getRequest("id"));
			 

			$mpdf=new mPDF('c','','','',15,15,40,30,10,10);
		//	$mpdf=new mPDF('c','A4','','',32,25,47,47,10,10); 

//$mpdf->mirrorMargins = 1;
$footer = '<div class="foot" align="center" style="font-size:10pt">Tanit Online Services SARL Adresse:01,R&eacute;sidence EL Habib EL Mourouj 5, 2074<br />    E-mail:contact@tanitoss.com t&eacute;l:79.493.684 <br />
MF:973157/GAM000</div>
</div>';

$header = '
<table width="100%" style="border: 1px solid #000000; vertical-align: bottom; font-family: Arial,sans-serif; font-size: 8.5pt; border-collapse: collapse;"><tr>
<td width="32%"  style="border: 1px solid #000000; border-collapse: collapse;padding-top:10px; vertical-align: top;"align="center"><img src="images/groupes_logos/'.$groupe->logo.'" style="width:200px;padding-top:10px" /></td>
<td width="48%" style="border: 1px solid #000000; border-collapse: collapse;font-size:15px;padding-top:10px" align="center"><b>Proc&eacute;s Verbal du Rendez-vous<br> '.$pv->raison_sociale.'<br></b>';
if($rendezvou->file5)
$header .='<img src="images/groupes_logos/'.$rendezvou->file5.'" style="width:200px;" />';
$header .='</td>
<td width="20%" style="text-align:center;margin-top:5px;color:black;border: 1px solid #000000; border-collapse: collapse;padding-top:10px; vertical-align: top;"><b>Redig&eacute; le</b><br>'.$pv->date_update.'<br></td>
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
.label{
	color:'.$groupe->color.';

}
.radcteur{
padding-top:10px;
	}
.foot{
	 background-color: '.$groupe->color.';
	color: white;
	padding-top: 8px;
	padding-bottom: 8px;
}';
/*#footer{
	display:none;}*/

$html.='</style>';
$html.="<div class='radcteur'><label><b>R&eacute;dacteur: </b></label><span>".$pv->redacteur."</span><br>";
$date = explode("-",$pv->date_rdv);
$date1 = $date[2]."/".$date[1]."/".$date[0];
$html.="<label><b>Date du rendez-vous: </b></label><span>".$date1."</span>";
//$html.='<hr />';
$html.='<h2 style="color:'.$groupe->color.';text-align:center;padding-top:25px;text-align:center;font-size:20px">'.$pv->title.'</h2></div>

<div style="text-align:left;border:1px solid gray;padding:5px">
<b>Présents:</b><br><br>';
$html.='<label ><b class="label">'.$groupe->name.': </b></label><br>';
for($i=0;$i<count($presents1);$i++)
{
$html.=$presents1[$i]["nomprenom"]." :".$presents1[$i]["fonction"].'<br>';
}
$html.='<label><b class="label">'.$pv->raison_sociale.': </b></label><br>';
for($i=0;$i<count($presents2);$i++)
{
$html.=$presents2[$i]["nomprenom"]." :".$presents2[$i]["fonction"].'<br>';
}

$html.='</div>
';
$html.='<hr />';
$html.='<div style="text-align:left;border:1px solid gray;padding:5px">'.$pv->description.'</div>';
$mpdf->WriteHTML(utf8_encode($html));
$filename='Pv_'.$pv->id.'.pdf';
$path='user_files/'.$filename;
$mpdf->mirrorMargins = 0;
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
			$view->assign("template",$pv_templates);
			$view->assign("pv",$pv);
			$view->assign("signature", $signature);
			$view->assign("emails",$mail_list);
			$view->assign("issuper",$issuperadmin);
			return $view->getString();		
				
}


	function dosendmail()

		{
			usingModel("Groupes_attachement");
			usingModel("Pvs");
			usingClass("HTML");
			usingModel("Groupe");
			usingModel("Admin");
			usingModel("Pvnotes");
			$pvnotes=new Pvnotes();
			$attachement=new Groupes_attachement();
			$groupe=new Groupe();
			$pv=new Pvs();
			$admin=new Admin();
			$admin->get($_SESSION['uid']);
			
			$pv->get($this->control->getRequest("id"));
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
//$ref=str_replace("/","_",$devis->ref);
$my_file='Pv_'.$pv->id.'.pdf';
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
			$pvnotes->admin=$_SESSION['uid'];
			$pvnotes->rdv=$pv->prospect_id;
			$pvnotes->datecrea=date("y-m-d");
			$pvnotes->ismail=1;
			$pvnotes->content="a envoy&eacute; les documents suivants :<br> ".$send_files;
			$pvnotes->save();

	  }
Dispatcher::sendTo("managepv");

	}
	}
?>