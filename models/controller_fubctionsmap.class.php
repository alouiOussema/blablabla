<?php
	class Controller_fubctionsmap extends Model
	{
		
	
		function getFunctionID($funcName,$idcont)
		{
			$db = DBFactory::getInstance();
						$sql = '
				SELECT
					controller_fubctionsmaps.id AS id
				FROM
					controller_fubctionsmaps

					 where  controller_fubctionsmaps.id_controller='.$idcont.' and controller_fubctionsmaps.function_name="'.$funcName.'"'
				
				;
			$db->query($sql);
			$res=$db->getArray();
			
			return $res[0]["id"];
		}
		function getList()
		{
			$db = DBFactory::getInstance();
						$sql = '
				SELECT
					controller_fubctionsmaps.id AS id,
					controller_fubctionsmaps.function_name AS function_name,
					controller_fubctionsmaps.role AS role

				FROM
					controller_fubctionsmaps

					'
				
				;
			$db->query($sql);
			$res=$db->getArray();
			
			return $res;
		}
function getControllerFunction($idcont)
		{
			$db = DBFactory::getInstance();

						$sql = '
				SELECT
					controller_fubctionsmaps.id AS id,
					controller_fubctionsmaps.role AS role,
					controller_fubctionsmaps.id_controller AS id_cont
				FROM
					controller_fubctionsmaps

					 where  controller_fubctionsmaps.id_controller='.$idcont
				
				;	
			$db->query($sql);
			$res=$db->getArray();
			
			return $res;
		}

		function getListRoles()
		{
			$db = DBFactory::getInstance();
						$sql = '
				 	SELECT 
							controller_fubctionsmaps.id AS id_function,
							controller_fubctionsmaps.role AS role,
							controllers.id as id_cont, 
							controllers.title as title,
							permission_maps.user_type as user_type,
							permission_maps.has_access as has_access,
							admins_type.id as id_type,
							admins_type.type as type

					FROM
							controller_fubctionsmaps 
							left join controllers on controller_fubctionsmaps.id_controller=controllers.id
							left join permission_maps on permission_maps.id_function=controller_fubctionsmaps.id 
							left join admins_type on admins_type.id=permission_maps.user_type
							'
				
				;
			$db->query($sql);
			$res=$db->getArray();
			
			return $res;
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
		
	
	}
?>