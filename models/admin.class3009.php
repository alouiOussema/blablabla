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
		
		function relanceToday($date,$groupes)
		{
			
			$db = DBFactory::getInstance();
			$condition="";
			if(!empty($groupes)){
				foreach ($groupes as  $value) {
					if($condition=="") 
					$condition.=' and ( rendezvous.group = "'.$value[1].'"';
				else 
					$condition.=' or rendezvous.group = "'.$value[1].'"';
			}
			if($condition!="") $condition.=')';
}
			$sql = '
				SELECT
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
					groupes.name AS groupe
				FROM
					rendezvous
					LEFT JOIN groupes ON groupes.id=rendezvous.group
				WHERE
					rendezvous.daterelance ="' . $date .'" or rendezvous.date_relance1 ="' . $date .'"  or rendezvous.date_relance2 ="' . $date .'" '.$condition.'
					ORDER BY rendezvous.daterelance ASC'
					;

			$db->query($sql);
			return $db->getArray();
		}
		
		function relanceXDay($date, $dateX,$groupes)
		{
			
			$db = DBFactory::getInstance();
			$condition="";
			if(!empty($groupes)){
				foreach ($groupes as  $value) {
					if($condition=="") 
					$condition.=' and ( rendezvous.group = "'.$value[1].'" ';
				else 
					$condition.=' or rendezvous.group = "'.$value[1].'" ';
			}
			if($condition!="") $condition.=')';
}

			$sql = '
				SELECT
					rendezvous.id AS id,
					rendezvous.identite AS identite,
					rendezvous.name_respensable AS name_respensable,
					rendezvous.daterelance AS daterelance,
					rendezvous.objectifrelance AS objectifrelance,
					rendezvous.date_relance1 AS daterelance1,
					rendezvous.objectifrelance1 AS objectifrelance1,
					rendezvous.date_relance2 AS daterelance2,
					rendezvous.objectifrelance2 AS objectifrelance2,
					rendezvous.telephone AS telephone
				FROM
					rendezvous
				WHERE
					( rendezvous.daterelance BETWEEN "' . $date .'" and "'.$dateX.'" )  or ( rendezvous.date_relance1 BETWEEN "' . $date .'" and "'.$dateX.'")  or ( rendezvous.date_relance2 BETWEEN "' . $date .'" and "'.$dateX.'" )  '.$condition.' 
					ORDER BY rendezvous.daterelance ASC'
					
					;

			$db->query($sql);
			return $db->getArray();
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
			
			//first find the controller in the controllers table
			$controller = new Controller();
			$controller->name = strtolower($moduleName);
			$controller->findFirst();
			
			//now see if an entry exists for this admin and the controller in the admin_accesses table
			$admin_access = new Admin_access();
			$admin_access->admin = $this->id;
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
	}
?>