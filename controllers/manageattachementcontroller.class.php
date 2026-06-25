<?php
	/**
	 * This controller is responsible for managing clients in the admin
	 *
	 */
/*error_reporting(E_ALL); 
ini_set("display_errors", 1);*/
	class ManageattachementController extends BaseController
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
			usingModel("Rendezvou");
			usingModel("Groupe");
			usingClass("Grid");
			usingClass("HTML");
			usingModel("Admins_groupe");
			usingModel("Admin");
			usingModel("Groupes_attachement");
			$attachement=new Groupes_attachement();
			$groupe = new Groupe();
			$grid = new Grid($attachement);
			$admin_group=new Admins_groupe();
			$admin=new Admin();
			$admin->get($_SESSION['uid']);
			$rendezvou= new Rendezvou();
			$grid->setFields(array(
			    "id"=>"id",
					"Groupe"=>"groupe",
					"Pi&egrave;ce"=>"title"
				
					
			));
			$ad_groups=$admin_group->getAdminGroups($_SESSION['uid']);
			if (isset($_POST['ref']))
			{ 

				if($this->control->getRequest("ref"))
				$grid->addCondition('groupes_attachements.id = "'.$this->control->getRequest("ref").'"');
				if($this->control->getRequest("date"))
				$grid->addCondition('devis.date = "'.$date1.'"');
				if($this->control->getRequest("group"))
				$grid->addCondition('groupes_attachements.groupe_id = "'.$this->control->getRequest("group").'"');
			}
			
			
			
		 $grid->setDelegate("getList");
		$grid->addColumn("Visualiser", Dispatcher::getPageUrl("manageattachement", "action=view"), "Visualiser", "images/adp_eye.png","",false,null,'target="_blank"');
			$grid->addEditField(Dispatcher::getPageUrl('manageattachement', 'action=edit'), "Editer", "images/edit.gif", "Ajouter", "images/add.gif");
			$grid->addDeleteField(Dispatcher::getPageUrl('manageattachement', 'action=delete&return='.$this->control->getBase64return()), "Supprimer", "images/delete_ico.jpg", "Supprimer cette pi&egrave;ce ?");
			$grid->setEmptyMessage("Aucune pi&egrave;ce &agrave; afficher");
				$listGroup=$groupe->getarray();
			
			if($_SESSION['uid'])
			   foreach ($listGroup as &$cat)
			    {
			   
			    $cat["selected"] = $admin_group->hasGroup($_SESSION['uid'] ,$cat["id"]);
					    
			   }
		$listRefs=$attachement->getListRefs($ad_groups);
			   $view = new View();
			$view->assign("list", $grid->compile());
			$view->assign("refs", $listRefs);
			$view->assign("groups", $listGroup);
			return $view->getString();
		}

		function delete() 
		{
			usingModel("Permission_map");
			usingModel("Controller_fubctionsmap");
			usingModel("Groupes_attachement");
			$attachement = new Groupes_attachement();
			$permission=new Permission_map();
			$function=new Controller_fubctionsmap();
			$function_id=$function->getFunctionID("delete",28);
			$attachement->get($this->control->getRequest("id"));
			if(!$permission->hasAccessTo($function_id,$_SESSION['uid'] ))
			{	//echo "permission denied";
					$view = new View("access_denied.tpl");	
					return $view->getString();
			}
			$del=$attachement->delete($this->control->getRequest("id"));
		
			Dispatcher::sendTo1("manageattachement", "action=listing");
			
		}
		function edit(){
			
			usingModel("Rendezvou");
			usingModel("Groupe");
			usingClass("HTML");
		 	usingModel("Permission_map");
			usingModel("Controller_fubctionsmap");
			usingModel("Admins_groupe");
			usingModel("Admin");
			usingModel("Groupes_attachement");
			
			$attachement=new Groupes_attachement();
			$permission=new Permission_map();
			$function=new Controller_fubctionsmap();
			$function_id=$function->getFunctionID("edit",28);
			if(!$permission->hasAccessTo($function_id,$_SESSION['uid'] ))
			{	//echo "permission denied";
					$view = new View("access_denied.tpl");	
					return $view->getString();
			}
			$attachement->get($this->control->getRequest("id"));
			$groupe = new Groupe();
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
		
			$view = new View();
			$view->assign("groupe", $group);
			$view->assign("attachement", $attachement);
		 $view->assign("updateur", Dispatcher::getPageUrl("manageattachement", "action=ajaxadd_devis"));	
			return $view->getString();
			
			}
			
			function doedit() 
		{
		
			usingModel("Groupes_attachement");
			usingClass("HTML");
			usingModel("Groupe");
			$attachement=new Groupes_attachement();
			$groupe= new Groupe();
			$attachement->get($this->control->getRequest("id"));
				
			$attachement->groupe_id=$_POST['groupe_id'];
			$attachement->title=$_POST['title'];
			$groupe->get($_POST['groupe_id']);
			$dir='user_files/'.$groupe->name."/";

		if (!file_exists($dir)) {
		mkdir($dir, 0777,true);
		} 
			
  if( !empty($_FILES['piece']['name']) )
  {
	  $name=$_FILES['piece']['name'];
  if (move_uploaded_file($_FILES["piece"]["tmp_name"], 
                                     $dir.$name)) {
        $attachement->name =$name;
    }
  }
  else{
	  if( $this->control->getRequest("file1")) 
  {
  $attachement->name =$this->control->getRequest("file1");
  
  }
	  }
		
			$iddddd=$attachement->save();
			
			Dispatcher::sendTo("manageattachement");
			//Dispatcher::sendTo("managesettings");
}


