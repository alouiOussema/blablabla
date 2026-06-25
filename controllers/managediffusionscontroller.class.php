<?php
/*
error_reporting(E_ALL); 
ini_set("display_errors", 1);
*/
/**

 * This controller is responsible with managing the email templates from the admin

 *

 */

class ManagediffusionsController extends BaseController 

{

	var $default_op = 'listing';//default method that will be called if no parameter was specified

	var $mastertemplate = 'adminindexon.tpl';//mastertemplate used

	

	/**

	 * Class Contructor

	 * @param string $op - what action will be executed

	 */

	function ManagediffusionsController($op)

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

		$this->setMasterVar("menu", $menu->dispatch());

	}

	

	/**

	 * List the templates

	 */

	function listing()
	{
		usingModel("Diffusion");
		usingClass("Grid");
		$grid = new Grid(new Diffusion());
		$grid->setFields(array(
			"Id" =>	"id",
	    	"Date" =>	"reg_date",
			"Entreprise" =>	"company",
			"Responsable" =>	"clientname",
			"Email" =>	"email"
		));
        if ($this->control->getRequest("value"))
        {//filter by name id or email

				switch ($this->control->getRequest("field")) {

					case "company":

						$grid->addCondition('diffusions.company LIKE "%'.addslashes($this->control->getRequest("value")).'%" ');

						break;

					case "id":

						$grid->addCondition('diffusions.id="'.addslashes($this->control->getRequest("value")).'"');

						break;

						

					default://(email)

						$grid->addCondition('diffusions.email="'.addslashes($this->control->getRequest("value")).'"');

						break;

				}
				
			
			
		}
				 /*if ($this->control->getRequest("group"))
					{//filter by name id or email

						$grid->addCondition('diffusions_groupes.id_groupe="'.$this->control->getRequest("group").'"');


					}*/
				$grid->setDelegate('getList');

 //	print "sffs";exit;

 //	$grid->addEditField(Dispatcher::getPageUrl('managediffusions', 'action=edit&_start='.$this->control->getRequest("_start")), "Editer", "images/edit.gif", "Ajouter", "images/add.gif");

					$start=$this->control->getRequest("_start")?$this->control->getRequest("_start"):0;

				$grid->addColumn("Prospecté", Dispatcher::getPageUrl("managejobs", "action=sendmail"), "enabled", "images/tick.png","makeYesNo","images/publish_x.png");



				$grid->addColumn("Envoyer email", Dispatcher::getPageUrl("managediffusions", "action=sendmail&_start=".$start), "Email", "images/etd_email.png");

		//$grid->addColumnLink("name", Dispatcher::getPageUrl("manageetudes", "action=edit"));

		$grid->addEditField(Dispatcher::getPageUrl("managediffusions","action=edit"), "Editer", "images/edit.gif");

			$grid->addDeleteField(Dispatcher::getPageUrl("managediffusions", "action=delete"), "Effacer", "images/delete.png", "Supprimer ce contact?");

			  $grid->addCheckBox("enpause", "valider", $value="1");

$grid->setEmptyMessage("Aucun contact");
		usingModel("Groupe");
		usingModel("Admins_groupe");
		$groupe = new Groupe();
		$listGroup=$groupe->getarray();
		$admin_group=new Admins_groupe();	
		if($_SESSION['uid'])
		   foreach ($listGroup as &$cat)
			{
		   
			$cat["selected"] = $admin_group->hasGroup($_SESSION['uid'] ,$cat["id"]);
					
		   }
		
		$view = new View();
		
		$view->assign("urlretourbtn",$urlretourbtn);
		$view->assign("groups", $listGroup);
		$view->assign("list", $grid->compile());

		return $view->getString();

	}

	

	/**

	 * Show form to edit a template

	 */

	function edit()
	{
		usingModel("Diffusion");
		usingModel("Admin");
		usingClass("HTML");

		$diffusion = new Diffusion();
			usingModel("Permission_map");
			usingModel("Controller_fubctionsmap");
			$permission=new Permission_map();
			$function=new Controller_fubctionsmap();
			$function_id=$function->getFunctionID("edit",21);
			if(!$permission->hasAccessTo($function_id,$_SESSION['uid'] ))
			{	//echo "permission denied";
					$view = new View("access_denied.tpl");	
					return $view->getString();
			}
		$diffusion->get($this->control->getRequest("id"));
		usingModel("Groupe");
		$group = new Groupe();
		$groupes = $group->getarray();
		if($this->control->getRequest("id"))
		{
			foreach ($groupes as &$gr)
				{
					
					$gr["selected"] = $diffusion->hasGroupe($this->control->getRequest("id"),$gr["id"]);
				}
		}
		$admin=new Admin();
		$admin->get($_SESSION['uid']);
			$admins=$admin->getAdmins();
		$view = new View();
		$view->assign("diffusion", $diffusion);
		$view->assign("type", $admin->user_type);
		$view->assign("groups", $groupes);
		$view->assign("admins", $admins);
		$view->assign("editor", HTML::generateTinyMCE());

		return $view->getString();

	}

	

	/**

	 * Process the form 

	 */

	function doedit()

	{

		usingModel("Diffusion");

		$diffusion = new Diffusion();

		$diffusion->get($this->control->getRequest("id"));

		if(!$diffusion->id)

		{

		$diffusion->email = $this->control->getRequest("email");

			if($diffusion->findfirst())

			Dispatcher::sendTo("managediffusions","erreur=1");

			

		}

	$diffusion->reg_date = date('Y-m-d');

		$diffusion->nom = $this->control->getRequest("nom");

				$diffusion->company = $this->control->getRequest("company");

		$diffusion->email = $this->control->getRequest("email");
$diffusion->admin=$this->control->getRequest("gerant")?$this->control->getRequest("gerant"):$_SESSION['uid'];
		$id = $diffusion->save();
		if($id)
		{
			$diffusion->clearGroupe($id);
			$groupes=$this->control->getRequest("groupes");
			foreach ($groupes as $groupe)
			{
				$diffusion->addDiffsionGroupe($id,$groupe);
			}
		}
		Dispatcher::sendTo("managediffusions");

	}

	function sendmail()
	{ $start=$this->control->getRequest("_start")?$this->control->getRequest("_start"):0;

		usingClass("HTML");
		usingModel("Diffusion");
		usingModel("Mail_template");
		usingModel("Admins_groupe");
		$mail_template = new Mail_template();
		$groupes = Admins_groupe::getAdminGroups($_SESSION['uid']); 
		$mails= $mail_template->getMailByUser($groupes,1);
		
		$diffusion = new Diffusion();
		$diffusion->get($this->control->getRequest("id"));

		$view = new View();
		$view->assign("editor", HTML::generateTinyMCE());
		$view->assign("diffusion", $diffusion);
		$view->assign("mails", $mails);
		return $view->getString();
	}

		function sendemailall()
		{
				
		    usingClass("HTML");
			usingModel("Diffusion");
			usingModel("Mail_template");
			usingModel("Admins_groupe");
			$diff = new Diffusion();

			//$correspondances= new Correspondance();
			$start=$this->control->getRequest("_start")?$this->control->getRequest("_start"):0;
			$users = $diff->getList1($start,20);
			$content=nl2br($mail_template->content);
			$usrs = "";
			foreach ($users as $id=>$temoin)
			{  
				// $diffusion = new Diffusion();

				// $diffusion->get($temoin['id']);

				$x="enpause_".$temoin['id'];
				
				if($this->control->getRequest($x))
				{
					$usrs .= $temoin['id']."|";
					$emails .= $temoin['email']."|";
					// $correspondances= new Correspondance();

					// $correspondances->user=$diffusion->id;

					// $correspondances->content=$content;

					// $correspondances->email=$diffusion->email;

					// $correspondances->sujet=$mail_template->subject;

					// $correspondances->datesend=date('Y-m-d');

					// $correspondances->save();

					// $diffusion->mailsent=1;

					////$contents=str_replace(array("%NOM%", "%PRENOM%"), array($user->nom,$user->prenom), $content);

					// @mail($diffusion->email, "Bienvenue sur Tanitjobs.com" ,$content,HTML::generateMailHeaders("contact@tanitjobs.com", "contact@tanitjobs.com", true));

					// $diffusion->save();

				}			

			}
			$mail_template = new Mail_template();
			$groupes = Admins_groupe::getAdminGroups($_SESSION['uid']); 
			$mails= $mail_template->getMailByUser($groupes,1);
			
			$diffusion = new Diffusion();

			$view = new View("managediffusions/sendmail.tpl");
			$view->assign("editor", HTML::generateTinyMCE());
			$view->assign("diffusion", $diffusion);
			$view->assign("mails", $mails);
			//$view->assign("start", $start);
			$view->assign("usrs", $usrs);
			$view->assign("emails", $emails);
			$view->assign("allsend", 1);
			return $view->getString();

		}

		function importcontacts()

		{

		      usingModel("Diffusion");

		

		  	if ($filename = uploadFile("contactfile","user_files/"))

			{

					$handle = fopen("user_files/".$filename, "r");

					$row = 1;

			//	print "sds";exit;

                 while (($data = fgetcsv($handle, 1000, ";")) !== FALSE)

				  {
						
						$num = count($data);

						$row++;

						   for ($c=0; $c < $num; $c++) 

						   {
										if($data[$c])
										{
										$diffusion = new Diffusion();
										 $diffusion->email = $data[$c];
									if(!$diffusion->findfirst())

									{

									   $diffusion->reg_date = date('Y-m-d');

										

									 // echo $row." :  ".$data[$c]."<br><br>";

										$id = $diffusion->save();
										
										$diffusion->addDiffsionGroupe($id,$_POST["group1"]);
									 }

							 }
						   }

				}

				fclose($handle);

			 }

			 //exit;

		Dispatcher::sendTo("managediffusions");

		}

		

		function dosendmail()

		{

			usingModel("Diffusion");
			usingModel("Devisnotes");
			usingModel("Correspondance");
			$start=$this->control->getRequest("_start")?$this->control->getRequest("_start"):0;
			usingClass("HTML");
			usingModel("Groupe");
			$devisnotes=new Devisnotes();
			$diffusion = new Diffusion();
			if($this->control->getRequest("usrs"))
			$usrs = explode("|",$this->control->getRequest("usrs"));
			else
			$usrs = array(0=>$this->control->getRequest("id"));
			//var_dump($usrs );exit;
			$groupe=new Groupe();
			foreach($usrs as $usr)
			{
				$correspondances= new Correspondance();

				$diffusion->get($usr);
				$tpl=$this->control->getRequest("tpl");
				
				$content=$this->control->getRequest("content_".$tpl);

				$correspondances->user=$diffusion->id;

				//$correspondances->content=$content;

			$correspondances->email=$diffusion->email;

				$correspondances->sujet=$this->control->getRequest("subject");

				$correspondances->datesend=date('Y-m-d');

				$correspondances->save();
				
				$groupe->get($this->control->getRequest("groupe"));
				$diffusion->mailsent=1;
		
				//$contents=str_replace(array("%NOM%", "%PRENOM%"), array($user->nom,$user->prenom), $content);

				@mail($diffusion->email, $this->control->getRequest("subject") ,$content,HTML::generateMailHeaders($groupe->mail,$groupe->mail, true));
				
				
				
				$diffusion->save();
			}
			Dispatcher::sendTo("managediffusions","group=".$this->control->getRequest("groupe")."&_start=".$start."&savedsendmail=1");

			

		}

		function delete() 

		{

			usingModel("Diffusion");
			usingModel("Permission_map");
			usingModel("Controller_fubctionsmap");
			$diffusion = new Diffusion();
			$permission=new Permission_map();
			$function=new Controller_fubctionsmap();
			$function_id=$function->getFunctionID("delete",21);
			if(!$permission->hasAccessTo($function_id,$_SESSION['uid'] ))
			{	//echo "permission denied";
					$view = new View("access_denied.tpl");	
					return $view->getString();
			}
			$diffusion->get($this->control->getRequest("id"));

			$diffusion->delete();

		Dispatcher::sendTo("managediffusions");

		}

}

?>