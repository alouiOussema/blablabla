<?php
	class Private_rdv_access extends Model
	{
		//get the list of controllers and flag that tells if admin has access to it or not
			function update_privateAcess()
		{
			$db = DBFactory::getInstance();

 			for ($i=1;$i<=3;$i++)
			    {
			   if($_POST["check"][$i][0])
			   {
			   	$sql = '
				 	update private_rdv_accesses  set has_access='.$_POST["check"][$i][0].' where id_type='.$i
				
				;
				
				$db->query($sql);
			   }
			   else {
			   	$sql = '
				 	update private_rdv_accesses  set has_access=0 where id_type='.$i
				
				;
				
				$db->query($sql);
			   }
			  
			   }


		}
		function hasAccessTo($id,$id_user)
		{
			$db = DBFactory::getInstance();
				if (!$id)
			{
				return false;
			}
			
			
						$sql = '
				SELECT
					private_rdv_accesses.id AS id,
					private_rdv_accesses.has_access AS has_access,
					admins.id as id_user
				FROM
					private_rdv_accesses left join admins on admins.user_type=private_rdv_accesses.id_type
					where private_rdv_accesses.id_type='.$id.' and admins.id='.$id_user.'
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

	function getPrivateAccess()
		{
			$db = DBFactory::getInstance();
			
			
						$sql = '
				SELECT
					private_rdv_accesses.id AS id,
					private_rdv_accesses.has_access AS has_access,
					private_rdv_accesses.id_type as id_type
				FROM
					private_rdv_accesses
				'
				;
		
			//$nrel = $db->getNumRows();
			$db->query($sql);
	
			$res=$db->getArray();
			return $res;
			
			
		}
		
	}
?>