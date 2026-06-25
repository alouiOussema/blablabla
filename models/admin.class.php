<?php
	class Admin extends Model
	{
		
		function getList($start, $count, $orderby, &$nrel, $where)
		{
			
			$parts = explode(" ",$orderby);
			switch (trim($parts[0]))
			{
				case "id":
					$o = 'admins.username';
					break;
				case "name":
					$o = 'admins.email';
					break;			
				default:
					$o = 'admins.username';
					break;
			}
			$o .= ' '.$parts[1];
			$db = DBFactory::getInstance();
						$sql = '
				SELECT
					admins.id AS id,
					admins.username AS username,
					admins.dateadded AS dateadded, 
					admins.email AS email,
					admins_type.id as id2,
					admins_type.type as type,
					admins.user_type AS type_compte, 
					admins.enabled AS enabled
					';
			$from = '
				FROM
					admins
					LEFT JOIN  admins_type ON admins_type.id = admins.user_type
				'.$where
				
				;
		
			$from .= '
			
				ORDER BY '.$o.'
				
			';
			
			$limit = ' LIMIT '.$start.', '.$count.'';
				//echo $sql.$from;
			$db->query($sql.$from);
			
			$nrel = $db->getNumRows();
			$db->query($sql.$from.$limit);
			
			return $db->getArray();
		}
		
		function delete()
		{
			if (!$this->id)
			{
				return false;
			}
			$db = DBFactory::getInstance();
			$sql = '
				DELETE FROM admins WHERE id='.$this->id;
			$db->query($sql);
		}
		
		function relanceToday($date,$groupes,$where)
		{
			
			usingModel("Admin");
			$admin = new Admin();
			$admin->get($_SESSION['uid']);
		
			
			$db = DBFactory::getInstance();
			$condition="";
			if(!empty($groupes)){
				foreach ($groupes as  $value) {
					if($condition=="") 
					$condition.=' and ( rdv_groupes.id_groupe = "'.$value[1].'"';
				else 
					$condition.=' or rdv_groupes.id_groupe = "'.$value[1].'"';
			}
			if($condition!="") $condition.=')';
}
			if($admin->user_type==4)
			$condition.="and (".$admin->id." in (select relanced_by1 from relanced_bies where relanced_bies.rdv=rendezvous.id )) ";
			$sql = '
				SELECT DISTINCT
					rendezvous.id AS id,
					rendezvous.identite AS identite,
					rendezvous.name_respensable AS name_respensable,
					rendezvous.daterelance AS daterelance,
					rendezvous.objectifrelance AS objectifrelance,
					rendezvous.date_relance1 AS daterelance1,
					rendezvous.objectifrelance1 AS objectifrelance1,
					rendezvous.date_relance2 AS daterelance2,
					rendezvous.objectifrelance2 AS objectifrelance2,
					rendezvous.telephone AS telephone,
					rendezvous.deleted AS deleted,
					rendezvous.private AS private

					
					
				FROM
					rendezvous
					LEFT JOIN rdv_groupes ON rdv_groupes.id_rdv=rendezvous.id
				
					
				WHERE
					rendezvous.deleted=0 and rendezvous.daterelance ="' . $date .'"  '.$condition.''.$where.'
					
					ORDER BY rendezvous.daterelance ASC'
					;
					
			$db->query($sql);
			$result = $db->getArray();
			usingModel("Rendezvou");
			foreach ($result as  &$res)
			{
				$groupes = Rendezvou::getGroups($res["id"]);
				$res["groupe"] = "";
				foreach ($groupes as  $gr) 
				{
					if($res["groupe"])
					$res["groupe"].="-".$gr["abreviation"];
					else
					$res["groupe"]=$gr["abreviation"];
				}
			}
			
			
				usingModel("Relanced_bies");
			foreach ($result as  &$res)
			{
				$relancedby= Relanced_bies::getrelancedby1($res["id"]);
				$res["relanced_by"] = "";
				foreach ($relancedby as  $gr) 
				{
					if($res["relanced_by1"]!="")
					{
					if($gr["username"]!="")
					
					$res["relanced_by1"].=",".$gr["username"];
					}
					else
					$res["relanced_by1"]=$gr["username"];
				}
				if(!$res["relanced_by1"]) $res["relanced_by1"]="Tout le monde";
			}
			
			return($result);
		}
		
		
		
		function relanceRdvToday($date,$groupes,$where)
		{
			
			usingModel("Admin");
			$admin = new Admin();
			$admin->get($_SESSION['uid']);
		
			
			$db = DBFactory::getInstance();
			$condition="";
			if(!empty($groupes)){
				foreach ($groupes as  $value) {
					if($condition=="") 
					$condition.=' and ( rdv_groupes.id_groupe = "'.$value[1].'"';
				else 
					$condition.=' or rdv_groupes.id_groupe = "'.$value[1].'"';
			}
			if($condition!="") $condition.=')';
}
			if($admin->user_type==4)
			$condition.=" and rendezvous.admin=".$admin->id;
			$sql = '
				SELECT DISTINCT
					rendezvous.id AS id,
					admins.id as id_admin,
					admins.dateadded AS dateaddedd, 
					admins.prenom as gerant,
					rendezvous.identite AS identite,
					rendezvous.name_respensable AS name_respensable,
					rendezvous.daterelance AS daterelance,
					rendezvous.objectifrelance AS objectifrelance,
					rendezvous.date_relance1 AS daterelance1,
					rendezvous.objectifrelance1 AS objectifrelance1,
					rendezvous.date_relance2 AS daterelance2,
					rendezvous.objectifrelance2 AS objectifrelance2,
					rendezvous.telephone AS telephone,
					rendezvous.deleted AS deleted,
					rendezvous.dateadded AS dateadded,
					rendezvous.private AS private

					
					
				FROM
					rendezvous
					LEFT JOIN rdv_groupes ON rdv_groupes.id_rdv=rendezvous.id
					LEFT JOIN admins ON admins.id=rendezvous.admin
					
				WHERE
					rendezvous.deleted=0 and rendezvous.dateadded ="' . $date .'"  '.$condition.' '.$where.'
					ORDER BY rendezvous.dateadded ASC'
					;
					//echo $sql;exit;
			$db->query($sql);
			$result = $db->getArray();
			usingModel("Rendezvou");
			foreach ($result as  &$res)
			{
				$groupes = Rendezvou::getGroups($res["id"]);
				$res["groupe"] = "";
				foreach ($groupes as  $gr) 
				{
					if($res["groupe"])
					$res["groupe"].="-".$gr["abreviation"];
					else
					$res["groupe"]=$gr["abreviation"];
				}
			}
			
			
				usingModel("Relanced_bies");
			foreach ($result as  &$res)
			{
				$relancedby= Relanced_bies::getrelancedby1($res["id"]);
				$res["relanced_by"] = "";
				foreach ($relancedby as  $gr) 
				{
					if($res["relanced_by1"]!="")
					{
					if($gr["username"]!="")
					
					$res["relanced_by1"].=",".$gr["username"];
					}
					else
					$res["relanced_by1"]=$gr["username"];
				}
				if(!$res["relanced_by1"]) $res["relanced_by1"]="Tout le monde";
			}
			
			return($result);
		}
		
		
		
		
		function relanceRdvXDay($date, $dateX,$groupes,$where)
		{
			usingModel("Admin");
			$admin = new Admin();
			$admin->get($_SESSION['uid']);
			
			$db = DBFactory::getInstance();
			$condition="";
			if(!empty($groupes)){
				foreach ($groupes as  $value) {
					if($condition=="") 
					$condition.=' and ( rdv_groupes.id_groupe = "'.$value[1].'" ';
				else 
					$condition.=' or rdv_groupes.id_groupe = "'.$value[1].'" ';
			}
			if($condition!="") $condition.=')';
}
		if($admin->user_type==4)
			$condition.=" and rendezvous.admin=".$admin->id;

			$sql = '
				SELECT distinct
					rendezvous.id AS id,
					admins.id as id_admin,
					admins.dateadded AS dateaddedd, 
					admins.prenom as gerant,
					rendezvous.identite AS identite,
					rendezvous.name_respensable AS name_respensable,
					rendezvous.daterelance AS daterelance,
					rendezvous.objectifrelance AS objectifrelance,
					rendezvous.date_relance1 AS daterelance1,
					rendezvous.objectifrelance1 AS objectifrelance1,
					rendezvous.date_relance2 AS daterelance2,
					rendezvous.objectifrelance2 AS objectifrelance2,
					rendezvous.private AS private,
					rendezvous.deleted AS deleted,
					rendezvous.dateadded AS dateadded,
					rendezvous.telephone AS telephone

				FROM
					rendezvous
					LEFT JOIN rdv_groupes ON rdv_groupes.id_rdv=rendezvous.id
					LEFT JOIN admins ON admins.id=rendezvous.admin
				WHERE
					(rendezvous.deleted=0 and rendezvous.dateadded BETWEEN "' . $date .'" and "'.$dateX.'" )   '.$condition.' '.$where.'
					ORDER BY rendezvous.dateadded ASC'
					
					;

			$db->query($sql);
			 $result=$db->getArray();
				usingModel("Relanced_bies");
			foreach ($result as  &$res)
			{
				$relancedby= Relanced_bies::getrelancedby1($res["id"]);
				$res["relanced_by"] ="";
				foreach ($relancedby as  $gr) 
				{
					if($res["relanced_by1"]!="")
					{
					if($gr["username"]!="")
					$res["relanced_by1"].=",".$gr["username"];
					}
					else
					$res["relanced_by1"]=$gr["username"];
				}
				if(!$res["relanced_by1"]) $res["relanced_by1"]="Tout le monde";
			}
			
	
			
			usingModel("Groupe");
			usingModel("Rendezvou");
			$group = new Groupe();
			$groupes = $group->getarray();
			foreach ($result as &$rdv)
			{
				foreach ($groupes as $gr)
				{
					if(Rendezvou::hasGroupe($rdv["id"],$gr["id"]))
					{
						if($rdv["groupe"])
						$rdv["groupe"] .= ",".$gr["abreviation"];
						else
						$rdv["groupe"] = $gr["abreviation"];
					}
				}
			}

			
			
		return  $result;
		}
		
		
		
		
		
		
		
		
		
		
		
		
		
		function relanceXDay($date, $dateX,$groupes,$where)
		{
			usingModel("Admin");
			$admin = new Admin();
			$admin->get($_SESSION['uid']);
			
			$db = DBFactory::getInstance();
			$condition="";
			if(!empty($groupes)){
				foreach ($groupes as  $value) {
					if($condition=="") 
					$condition.=' and ( rdv_groupes.id_groupe = "'.$value[1].'" ';
				else 
					$condition.=' or rdv_groupes.id_groupe = "'.$value[1].'" ';
			}
			if($condition!="") $condition.=')';
}
					if($admin->user_type==4)
			$condition.="and (".$admin->id." in (select relanced_by1 from relanced_bies where relanced_bies.rdv=rendezvous.id )) ";

			$sql = '
				SELECT distinct
					rendezvous.id AS id,
					rendezvous.identite AS identite,
					rendezvous.name_respensable AS name_respensable,
					rendezvous.daterelance AS daterelance,
					rendezvous.objectifrelance AS objectifrelance,
					rendezvous.date_relance1 AS daterelance1,
					rendezvous.objectifrelance1 AS objectifrelance1,
					rendezvous.date_relance2 AS daterelance2,
					rendezvous.objectifrelance2 AS objectifrelance2,
					rendezvous.private AS private,
					rendezvous.deleted AS deleted,
					rendezvous.telephone AS telephone

				FROM
					rendezvous
					LEFT JOIN rdv_groupes ON rdv_groupes.id_rdv=rendezvous.id
			
				WHERE
					(rendezvous.deleted=0 and rendezvous.daterelance BETWEEN "' . $date .'" and "'.$dateX.'" )   '.$condition.' '.$where.'
					ORDER BY rendezvous.daterelance ASC'
					
					;

			$db->query($sql);
			 $result=$db->getArray();
				usingModel("Relanced_bies");
			foreach ($result as  &$res)
			{
				$relancedby= Relanced_bies::getrelancedby1($res["id"]);
				$res["relanced_by"] ="";
				foreach ($relancedby as  $gr) 
				{
					if($res["relanced_by1"]!="")
					{
					if($gr["username"]!="")
					$res["relanced_by1"].=",".$gr["username"];
					}
					else
					$res["relanced_by1"]=$gr["username"];
				}
				if(!$res["relanced_by1"]) $res["relanced_by1"]="Tout le monde";
			}
			
	
			
			usingModel("Groupe");
			usingModel("Rendezvou");
			$group = new Groupe();
			$groupes = $group->getarray();
			foreach ($result as &$rdv)
			{
				foreach ($groupes as $gr)
				{
					if(Rendezvou::hasGroupe($rdv["id"],$gr["id"]))
					{
						if($rdv["groupe"])
						$rdv["groupe"] .= ",".$gr["abreviation"];
						else
						$rdv["groupe"] = $gr["abreviation"];
					}
				}
			}

			
			
		return  $result;
		}
		
		
			function getListAdminType()
		{
			$db = DBFactory::getInstance();
			$sql = '
				SELECT
					admins_type.id AS id,
					admins_type.type AS type
	
				FROM
					admins_type
			';
			$db->query($sql);
			return $db->getArray();
		}
		
		
			function enabledisable() {
			if (!$this->id) {
				return false;
			}
			$this->enabled = $this->enabled ? 0 : 1;
			$this->save();
		}
		
		
		 function hasType($id_user,$id_type) {
 
  $db = DBFactory::getInstance();
  
  $sql = 'SELECT COUNT(user_type) AS total FROM admins WHERE id='.$db->escape($id_user).' AND user_type='.$db->escape($id_type);
  //echo $sql;exit;
   $db->query($sql);
   
  return $db->getScalar();
 } 
		
		/**
		 * Verifies if the admin has access to the controller given as parameter.
		 * Admin must be previously loaded with $admin->get($id). Controller
		 * is the name of the controller (without the Controller addition - for example 
		 * ManageProducts , not ManageProductsController)
		 *
		 * @param string $moduleName
		 * @return bool
		 */
		function hasAccessTo($moduleName)
		{
			usingModel("Admin_access");
			usingModel("Controller");
			//if we don't have an admin id loaded , return false
			if (!$this->id)
			{
				return false;
			}
			//echo $moduleName."<br/>";
			//first find the controller in the controllers table
			$controller = new Controller();
			$controller->name = strtolower($moduleName);
			$controller->findFirst();
			
			//now see if an entry exists for this admin and the controller in the admin_accesses table
			$admin_access = new Admin_access();
			$admin_access->type = $this->user_type;
			$admin_access->has_access =1;
			$admin_access->controller = $controller->id;
			if ($admin_access->findFirst())
			{
				return true;
			}
			else 
			{
				return false;
			}
		}
		
		function hasGroupe($id_rdv,$groupe) 
		{
			if (!$id_rdv || !$groupe)
			return false;
			$db = DBFactory::getInstance();
			$sql = 'SELECT COUNT(id_groupe) AS total FROM admins_groupes WHERE id_user='.$db->escape($id_rdv).' AND id_groupe='.$db->escape($groupe);
			$db->query($sql);
			return $db->getScalar();
		}
		
			function getSuperAdminsEmail()
		{
			$db = DBFactory::getInstance();
			$sql = '
				SELECT
					admins.email
	
				FROM
					admins where user_type=1
			';
			$db->query($sql);
			return $db->getArray();
		}
		function getAdmins(){
			
			$db = DBFactory::getInstance();
			$sql = '
					SELECT
					admins.id AS id,
					admins.username AS username,
					admins.prenom AS prenom
	
				FROM
					admins where enabled=1
			';
			$db->query($sql);
			return $db->getArray();
			
			
			}
	}
?>