function view(){
	usingModel("Groupes_attachement");
	usingClass("HTML");
	usingModel("Groupe");
	$attachement=new Groupes_attachement();
	$groupe= new Groupe();
	$attachement->get($this->control->getRequest("id"));
	$groupe->get($attachement->groupe_id);
	$dir='user_files/'.$groupe->name."/";
header('Status: 301 Moved Permanently', false, 301);      
 header('Location:download.php?f='.$dir.$attachement->name); 
    exit;}



function  sendmail(){
			usingModel("Groupes_attachement");
			usingModel("Contact");
			usingModel("Admin");
			usingModel("Rendezvou");
			usingModel("Signature");
			usingModel("Groupe");
			usingClass("HTML");
			usingModel("Mail_template");
			usingClass("HTML");
			UsingModel("Rdv_groupe");
			$signature=new Signature();
			$rdvg=new Rdv_groupe();
			$attachement=new Groupes_attachement();
			$admin=new Admin();
			$mail_templates= new Mail_template();
			$rendezvou = new Rendezvou();
			$groupe = new Groupe();
			$contact= new Contact();
			$rendezvou->get($this->control->getRequest("rdv"));
			$devis_templates=$mail_templates->getddocumentsmail();
			//$devis_templates['subject']=$subject;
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
			//$attachement->get($this->control->getRequest("id"));
			$contact_princi=$contact->getContactPrincipale($this->control->getRequest("rdv"));
			$content=$devis_templates['content'];
			
			//$devis_templates['content']=$content;
			//$devis_templates['subject']=$subject;
			if(!empty($contact_princi))
			{
			$content=str_replace('%nom%',$contact_princi['nom'],$content);
			$content=str_replace('%prenom%',$contact_princi['prenom'],$content);
			}else
			{
				$content=str_replace('%nom% %prenom%',$rendezvou->name_respensable,$content);
			}
			
			
			$rdvGroupes=$rdvg->getrdvGroupes($this->control->getRequest("rdv"));
			$groupes=array();
			if(count($rdvGroupes)>1||count($rdvGroupes)<1) 
			{	
			$content=str_replace('%groupe%','Tanitoss',$content);
			$subject=str_replace('%groupe%','Tanitoss',$devis_templates['subject']);
			if(count($rdvGroupes)<1)
			array_push($groupes,2);	
			else
			{
			for($i=0;$i<count($rdvGroupes);$i++)
			{
				array_push($groupes,$rdvGroupes[$i]['id_groupe']);	
			}
			}
			}
			else{
				
				$content=str_replace('%groupe%',$rdvGroupes[0]['name'],$content);
			$subject=str_replace('%groupe%',$rdvGroupes[0]['name'],$devis_templates['subject']);
			array_push($groupes,$rdvGroupes[0]['id_groupe']);	
				}
			$devis_templates['content']=$content;
			$devis_templates['subject']=$subject;
			//$files1=array();
			
			$files=$attachement->getGroupesAttachements($groupes);
		
			$j=0;
			for($i=0;$i<count($rdvGroupes);$i++)
			{
				$files1[$j]["groupe"]=$rdvGroupes[$i]['name'];
				
				$m=0;
				for($k=0;$k<count($files);$k++)
				{
					if($rdvGroupes[$i]['name']==$files[$k]['groupe'])
					{
						$files1[$j]['files'][$m]['id']=$files[$k]['id'];
						$files1[$j]['files'][$m]['title']=$files[$k]['title'];
						$m++;
					}
					
				}
				$j++;
				
				
				
				//array_push($groupes,$rdvGroupes[$i]['id_groupe']);	
			}
			;
			$signature->admin=$_SESSION['uid'];
			if(!$signature->findfirst())
			{
			$signature->admin=-1;	
			$signature->findfirst();
			}
			$view = new View();
			$view->assign("files", $files1);
			$view->assign("attachement", $attachement);
			$view->assign("admin", $admin);
			$view->assign("contact", $contact_princi);
			$view->assign("rendezvou", $rendezvou);
			$view->assign("signature", $signature);
			$view->assign("template",$devis_templates);
			$view->assign("emails",$mail_list);
			$view->assign("issuper",$issuperadmin);
			return $view->getString();		
				
}


	function dosendmail()

		{

			usingModel("Groupes_attachement");
			usingClass("HTML");
			usingModel("Groupe");
			usingModel("Admin");
			usingModel("Devisnotes");
			UsingModel("Rdv_groupe");
			UsingModel("Historique");
			
			$rdvg=new Rdv_groupe();
			$devisnotes=new Devisnotes();
			$groupe=new Groupe();
			$admin=new Admin();
			$attachement=new Groupes_attachement();
			$admin->get($_SESSION['uid']);
			$groupe->get($this->control->getRequest("groupe"));
			$from=$this->control->getRequest("from");
			$to=$this->control->getRequest("to");
			$cc="";
			if($this->control->getRequest("cc"))
			$cc =$this->control->getRequest("cc");
			
			
			$subject=$this->control->getRequest("subject");
$mess=nl2br($this->control->getRequest("mail_cont"));
$my_path ="user_files/";
$send_files="";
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
$groupes=array();
$rdvGroupes=$rdvg->getrdvGroupes($this->control->getRequest("id"));
			if(count($rdvGroupes)<1) 
			{	
			array_push($groupes,2);	
			}
			else
			{
			for($i=0;$i<count($rdvGroupes);$i++)
			{
				array_push($groupes,$rdvGroupes[$i]['id_groupe']);	
			}
			}

	$files=$attachement->getGroupesAttachements($groupes);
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
	
	
	$count=0;
            foreach ($_FILES['my_file']['name'] as $filen) 
            {
                
                $tmp=$_FILES['my_file']['tmp_name'][$count];
               
				
				if( !empty($_FILES['my_file']['name'][$count]) )
  {
	  
	 $filename=$_FILES['my_file']['name'][$count];

	 	$file2 =$my_path.$filename;
		 $tmp=$_FILES['my_file']['tmp_name'][$count];
		  
  if (move_uploaded_file($tmp,$file2)) {
	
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
	$count++;
	$tmp="";
				
            }
	
	
	
	
	
         $message.="--{$mime_boundary}--\n";
if (!mail($to, $subject, $message, $headers))
   echo "Error in mail";
 else if($send_files)
   {
			$devisnotes->admin=$_SESSION['uid'];
			$devisnotes->rdv=$this->control->getRequest("id");
			$devisnotes->datecrea=date("y-m-d");
			$devisnotes->ismail=1;
			
			$devisnotes->content="a envoyé les documents suivants : <br>".$send_files;
			$devisnotes->save();

		$historique=new Historique();
		$historique->admin =$_SESSION['uid'];
		$historique->rdv =$this->control->getRequest("id");
		$historique->dateedit=date("Y-m-d");
		$historique->action ="senfiles";
			
		
		
		if(!$historique->findfirst())
		{
			
		
		$historique->action_text ="a envoy&eacute les documents suivants : <br>".$send_files;;
		
		$historique->save();
			
		}	
			
	  }
Dispatcher::sendTo("managedevis");

	}
	}
?>