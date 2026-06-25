<?php
	class Permission_map extends Model
	{
		function hasAccessTo($id_function,$id)
		{
			$db = DBFactory::getInstance();
				if (!$id)
			{
				return false;
			}
			
			
						$sql = '
				SELECT
					permission_maps.id AS id,
					permission_maps.has_access AS has_access,
					admins.id as id_user
				FROM
					permission_maps left join admins on admins.user_type=permission_maps.user_type
					where permission_maps.id_function='.$id_function.' and admins.id='.$id.'
				'
				;
		
			//$nrel = $db->getNumRows();
			$db->query($sql);
	
			$res=$db->getArray();
			
			if ($res[0]["has_access"]==1)
			{
				return true;
			}
			else 
			{
				return false;
			}
		}
		
		
		
		function getRoles($id_func)
		{
			$db = DBFactory::getInstance();
						$sql = '
				 	SELECT 
							permission_maps.user_type as user_type,
							permission_maps.has_access as has_access
					
					FROM
							permission_maps 
							where permission_maps.id_function='.$id_func
				
				;
			$db->query($sql);
			$res=$db->getArray();
			
			return $res;
		}
			function update_role()
		{
			$db = DBFactory::getInstance();

 			for ($i=1;$i<=4;$i++)
			    {
				Permission_map::addcontroller($_POST["id_funct"],$i);
			   if($_POST["check"][$i][0])
			   {
			   	$sql = '
				 	update permission_maps  set has_access='.$_POST["check"][$i][0].' where id_function='.$_POST["id_funct"].' and user_type='.$i
				
				;
				
				$db->query($sql);
			   }
			   else {
			   	$sql = '
				 	update permission_maps  set has_access=0 where id_function='.$_POST["id_funct"].' and user_type='.$i
				
				;
				
				$db->query($sql);
			   }
			  
			   }


		}
		
		public static function addcontroller($id_function="",$user_type="")
		{
			if (!$id_function || !$user_type)
				return false;

			$ob = new Permission_map();
			$ob->user_type = $user_type;
			$ob->id_function = $id_function;
			
			if (!$ob->findFirst())
			{
				$ob->insert();
			}
		}
		
	}
?>