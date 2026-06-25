<?php
	class Admin_access extends Model
	{
		//get the list of controllers and flag that tells if admin has access to it or not
		function getCheckList()
		{
			$db = DBFactory::getInstance();
			$sql = '
				SELECT
					controllers.id AS id,
					controllers.title AS name,
					IF(ISNULL(admin_accesses.id), 0, 1) AS checked
				FROM
					controllers
				LEFT JOIN admin_accesses ON admin_accesses.controller=controllers.id AND admin_accesses.type="'.$this->type.'"
			';
			$db->query($sql);
			return $db->getArray();
		}
		function getCheckListAcess()
		{
			$db = DBFactory::getInstance();
			$sql = '
				SELECT
					controllers.id AS id,
					controllers.title AS name,
					IF((admin_accesses.has_access = 1), 1, 0) AS checked
				FROM
					controllers
				LEFT JOIN admin_accesses ON admin_accesses.controller=controllers.id AND admin_accesses.type="'.$this->type.'"
			';
			
			$db->query($sql);
			$tab=$db->getArray();
			
			return $tab;
		}
		public static function addcontroller($controller="",$type="")
		{
			if (!$controller || !$type)
				return false;

			$ob = new Admin_access();
			$ob->type = $type;
			$ob->controller = $controller;
			
			if (!$ob->findFirst())
			{
				$ob->insert();
			}
		}
		public static function Update_role()
		{
			$db = DBFactory::getInstance();
			
 			for ($i=1;$i<=4;$i++)
			    {
				Admin_access::addcontroller($_POST["id_controller"],$i);
			   if($_POST["controller_".$_POST["id_controller"]."_".$i])
			   {
			   	$sql = '
				 	update admin_accesses  set has_access='.$_POST["controller_".$_POST["id_controller"]."_".$i].' where controller='.$_POST["id_controller"].' and type='.$i
				
				;
				
				$db->query($sql);
			   }
			   else {
			   	$sql = '
				 	update admin_accesses  set has_access=0 where controller='.$_POST["id_controller"].' and type='.$i
				
				;
				
				$db->query($sql);
			   }
			  
			   }


		}
		
		
		//empty the list of accesses for the current admin
		function emptyList()
		{
			$db = DBFactory::getInstance();
			$sql = '
				DELETE FROM admin_accesses WHERE type="'.$this->type.'"
			';
			if ($this->type)
			{
				$db->query($sql);
			}
		}
		
		function addToList($controller)
		{
			if (!$controller || !$this->type)
				return false;
			$ob = new Admin_access();
			$ob->type = $this->type;
			$ob->admin = $this->admin;
			$ob->controller = $controller;
			if (!$ob->findFirst())
			{
				$ob->insert();
			}
		}
		function addToListAccess($controller)
		{
			if (!$controller || !$this->type)
				return false;
			$ob = new Admin_access();
			$ob->type = $this->type;
			$ob->admin = $this->admin;
			$ob->has_access = $this->has_access;
			$ob->controller = $controller;
			if (!$ob->findFirst())
			{
				$ob->insert();
			}
		}
		

		public static function Has_access($id_controller , $type)
		{
			$db = DBFactory::getInstance();
						$sql = ' SELECT has_access FROM admin_accesses 
							where controller='.$id_controller.' and type='.$type
				
				;
			$db->query($sql);
			$res=$db->getScalar();
			return $res;
		}
		
	}
?>